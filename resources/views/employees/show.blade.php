@extends('layouts.app')

@section('title', $employee->prenom . ' ' . $employee->nom . ' - SMARTTECH Intranet')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">{{ $employee->prenom }} {{ $employee->nom }}</h1>
        <div>
            <a href="{{ route('employees.edit', $employee) }}" class="bg-cyan-500 hover:bg-cyan-600  text-white px-4 py-2 rounded font-medium mr-2">Modifier</a>
            <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cet employé ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded font-medium">Supprimer</button>
            </form>
        </div>
    </div>

    <div class="p-6">
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="mt-1 text-gray-900">{{ $employee->email }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Téléphone</dt>
                <dd class="mt-1 text-gray-900">{{ $employee->telephone ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Poste</dt>
                <dd class="mt-1 text-gray-900">{{ $employee->poste }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Département</dt>
                <dd class="mt-1 text-gray-900">{{ $employee->departement }}</dd>
            </div>
        </dl>
        <div class="mt-6">
            <a href="{{ route('employees.index') }}" class="text-emerald-600 hover:text-emerald-800">← Retour à la liste</a>
        </div>
    </div>
</div>
@endsection
