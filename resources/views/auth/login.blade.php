<x-guest-layout>
<div class="mb-8">

    <p class="text-sm font-semibold uppercase tracking-wider text-violet-600 dark:text-violet-400">
        Acesse sua conta
    </p>

    <h2 class="mt-3 text-3xl font-bold text-gray-900 dark:text-white">
        Bem-vindo de volta!
    </h2>

    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
        Entre na sua conta para continuar organizando suas ideias.
    </p>

</div>

<x-auth-session-status class="mb-4" :status="session('status')" />

<form method="POST" action="{{ route('login') }}">
    @csrf

    <!-- E-mail -->
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            E-mail
        </label>

        <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            autofocus
            autocomplete="username"
            placeholder="seuemail@exemplo.com"
            class="mt-2 block w-full rounded-xl border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm focus:border-violet-500 focus:ring-violet-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
        >

        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <!-- Senha -->
    <div class="mt-5">
        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Senha
        </label>

        <input
            id="password"
            type="password"
            name="password"
            required
            autocomplete="current-password"
            placeholder="Digite sua senha"
            class="mt-2 block w-full rounded-xl border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm focus:border-violet-500 focus:ring-violet-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
        >

        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <!-- Lembrar acesso -->
    <div class="mt-5 flex items-center justify-between">

        <label for="remember_me" class="flex items-center gap-2">
            <input
                id="remember_me"
                type="checkbox"
                name="remember"
                class="rounded border-gray-300 text-violet-600 shadow-sm focus:ring-violet-500 dark:border-gray-700 dark:bg-gray-900"
            >

            <span class="text-sm text-gray-600 dark:text-gray-400">
                Lembrar de mim
            </span>
        </label>

        @if (Route::has('password.request'))
            <a
                href="{{ route('password.request') }}"
                class="text-sm font-medium text-violet-600 hover:text-violet-800 dark:text-violet-400"
            >
                Esqueceu a senha?
            </a>
        @endif

    </div>

    <!-- Botão entrar -->
    <button
        type="submit"
        class="mt-7 w-full rounded-xl bg-violet-700 px-4 py-3 font-semibold text-white shadow-sm transition hover:bg-violet-800 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2 dark:focus:ring-offset-gray-950"
    >
        Entrar na minha conta
    </button>

</form>

<!-- Cadastro -->
@if (Route::has('register'))
    <p class="mt-8 text-center text-sm text-gray-600 dark:text-gray-400">
        Ainda não possui uma conta?

        <a
            href="{{ route('register') }}"
            class="font-semibold text-violet-600 hover:text-violet-800 dark:text-violet-400"
        >
            Cadastre-se
        </a>
    </p>
@endif

<p class="mt-10 text-center text-xs text-gray-400">
    Note Padley · Seu espaço de organização.
</p>
</x-guest-layout>