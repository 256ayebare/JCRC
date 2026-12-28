<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentLog;
use App\Models\AppointmentService;
use App\Models\AppointmentSlot;
use App\Models\Notification;
use App\Models\PatientProfile;
use App\Notifications\AppointmentStatusNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
    public function editProfile()
    {
        $user = Auth::user()->load('patientProfile');

        return view('patient.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user()->load('patientProfile');

        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'phone'         => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender'        => ['nullable', 'in:male,female,other'],
            'address'       => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($user, $validated) {
            $user->update([
                'name'  => $validated['name'],
                'phone' => $validated['phone'] ?? $user->phone,
            ]);

            $profile = $user->patientProfile;

            if ($profile) {
                $profile->update([
                    'date_of_birth' => $validated['date_of_birth'] ?? $profile->date_of_birth,
                    'gender'        => $validated['gender'] ?? $profile->gender,
                    'address'       => $validated['address'] ?? $profile->address,
                ]);
            } else {
                PatientProfile::create([
                    'user_id'        => $user->id,
                    'patient_number' => 'JCRC-' . date('Y') . '-' . str_pad((string) $user->id, 4, '0', STR_PAD_LEFT),
                    'date_of_birth'  => $validated['date_of_birth'] ?? null,
                    'gender'         => $validated['gender'] ?? null,
                    'address'        => $validated['address'] ?? null,
                ]);
            }
        });

        return redirect()->route('patient.profile.edit')
            ->with('status', 'Your patient profile has been updated.');
    }

    public function dashboard(Request $request)
    {
        $user = Auth::user()->load('patientProfile');
        $slotSearch = trim((string) $request->query('q', ''));
        $bookingSearch = trim((string) $request->query('booking_q', ''));
        $serviceFilter = $request->query('service_id');

        $appointmentsQuery = Appointment::with(['service', 'staff'])
            ->where('patient_id', $user->id);

        if ($bookingSearch !== '') {
            $appointmentsQuery->where(function ($query) use ($bookingSearch) {
                $query->where('appointment_code', 'like', "%{$bookingSearch}%")
                    ->orWhere('status', 'like', "%{$bookingSearch}%")
                    ->orWhere('reason', 'like', "%{$bookingSearch}%")
                    ->orWhereHas('service', fn ($q) => $q->where('name', 'like', "%{$bookingSearch}%"))
                    ->orWhereHas('staff', fn ($q) => $q->where('name', 'like', "%{$bookingSearch}%"));
            });
        }

        $appointments = $appointmentsQuery
            ->orderByDesc('appointment_date')
            ->orderByDesc('start_time')
            ->get();

        $slotsQuery = AppointmentSlot::with(['service', 'staff'])
            ->where('is_available', true)
            ->whereColumn('booked_count', '<', 'max_patients')
            ->whereDate('slot_date', '>=', now()->toDateString());

        if (!empty($serviceFilter)) {
            $slotsQuery->where('service_id', (int) $serviceFilter);
        }

        if ($slotSearch !== '') {
            $parsedDate = null;
            foreach (['Y-m-d', 'd M Y', 'd/m/Y', 'm/d/Y'] as $format) {
                try {
                    $dt = Carbon::createFromFormat($format, $slotSearch);
                    if ($dt !== false) {
                        $parsedDate = $dt->toDateString();
                        break;
                    }
                } catch (\Throwable $e) {
                    // Ignore non-matching date formats
                }
            }

            $slotsQuery->where(function ($query) use ($slotSearch, $parsedDate) {
                $query->where('slot_date', 'like', "%{$slotSearch}%")
                    ->orWhere('start_time', 'like', "%{$slotSearch}%")
                    ->orWhereHas('service', fn ($q) => $q->where('name', 'like', "%{$slotSearch}%"))
                    ->orWhereHas('staff', fn ($q) => $q->where('name', 'like', "%{$slotSearch}%"));

                if ($parsedDate) {
                    $query->orWhereDate('slot_date', $parsedDate);
                }
            });
        }

        $availableSlots = $slotsQuery
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->get();

        $services = AppointmentService::orderBy('name')->get();

        $notifications = Notification::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return view('patient.dashboard', compact(
            'user',
            'appointments',
            'availableSlots',
            'services',
            'notifications',
            'slotSearch',
            'bookingSearch',
            'serviceFilter'
        ));
    }

    public function book(Request $request)
    {
        $validated = $request->validate([
            'slot_id' => ['required', 'exists:appointment_slots,id'],
            'reason'  => ['required', 'string', 'max:500'],
        ]);

        $user = Auth::user();
        $createdCode = null;
        $createdAppointment = null;

        try {
            DB::transaction(function () use ($validated, $user, &$createdCode, &$createdAppointment) {
                $slot = AppointmentSlot::where('id', $validated['slot_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$slot->is_available || $slot->booked_count >= $slot->max_patients) {
                    throw new \RuntimeException('Sorry, this slot is already full. Please select another time.');
                }

                $alreadyBooked = Appointment::where('patient_id', $user->id)
                    ->where('slot_id', $slot->id)
                    ->whereNotIn('status', ['cancelled'])
                    ->exists();

                if ($alreadyBooked) {
                    throw new \RuntimeException('You already have an active appointment for this slot.');
                }

                $code = 'APT-' . date('Ymd') . '-' . strtoupper(Str::random(5));
                $createdCode = $code;

                $appointment = Appointment::create([
                    'appointment_code' => $code,
                    'patient_id'       => $user->id,
                    'staff_id'         => $slot->staff_id,
                    'service_id'       => $slot->service_id,
                    'slot_id'          => $slot->id,
                    'appointment_date' => $slot->slot_date,
                    'start_time'       => $slot->start_time,
                    'end_time'         => $slot->end_time,
                    'status'           => 'pending',
                    'reason'           => $validated['reason'],
                ]);

                $slot->booked_count += 1;
                if ($slot->booked_count >= $slot->max_patients) {
                    $slot->is_available = false;
                }
                $slot->save();

                AppointmentLog::create([
                    'appointment_id' => $appointment->id,
                    'user_id'        => $user->id,
                    'action'         => 'booked',
                    'old_status'     => null,
                    'new_status'     => 'pending',
                    'remarks'        => 'Appointment booked online by patient.',
                ]);

                $formattedDate = $slot->slot_date instanceof Carbon
                    ? $slot->slot_date->format('d M Y')
                    : Carbon::parse($slot->slot_date)->format('d M Y');

                Notification::create([
                    'user_id'        => $user->id,
                    'appointment_id' => $appointment->id,
                    'title'          => 'Appointment Requested (' . $code . ')',
                    'message'        => 'Your appointment request for ' . $formattedDate . ' at ' . substr((string) $slot->start_time, 0, 5) . ' is pending confirmation.',
                    'is_read'        => false,
                ]);

                $createdAppointment = $appointment->load(['patient', 'service', 'staff']);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['slot_id' => $e->getMessage()]);
        }

        $eventType = 'booked';
        $shouldCall = false;

        DB::afterCommit(function () use ($createdAppointment, $eventType, $shouldCall) {
            if (!$createdAppointment) {
                return;
            }

            $createdAppointment->loadMissing('patient', 'service', 'staff');

            if ($createdAppointment->patient) {
                $createdAppointment->patient->notify(
                    new AppointmentStatusNotification(
                        $createdAppointment,
                        $eventType,
                        makeVoiceCall: $shouldCall
                    )
                );

                if ($shouldCall && !empty($createdAppointment->patient->phone)) {
                    PlaceAppointmentVoiceCallJob::dispatch($createdAppointment->id);
                }
            }
        });
        return redirect()->route('patient.dashboard')
            ->with('status', 'Booking successful! Your appointment is now pending confirmation.')
            ->with('booked_code', $createdCode);
    }

    public function cancel(Appointment $appointment)
    {
        $user = Auth::user();

        if ($appointment->patient_id !== $user->id) {
            abort(403, 'You cannot cancel another patient’s appointment.');
        }

        if (in_array($appointment->status, ['cancelled', 'completed'], true)) {
            return back()->withErrors(['appointment' => 'This appointment can no longer be cancelled.']);
        }

        DB::transaction(function () use ($appointment, $user) {
            $oldStatus = $appointment->status;
            $appointment->status = 'cancelled';
            $appointment->save();

            $slot = AppointmentSlot::where('id', $appointment->slot_id)
                ->lockForUpdate()
                ->first();

            if ($slot) {
                $slot->booked_count = max(0, $slot->booked_count - 1);
                $slot->is_available = $slot->booked_count < $slot->max_patients;
                $slot->save();
            }

            AppointmentLog::create([
                'appointment_id' => $appointment->id,
                'user_id'        => $user->id,
                'action'         => 'cancelled',
                'old_status'     => $oldStatus,
                'new_status'     => 'cancelled',
                'remarks'        => 'Cancelled by patient from portal.',
            ]);

            $formattedDate = $appointment->appointment_date instanceof Carbon
                ? $appointment->appointment_date->format('d M Y')
                : Carbon::parse($appointment->appointment_date)->format('d M Y');

            Notification::create([
                'user_id'        => $user->id,
                'appointment_id' => $appointment->id,
                'title'          => 'Appointment Cancelled (' . $appointment->appointment_code . ')',
                'message'        => 'Your appointment on ' . $formattedDate . ' has been cancelled.',
                'is_read'        => false,
            ]);
        });

        return redirect()->route('patient.dashboard')
            ->with('status', 'Appointment cancelled and the time slot has been released.');
    }
}