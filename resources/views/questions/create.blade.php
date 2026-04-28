@extends('layouts.app')

@section('title', 'Poser une Question - CEMS')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="max-w-2xl mx-auto">
        <div class="text-center mb-8">
            <div class="flex items-center justify-center mb-4">
                <img src="{{ asset('img/logo.png') }}" alt="CEMS Logo" class="h-12 w-12 mr-3">
                <h1 class="text-3xl font-bold text-blue mb-2">Poser une Question</h1>
            </div>
            <p class="text-gray-600">Nous sommes là pour vous aider. Posez votre question et nous y répondrons dans les plus brefs délais.</p>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('questions.store') }}" method="POST">
                @csrf

                <div class="space-y-6">
                    <!-- Titre -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            Titre de la question *
                        </label>
                        <input type="text" id="title" name="title" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200"
                            placeholder="Ex: Comment s'inscrire au programme de tutorat ?"
                            value="{{ old('title') }}">
                    </div>

                    <!-- Contenu -->
                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                            Détails de votre question *
                        </label>
                        <textarea id="content" name="content" rows="6" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200"
                            placeholder="Décrivez en détail votre question pour que nous puissions vous aider au mieux...">{{ old('content') }}</textarea>
                    </div>

                    <!-- Conseils -->
                    <div class="bg-blue-light p-4 rounded-lg">
                        <h3 class="text-sm font-semibold text-blue mb-2">Conseils pour une bonne question</h3>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>• Soyez clair et précis dans votre description</li>
                            <li>• Donnez le contexte nécessaire si besoin</li>
                            <li>• Vérifiez que la question n'a pas déjà été posée</li>
                            <li>• Soyez courtois et respectueux</li>
                        </ul>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-8 flex justify-end space-x-4">
                    <a href="{{ route('home') }}" 
                        class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        Annuler
                    </a>
                    <button type="submit" 
                        class="px-6 py-2 primary-blue text-white rounded-lg hover-blue transition">
                        Poser la Question
                    </button>
                </div>
            </form>
        </div>

        <!-- Questions Fréquentes -->
        <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-semibold text-blue mb-4">Questions Fréquentes</h3>
            <div class="space-y-3">
                <div class="border-l-4 border-blue pl-4">
                    <p class="font-medium text-gray-800">Comment devenir membre du CEMS ?</p>
                    <p class="text-sm text-gray-600">Il suffit de remplir le formulaire d'inscription sur notre site.</p>
                </div>
                <div class="border-l-4 border-green pl-4">
                    <p class="font-medium text-gray-800">Quels sont les avantages d'être membre ?</p>
                    <p class="text-sm text-gray-600">Accès au tutorat, événements, bourses, et réseau professionnel.</p>
                </div>
                <div class="border-l-4 border-blue pl-4">
                    <p class="font-medium text-gray-800">Comment participer aux événements ?</p>
                    <p class="text-sm text-gray-600">Consultez la section Plan d'Action et inscrivez-vous aux événements.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
