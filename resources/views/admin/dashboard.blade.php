
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10 dark:bg-gray-950">
        <div class="mx-auto max-w-7xl px-6">

            <div class="mb-10">
                <p class="text-sm font-semibold text-violet-600">PAINEL ADMINISTRATIVO</p>
                <h1 class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                    Administração
                </h1>
                <p class="mt-2 text-gray-500 dark:text-gray-400">
                    Gerencie os usuários do NotePadley.
                </p>
            </div>

            <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div class="rounded-2xl border bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                    <p class="text-sm text-gray-500">Total de usuários</p>
                    <p class="mt-3 text-3xl font-bold text-gray-900 dark:text-white">{{ $totalUsers }}</p>
                </div>

                <div class="rounded-2xl border bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                    <p class="text-sm text-gray-500">Contas ativas</p>
                    <p class="mt-3 text-3xl font-bold text-green-600">{{ $activeUsers }}</p>
                </div>

                <div class="rounded-2xl border bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                    <p class="text-sm text-gray-500">Contas inativas</p>
                    <p class="mt-3 text-3xl font-bold text-red-600">{{ $inactiveUsers }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border bg-white dark:border-gray-800 dark:bg-gray-900">
                <div class="border-b p-6 dark:border-gray-800">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                        Usuários cadastrados
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-500 dark:bg-gray-800">
                            <tr>
                                <th class="px-6 py-4">Nome</th>
                                <th class="px-6 py-4">E-mail</th>
                                <th class="px-6 py-4">Perfil</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Ações</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y dark:divide-gray-800">
                            @foreach ($users as $user)
                                <tr>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                        {{ $user->name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-500">
                                        {{ $user->email }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-500">
                                        {{ $user->role }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($user->active)
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700 dark:bg-green-500/10 dark:text-green-400">
                                                Ativo
                                            </span>
                                        @else
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700 dark:bg-red-500/10 dark:text-red-400">
                                                Aguardando aprovação
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($user->role !== 'admin')
                                            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">

                                                <a href="{{ route('admin.users.edit', $user) }}"
                                                   style="display: inline-block; background-color: #7c3aed; color: white; padding: 9px 16px; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none;">
                                                    Editar
                                                </a>

                                                @if ($user->active)
                                                    <form action="{{ route('admin.users.deactivate', $user) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                                style="display: inline-block; background-color: #f97316; color: white; padding: 9px 16px; border: none; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                                            Desativar
                                                        </button>
                                                    </form>
                                                @else
                                                    <form action="{{ route('admin.users.activate', $user) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                                style="display: inline-block; background-color: #16a34a; color: white; padding: 9px 16px; border: none; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                                            Ativar
                                                        </button>
                                                    </form>
                                                @endif

                                                @if ($user->id !== auth()->id())
                                                    <form action="{{ route('admin.users.destroy', $user) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Tem certeza que deseja excluir este usuário?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                style="display: inline-block; background-color: #dc2626; color: white; padding: 9px 16px; border: none; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                                            Excluir
                                                        </button>
                                                    </form>
                                                @endif

                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
