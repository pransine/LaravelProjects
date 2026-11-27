<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4">

        <a href="{{ url('/') }}" class="font-bold text-xl text-gray-800">
            Tasks for Today
        </a>

        <div class="flex flex-wrap items-center gap-5">

            <a href="{{ url('/') }}" class="text-gray-600 hover:text-blue-600">
                Welcome
            </a>

            <a href="{{ route('tasks.index') }}" class="text-gray-600 hover:text-blue-600">
                Task List
            </a>

            <a href="{{ route('about') }}" class="text-gray-600 hover:text-blue-600">
                About
            </a>

            @auth
                <a href="{{ route('profile.edit') }}" class="text-gray-600 hover:text-blue-600">
                    Profile
                </a>

                <span class="text-gray-500">{{ Auth::user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800">
                        Log Out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800">
                    Log In
                </a>

                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
                    Register
                </a>
            @endauth

        </div>
    </div>
</nav>