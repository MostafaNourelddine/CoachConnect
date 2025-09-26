<?php
namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // Admin: List users who sent messages
    public function adminUsers()
    {
        // Get distinct users who messaged admin or were messaged by admin
        $adminId = auth()->id();

        $userIds = Message::where('sender_id', $adminId)
            ->orWhere('receiver_id', $adminId)
            ->pluck('sender_id', 'receiver_id')
            ->flatten()
            ->unique()
            ->filter(fn($id) => $id !== $adminId)
            ->values();

        $users = User::whereIn('id', $userIds)->get();

        return view('Admin.chat.users', compact('users'));
    }

    // Admin: Show chat with a selected user
    public function adminChat($userId)
    {
        $adminId = auth()->id();

        // Verify user exists
        $user = User::findOrFail($userId);

        // Fetch messages between admin and this user
        $messages = Message::where(function ($q) use ($adminId, $userId) {
            $q->where('sender_id', $adminId)->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($adminId, $userId) {
            $q->where('sender_id', $userId)->where('receiver_id', $adminId);
        })->orderBy('created_at')->get();

        return view('Admin.chat.chat', compact('user', 'messages'));
    }

    // Admin: Send reply to user
    public function adminSendMessage(Request $request, $userId)
    {
        $request->validate(['message' => 'required|string']);

        Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $userId,
            'message'     => $request->message,
            'is_admin'    => true,
        ]);

        return redirect()->route('admin.chat', $userId)->with('success', 'Message sent.');
    }

    // Client: View chat with admin
    public function clientChat()
    {
        $userId  = auth()->id();
        $adminId = 1; // assuming admin user ID = 1

        $messages = Message::where(function ($q) use ($adminId, $userId) {
            $q->where('sender_id', $userId)->where('receiver_id', $adminId);
        })->orWhere(function ($q) use ($adminId, $userId) {
            $q->where('sender_id', $adminId)->where('receiver_id', $userId);
        })->orderBy('created_at')->get();

        return view('client.chat', compact('messages'));
    }

    // Client: Send message to admin
    public function clientSendMessage(Request $request)
    {
        $request->validate(['message' => 'required|string']);

        Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => 1, // admin ID
            'message'     => $request->message,
            'is_admin'    => false,
        ]);

        return back()->with('success', 'Message sent to admin!');
    }
}
