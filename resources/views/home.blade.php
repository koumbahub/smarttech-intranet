@extends('layouts.app')

@section('title', 'Accueil - SMARTTECH Intranet')

@section('content')
<div class="mb-12 text-center">
    <h1 class="text-3xl font-bold text-gray-800">Bienvenue sur l'intranet SMARTTECH</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    {{-- Employés --}}
    <a href="{{ route('employees.index') }}" class="block p-8 bg-white rounded-lg shadow hover:shadow-lg transition-shadow border-2 border-blue-400 group text-center">
        <div class="flex flex-col items-center">
            <div class="flex-shrink-0 w-14 h-14 bg-gray-50 rounded-lg flex items-center justify-center group-hover:bg-gray-100 transition-colors mb-4">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-800">Gestion des Employés</h2>
        </div>
        <p class="mt-4 text-gray-600">Gérer les informations de vos employés.</p>
    </a>

    {{-- Documents --}}
    <a href="{{ route('documents.index') }}" class="block p-8 bg-white rounded-lg shadow hover:shadow-lg transition-shadow border-2 border-gray-400 group text-center">
        <div class="flex flex-col items-center">
            <div class="flex-shrink-0 w-14 h-14 bg-gray-200 rounded-lg flex items-center justify-center group-hover:bg-gray-300 transition-colors mb-4">
                <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-800">Gestion des Documents</h2>
        </div>
        <p class="mt-4 text-gray-600">Gérer les documents importants.</p>
    </a>

    {{-- Clients --}}
    <a href="{{ route('clients.index') }}" class="block p-8 bg-white rounded-lg shadow hover:shadow-lg transition-shadow border-2 border-emerald-400 group text-center">
        <div class="flex flex-col items-center">
            <div class="flex-shrink-0 w-14 h-14 bg-emerald-100 rounded-lg flex items-center justify-center group-hover:bg-emerald-200 transition-colors mb-4">
                <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-800">Gestion des Clients</h2>
        </div>
        <p class="mt-4 text-gray-600">Gérer les informations de vos clients.</p>
    </a>
</div>
@endsection
