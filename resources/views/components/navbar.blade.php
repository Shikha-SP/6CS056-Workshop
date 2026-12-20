<nav class="bg-teal-800 text-teal-50">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-base font-semibold text-white">Training Institute</a>

        <div class="flex flex-col gap-1 md:flex-row md:items-center md:gap-1">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 text-sm hover:bg-teal-900/40 hover:text-white {{ request()->routeIs('courses.*') ? 'bg-teal-900/40 text-white' : 'text-teal-100' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 text-sm hover:bg-teal-900/40 hover:text-white {{ request()->routeIs('students.*') ? 'bg-teal-900/40 text-white' : 'text-teal-100' }}">
                    Students
                </a>

                <form action="{{ route('logout') }}" method="POST" class="m-0 md:ml-2">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2 text-left text-sm text-teal-100 hover:bg-teal-900/40 hover:text-white cursor-pointer md:w-auto">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="px-3 py-2 text-sm hover:bg-teal-900/40 hover:text-white {{ request()->routeIs('register') ? 'bg-teal-900/40 text-white' : 'text-teal-100' }}">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="px-3 py-2 text-sm hover:bg-teal-900/40 hover:text-white {{ request()->routeIs('login') ? 'bg-teal-900/40 text-white' : 'text-teal-100' }}">
                    Login
                </a>
            @endguest
        </div>
    </div>
</nav>
