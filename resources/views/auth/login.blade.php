<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - CEMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .primary-blue { background-color: #1e40af; }
        .primary-green { background-color: #16a34a; }
        .text-blue { color: #1e40af; }
        .text-green { color: #16a34a; }
        .hover-blue:hover { background-color: #1d4ed8; }
        .hover-green:hover { background-color: #15803d; }
    </style>
</head>
<body class="relative min-h-screen">
    <!-- Background Image with Blur -->
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" 
         style="background-image: url('{{ asset('img/photo_2026-04-28_08-23-11.jpg') }}'); background-position: center;">
        <div class="absolute inset-0 bg-black bg-opacity-60 backdrop-blur-sm"></div>
    </div>
    
    <!-- Content -->
    <div class="relative z-10 flex items-center justify-center min-h-screen px-4">
        <div class="max-w-md w-full bg-white bg-opacity-95 backdrop-blur-md rounded-2xl shadow-2xl overflow-hidden transform hover:scale-105 transition">
            <div class="primary-blue p-8 text-center">
                <img src="{{ asset('img/logo.png') }}" alt="CEMS Logo" class="h-16 w-16 mx-auto mb-4">
                <h1 class="text-4xl font-bold text-white mb-2">CEMS</h1>
                <p class="text-blue-100">Consortium des Étudiants Mohorois au Sénégal</p>
            </div>
            
            <div class="p-8">
                <h2 class="text-2xl font-semibold text-center mb-6 text-blue">Connexion</h2>
                
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    
                    <div class="mb-6">
                        <label for="email" class="block text-gray-700 text-sm font-bold mb-2">
                            Email
                        </label>
                        <input type="email" id="email" name="email" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200"
                            placeholder="votre@email.com"
                            value="{{ old('email') }}">
                    </div>
                    
                    <div class="mb-8">
                        <label for="password" class="block text-gray-700 text-sm font-bold mb-2">
                            Mot de passe
                        </label>
                        <input type="password" id="password" name="password" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200"
                            placeholder="••••••••">
                    </div>
                    
                    <div class="mb-6">
                        <button type="submit" 
                            class="w-full primary-blue text-white font-bold py-3 px-4 rounded-lg hover-blue transition transform hover:scale-105">
                            Se connecter
                        </button>
                    </div>
                </form>
                
                <div class="text-center space-y-4">
                    <div class="text-gray-600">
                        Pas encore membre ? 
                        <a href="{{ route('register') }}" class="text-blue hover:underline font-semibold">
                            S'inscrire
                        </a>
                    </div>
                    
                    <div class="bg-blue-light p-4 rounded-lg">
                        <p class="text-sm text-blue font-semibold mb-1">Accès Admin</p>
                        <p class="text-xs text-gray-600">admin@cems.sn / admin123</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
