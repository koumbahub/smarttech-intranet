@extends('layouts.app')

@section('title', 'Clients - SMARTTECH Intranet')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">Liste des Clients</h1>
        <a href="{{ route('clients.create') }}" class="bg-cyan-500 hover:bg-cyan-600  text-white px-4 py-2 rounded font-medium">
            Ajouter un client
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Téléphone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Adresse</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($clients as $client)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="font-medium text-gray-900">{{ $client->nom }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $client->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $client->adresse }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $client->telephone ?? '—' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <a href="{{ route('clients.show', $client) }}" class="text-emerald-600 hover:text-emerald-800 mr-3">Voir</a>
                        <a href="{{ route('clients.edit', $client) }}" class="text-blue-600 hover:text-blue-800 mr-3">Modifier</a>
                        <form action="{{ route('clients.destroy', $client) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce client ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">Aucun client enregistré.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($clients->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $clients->links() }}
    </div>
    @endif
</div>
@endsection
