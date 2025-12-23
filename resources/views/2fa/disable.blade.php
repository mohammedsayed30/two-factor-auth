<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disable Two-Factor Authentication</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
            <h2 class="text-2xl font-bold mb-6 text-center">Disable Two-Factor Authentication</h2>

            <p class="text-gray-600 mb-6">To disable 2FA, please enter your current verification code</p>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('2fa.disable') }}">
                @csrf

                <div class="mb-6">
                    <label for="one_time_password" class="block text-gray-700 text-sm font-bold mb-2">Verification Code</label>
                    <input type="text" name="one_time_password" id="one_time_password"
                        maxlength="6" pattern="[0-9]{6}" required autofocus
                        class="shadow appearance-none border rounded w-full py-3 px-3 text-gray-700 text-center text-2xl tracking-widest leading-tight focus:outline-none focus:shadow-outline"
                        placeholder="000000">
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Disable 2FA
                    </button>
                    <a href="{{ route('dashboard') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-center">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
