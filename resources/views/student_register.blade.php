<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student Registration Page</title>
    <link rel="stylesheet" href="login.css">
    <link href="/dist/output.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <section class="flex justify-center items-center min-h-screen bg-gray-100 py-10">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-center text-cyan-600 mb-6">Student Registration</h2>

            <form action="#" method="POST" class="space-y-4">
                @csrf

                <!-- First Name -->
                <div>
                    <label class="block text-gray-700 font-medium">First Name</label>
                    <input type="text" name="first_name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
                </div>

                <!-- Last Name -->
                <div>
                    <label class="block text-gray-700 font-medium">Last Name</label>
                    <input type="text" name="last_name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 font-medium">Email</label>
                    <input type="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
                </div>

                <!-- Password & Confirm Password -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium">Password</label>
                        <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
                    </div>
                </div>

                <!-- Submit -->
                <div class="text-center">
                    <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 rounded-lg focus:ring-4 focus:ring-cyan-300">
                        Register
                    </button>
                </div>

                <!-- Already have account -->
                <p class="text-center text-sm mt-4">
                    Already have an account?
                    <a href="{{ route('student_login') }}" class="text-cyan-600 hover:underline">Login here</a>
                </p>
            </form>
        </div>
    </section>
</body>
</html>
