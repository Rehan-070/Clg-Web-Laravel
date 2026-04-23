@extends('layout.app')
@section('content')
<!-- ABOUT Section -->
<div class="w-full lg:h-screen h-full flex items-center justify-center py-20 bg-white/20 backdrop-blur-xl m-auto rounded-2xl shadow-2xl shadow-black">
  <div class="w-full h-full flex flex-col justify-center items-center sm:px-4 px-2">
    <div class="lg:w-[90%] w-full mx-auto flex flex-col lg:gap-6 lg:flex-row items-center justify-center">
      
      <!-- Image Section -->
      <div class="relative">
        <!-- Decorative Circle Images -->
        <img class="absolute z-20 lg:left-[2rem] -top-4 left-[1rem] lg:w-[8rem] lg:h-[8rem] sm:w-[6rem] sm:h-[6rem] w-[3rem] h-[3rem] rounded-full" src="https://images.unsplash.com/photo-1496483648148-47c686dc86a8" alt="Student Project" />
        <img class="absolute z-20 lg:top-[12rem] sm:top-[11rem] top-[5rem] sm:-left-[3rem] -left-[2rem] lg:w-[8rem] lg:h-[8rem] sm:w-[6rem] sm:h-[6rem] w-[3rem] h-[3rem] rounded-full" src="https://images.unsplash.com/photo-1558281033-19cead6981dc" alt="Seminar" />
        <img class="absolute z-20 lg:top-[23rem] sm:top-[20.5rem] top-[10.5rem] left-[2rem] lg:w-[8rem] lg:h-[8rem] sm:w-[6rem] sm:h-[6rem] w-[3rem] h-[3rem] rounded-full" src="https://images.unsplash.com/photo-1490750967868-88aa4486c946" alt="Tech Fest" />

        <!-- Main Profile/Showcase Image -->
        <img class="rounded-full relative object-cover right-0 lg:w-[30rem] lg:h-[30rem] sm:w-[25rem] sm:h-[25rem] w-[12rem] h-[12rem] outline sm:outline-offset-[.77em] outline-offset-[.37em] outline-green-500" src="https://images.unsplash.com/photo-1507290439931-a861b5a38200" alt="SSBT Campus" />
      </div>

      <!-- Text Section -->
      <div class="lg:w-[60%] p-4 w-full h-full bg-white/20 backdrop-blur-xl shadow-md shadow-black flex flex-col justify-center items-center sm:px-6 px-4 rounded-xl">
        <h2 class="text-4xl text-center text-black font-bold px-4 py-1 md:mt-0 mt-10">About Us</h2>
        <p class="md:text-3xl text-2xl text-center text-black font-bold my-5">SSBT College of Engineering</p>
        <p class="md:text-xl sm:text-lg text-base mt-2 text-justify sm:px-2 text-black">
          SSBT’s College of Engineering and Technology, Bambhori, Jalgaon is committed to excellence in education, innovation, and industry collaboration. Established with a vision to nurture future-ready engineers, the college offers a dynamic environment fostering research, skill development, and holistic growth. With modern infrastructure, experienced faculty, and a strong emphasis on ethical values, SSBT plays a pivotal role in shaping the future of thousands of students across Maharashtra and beyond.
        </p>

        <!-- Button -->
        <button class="lg:mt-10 mt-6 lg:px-6 px-4 lg:py-4 py-2 bg-green-600 rounded-sm lg:text-xl text-lg text-white font-semibold">Read More</button>
      </div>
    </div>
  </div>
</div>

<!-- Additional Info Section -->
<section class="bg-white/20 backdrop-blur-xl m-10 rounded-2xl shadow-2xl shadow-stone-700">
  <div class="mx-auto max-w-screen-xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="space-y-4 md:space-y-8">
      <div class="max-w-xl">
        <h2 class="text-2xl font-semibold text-gray-900 sm:text-3xl">
          A Legacy of Innovation, Discipline & Excellence
        </h2>
        <p class="mt-4 text-gray-700">
          With decades of academic legacy, SSBT College continuously strives to provide cutting-edge education through accredited programs, industry tie-ups, and a student-centered culture. The annual Milestone Event showcases students' talents, projects, and achievements—bringing the entire campus together in a spirit of unity and innovation.
        </p>
      </div>

      <img
        src="https://images.unsplash.com/photo-1731690415686-e68f78e2b5bd?q=80&w=2670"
        class="rounded"
        alt="SSBT Tech Event"
      />
    </div>
  </div>
</section>
@endsection