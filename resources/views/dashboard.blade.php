
<x-app-layout>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-950 py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <!-- Boas-vindas -->
            <div class="mb-10">
                <p class="text-sm font-semibold text-violet-600 dark:text-violet-400">
                    SEU ESPAÇO DE ORGANIZAÇÃO
                </p>

                <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                    Olá, {{ auth()->user()->name }}!
                </h1>

                <p class="mt-2 text-gray-500 dark:text-gray-400">
                    Aqui está um resumo do seu espaço de conhecimento.
                </p>
            </div>

            <!-- Ações rápidas -->
            <div class="flex flex-wrap gap-3 mb-8">
                <a href="{{ route('notes.create') }}"
                   class="rounded-xl bg-violet-700 px-5 py-3 text-sm font-semibold text-white hover:bg-violet-800 transition">
                    + Nova nota
                </a>

                <a href="{{ route('notes.index') }}"
                   class="rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800 transition">
                    Ver minhas notas
                </a>
            </div>

            <!-- Estatísticas -->

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-10">

                <!-- Notas -->
                <div class="rounded-2xl border border-violet-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Total de notas</span>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-100 text-xl text-violet-700 dark:bg-violet-500/10 dark:text-violet-400">▤</span>
                    </div>
                    <p class="mt-5 text-3xl font-bold text-gray-900 dark:text-white">{{ $totalNotes }}</p>
                    <p class="mt-1 text-xs text-gray-400">Anotações criadas</p>
                </div>

                <!-- Categorias -->
                <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Categorias</span>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-xl text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">▦</span>
                    </div>
                    <p class="mt-5 text-3xl font-bold text-gray-900 dark:text-white">{{ $totalCategories }}</p>
                    <p class="mt-1 text-xs text-gray-400">Categorias organizadas</p>
                </div>

                <!-- Tags -->
                <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Tags</span>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-xl text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">#</span>
                    </div>
                    <p class="mt-5 text-3xl font-bold text-gray-900 dark:text-white">{{ $totalTags }}</p>
                    <p class="mt-1 text-xs text-gray-400">Marcadores criados</p>
                </div>

                <!-- Favoritas -->
                <div class="rounded-2xl border border-amber-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Favoritas</span>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-xl text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">★</span>
                    </div>
                    <p class="mt-5 text-3xl font-bold text-gray-900 dark:text-white">{{ $totalFavorites }}</p>
                    <p class="mt-1 text-xs text-gray-400">Notas favoritas</p>
                </div>

            </div>


            <!-- Notas recentes -->
            <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">

                <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-800">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                            Notas recentes
                        </h2>

                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            Suas últimas anotações.
                        </p>
                    </div>

                    <a href="{{ route('notes.index') }}"
                       class="text-sm font-semibold text-violet-600 hover:text-violet-800 dark:text-violet-400">
                        Ver todas
                    </a>
                </div>

                <div class="divide-y divide-gray-200 dark:divide-gray-800">

                    @forelse ($recentNotes as $note)
                        <a href="{{ route('notes.show', $note) }}"
                           class="block p-6 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">

                            <div class="flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <h3 class="font-semibold text-gray-900 dark:text-white truncate">
                                        {{ $note->title }}
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $note->created_at->format('d/m/Y') }}
                                    </p>
                                </div>

                                <span class="text-violet-600 dark:text-violet-400">
                                    →
                                </span>
                            </div>

                        </a>
                    @empty
                        <div class="p-10 text-center">
                            <p class="text-gray-500 dark:text-gray-400">
                                Você ainda não possui notas.
                            </p>

                            <a href="{{ route('notes.create') }}"
                               class="inline-block mt-4 text-sm font-semibold text-violet-600 hover:text-violet-800 dark:text-violet-400">
                                Criar minha primeira nota
                            </a>
                        </div>
                    @endforelse

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
