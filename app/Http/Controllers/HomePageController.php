<?php
namespace App\Http\Controllers;

use App\Models\ClientRegistration;
use App\Models\Expert;
use App\Models\FinishedClientRegistration;
use App\Models\Program;
use App\Models\Review;
use App\Models\User;

class HomePageController extends Controller
{
    public function index()
    {
        $client = ClientRegistration::where('user_id', auth()->user()->id)->first();

        if ($client) {
            if (! $client->rejection_reason) {
                return redirect()->route('home');

            } else {
                return redirect()->route('home')->with('Rejected', 'You are not eligible for the program. Reason: ...');

            }

        } else {
            return redirect()->route('home');
        }
    }

    public function home()
    {
        $programs = Program::take(2)->get();
        $experts  = Expert::all();
        $reviews  = Review::with('user:id,name')
            ->where('is_verified', true)
            ->get()
            ->map(function ($review) {
                return [
                    'content' => $review->content,
                    'user'    => [
                        'name' => $review->user->name,
                    ],
                ];
            });

        $finished = null;
        if (auth()->check()) {
            $finished = FinishedClientRegistration::where('user_id', auth()->id())
                ->whereNull('after_image_url')
                ->first();
        }

        return view('home', compact('programs', 'reviews', 'experts', 'finished'));
    }
    public function uploadAfterImage(Request $request)
    {
        $request->validate([
            'finished_id' => 'required|exists:finished_client_registrations,id',
            'after_image' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $finished = FinishedClientRegistration::find($request->finished_id);

        $imagePath                 = $request->file('after_image')->store('after_images', 'public');
        $finished->after_image_url = $imagePath;
        $finished->save();

        return back()->with('success', 'After image uploaded successfully.');
    }

}
