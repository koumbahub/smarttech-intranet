@extends('layouts.app')

@section('title', 'Documents - SMARTTECH Intranet')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">Liste des Documents</h1>
        <a href="{{ route('documents.create') }}" class="bg-cyan-500 hover:bg-cyan-600  text-white px-4 py-2 rounded font-medium">
            Ajouter un document
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fichier</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employé</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($documents as $document)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <span class="font-medium text-gray-900">{{ $document->titre }}</span>
                    </td>
                                        <td class="px-6 py-4 text-gray-500">
                        @if($document->fichier)
                            <a href="{{ route('documents.download', $document) }}" class="text-blue-600 hover:text-blue-800 hover:underline">Voir le fichier</a>
                        @else
                            —
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $document->employee->prenom }} {{ $document->employee->nom }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <a href="{{ route('documents.show', $document) }}" class="text-emerald-600 hover:text-emerald-800 mr-3">Voir</a>
                        <a href="{{ route('documents.edit', $document) }}" class="text-blue-600 hover:text-blue-800 mr-3">Modifier</a>
                        <form action="{{ route('documents.destroy', $document) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce document ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">Aucun document enregistré.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($documents->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $documents->links() }}
    </div>
    @endif
</div>
@endsection
