<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CEMS - Consortium des Étudiants Mohorois au Sénégal')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .primary-blue { background-color: #1e40af; }
        .primary-green { background-color: #16a34a; }
        .text-blue { color: #1e40af; }
        .text-green { color: #16a34a; }
        .bg-blue { background-color: #1e40af; }
        .bg-green { background-color: #16a34a; }
        .bg-blue-light { background-color: #dbeafe; }
        .bg-green-light { background-color: #dcfce7; }
        .bg-yellow { background-color: #eab308; }
        .bg-yellow-light { background-color: #fef3c7; }
        .bg-red { background-color: #dc2626; }
        .bg-red-light { background-color: #fee2e2; }
        .text-yellow { color: #eab308; }
        .text-red { color: #dc2626; }
        .hover-green:hover { background-color: #15803d; }
        .hover-blue-600:hover { background-color: #2563eb; }
        .hover-blue-200:hover { background-color: #bfdbfe; }
        .hover-green-200:hover { background-color: #bbf7d0; }
        .hover-yellow-200:hover { background-color: #fde68a; }
        .hover-red-200:hover { background-color: #fecaca; }
        .border-blue { border-color: #1e40af; }
        .border-green { border-color: #16a34a; }
        .border-yellow { border-color: #eab308; }
        .border-red { border-color: #dc2626; }
        .text-blue-100 { color: #dbeafe; }
        .text-blue-200 { color: #bfdbfe; }
        .border-blue-600 { border-color: #2563eb; }
        .border-blue-800 { border-color: #1e3a8a; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="primary-blue shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <img src="{{ asset('img/logo.png') }}" alt="CEMS Logo" class="h-10 w-10 mr-2">
                    <h1 class="text-2xl font-bold text-white">CEMS</h1>
                    <span class="text-blue-100 ml-2 hidden md:inline">Consortium des Étudiants Mohorois</span>
                </div>
                
                <div class="hidden md:flex space-x-6">
                    <a href="{{ route('home') }}" class="text-white hover:text-blue-200 transition">Accueil</a>
                    <a href="{{ route('action.plans') }}" class="text-white hover:text-blue-200 transition">Plan d'Action</a>
                    <a href="{{ route('about') }}" class="text-white hover:text-blue-200 transition">À Propos</a>
                    
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="bg-green text-white px-4 py-2 rounded-lg hover-green transition font-bold shadow-lg transform hover:scale-105">
                                🎛️ Admin
                            </a>
                        @endif
                        <a href="{{ route('questions.create') }}" class="bg-blue text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                            ❓ Poser une Question
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-white hover:text-blue-200 transition">
                                Déconnexion
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-white hover:text-blue-200 transition">Connexion</a>
                        <a href="{{ route('register') }}" class="bg-green text-white px-4 py-2 rounded-lg hover-green transition">
                            S'inscrire
                        </a>
                    @endauth
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button onclick="toggleMobileMenu()" class="text-white focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden bg-blue bg-opacity-95 backdrop-blur-sm">
                <div class="px-4 py-3 space-y-2">
                    <a href="{{ route('home') }}" class="block text-white hover:text-blue-200 py-2">Accueil</a>
                    <a href="{{ route('action.plans') }}" class="block text-white hover:text-blue-200 py-2">Plan d'Action</a>
                    <a href="{{ route('about') }}" class="block text-white hover:text-blue-200 py-2">À Propos</a>
                    
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="block bg-green text-white px-4 py-2 rounded-lg hover-green transition font-bold">
                                🎛️ Admin
                            </a>
                        @endif
                        <a href="{{ route('questions.create') }}" class="block bg-blue text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                            ❓ Poser une Question
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="block text-white hover:text-blue-200 py-2 w-full text-left">
                                Déconnexion
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block text-white hover:text-blue-200 py-2">Connexion</a>
                        <a href="{{ route('register') }}" class="block bg-green text-white px-4 py-2 rounded-lg hover-green transition">
                            S'inscrire
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mx-4 mt-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mx-4 mt-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="primary-blue text-white mt-12">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">CEMS</h3>
                    <p class="text-blue-100">Consortium des Étudiants Mohorois au Sénégal</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Liens Rapides</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-blue-100 hover:text-white">Accueil</a></li>
                        <li><a href="{{ route('action.plans') }}" class="text-blue-100 hover:text-white">Plan d'Action</a></li>
                        <li><a href="{{ route('about') }}" class="text-blue-100 hover:text-white">À Propos</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Contact</h3>
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('img/logo.png') }}" alt="CEMS Logo" class="h-8 w-8">
                        <div>
                            <p class="text-blue-100">contact@cems.sn</p>
                            <p class="text-blue-100">Dakar, Sénégal</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-t border-blue-800 mt-8 pt-8 text-center text-blue-100">
                <p>&copy; {{ date('Y') }} CEMS. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('mobile-menu');
            const button = event.target.closest('button[onclick="toggleMobileMenu()"]');
            
            if (!menu.contains(event.target) && !button) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
