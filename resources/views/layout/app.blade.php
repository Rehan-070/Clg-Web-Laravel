<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="login.css">
    <link href="/dist/output.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gradient-to-r from-blue-800 to-indigo-900">
   <nav class=" bg-white/20 backdrop-blur-md font-serif   py-2.5 rounded-2xl m-5 shadow-2xl shadow-black hover:shadow-white">
    <div class="flex flex-wrap items-center justify-between max-w-screen-xl px-4 mx-auto">
        <a href="#" class="flex items-center">
            <img src="https://cdn.universitykart.com//Content/upload/admin/fvov0diy.hwa.jpeg" class="h-6 mr-3 sm:h-12 rounded-full" alt="Logo">
            <span class="self-center text-xl font-semibold whitespace-nowrap text-cyan-600 dark:text-cyan-400">Milestone</span>
        </a>
        {{-- <div class="flex items-center lg:order-2">
            <button id="loginDropdownButton" 
                class="text-white bg-cyan-600 hover:bg-cyan-700 focus:ring-4 focus:ring-cyan-300 font-extrabold rounded-lg text-sm px-4 lg:px-5 py-2 lg:py-2.5 sm:mr-2 lg:mr-0 dark:bg-cyan-500 dark:hover:bg-cyan-600 focus:outline-none dark:focus:ring-cyan-800 flex items-center">
                Login
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <div id="loginDropdownMenu" class="hidden absolute right-0 mt-2 w-40 bg-white/70 backdrop-blur-md text-center rounded-lg shadow-lg border border-gray-200">
                <ul class="py-2 text-sm text-gray-700">
                <li><a href="{{ route('student_login') }}" class="block px-4 py-2 hover:bg-cyan-300 hover:text-white font-extrabold font-serif ">Student Login</a></li>
                <li><a href="{{ route('admin_login') }}" class="block px-4 py-2 hover:bg-cyan-300 hover:text-white font-extrabold font-serif ">Admin Login</a></li>
                </ul>
            </div>
            
            <button data-collapse-toggle="mobile-menu-2" type="button"
                class="inline-flex items-center p-2 ml-1 text-sm text-gray-500 rounded-lg lg:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                aria-controls="mobile-menu-2" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                        clip-rule="evenodd"></path>
                </svg>
            </button>
        </div> --}}

        <div class="flex items-center lg:order-2">
            @if(session()->has('admin'))
                {{-- Admin session --}}
                <div class="text-white font-extrabold mr-4">
                    Hi.. {{ \App\Models\Admin::find(session('admin'))->name ?? 'Sir' }}
                </div>

                <a href="{{ route('dashboard.home') }}"
                class="text-white bg-green-600 hover:bg-green-700 font-bold rounded-lg text-sm px-4 py-2 mr-4">
                    Student Dashboard
                </a>

                <a href="{{ route('dashboard.edit') }}"
                class="text-white bg-green-600 hover:bg-green-700 font-bold rounded-lg text-sm px-4 py-2 mr-4">
                    Edit Content
                </a>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300
                                font-extrabold rounded-lg text-sm px-4 py-2">
                        Logout
                    </button>
                </form>

            @elseif(session()->has('student_id'))
                {{-- Student session --}}
                <div class="text-white font-extrabold mr-4">
                    Hi.. {{ session('student_name') }}
                </div>

                <a href="{{ route('student.profile') }}"
                class="text-white bg-blue-600 hover:bg-blue-700 font-bold rounded-lg text-sm px-4 py-2 mr-4">
                    My Profile
                </a>

                <form method="POST" action="{{ route('student.logout') }}">
                    @csrf
                    <button type="submit"
                            class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300
                                font-extrabold rounded-lg text-sm px-4 py-2">
                        Logout
                    </button>
                </form>

            @else
                {{-- Guest (no login) --}}
                <button id="loginDropdownButton"
                        class="text-white bg-cyan-600 hover:bg-cyan-700 focus:ring-4 focus:ring-cyan-300
                            font-extrabold rounded-lg text-sm px-4 lg:px-5 py-2 lg:py-2.5 flex items-center">
                    Login
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <!-- Dropdown Menu -->
                <div id="loginDropdownMenu"
                    class="hidden absolute right-0 mt-2 w-40 bg-white/70 backdrop-blur-md text-center
                            rounded-lg shadow-lg border border-gray-200">
                    <ul class="py-2 text-sm text-gray-700">
                        <li>
                            <a href="{{ route('student_login') }}"
                            class="block px-4 py-2 hover:bg-cyan-300 hover:text-white font-extrabold font-serif">
                                Student Login
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin_login') }}"
                            class="block px-4 py-2 hover:bg-cyan-300 hover:text-white font-extrabold font-serif">
                                Admin Login
                            </a>
                        </li>
                    </ul>
                </div>
            @endif

            <!-- Mobile menu toggle -->
            <button data-collapse-toggle="mobile-menu-2" type="button"
                    class="inline-flex items-center p-2 ml-1 text-sm text-gray-500 rounded-lg lg:hidden
                        hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200
                        dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                    aria-controls="mobile-menu-2" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 
                            1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 
                            1 0 01-1-1z"
                        clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>


        <div class="items-center justify-between w-full lg:flex lg:w-auto lg:order-1 hidden" id="mobile-menu-2">
            <ul class="flex flex-col mt-4  lg:flex-row font-extrabold lg:space-x-8 lg:mt-0">
                <li>
                    <a href="{{ route('home') }}"
                        class="block py-2 pl-3 pr-4 text-white  bg-cyan-600 rounded lg:bg-transparent lg:text-cyan-600 lg:p-0 dark:text-cyan-400"
                        aria-current="page">Home</a>
                </li>
                
                <li>
                    <a href="{{ route('event') }}"
                        class="block py-2 pl-3 pr-4 text-black border-b border-gray-100 hover:bg-cyan-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-cyan-600 lg:p-0  lg:dark:hover:text-cyan-400 dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700">
                        Events</a>
                </li>
                
                <li>
                    <a href="{{ route('about') }}"
                        class="block py-2 pl-3 pr-4 text-black border-b border-gray-100 hover:bg-cyan-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-cyan-600 lg:p-0  lg:dark:hover:text-cyan-400 dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700">
                        About</a>
                </li>
                <li>
                    <a href="{{ route('contact') }}"
                        class="block py-2 pl-3 pr-4 text-black border-b border-gray-100 hover:bg-cyan-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-cyan-600 lg:p-0  lg:dark:hover:text-cyan-400 dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700">
                        Contact</a>
                </li>
                
            </ul>
        </div>
    </div>
</nav>

@yield('content')


<footer class="bg-white/20 backdrop-blur-xl rounded-2xl text-black py-8 m-5 shadow-2xl shadow-black hover:shadow-pink-300">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div>
                <h4 class="text-lg font-bold mb-4">CollegeMilestone</h4>
                <p>Our official platform for celebrating student achievements, innovative projects, and college progress every academic year.</p>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="hover:text-gray-300">About Event</a></li>
                    <li><a href="#" class="hover:text-gray-300">Departments</a></li>
                    <li><a href="#" class="hover:text-gray-300">Gallery</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">Contact Us</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="hover:text-gray-300">events@collegename.ac.in</a></li>
                    <li><a href="#" class="hover:text-gray-300">+91-98765-43210</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-bold mb-4">Follow Us</h4>
                <div class="flex space-x-4">
                    <a href="#" class="hover:text-blue-400"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="hover:text-blue-400"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="hover:text-pink-500"><i class="fab fa-instagram fa-lg"></i></a>
                </div>
            </div>
        </div>
        <div class="text-center mt-8">
            <p>© 2025 CollegeMilestone. All rights reserved.</p>
        </div>
    </div>
</footer>



<script src="https://unpkg.com/flowbite@1.4.1/dist/flowbite.js"></script>
<script>
  // Dropdown toggle logic
  document.getElementById("loginDropdownButton").addEventListener("click", function () {
    document.getElementById("loginDropdownMenu").classList.toggle("hidden");
  });

  // Optional: Hide dropdown when clicking outside
  document.addEventListener("click", function (e) {
    const btn = document.getElementById("loginDropdownButton");
    const menu = document.getElementById("loginDropdownMenu");
    if (!btn.contains(e.target) && !menu.contains(e.target)) {
      menu.classList.add("hidden");
    }
  });
</script>

</body>
</html>