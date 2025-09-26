<!DOCTYPE html>
<html>

<head>
    <title>Client Messages</title>
</head>

<body style="background:#0F172A; color:white; padding:2rem; font-family:sans-serif;">
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
        class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 bg-[#101010] border-l-4 border-[#FFA500] text-[#FFA500] px-6 py-4 rounded-xl shadow-lg w-[90%] max-w-md transition duration-300 ease-in-out">
        <div class="flex items-start justify-between">
            <div class="flex items-center space-x-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12l2 2l4 -4m6 2a9 9 0 1 1 -18 0a9 9 0 0 1 18 0z" />
                </svg>
                <p class="text-sm sm:text-md font-semibold">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-white text-lg ml-3 hover:text-gray-300">&times;</button>
        </div>
    </div>
    @endif
    <h2>Client Messages</h2>
    @foreach($messages as $msg)
    <div style="margin-bottom:2rem; background:#1E293B; padding:10px; border-radius:8px;">
        <strong>From: User #{{ $msg->from_user_id }}</strong>
        <p>{{ $msg->message }}</p>
        <small>{{ $msg->created_at->diffForHumans() }}</small>

        <form method="POST" action="{{ route('admin.messages.reply', $msg->id) }}" style="margin-top:1rem;">
            @csrf
            <textarea name="message" rows="2" placeholder="Write a reply..."
                style="width:100%; padding:10px;"></textarea>
            <br>
            <button type="submit"
                style="margin-top:5px; background:orange; padding:8px 16px; border:none; color:white;">Reply</button>
        </form>
    </div>
    @endforeach
</body>

</html>
