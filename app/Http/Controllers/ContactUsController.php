<?php
namespace App\Http\Controllers;

use App\Models\ContactUs;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactUsController extends Controller
{
    public function index()
    {
        return view('contactus');
    }

    public function store(Request $request)
    {
        $message = $request->input('message');
        $content = $request->input('review');

        if ($message && $content) {
            ContactUs::create([
                'user_id' => auth()->id(),
                'email'   => auth()->user()->email,
                'name'    => auth()->user()->name,
                'message' => $message,
            ]);

            Review::create([
                'user_id' => auth()->id(),
                'content' => $content,
            ]);

            return redirect()->back()->with('success', 'Your message and review have been sent successfully!');
        } elseif ($message) {
            ContactUs::create([
                'user_id' => auth()->id(),
                'email'   => auth()->user()->email,
                'name'    => auth()->user()->name,
                'message' => $message,
            ]);

            return redirect()->back()->with('success', 'Your message has been sent successfully!');
        } elseif ($content) {
            Review::create([
                'user_id' => auth()->id(),
                'content' => $content,
            ]);

            return redirect()->back()->with('success', 'Your review has been sent successfully!');
        } else {
            return redirect()->back()->with('error', 'Please enter a message or review.');
        }
    }
    // Admin sees paginated messages with filters
    public function adminIndex(Request $request)
    {
        $filter = $request->query('filter'); // get ?filter= value from URL

        $query = ContactUs::with('user')->whereNull('response'); // only contacts with null response

        if ($filter === 'registered') {
            $query->whereHas('user', fn($q) => $q->where('is_registered', true));
        } elseif ($filter === 'unregistered') {
            $query->whereHas('user', fn($q) => $q->where('is_registered', false));
        }

        $contacts = $query->latest()->paginate(10);

        return view('Admin.contact.index', compact('contacts', 'filter'));
    }

    public function userMessages()
    {
        $messages = ContactUs::where('user_id', Auth::id())->latest()->paginate(10);
        return view('client.contact.index', compact('messages'));
    }

// Admin views a single message
    public function adminShow($id)
    {
        $contact = ContactUs::with('user')->findOrFail($id);
        return view('Admin.contact.show', compact('contact'));
    }

// Admin submits a response
    public function adminRespond(Request $request, $id)
    {
        $request->validate([
            'response' => 'required|string',
        ]);

        $contact = ContactUs::findOrFail($id);
        $contact->update(['response' => $request->response]);

        return redirect()->back()->with('success', 'Response sent successfully.');
    }

// User views his messages and responses

}
