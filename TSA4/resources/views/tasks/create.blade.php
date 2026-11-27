<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Task
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm rounded-lg">

                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Task Title</label>
                        <input type="text" name="title"
                               value="{{ old('title') }}"
                               class="w-full border-gray-300 rounded-md"
                               required>

                        @error('title')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Description</label>
                        <textarea name="description"
                                  class="w-full border-gray-300 rounded-md"
                                  rows="4">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Status</label>
                        <select name="status" class="w-full border-gray-300 rounded-md">
                            <option value="pending">Pending</option>
                            <option value="done">Done</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Save Task
                    </button>

                    <a href="{{ route('tasks.index') }}"
                       class="ml-3 text-gray-600 underline">
                        Cancel
                    </a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>