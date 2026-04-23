@extends('layout.app')
@section('content')

{{-- Timeline Section --}}
<div class="bg-white/20 backdrop-blur-md m-10 rounded-2xl p-4">
    <h2 class="text-3xl text-white font-bold mb-12">{{ $sections['event_heading']['title'] ?? 'Important Dates' }}</h2>
    <div class="flex flex-col grid-cols-9 p-2 mx-auto md:grid">
        @for($i = 1; $i <= 4; $i++)
            @php $sec = 'event_' . $i; @endphp
            @if($i % 2 == 0)
                <div class="flex md:contents">
                    <div class="relative col-start-5 col-end-6 mr-7 md:mx-auto">
                        <div class="flex items-center justify-center w-6 h-full">
                            <div class="w-1 h-full bg-indigo-300"></div>
                        </div>
                        <div class="absolute w-6 h-6 -mt-3 bg-white border-4 border-indigo-400 rounded-full top-1/2"></div>
                    </div>
                    <div class="relative p-4 my-6 text-gray-800 bg-white rounded-xl col-start-6 col-end-10 mr-auto">
                        <h3 class="text-lg font-semibold lg:text-xl">{{ $sections[$sec]['title'] ?? 'Event Title' }}</h3>
                        <p class="mt-2 leading-6">{{ $sections[$sec]['desc'] ?? 'Event Description' }}</p>
                        <span class="absolute text-sm text-indigo-100/75 -top-5 left-2 whitespace-nowrap">{{ $sections[$sec]['date'] ?? 'Event Date' }}</span>
                    </div>
                </div>
            @else
                <div class="flex md:contents flex-row-reverse">
                    <div class="relative p-4 my-6 text-gray-800 bg-white rounded-xl col-start-1 col-end-5 mr-auto md:mr-0 md:ml-auto">
                        <h3 class="text-lg font-semibold lg:text-xl">{{ $sections[$sec]['title'] ?? 'Event Title' }}</h3>
                        <p class="mt-2 leading-6">{{ $sections[$sec]['desc'] ?? 'Event Description' }}</p>
                        <span class="absolute text-sm text-indigo-100/75 -top-5 left-2 whitespace-nowrap">{{ $sections[$sec]['date'] ?? 'Event Date' }}</span>
                    </div>
                    <div class="relative col-start-5 col-end-6 mr-7 md:mx-auto">
                        <div class="flex items-center justify-center w-6 h-full">
                            <div class="w-1 h-full bg-indigo-300 rounded-t-full bg-gradient-to-b from-indigo-400 to-indigo-300"></div>
                        </div>
                        <div class="absolute w-6 h-6 -mt-3 bg-white border-4 border-indigo-400 rounded-full top-1/2"></div>
                    </div>
                </div>
            @endif
        @endfor
    </div>
</div>

{{-- Call to Action Section --}}
<div class="m-10 relative isolate overflow-hidden bg-white/20 backdrop-blur-md px-6 pt-16 shadow-2xl sm:rounded-3xl sm:px-16 md:pt-24 lg:flex lg:gap-x-20 lg:px-24 lg:pt-0">
    <div class="mx-auto max-w-md text-center lg:mx-0 lg:flex-auto lg:py-32 lg:text-left">
        <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">{{ $sections['cta_section']['title'] ?? 'CTA Title' }}</h2>
        <p class="mt-6 text-lg leading-8 text-gray-300">{{ $sections['cta_section']['desc'] ?? 'CTA Description' }}</p>
        <div class="mt-10 flex items-center justify-center gap-x-6 lg:justify-start">
            <a href="{{ $sections['cta_section']['btn_link'] ?? '#' }}" class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-100">
                {{ $sections['cta_section']['btn_text'] ?? 'Get Started' }}
            </a>
        </div>
    </div>
    <div class="relative mt-16 h-80 lg:mt-8">
        <img class="absolute  left-0 top-0 w-[57rem] max-w-none rounded-md bg-white/5 ring-1 ring-white/10" src="{{ $sections['cta_section']['img'] ?? 'https://easy-peasy.ai/cdn-cgi/image/quality=80,format=auto,width=700/https://media.easy-peasy.ai/b1d27910-4d27-4542-b81f-4d9337281bcc/4f375a09-2a49-497b-9dbd-f029a62d974d.png' }}" alt="CTA Image">
    </div>
</div>

{{-- Cards Section --}}
<div class="relative bg-white/20 backdrop-blur-md rounded-2xl m-10 flex min-h-screen flex-col justify-center overflow-hidden py-6 sm:py-12">
    <div class="mx-auto max-w-screen-xl px-4 w-full">
        <h2 class="mb-4 font-bold text-xl text-white">{{ $sections['cards_heading']['title'] ?? 'Explore More' }}</h2>
        <div class="grid w-full sm:grid-cols-2 xl:grid-cols-4 gap-6">
            @for($i = 1; $i <= 4; $i++)
                @php $sec = 'card_' . $i; @endphp
                <div class="relative flex flex-col shadow-md rounded-xl overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all duration-300 max-w-sm">

                    {{-- 🔑 Redirect based on login status --}}
                    <a href="{{ session('student_id') ? route('event_register') : route('student_login') }}"
                       class="z-20 absolute h-full w-full top-0 left-0">&nbsp;</a>

                    <div class="h-auto overflow-hidden">
                        <div class="h-44 overflow-hidden relative">
                            <img src="{{ $sections[$sec]['img'] ?? 'https://picsum.photos/400/400' }}" alt="">
                        </div>
                    </div>
                    <div class="bg-white py-4 px-3">
                        <h3 class="text-xs mb-2 font-medium">{{ $sections[$sec]['title'] ?? 'Card Title' }}</h3>
                        <div class="flex justify-between items-center">
                            <p class="text-xs text-gray-400">{{ $sections[$sec]['desc'] ?? 'Card Description' }}</p>
                            <div class="relative z-40 flex items-center gap-2">
                                <a class="text-orange-600 hover:text-blue-500"
                                   href="{{ session('student_id') ? route('event_register') : route('student_login') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>


@endsection
