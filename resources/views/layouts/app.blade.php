<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SMARTTECH Intranet')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-cyan--200 text-gray-800 shadow-lg">
    <!-- hover:bg-cyan--100 -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="text-xl font-bold">SMARTTECH</a>
                    <a href="{{ url('/') }}" class="ml-8 px-3 py-2 rounded-md hover:bg-blue-200 {{ request()->is('/') ? 'bg-blue-200' : '' }}">Accueil</a>
                    <a href="{{ route('employees.index') }}" class="ml-4 px-3 py-2 rounded-md hover:bg-blue-200 {{ request()->is('employees*') ? 'bg-blue-200' : '' }}">Employés</a>
                    <a href="{{ route('clients.index') }}" class="ml-4 px-3 py-2 rounded-md hover:bg-blue-200 {{ request()->is('clients*') ? 'bg-blue-200' : '' }}">Clients</a>
                    <a href="{{ route('documents.index') }}" class="ml-4 px-3 py-2 rounded-md hover:bg-blue-200 {{ request()->is('documents*') ? 'bg-blue-200' : '' }}">Documents</a>
                </div>
                @auth
                <div class="flex items-center">
                    <span class="text-gray-700 mr-4">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded font-medium">
                            Déconnexion
                        </button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>