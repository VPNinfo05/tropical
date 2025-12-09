
@props(['logs' => null])
<table class="w-full text-center bg-white roboto">
    <thead>
        <tr class="bg-secondary text-white">
            <th class="w-24">Cód.</th>
            <th>Hostname</th>
            <th>Criado em</th>
            <th>Qtd. Itens</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($logs as $log)
            <tr class="h-10 border-b ">
                <td class="text-primary border-r">
                    <a href="#">
                        #{{ $log->id }}
                    </a>
                </td>
                <td class="border-r">
                    {{ $log->hostname }}
                </td>
                <td class="border-r">
                    {{ $log->datahora->format('d/m H:i:s') }}
                </td>
                <td class="border-r">
                    1
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="8">Dados não encontrados</td>
            </tr>
        @endforelse

    </tbody>

</table>

@if (isset($logs) )

    <div class="p-2 w-full text-center roboto">
        {{ $logs->links() }}
    </div>
@endif
