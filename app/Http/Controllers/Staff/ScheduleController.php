<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Jobs\PlaceAppointmentVoiceCallJob;
use App\Models\Appointment;
use App\Models\AppointmentLog;
use App\Models\AppointmentService;
use App\Models\AppointmentSlot;
use App\Models\Notification;
use App\Models\User;
use App\Notifications\AppointmentStatusNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    public function storeAdmin(Request $request)
    {
        if (Auth::user()?->role !== 'admin') {
            abort(403, 'Only administrators can add new admins.');
        }

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $email = strtolower(trim($validated['email']));
        $existingUser = User::where('email', $email)->first();

        if ($existingUser) {
            $existingUser->role = 'admin';
            $existingUser->name = $validated['name'];
            $existingUser->is_active = true;

            if (!empty($validated['password'])) {
                $existingUser->password = Hash::make($validated['password']);
            }

            $existingUser->save();

            return back()->with('status', "Updated {$existingUser->email} to admin role.");
        }

        $rawPassword = $validated['password'] ?? Str::random(12);

        User::create([
            'name'      => $validated['name'],
            'email'     => $email,
            'password'  => Hash::make($rawPassword),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        return back()->with('status', "New admin account created for {$email}.");
    }

    public function editProfile()
    {
        $user = Auth::user();

        return view('staff.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = strtolower(trim($validated['email']));

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return back()->with('status', 'Admin profile updated successfully.');
    }

    public function printReport()
    {
        $appointments = Appointment::with(['patient', 'staff', 'service'])
            ->orderByDesc('appointment_date')
            ->orderByDesc('start_time')
            ->get();

        return view('staff.print', compact('appointments'));
    }

    public function doctorDashboard()
    {
        $user = Auth::user();

        $appointments = Appointment::with(['patient', 'service'])
            ->where('staff_id', $user->id)
            ->orderByDesc('appointment_date')
            ->orderByDesc('start_time')
            ->get();

        return view('doctor.dashboard', compact('user', 'appointments'));
    }

    public function adminDashboard(Request $request)
    {
        $user = Auth::user()->load('staffProfile');
        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $appointmentsQuery = Appointment::with(['patient.patientProfile', 'staff', 'service']);

        if ($statusFilter !== '') {
            $appointmentsQuery->where('status', $statusFilter);
        }

        if ($search !== '') {
            $appointmentsQuery->where(function ($q) use ($search) {
                $q->where('appointment_code', 'like', "%{$search}%")
                    ->orWhereHas('patient', fn ($pq) => $pq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('staff', fn ($dq) => $dq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('service', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        $appointments = $appointmentsQuery
            ->orderByDesc('appointment_date')
            ->orderByDesc('start_time')
            ->get();

        $slots = AppointmentSlot::with(['service', 'staff'])
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->get();

        $services = AppointmentService::orderBy('name')->get();
        $doctors = User::where('role', 'doctor')->where('is_active', true)->orderBy('name')->get();
        $logs = AppointmentLog::latest()->take(15)->get();

        // 7-day trend: current week vs prior week
        $today = Carbon::today();
        $currentDates = collect(range(6, 0))->map(fn ($i) => $today->copy()->subDays($i)->toDateString());
        $priorDates   = collect(range(13, 7))->map(fn ($i) => $today->copy()->subDays($i)->toDateString());

        $currentCounts = Appointment::select('appointment_date', DB::raw('COUNT(*) as total'))
            ->whereIn('appointment_date', $currentDates)
            ->groupBy('appointment_date')
            ->pluck('total', 'appointment_date');

        $priorCounts = Appointment::select('appointment_date', DB::raw('COUNT(*) as total'))
            ->whereIn('appointment_date', $priorDates)
            ->groupBy('appointment_date')
            ->pluck('total', 'appointment_date');

        $trendLabels = $currentDates->map(fn ($d) => Carbon::parse($d)->format('D'))->values()->all();
        $trendSeries = $currentDates->map(fn ($d) => (int) ($currentCounts[$d] ?? 0))->values()->all();
        $priorSeries = $priorDates->map(fn ($d) => (int) ($priorCounts[$d] ?? 0))->values()->all();

        $currentWeekTotal = array_sum($trendSeries);
        $priorWeekTotal   = array_sum($priorSeries);
        $growthPercent    = $priorWeekTotal > 0
            ? round((($currentWeekTotal - $priorWeekTotal) / $priorWeekTotal) * 100)
            : ($currentWeekTotal > 0 ? 100 : 0);

        $statusBreakdown = [
            'pending'     => Appointment::where('status', 'pending')->count(),
            'confirmed'   => Appointment::where('status', 'confirmed')->count(),
            'completed'   => Appointment::where('status', 'completed')->count(),
            'cancelled'   => Appointment::where('status', 'cancelled')->count(),
            'rescheduled' => Appointment::where('status', 'rescheduled')->count(),
        ];

        $totalTracked = $statusBreakdown['confirmed'] + $statusBreakdown['completed'] + $statusBreakdown['cancelled'];
        $attendanceRate = $totalTracked > 0
            ? round((($statusBreakdown['confirmed'] + $statusBreakdown['completed']) / $totalTracked) * 100)
            : 100;

        $serviceCounts = Appointment::select('service_id', DB::raw('COUNT(*) as total'))
            ->groupBy('service_id')
            ->pluck('total', 'service_id');

        $serviceStats = $services
            ->map(fn ($s) => [
                'name'  => $s->name,
                'count' => (int) ($serviceCounts[$s->id] ?? 0),
            ])
            ->sortByDesc('count')
            ->values()
            ->all();

        $stats = [
            'total'     => Appointment::count(),
            'pending'   => $statusBreakdown['pending'],
            'confirmed' => $statusBreakdown['confirmed'],
            'completed' => $statusBreakdown['completed'],
        ];

        return view('staff.manage', compact(
            'user', 'stats', 'services', 'doctors', 'slots', 'appointments', 'logs',
            'search', 'statusFilter',
            'trendLabels', 'trendSeries', 'priorSeries', 'growthPercent',
            'statusBreakdown', 'attendanceRate', 'serviceStats'
        ));
    }

    public function storeSlot(Request $request)
    {
        $validated = $request->validate([
            'staff_id'     => ['required', 'exists:users,id'],
            'service_id'   => ['required', 'exists:appointment_services,id'],
            'slot_date'    => ['required', 'date', 'after_or_equal:today'],
            'start_time'   => ['required', 'date_format:H:i'],
            'end_time'     => ['required', 'date_format:H:i', 'after:start_time'],
            'max_patients' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        AppointmentSlot::create([
            'staff_id'     => $validated['staff_id'],
            'service_id'   => $validated['service_id'],
            'slot_date'    => $validated['slot_date'],
            'start_time'   => $validated['start_time'],
            'end_time'     => $validated['end_time'],
            'max_patients' => $validated['max_patients'],
            'booked_count' => 0,
            'is_available' => true,
        ]);

        return back()->with('status', 'Appointment slot created successfully.');
    }

    public function toggleSlot(AppointmentSlot $slot)
    {
        if (!$slot->is_available && $slot->booked_count >= $slot->max_patients) {
            return back()->withErrors(['slot' => 'Cannot reopen a full slot.']);
        }

        $slot->is_available = !$slot->is_available;
        $slot->save();

        return back()->with('status', 'Slot availability updated.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'status'           => ['required', 'in:pending,confirmed,completed,rescheduled,cancelled'],
            'notes'            => ['nullable', 'string', 'max:1000'],
            'place_voice_call' => ['nullable', 'boolean'],
        ]);

        $newStatus = $validated['status'];
        $notes     = $validated['notes'] ?? null;
        $oldStatus = $appointment->status;

        DB::transaction(function () use ($appointment, $oldStatus, $newStatus, $notes) {
            $appointment->status = $newStatus;
            $appointment->save();

            // Free up slot capacity if cancelled
            if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled' && $appointment->slot_id) {
                $slot = AppointmentSlot::where('id', $appointment->slot_id)->lockForUpdate()->first();
                if ($slot && $slot->booked_count > 0) {
                    $slot->decrement('booked_count');
                    if ($slot->booked_count < $slot->max_patients) {
                        $slot->update(['is_available' => true]);
                    }
                }
            }

            AppointmentLog::create([
                'appointment_id' => $appointment->id,
                'user_id'        => Auth::id(),
                'action'         => 'status_' . $newStatus,
                'old_status'     => $oldStatus,
                'new_status'     => $newStatus,
                'remarks'        => $notes ?: ('Status updated from ' . strtoupper($oldStatus) . ' to ' . strtoupper($newStatus) . '.'),
            ]);

            if (class_exists(Notification::class)) {
                Notification::create([
                    'user_id' => $appointment->patient_id,
                    'title'   => 'Appointment ' . ucfirst($newStatus) . ' (' . $appointment->appointment_code . ')',
                    'message' => 'Your appointment on ' . optional($appointment->appointment_date)->format('d M Y') . ' is now ' . strtoupper($newStatus) . '.',
                ]);
            }
        });

        $eventType = $newStatus;
        $shouldCall = $request->boolean('place_voice_call') || $newStatus === 'confirmed';

        DB::afterCommit(function () use ($appointment, $eventType, $shouldCall) {
            $appointment->loadMissing('patient', 'service', 'staff');

            if ($appointment->patient) {
                $appointment->patient->notify(
                    new AppointmentStatusNotification(
                        $appointment,
                        $eventType,
                        makeVoiceCall: $shouldCall
                    )
                );

                if ($shouldCall && !empty($appointment->patient->phone)) {
                    PlaceAppointmentVoiceCallJob::dispatch($appointment->id);
                }
            }
        });

        return back()->with('status', 'Appointment status updated to ' . ucfirst($newStatus) . '.');
    }
}