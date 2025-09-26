<?php
namespace App\Http\Controllers;

use App\Models\ClientRegistration;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function index($Program_id)
    {
        $program = Program::findOrFail($Program_id);
        return view('Register/Register', compact('program'));
    }

    public function RegisterProgram(Request $request, $id)
    {
        $validated = $request->validate([
            'weight_kg'         => 'required|numeric|min:1|max:200',
            'height_cm'         => 'required|numeric|min:1|max:200',
            'sex'               => 'required|in:Male,Female',
            'age'               => 'required|numeric|min:1|max:100',
            'payment_proof_url' => 'required|file',
            'user_image_url'    => 'required|file',
        ]);

        $user = ClientRegistration::where('user_id', auth()->user()->id)->first();
        if ($user) {
            return redirect()->route("home")->with('error', 'You are already registered for a program.');
        } else {
            // Store files in storage/app/public/payments and user_images folders
            $userImage     = $request->file('user_image_url');
            $userImageName = time() . '_user.' . $userImage->getClientOriginalExtension();
            $userImage->move(public_path('user_images'), $userImageName);
            $validated['user_image_url'] = 'user_images/' . $userImageName;

            $paymentImage     = $request->file('payment_proof_url');
            $paymentImageName = time() . '_payment.' . $paymentImage->getClientOriginalExtension();
            $paymentImage->move(public_path('user_images'), $paymentImageName);
            $validated['payment_proof_url'] = 'user_images/' . $paymentImageName;

            ClientRegistration::create([
                'user_id'           => auth()->id(),
                'program_id'        => $id,
                'weight_kg'         => $validated['weight_kg'],
                'height_cm'         => $validated['height_cm'],
                'sex'               => $validated['sex'],
                'age'               => $validated['age'],
                'is_verified'       => 0,
                'user_image_url'    => $validated['user_image_url'],    // ✅ Add this
                'payment_proof_url' => $validated['payment_proof_url'], // ✅ And this
            ]);

            return redirect()->route("home")->with('success', 'Registration completed. Wait for validation.');
        }

    }

    public function EditApplicationPage()
    {
        $userId           = Auth::id();
        $registrationData = ClientRegistration::where('user_id', $userId)->firstOrFail();
        return view('Register.EditApplicationPage', compact('registrationData'));
    }
    public function UpdateApplication(Request $request)
    {
        $validated = $request->validate([
            'weight_kg'         => 'required',
            'height_cm'         => 'required',
            'sex'               => 'required',
            'age'               => 'required',
            'payment_proof_url' => 'required|file|mimes:jpg,jpeg,png,pdf',
            'user_image_url'    => 'required|file|mimes:jpg,jpeg,png',
        ]);
        $userId           = Auth::id();
        $registrationData = ClientRegistration::where('user_id', $userId)->firstOrFail();
        $registrationData->update($validated);

        $registrationData->is_updated = 1;
        $registrationData->save();
        return redirect()->route("home")->with('success', 'Update completed. Wait for validation.');

    }

}
