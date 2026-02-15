@extends('layouts.app')

@section('title', 'Employés - SMARTTECH Intranet')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">Liste des Employés</h1>
        <a href="{{ route('employees.create') }}" class="bg-cyan-500 hover:bg-cyan-600  text-white px-4 py-2 rounded font-medium">
            Ajouter un employé
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Poste</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Département</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($employees as $employee)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="font-medium text-gray-900">{{ $employee->prenom }} {{ $employee->nom }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $employee->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $employee->poste }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ $employee->departement }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <a href="{{ route('employees.show', $employee) }}" class="text-emerald-600 hover:text-emerald-800 mr-3">Voir</a>
                        <a href="{{ route('employees.edit', $employee) }}" class="text-blue-600 hover:text-blue-800 mr-3">Modifier</a>
                        <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cet employé ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">Aucun employé enregistré.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($employees->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $employees->links() }}
    </div>
    @endif
</div>
@endsection
