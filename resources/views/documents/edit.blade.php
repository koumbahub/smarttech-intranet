@extends('layouts.app')

@section('title', 'Modifier document - SMARTTECH Intranet')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">Modifier {{ $document->titre }}</h1>
    </div>

    <form action="{{ route('documents.update', $document) }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label for="titre" class="block text-sm font-medium text-gray-700 mb-1">Titre *</label>
                <input type="text" name="titre" id="titre" value="{{ old('titre', $document->titre) }}" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label for="fichier" class="block text-sm font-medium text-gray-700 mb-1">Fichier</label>
                @if($document->fichier)
                    <p class="text-sm text-gray-600 mb-1">Fichier actuel : {{ basename($document->fichier) }}</p>
                @endif
                <input type="file" name="fichier" id="fichier" accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.csv,.odt,.ods,.ppt,.pptx,.png,.jpg,.jpeg"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                <p class="mt-1 text-xs text-gray-500">Laisser vide pour garder le fichier actuel. Max 10 Mo</p>
            </div>
            <div>
                <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-1">Employé *</label>
                <select name="employee_id" id="employee_id" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ old('employee_id', $document->employee_id) == $employee->id ? 'selected' : '' }}>
                            {{ $employee->prenom }} {{ $employee->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" id="description" rows="3"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('description', $document->description) }}</textarea>
            </div>
        </div>
        <div class="mt-6 flex gap-4">
            <button type="submit" class="bg-cyan-500 hover:bg-cyan-600  text-white px-4 py-2 rounded font-medium">Mettre à jour</button>
            <a href="{{ route('documents.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded font-medium">Annuler</a>
        </div>
    </form>
</div>
@endsection
