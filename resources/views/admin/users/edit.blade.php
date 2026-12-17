
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10 dark:bg-gray-950">
        <div class="mx-auto max-w-3xl px-6">

            <div class="mb-8">
                <p class="text-sm font-semibold text-violet-600">
                    PAINEL ADMINISTRATIVO
                </p>

                <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                    Editar usuário
                </h1>

                <p class="mt-2 text-gray-500 dark:text-gray-400">
                    Atualize os dados da conta.
                </p>
            </div>

            <div class="rounded-2xl border bg-white p-6 dark:border-gray-800 dark:bg-gray-900">

                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label for="name" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Nome
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            class="w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >

                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="email" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            E-mail
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            class="w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >

                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        <button
                            type="submit"
                            class="rounded-xl bg-violet-600 px-5 py-3 text-sm font-semibold text-white hover:bg-violet-700"
                        >
                            Salvar alterações
                        </button>

                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-gray-300"
                        >
                            Cancelar
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
    