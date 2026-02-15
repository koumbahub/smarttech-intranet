@extends('layouts.app')

@section('title', 'Modifier client - SMARTTECH Intranet')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">Modifier {{ $client->nom }}</h1>
    </div>

    <form action="{{ route('clients.update', $client) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom', $client->nom) }}" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                <input type="email" name="email" id="email" value="{{ old('email', $client->email) }}" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label for="telephone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $client->telephone) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div class="md:col-span-2">
                <label for="adresse" class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                <textarea name="adresse" id="adresse" rows="2"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('adresse', $client->adresse) }}</textarea>
            </div>
        </div>
        <div class="mt-6 flex gap-4">
            <button type="submit" class="bg-cyan-500 hover:bg-cyan-600  text-white px-4 py-2 rounded font-medium">Mettre à jour</button>
            <a href="{{ route('clients.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded font-medium">Annuler</a>
        </div>
    </form>
</div>
@endsection
