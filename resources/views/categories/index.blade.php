
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Minhas Categorias
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">

                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-6">
                    Cadastrar Categoria
                </h3>

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="flex flex-col sm:flex-row gap-3">
                        <input
                            type="text"
                            name="name"
                            placeholder="Nome da categoria"
                            value="{{ old('name') }}"
                            required
                            class="flex-1 rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white"
                        >

                        <input
                            type="color"
                            name="color"
                            value="#6366f1"
                            class="h-11 w-full sm:w-16 rounded-lg"
                        >

                        <button
                            type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                            Adicionar
                        </button>
                    </div>

                    @error('name')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </form>

                <hr class="my-6">

                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
                    Categorias cadastradas
                </h3>

                @forelse ($categories as $category)

                    <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-gray-700">

                        <div class="flex items-center gap-3">
                            <span
                                class="w-4 h-4 rounded-full"
                                style="background-color: {{ $category->color }}">
                            </span>

                            <span class="text-gray-800 dark:text-gray-200">
                                {{ $category->name }}
                            </span>
                        </div>

                        <form action="{{ route('categories.destroy', $category) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                onclick="return confirm('Deseja excluir esta categoria?')"
                                class="text-red-500 hover:text-red-700">
                                Excluir
                            </button>
                        </form>

                    </div>

                @empty

                    <p class="text-gray-500 dark:text-gray-400">
                        Você ainda não possui categorias.
                    </p>

                @endforelse

            </div>
        </div>
    </div>
</x-app-layout>
