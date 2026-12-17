<aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-950 md:flex">

    <!-- Logo -->
    <div class="flex h-20 items-center px-7">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <img src="{{ asset('imgs/np_icon.png') }}"
                 alt="NotePadley"
                 class="h-10 w-auto object-contain">

            <span class="text-xl font-bold tracking-tight text-violet-700 dark:text-violet-400">
                NotePadley<span class="text-violet-400">.</span>
            </span>
        </a>
    </div>

    <!-- Navegação -->
    <nav class="flex-1 space-y-2 px-4 py-6">

        <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-gray-400">
            Menu principal
        </p>

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
           {{ request()->routeIs('dashboard') ? 'bg-violet-100 text-violet-700 dark:bg-violet-500/10 dark:text-violet-400' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
            <span>⌂</span>
            Início
        </a>

        <a href="{{ route('notes.index') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
           {{ request()->routeIs('notes.*') ? 'bg-violet-100 text-violet-700 dark:bg-violet-500/10 dark:text-violet-400' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
            <span>▤</span>
            Minhas notas
        </a>

        <a href="{{ route('categories.index') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
           {{ request()->routeIs('categories.*') ? 'bg-violet-100 text-violet-700 dark:bg-violet-500/10 dark:text-violet-400' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
            <span>▦</span>
            Categorias
        </a>

        <a href="{{ route('tags.index') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
           {{ request()->routeIs('tags.*') ? 'bg-violet-100 text-violet-700 dark:bg-violet-500/10 dark:text-violet-400' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
            <span>#</span>
            Tags
        </a>

        @if (Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
               {{ request()->routeIs('admin.*') ? 'bg-violet-100 text-violet-700 dark:bg-violet-500/10 dark:text-violet-400' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                <span>⚙</span>
                Administração
            </a>
        @endif

    </nav>

    <!-- Usuário -->
    <div class="border-t border-gray-200 p-4 dark:border-gray-800">

        <a href="{{ route('profile.edit') }}"
           class="block rounded-xl px-3 py-3 transition hover:bg-gray-100 dark:hover:bg-gray-800">
            <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">
                {{ Auth::user()->name }}
            </p>
            <p class="mt-1 truncate text-xs text-gray-500">
                {{ Auth::user()->email }}
            </p>
            <span class="mt-2 block text-xs font-medium text-violet-600 dark:text-violet-400">
                Configurações da conta
            </span>
        </a>

        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit"
                class="w-full rounded-xl px-3 py-2 text-left text-sm font-medium text-gray-500 transition hover:bg-red-50 hover:text-red-600 dark:text-gray-400 dark:hover:bg-red-500/10">
                Sair da conta
            </button>
        </form>

    </div>

</aside>