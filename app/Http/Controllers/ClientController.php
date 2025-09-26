<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function dashboard()
    {
        // Get the logged-in user
        $user = Auth::user();

        // Get the single registration related to this user with eager loading
        $registration = $user->registration()->with([
            'meals.options',
            'workout.days.moves',
        ])->first();

        if (! $registration) {
            return redirect()->back()->with('error', 'No registration data found.');
        }

        return view('ClientDashBoard', [
            'registration' => $registration,
            'meals'        => $registration->meals,
            'workoutDays'  => $registration->workout->days ?? [],
        ]);
    }
}
