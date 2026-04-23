@extends('layout.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6 text-white">Edit Website Content</h1>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-4 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form action="{{ route('dashboard.update') }}" method="POST" class="space-y-10">
        @csrf

        {{-- Timeline Events --}}
        @for($i = 1; $i <= 4; $i++)
            @php $section = 'event_' . $i; @endphp
            <div class="bg-white/10 p-6 rounded-xl">
                <h2 class="text-xl font-semibold text-white mb-4">Timeline Event {{ $i }}</h2>
                <label class="block text-white">Title</label>
                <input type="text" name="contents[{{ $section }}][title]" class="w-full p-2 rounded" value="{{ $sections[$section]['title'] ?? '' }}">

                <label class="block text-white mt-4">Description</label>
                <textarea name="contents[{{ $section }}][desc]" class="w-full p-2 rounded">{{ $sections[$section]['desc'] ?? '' }}</textarea>

                <label class="block text-white mt-4">Date</label>
                <input type="text" name="contents[{{ $section }}][date]" class="w-full p-2 rounded" value="{{ $sections[$section]['date'] ?? '' }}">
            </div>
        @endfor

        {{-- Call-to-Action Section --}}
        <div class="bg-white/10 p-6 rounded-xl">
            <h2 class="text-xl font-semibold text-white mb-4">Call-to-Action Section</h2>
            <label class="block text-white">Title</label>
            <input type="text" name="contents[cta_section][title]" class="w-full p-2 rounded" value="{{ $sections['cta_section']['title'] ?? '' }}">

            <label class="block text-white mt-4">Description</label>
            <textarea name="contents[cta_section][desc]" class="w-full p-2 rounded">{{ $sections['cta_section']['desc'] ?? '' }}</textarea>

            <label class="block text-white mt-4">Button Text</label>
            <input type="text" name="contents[cta_section][btn_text]" class="w-full p-2 rounded" value="{{ $sections['cta_section']['btn_text'] ?? '' }}">

            <label class="block text-white mt-4">Button Link</label>
            <input type="text" name="contents[cta_section][btn_link]" class="w-full p-2 rounded" value="{{ $sections['cta_section']['btn_link'] ?? '' }}">
        </div>

        {{-- Card Sections --}}
        @for($i = 1; $i <= 4; $i++)
            @php $section = 'card_' . $i; @endphp
            <div class="bg-white/10 p-6 rounded-xl">
                <h2 class="text-xl font-semibold text-white mb-4">Card {{ $i }}</h2>

                <label class="block text-white">Image URL</label>
                <input type="text" name="contents[{{ $section }}][img]" class="w-full p-2 rounded" value="{{ $sections[$section]['img'] ?? '' }}">

                <label class="block text-white mt-4">Title</label>
                <input type="text" name="contents[{{ $section }}][title]" class="w-full p-2 rounded" value="{{ $sections[$section]['title'] ?? '' }}">

                <label class="block text-white mt-4">Description</label>
                <textarea name="contents[{{ $section }}][desc]" class="w-full p-2 rounded">{{ $sections[$section]['desc'] ?? '' }}</textarea>

                <label class="block text-white mt-4">Button Link</label>
                <input type="text" name="contents[{{ $section }}][link]" class="w-full p-2 rounded" value="{{ $sections[$section]['link'] ?? '' }}">
            </div>
        @endfor

        {{-- Submit --}}
        <div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Save Changes</button>
        </div>
    </form>
</div>
@endsection
