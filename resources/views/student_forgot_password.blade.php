<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Forgot Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-6 rounded-2xl shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold text-center mb-4">Forgot Password</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-2 rounded mb-3">
                <ul class="list-disc ml-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-2 rounded mb-3">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('student.sendResetOtp') }}">
            @csrf
            <label class="block mb-2 font-medium">Registered Email</label>
            <input type="email" name="email" required class="w-full border rounded-lg px-3 py-2 mb-4">

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                Send OTP
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('student_login') }}" class="text-blue-600 hover:underline">Back to Login</a>
        </div>
    </div>
</body>
</html>
