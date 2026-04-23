@extends('layout.app')

@section('content')
    <h1 class="text-2xl font-bold text-center text-white">
        Welcome, {{ $student->first_name }} {{ $student->last_name }}
    </h1>

    @if($team)
        <div class=" bg-gray-800 text-white p-4 rounded-lg shadow-lg m-6">
            <h2 class="text-xl font-semibold">Team: {{ $team->team_name }}</h2>
            <p class="text-sm">Selected Event: <strong>{{ $team->selected_event }}</strong></p>

            <h3 class="mt-4 font-bold">Team Members</h3>

            <!-- ✅ Responsive scrollable table wrapper -->
            <div class="overflow-x-auto mt-2">
                <table class="table-auto min-w-full text-left border-collapse border border-gray-600">
                    <thead>
                        <tr class="bg-gray-700">
                            <th class="px-4 py-2 border border-gray-600">PRN</th>
                            <th class="px-4 py-2 border border-gray-600">Roll</th>
                            <th class="px-4 py-2 border border-gray-600">Branch</th>
                            <th class="px-4 py-2 border border-gray-600">Year</th>
                            <th class="px-4 py-2 border border-gray-600">Mobile</th>
                            <th class="px-4 py-2 border border-gray-600">Email</th>
                            <th class="px-4 py-2 border border-gray-600">Leader?</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($members as $m)
                            <tr @if($m->is_leader) class="bg-green-700" @endif>
                                <td class="px-4 py-2 border border-gray-600">{{ $m->prn }}</td>
                                <td class="px-4 py-2 border border-gray-600">{{ $m->roll }}</td>
                                <td class="px-4 py-2 border border-gray-600">{{ $m->branch }}</td>
                                <td class="px-4 py-2 border border-gray-600">{{ $m->year }}</td>
                                <td class="px-4 py-2 border border-gray-600">{{ $m->mobile }}</td>
                                <td class="px-4 py-2 border border-gray-600">{{ $m->email }}</td>
                                <td class="px-4 py-2 border border-gray-600">
                                    {{ $m->is_leader ? 'Yes (Leader)' : 'No' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <p class="mt-4 text-center text-gray-300">
            You haven’t registered for any event yet.
        </p>
    @endif
@endsection
