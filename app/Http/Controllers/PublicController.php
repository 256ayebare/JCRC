<?php

namespace App\Http\Controllers;

use App\Models\AppointmentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return $this->landingPage();
    }

    public function about()
    {
        return $this->landingPage();
    }

    public function services()
    {
        return $this->landingPage();
    }

    public function contact()
    {
        return $this->landingPage();
    }

    /**
     * Start booking a chosen service. Guests sign in first; the choice is
     * kept in the session and picked up by AuthController.
     */
    public function book(Request $request, AppointmentService $service): RedirectResponse
    {
        abort_unless($service->is_active, 404);

        $user = $request->user();

        if (!$user) {
            $request->session()->put('booking_service_id', $service->id);

            return redirect()->route('login')
                ->with('status', "Please log in or sign up to book {$service->name}.");
        }

        return match ($user->role) {
            'patient' => redirect()->to(route('patient.dashboard', ['service_id' => $service->id]) . '#book-session'),
            'doctor'  => redirect()->route('doctor.dashboard'),
            default   => redirect()->route('staff.dashboard'),
        };
    }

    private function landingPage(): View
    {
        return view('welcome', [
            'services' => AppointmentService::where('is_active', true)->orderBy('id')->get(),
        ]);
    }
}
