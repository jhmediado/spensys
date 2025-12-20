<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - Development</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full">
        <div class="text-center mb-6">
            <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS Logo" class="w-16 h-16 mx-auto mb-4 rounded-full">
            <h1 class="text-2xl font-bold text-gray-800">Development Email Verification</h1>
            <p class="text-gray-600 mt-2">Click the link below to verify your email manually</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-4">
            @php
                $users = App\Models\User::whereNull('email_verified_at')->get(['id', 'email']);
            @endphp

            @if($users->count() > 0)
                <h3 class="font-semibold text-gray-700">Unverified Users:</h3>
                @foreach($users as $user)
                    <div class="border border-gray-200 rounded p-3">
                        <p class="text-sm text-gray-600">{{ $user->email }}</p>
                        <a href="{{ route('dev.verify-email', $user->id) }}" 
                           class="inline-block mt-2 bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700 transition">
                            Verify Email
                        </a>
                    </div>
                @endforeach
            @else
                <p class="text-green-600 text-center">All users have verified emails!</p>
            @endif
        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 text-sm">← Back to Login</a>
        </div>
    </div>
</body>
</html>