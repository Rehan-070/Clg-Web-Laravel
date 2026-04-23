
@extends('layout.app')
@section('content')
@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="max-w-5xl mx-auto p-6 bg-white shadow-md rounded-lg">
    <h2 class="text-2xl font-bold mb-6 text-center">Event Registration Form</h2>

    <form action="{{ route('event_register.store') }}" method="POST">
        @csrf

        <!-- Team Info -->
        <div class="mb-4">
            <label class="block text-gray-700">Team Name</label>
            <input type="text" name="team_name" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700">Select Event</label>
            <select name="selected_event" class="w-full border rounded p-2" required>
                <option value="">-- Select Event --</option>
                <option value="Coding Challenge">Coding Challenge</option>
                <option value="Hackathon">Hackathon</option>
                <option value="Robotics">Robotics</option>
                <option value="Paper Presentation">Paper Presentation</option>
            </select>
        </div>

        <!-- Member Details -->
        @for($i = 1; $i <= 4; $i++)
        <div class="mb-6 border p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">
                {{ $i == 1 ? 'Leader Details' : 'Member ' . ($i-1) . ' Details' }}
            </h3>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700">PRN No</label>
                    <input type="text" name="members[{{ $i }}][prn]" class="w-full border rounded p-2" required>
                </div>
                <div>
                    <label class="block text-gray-700">Roll No</label>
                    <input type="text" name="members[{{ $i }}][roll]" class="w-full border rounded p-2" required>
                </div>
                <div>
                    <label class="block text-gray-700">Branch</label>
                    <input type="text" name="members[{{ $i }}][branch]" class="w-full border rounded p-2" required>
                </div>
                <div>
                    <label class="block text-gray-700">Year</label>
                    <input type="text" name="members[{{ $i }}][year]" class="w-full border rounded p-2" required>
                </div>
                <div>
                    <label class="block text-gray-700">Mobile</label>
                    <input type="text" name="members[{{ $i }}][mobile]" class="w-full border rounded p-2" required>
                </div>
                <div>
                    <label class="block text-gray-700">Email</label>
                    <input type="email" name="members[{{ $i }}][email]" class="w-full border rounded p-2" required>
                </div>
            </div>
        </div>
        @endfor

        <div class="text-center">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Submit Registration
            </button>
        </div>
    </form>
</div>
@endsection
