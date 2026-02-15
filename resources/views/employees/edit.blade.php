@extends('layouts.app')

@section('title', 'Modifier employé - SMARTTECH Intranet')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">Modifier {{ $employee->prenom }} {{ $employee->nom }}</h1>
    </div>

    <form action="{{ route('employees.update', $employee) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom', $employee->nom) }}" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label for="prenom" class="block text-sm font-medium text-gray-700 mb-1">Prénom *</label>
                <input type="text" name="prenom" id="prenom" value="{{ old('prenom', $employee->prenom) }}" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                <input type="email" name="email" id="email" value="{{ old('email', $employee->email) }}" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label for="telephone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $employee->telephone) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label for="poste" class="block text-sm font-medium text-gray-700 mb-1">Poste *</label>
                <input type="text" name="poste" id="poste" value="{{ old('poste', $employee->poste) }}" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label for="departement" class="block text-sm font-medium text-gray-700 mb-1">Département *</label>
                <select name="departement" id="departement" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">Sélectionner un département</option>
                    <option value="Division des Etudes et du Développement" {{ old('departement') == 'Division des Etudes et du Développement' ? 'selected' : '' }}>Division des Etudes et du Développement</option>
                    <option value="Division de l'Exploitation et de la Maintenance" {{ old('departement') == 'Division de l\'Exploitation et de la Maintenance' ? 'selected' : '' }}>Division de l'Exploitation et de la Maintenance</option>
                    <option value="Division du Contrôle Qualité et des Relations avec les usagers" {{ old('departement') == 'Division du Contrôle Qualité et des Relations avec les usagers' ? 'selected' : '' }}>Division du Contrôle Qualité et des Relations avec les usagers</option>
                    <option value="Division des Projets Innovants" {{ old('departement') == 'Division des Projets Innovants' ? 'selected' : '' }}>Division des Projets Innovants</option>
                    <option value="Bureau Administratif et Financier" {{ old('departement') == 'Bureau Administratif et Financier' ? 'selected' : '' }}>Bureau Administratif et Financier</option>
                </select>
            </div>
        </div>
        <div class="mt-6 flex gap-4">
            <button type="submit" class="bg-cyan-500 hover:bg-cyan-600  text-white px-4 py-2 rounded font-medium">
                Mettre à jour
            </button>
            <a href="{{ route('employees.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded font-medium">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
