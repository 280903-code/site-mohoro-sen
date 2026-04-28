<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - CEMS</title>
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
    <div class="relative z-10 flex items-center justify-center min-h-screen px-4 py-8">
        <div class="max-w-4xl w-full bg-white bg-opacity-95 backdrop-blur-md rounded-2xl shadow-2xl overflow-hidden">
            <div class="primary-blue p-8 text-center">
                <img src="{{ asset('img/logo.png') }}" alt="CEMS Logo" class="h-16 w-16 mx-auto mb-4">
                <h1 class="text-4xl font-bold text-white mb-2">CEMS</h1>
                <p class="text-blue-100">Consortium des Étudiants Mohorois au Sénégal</p>
            </div>
            
            <div class="p-8">
                <h2 class="text-2xl font-semibold text-center mb-6 text-blue">Inscription des Étudiants</h2>
                
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">
                                Nom complet *
                            </label>
                            <input type="text" id="name" name="name" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200"
                                value="{{ old('name') }}" placeholder="Votre nom complet">
                        </div>
                        
                        <div>
                            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">
                                Email *
                            </label>
                            <input type="email" id="email" name="email" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200"
                                value="{{ old('email') }}" placeholder="votre@email.com">
                        </div>
                        
                        <div>
                            <label for="phone" class="block text-gray-700 text-sm font-bold mb-2">
                                Téléphone
                            </label>
                            <input type="tel" id="phone" name="phone"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200"
                                value="{{ old('phone') }}" placeholder="+221 XX XXX XX XX">
                        </div>
                        
                        <div>
                            <label for="university" class="block text-gray-700 text-sm font-bold mb-2">
                                Université
                            </label>
                            <input type="text" id="university" name="university"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200"
                                value="{{ old('university') }}" placeholder="UCAD, UGB, etc.">
                        </div>
                        
                        <div>
                            <label for="major" class="block text-gray-700 text-sm font-bold mb-2">
                                Filière *
                            </label>
                            <select id="major" name="major"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200">
                                <option value="">Sélectionner votre filière...</option>
                                <option value="Informatique" {{ old('major') == 'Informatique' ? 'selected' : '' }}>Informatique</option>
                                <option value="Gestion" {{ old('major') == 'Gestion' ? 'selected' : '' }}>Gestion</option>
                                <option value="Économie" {{ old('major') == 'Économie' ? 'selected' : '' }}>Économie</option>
                                <option value="Droit" {{ old('major') == 'Droit' ? 'selected' : '' }}>Droit</option>
                                <option value="Médecine" {{ old('major') == 'Médecine' ? 'selected' : '' }}>Médecine</option>
                                <option value="Pharmacie" {{ old('major') == 'Pharmacie' ? 'selected' : '' }}>Pharmacie</option>
                                <option value="Sciences" {{ old('major') == 'Sciences' ? 'selected' : '' }}>Sciences</option>
                                <option value="Lettres" {{ old('major') == 'Lettres' ? 'selected' : '' }}>Lettres</option>
                                <option value="Langues" {{ old('major') == 'Langues' ? 'selected' : '' }}>Langues</option>
                                <option value="Ingénierie" {{ old('major') == 'Ingénierie' ? 'selected' : '' }}>Ingénierie</option>
                                <option value="Agronomie" {{ old('major') == 'Agronomie' ? 'selected' : '' }}>Agronomie</option>
                                <option value="Autre" {{ old('major') == 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="study_level" class="block text-gray-700 text-sm font-bold mb-2">
                                Niveau d'études
                            </label>
                            <select id="study_level" name="study_level"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200">
                                <option value="">Sélectionner...</option>
                                <option value="Licence 1" {{ old('study_level') == 'Licence 1' ? 'selected' : '' }}>Licence 1</option>
                                <option value="Licence 2" {{ old('study_level') == 'Licence 2' ? 'selected' : '' }}>Licence 2</option>
                                <option value="Licence 3" {{ old('study_level') == 'Licence 3' ? 'selected' : '' }}>Licence 3</option>
                                <option value="Master 1" {{ old('study_level') == 'Master 1' ? 'selected' : '' }}>Master 1</option>
                                <option value="Master 2" {{ old('study_level') == 'Master 2' ? 'selected' : '' }}>Master 2</option>
                                <option value="Doctorat" {{ old('study_level') == 'Doctorat' ? 'selected' : '' }}>Doctorat</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="address" class="block text-gray-700 text-sm font-bold mb-2">
                                Adresse
                            </label>
                            <input type="text" id="address" name="address"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200"
                                value="{{ old('address') }}" placeholder="Votre adresse">
                        </div>
                        
                        <div>
                            <label for="password" class="block text-gray-700 text-sm font-bold mb-2">
                                Mot de passe *
                            </label>
                            <input type="password" id="password" name="password" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200"
                                placeholder="••••••••">
                        </div>
                        
                        <div>
                            <label for="password_confirmation" class="block text-gray-700 text-sm font-bold mb-2">
                                Confirmer le mot de passe *
                            </label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200"
                                placeholder="••••••••">
                        </div>
                    </div>
                    
                    <div class="mt-8">
                        <button type="submit" 
                            class="w-full primary-green text-white font-bold py-4 px-4 rounded-lg hover-green transition transform hover:scale-105">
                            S'inscrire
                        </button>
                    </div>
                </form>
                
                <div class="text-center mt-6">
                    <p class="text-gray-600">
                        Déjà membre ? 
                        <a href="{{ route('login') }}" class="text-blue hover:underline font-semibold">
                            Se connecter
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
