<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Task List
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 shadow-sm rounded-lg">

                @auth
                    <a href="{{ route('tasks.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded">
                        Add Task
                    </a>
                @else
                    <p class="mb-4">
                        <a href="{{ route('login') }}" class="text-blue-600 underline">
                            Log in
                        </a>
                        to create or manage tasks.
                    </p>
                @endauth

                <div class="mt-6">
                    @forelse ($tasks as $task)
                        <div class="border-b py-4">
                            <h3 class="font-bold text-lg">{{ $task->title }}</h3>

                            <p>{{ $task->description }}</p>

                            <p class="text-sm text-gray-600">
                                Status: {{ ucfirst($task->status) }}
                            </p>

                            @auth
                                <div class="mt-3 flex gap-3">
                                    <a href="{{ route('tasks.edit', $task) }}"
                                       class="text-blue-600 underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('tasks.destroy', $task) }}"
                                          method="POST"
                                          onsubmit="return confirm('Archive this task?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="text-red-600 underline">
                                            Archive
                                        </button>
                                    </form>
                                </div>
                            @endauth
                        </div>
                    @empty
                        <p class="mt-4 text-gray-600">No tasks available.</p>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>