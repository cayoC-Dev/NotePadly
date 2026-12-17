<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Minhas Notas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                        Todas as notas
                    </h3>

                    <a href="{{ route('notes.create') }}"
                       class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                        Nova Nota
                    </a>
                </div>

                @forelse ($notes as $note)

                    <div class="border-b border-gray-200 dark:border-gray-700 py-4">

                        <a href="{{ route('notes.show', $note) }}"
                           class="text-lg font-semibold text-indigo-600">
                            {{ $note->title }}
                        </a>

                        <p class="text-gray-600 dark:text-gray-300 mt-2">
                            {{ \Illuminate\Support\Str::limit($note->content, 120) }}
                        </p>

                        <p class="text-sm text-gray-400 mt-2">
                            Criada em: {{ $note->created_at->format('d/m/Y') }}
                        </p>

                    </div>

                @empty

                    <p class="text-gray-500 dark:text-gray-400">
                        Você ainda não possui nenhuma nota.
                    </p>

                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>