
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md">
        <h2 class="text-2xl font-bold text-center text-cyan-600 mb-6">Verify OTP</h2>

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('otp_verify') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-gray-700 font-medium">Enter OTP</label>
                <input type="text" name="otp" maxlength="6"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400"
                       placeholder="Enter the 6-digit OTP" required>
            </div>

            <div>
                <button type="submit"
                        class="w-full bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 rounded-lg focus:ring-4 focus:ring-cyan-300">
                    Verify OTP
                </button>
            </div>
        </form>
    </div>
</body>
</html>
