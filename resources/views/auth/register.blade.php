<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- First Name -->
        <div class="mt-4">
            <label for="first_name" class="block font-medium text-sm text-gray-700">First Name</label>
            <input id="first_name" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" type="text"
                name="first_name" value="{{ old('first_name') }}" required autofocus />
        </div>

        <!-- Middle Name (optional) -->
        <div class="mt-4">
            <label for="middle_name" class="block font-medium text-sm text-gray-700">Middle Name</label>
            <input id="middle_name" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" type="text"
                name="middle_name" value="{{ old('middle_name') }}" />
        </div>

        <!-- Last Name -->
        <div class="mt-4">
            <label for="last_name" class="block font-medium text-sm text-gray-700">Last Name</label>
            <input id="last_name" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" type="text"
                name="last_name" value="{{ old('last_name') }}" required />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
            <input id="email" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" type="email" name="email"
                value="{{ old('email') }}" required autocomplete="username" />
            @error('email')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label for="password" class="block font-medium text-sm text-gray-700">Password</label>
            <input id="password" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" type="password"
                name="password" required autocomplete="new-password" />
            @error('password')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <label for="password_confirmation" class="block font-medium text-sm text-gray-700">Confirm Password</label>
            <input id="password_confirmation" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm"
                type="password" name="password_confirmation" required autocomplete="new-password" />
            @error('password_confirmation')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}">
                Already registered?
            </a>

            <button type="submit"
                class="ml-4 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Register
            </button>
        </div>
    </form>
</x-guest-layout>
