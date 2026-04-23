@extends('layout.app')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="w-full max-w-md bg-white shadow-lg rounded-lg p-6">
        <h2 class="text-2xl font-bold text-center mb-4">Verify Your Email</h2>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('student.otp.verify') }}">
            @csrf
            <div class="mb-4">
                <label for="otp" class="block text-gray-700 font-semibold">Enter OTP</label>
                <input type="text" name="otp" id="otp"
                       class="w-full border rounded-lg px-3 py-2 mt-1 focus:outline-none focus:ring focus:ring-indigo-200"
                       placeholder="6-digit code" required>
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                Verify OTP
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-4">
            OTP is valid for <b>1 minute</b>. If expired, please <a href="{{ route('student_register') }}" class="text-indigo-600 font-semibold hover:underline">register again</a>.
        </p>
    </div>
</div>
@endsection
