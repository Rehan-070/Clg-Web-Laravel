<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Login Page</title>
    <link rel="stylesheet" href="login.css">
    <link href="/dist/output.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    @if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->has('login_error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ $errors->first('login_error') }}
        </div>
    @endif

    <section class="flex justify-center items-center min-h-screen bg-gray-100">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
            
            <h2 class="text-2xl font-bold text-center text-cyan-600 mb-6">Admin Login</h2>

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label class="block text-gray-700 font-medium">Email</label>
                <input type="email" name="email" placeholder="Enter your registered email"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
            </div>

            <!-- Mobile -->
            <div>
                <label class="block text-gray-700 font-medium">Mobile Number</label>
                <input type="tel" name="mobile" placeholder="Enter your registered mobile"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
            </div>

            <!-- College Key -->
            <div>
                <label class="block text-gray-700 font-medium">College Key</label>
                <input type="text" name="college_key" placeholder="Enter your college key"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
            </div>

            <!-- College Code -->
            <div>
                <label class="block text-gray-700 font-medium">College Code</label>
                <input type="text" name="college_code" placeholder="Enter your college code"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
            </div>

            <!-- Password -->
            <div>
                <label class="block text-gray-700 font-medium">Password</label>
                <input type="password" name="password" placeholder="Enter your password"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
            </div>

            <!-- Submit -->
            <div>
                <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 rounded-lg focus:ring-4 focus:ring-cyan-300">
                Send OTP to Email
                </button>
            </div>

            <!-- Info -->
            <p class="text-center text-sm mt-4 text-gray-600">
                After login, an OTP will be sent to your registered email for verification.
            </p>

            <!-- Forgot Password -->
            <p class="text-center text-sm mt-4">
                Forgot your password?
                <a href="#" class="text-cyan-600 hover:underline">Reset here</a>
            </p>
            <p class="text-center text-sm mt-4">
                Add new admin
                <a href="{{ route('admin_register') }}" class="text-cyan-600 hover:underline">Register New</a>
            </p>

            </form>
        </div>
        </section>
</body>
</html>
