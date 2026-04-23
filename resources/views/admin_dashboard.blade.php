@extends('layout.app')

@section('content')
<div class="container mx-auto mt-8 text-white px-4">
    <h1 class="text-2xl md:text-3xl font-bold mb-6 text-center md:text-left">Admin Dashboard</h1>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mb-6">
        <div class="bg-gray-800 p-4 md:p-6 rounded-lg shadow-lg text-center md:text-left">
            <h2 class="text-lg md:text-xl font-semibold">Total Teams</h2>
            <p class="text-2xl md:text-3xl mt-2">{{ $totalTeams }}</p>
        </div>
        <div class="bg-gray-800 p-4 md:p-6 rounded-lg shadow-lg md:col-span-2">
            <h2 class="text-lg md:text-xl font-semibold">Events Participation</h2>
            <ul class="mt-2 space-y-1 text-sm md:text-base">
                @foreach($eventStats as $stat)
                    <li class="flex justify-between">
                        <span>{{ $stat->selected_event }}</span>
                        <span class="font-bold">{{ $stat->count }} teams</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Teams and Members -->
    <div class="bg-gray-900 p-4 md:p-6 rounded-lg shadow-lg overflow-x-auto">
        <h2 class="text-xl md:text-2xl font-semibold mb-4">Teams & Members</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse border border-gray-600 text-xs md:text-sm">
                <thead>
                    <tr class="bg-gray-700 text-left">
                        <th class="border border-gray-600 px-2 md:px-4 py-2">Team Name</th>
                        <th class="border border-gray-600 px-2 md:px-4 py-2">Event</th>
                        <th class="border border-gray-600 px-2 md:px-4 py-2">Members</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teams as $team)
                    <tr class="hover:bg-gray-800">
                        <td class="border border-gray-600 px-2 md:px-4 py-2">{{ $team->team_name }}</td>
                        <td class="border border-gray-600 px-2 md:px-4 py-2">{{ $team->selected_event }}</td>
                        <td class="border border-gray-600 px-2 md:px-4 py-2">
                            <ul class="list-disc pl-4 md:pl-5">
                                @foreach($team->members as $member)
                                    <li class="break-words">
                                        {{ $member->prn }} - {{ $member->email }}
                                        @if($member->is_leader)
                                            <span class="text-green-400">(Leader)</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
