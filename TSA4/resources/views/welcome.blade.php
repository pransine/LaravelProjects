<x-app-layout>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center px-6">
        <div class="max-w-3xl text-center bg-white p-10 rounded-xl shadow-sm">

            <h1 class="text-4xl font-bold text-gray-800 mb-4">
                Welcome to Tasks for Today
            </h1>

            <p class="text-gray-600 text-lg mb-8">
                Stay organized, manage your daily activities,
                and keep track of your progress with ease.
            </p>

            <div class="flex justify-center gap-4 flex-wrap">
                <a href="{{ route('tasks.index') }}"
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                    View Task List
                </a>

                @guest
                    <a href="{{ route('login') }}"
                       class="border border-blue-600 text-blue-600 px-6 py-3 rounded-lg hover:bg-blue-50">
                        Log In
                    </a>

                    <a href="{{ route('register') }}"
                       class="border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50">
                        Register
                    </a>
                @endguest
            </div>

        </div>
    </div>
</x-app-layout>