<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Registration Page</title>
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

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <section class="flex justify-center items-center min-h-screen bg-gray-100 py-10">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-center text-cyan-600 mb-6">Admin Registration</h2>

        <form action="{{ route('admin.register.submit') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label class="block text-gray-700 font-medium">Full Name</label>
            <input type="text" name="name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
        </div>

        <!-- Department -->
        <div>
            <label class="block text-gray-700 font-medium">Department</label>
            <select name="department" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
            <option value="">Select Department</option>
            <option>Computer Science</option>
            <option>Electronics</option>
            <option>Mechanical</option>
            <option>Civil</option>
            <option>IT</option>
            </select>
        </div>

        <!-- Admin ID -->
        <div>
            <label class="block text-gray-700 font-medium">Admin ID</label>
            <input type="text" name="admin_id" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
        </div>

        <!-- College Key -->
        <div>
            <label class="block text-gray-700 font-medium">College Key</label>
            <input type="text" name="college_key" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
        </div>

        <!-- College Code -->
        <div>
            <label class="block text-gray-700 font-medium">College Code</label>
            <input type="text" name="college_code" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
        </div>

        <!-- Mobile -->
        <div>
            <label class="block text-gray-700 font-medium">Mobile Number</label>
            <input type="tel" name="mobile" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
        </div>

        <!-- Email -->
        <div>
            <label class="block text-gray-700 font-medium">Email</label>
            <input type="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
        </div>

        <!-- Password -->
        <div>
            <label class="block text-gray-700 font-medium">Password</label>
            <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
        </div>

        <!-- Confirm Password -->
        <div>
            <label class="block text-gray-700 font-medium">Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400" required>
        </div>

        <!-- Submit -->
        <div>
            <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 rounded-lg focus:ring-4 focus:ring-cyan-300">
            Register Admin
            </button>
        </div>

        <!-- Already have account -->
        <p class="text-center text-sm mt-4">
            Already an admin? 
            <a href="#" class="text-cyan-600 hover:underline">Login here</a>
        </p>
        </form>
    </div>
    </section>


</body>
</html>