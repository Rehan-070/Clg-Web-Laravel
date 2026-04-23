<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-6 rounded-2xl shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold text-center mb-4">Reset Password</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-2 rounded mb-3">
                <ul class="list-disc ml-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('student.reset.password') }}">
            @csrf

            <label class="block mb-2 font-medium">New Password</label>
            <input type="password" name="password" required class="w-full border rounded-lg px-3 py-2 mb-4">

            <label class="block mb-2 font-medium">Confirm Password</label>
            <input type="password" name="password_confirmation" required class="w-full border rounded-lg px-3 py-2 mb-4">

            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700">
                Reset Password
            </button>
        </form>
    </div>
</body>
</html>
