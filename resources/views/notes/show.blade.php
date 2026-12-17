
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Visualizar Nota
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white">
                        {{ $note->title }}
                    </h3>

                    <a href="{{ route('notes.edit', $note) }}"
                       class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                        Editar
                    </a>
                </div>

                <div class="text-gray-700 dark:text-gray-300 whitespace-pre-line">
                    {{ $note->content }}
                </div>

                <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-6">

                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
                        Anexos
                    </h3>

                    <form
                        action="{{ route('attachments.store', $note) }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <div class="flex flex-col sm:flex-row gap-3">

                            <input
                                type="file"
                                name="file"
                                required
                                class="flex-1 text-gray-700 dark:text-gray-200"
                            >

                            <button
                                type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-lg"
                            >
                                Enviar arquivo
                            </button>

                        </div>

                        @error('file')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                    </form>
                    
                    <div class="mt-6">

                        <h4 class="font-semibold text-gray-800 dark:text-white mb-3">
                            Arquivos anexados
                        </h4>

                        @forelse ($note->attachments as $attachment)

                            <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-gray-700">

                                <span class="text-gray-700 dark:text-gray-300">
                                    {{ $attachment->original_name }}
                                </span>

                                <a
                                    href="{{ route('attachments.download', $attachment) }}"
                                    class="text-indigo-600 hover:text-indigo-800"
                                >
                                    Baixar
                                </a>

                                <form
                                    action="{{ route('attachments.destroy', $attachment) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Deseja excluir este anexo?')"
                                        class="text-red-500 hover:text-red-700"
                                    >
                                        Excluir
                                    </button>
                                </form>

                            </div>

                        @empty

                            <p class="text-gray-500 dark:text-gray-400">
                                Esta nota ainda não possui anexos.
                            </p>

                        @endforelse

                    </div>
                    
                </div>

                <div class="mt-8 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <p class="text-sm text-gray-400">
                        Criada em: {{ $note->created_at->format('d/m/Y H:i') }}
                    </p>

                    <p class="text-sm text-gray-400">
                        Última atualização: {{ $note->updated_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                <div class="mt-6 flex justify-between">

                    <a href="{{ route('notes.index') }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded-lg">
                        Voltar
                    </a>

                    <form action="{{ route('notes.destroy', $note) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('Tem certeza que deseja excluir esta nota?')"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg">
                            Excluir Nota
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>
