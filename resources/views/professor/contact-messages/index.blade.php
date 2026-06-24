<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold leading-tight text-gray-800">
            Mensagens Recebidas
        </h1>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Remetente</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Assunto</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Mensagem</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Recebida em</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($messages as $message)
                                <tr>
                                    <td class="px-4 py-4">
                                        <p class="font-medium text-gray-900">{{ $message->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $message->email }}</p>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $message->subject }}</td>
                                    <td class="max-w-xl px-4 py-4 text-sm leading-6 text-gray-700">{{ $message->message }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $message->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500">
                                        Nenhuma mensagem recebida.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $messages->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
