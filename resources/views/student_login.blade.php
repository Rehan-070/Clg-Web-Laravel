<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student Login Page</title>
    <link rel="stylesheet" href="login.css">
    <link href="/dist/output.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <section class="flex justify-center items-center min-h-screen bg-gray-100">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
            
            <h2 class="text-2xl font-bold text-center text-cyan-600 mb-6">Student Login</h2>

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 text-center">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('student_login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 font-medium">Email</label>
                    <input type="email" name="email" placeholder="Enter your registered email"
                        value="{{ old('email') }}"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-gray-700 font-medium">Password</label>
                    <input type="password" name="password" placeholder="Enter your password"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
                </div>

                <!-- Remember & Forgot -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="remember" class="text-cyan-500"> Remember Me
                    </label>
                    <a href="{{ route('student.forgotPassword') }}" class="text-sm text-cyan-600 hover:underline">Forgot Password?</a>
                </div>

                <!-- Submit -->
                <div>
                    <button type="submit" 
                        class="w-full bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 rounded-lg focus:ring-4 focus:ring-cyan-300">
                        Login
                    </button>
                </div>

                <!-- Registration Link -->
                <p class="text-center text-sm mt-4">
                    Don’t have an account?
                    <a href="{{ route('student_register') }}" class="text-cyan-600 hover:underline">Register here</a>
                </p>
            </form>
        </div>
    </section>
</body>
</html>
