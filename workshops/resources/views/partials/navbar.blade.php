<nav class="bg-gray-900 px-4 py-3 text-white sm:px-6">
    <div class="mx-auto flex max-w-7xl flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-lg font-semibold text-white">Training Institute</a>

        <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-3">
        @auth
            <a href="{{ route('students.index') }}"
               class="rounded px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">
                Students
            </a>

            <a href="{{ route('courses.index') }}"
               class="rounded px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">
                Courses
            </a>

            <span class="px-1 text-sm text-gray-300">Welcome, {{ auth()->user()->name }}</span>

            <form method="POST"
                  action="{{ route('logout') }}"
                  class="inline">
                @csrf
                <button type="submit" class="cursor-pointer rounded px-3 py-2 text-sm hover:bg-gray-700">Logout</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}"
               class="rounded px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}">
                Register
            </a>

            <a href="{{ route('login') }}"
               class="rounded px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}">
                Login
            </a>
        @endguest
        </div>
    </div>
</nav>
