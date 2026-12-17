
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Editar Nota
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">

                <form action="{{ route('notes.update', $note) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-200 mb-2">
                            Título
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ old('title', $note->title) }}"
                            required
                            class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white"
                        >

                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-200 mb-2">
                            Conteúdo
                        </label>

                        <textarea
                            name="content"
                            rows="8"
                            required
                            class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white"
                        >{{ old('content', $note->content) }}</textarea>

                        @error('content')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('notes.show', $note) }}"
                           class="px-4 py-2 bg-gray-500 text-white rounded-lg">
                            Cancelar
                        </a>

                        <button
                            type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                            Atualizar Nota
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
