@extends('layout.app')
@section('content')


<div class="mx-auto max-w-7xl py-24 sm:px-6 rounded-2xl bg-white/20 backdrop-blur-xl sm:py-32 lg:px-8 shadow-2xl shadow-black hover:shadow-white">
    <div class="flex bg-transparent" style="height:600px;">
        <div class="flex items-center text-center lg:text-left px-8 md:px-12 lg:w-1/2">
            <div>
                <h2 class="font-serif font-extrabold text-black sm:text-5xl uppercase">Celebrate Campus Innovation</h2>
                <p class="py-3 mx-auto font-serif mt-4 max-w-xl text-gray-700 sm:text-xl/relaxed font-extrabold">
                    Join us for an inspiring showcase of creativity, technology, and achievement at our annual college milestone event. Experience the talent of our students and the spirit of innovation that drives our campus forward.
                </p>
                <div class="flex justify-center lg:justify-start mt-6">
                    <a
                        class="font-serif font-extrabold block w-full rounded border bg-cyan-400 shadow-2xl shadow-black hover:shadow-white border-cyan-500 px-12 py-3 text-sm text-white hover:bg-transparent hover:text-white focus:outline-none focus:ring active:text-opacity-75 sm:w-auto"
                        href="milestones.html"
                    >
                        Explore Events
                    </a>
                </div>
            </div>
        </div>
        <div class="hidden lg:block lg:w-1/2" style="clip-path:polygon(10% 0, 100% 0%, 100% 100%, 0 100%)">
            <div class="h-full bg-no-repeat bg-cover bg-center" style="background-image: url('https://static.vecteezy.com/system/resources/previews/021/085/809/non_2x/abstract-background-future-technology-artificial-intelligence-robot-learning-imagination-it-has-a-bright-face-and-cogs-hi-tech-pattern-inside-elements-and-circuits-on-a-bright-purple-background-vector.jpg')">
                <div class="h-full bg-black opacity-25"></div>
            </div>
        </div>
    </div>
</div>

@endsection