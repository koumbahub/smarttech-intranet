@extends('layouts.app')

@section('title', $document->titre . ' - SMARTTECH Intranet')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">{{ $document->titre }}</h1>
        <div>
            <a href="{{ route('documents.edit', $document) }}" class="bg-cyan-500 hover:bg-cyan-600  text-white px-4 py-2 rounded font-medium mr-2">Modifier</a>
            <form action="{{ route('documents.destroy', $document) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce document ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded font-medium">Supprimer</button>
            </form>
        </div>
    </div>

    <div class="p-6">
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">Fichier</dt>
                <dd class="mt-1">
                    @if($document->fichier)
                        <a href="{{ route('documents.download', $document) }}" class="text-emerald-600 hover:text-emerald-800 underline">
                            {{ basename($document->fichier) }} — Télécharger
                        </a>
                    @else
                        <span class="text-gray-500">Aucun fichier</span>
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Employé</dt>
                <dd class="mt-1 text-gray-900">{{ $document->employee->prenom }} {{ $document->employee->nom }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 text-gray-900">{{ $document->description ?? '—' }}</dd>
            </div>
        </dl>
        <div class="mt-6">
            <a href="{{ route('documents.index') }}" class="text-emerald-600 hover:text-emerald-800">← Retour à la liste</a>
        </div>
    </div>
</div>
@endsection
