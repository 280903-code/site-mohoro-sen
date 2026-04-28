@extends('layouts.app')

@section('title', 'Accueil - CEMS')

@section('content')
<div class="relative min-h-screen">
    <!-- Background Image with Blur -->
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" 
         style="background-image: url('{{ asset('img/photo_2026-04-28_08-23-11.jpg') }}'); background-position: center;">
        <div class="absolute inset-0 bg-black bg-opacity-60 backdrop-blur-sm"></div>
    </div>
    
    <!-- Content -->
    <div class="relative z-10 container mx-auto px-4 py-8">
        <!-- Hero Section -->
        <section class="text-center text-white py-16">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-5xl md:text-6xl font-bold mb-6 drop-shadow-lg">
                    Bienvenue au CEMS
                </h1>
                <p class="text-2xl md:text-3xl mb-8 drop-shadow-md">
                    Consortium des Étudiants Mohorois au Sénégal
                </p>
                <p class="text-lg md:text-xl mb-12 max-w-2xl mx-auto drop-shadow-md">
                    Unissons nos efforts pour promouvoir l'excellence académique et la solidarité parmi les étudiants mohorois.
                </p>
                
                @guest
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition transform hover:scale-105 shadow-lg">
                            Rejoindre CEMS
                        </a>
                        <a href="{{ route('about') }}" class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition transform hover:scale-105">
                            En Savoir Plus
                        </a>
                    </div>
                @endguest
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
            <div class="bg-white bg-opacity-90 backdrop-blur-md rounded-lg shadow-xl p-6 text-center transform hover:scale-105 transition">
                <div class="text-4xl font-bold text-blue mb-4">500+</div>
                <div class="text-gray-700 font-semibold">Étudiants Membres</div>
            </div>
            <div class="bg-white bg-opacity-90 backdrop-blur-md rounded-lg shadow-xl p-6 text-center transform hover:scale-105 transition">
                <div class="text-4xl font-bold text-green mb-4">20+</div>
                <div class="text-gray-700 font-semibold">Projets Réalisés</div>
            </div>
            <div class="bg-white bg-opacity-90 backdrop-blur-md rounded-lg shadow-xl p-6 text-center transform hover:scale-105 transition">
                <div class="text-4xl font-bold text-blue mb-4">10+</div>
                <div class="text-gray-700 font-semibold">Années d'Existence</div>
            </div>
        </section>

        <!-- Recent Action Plans -->
        <section class="mb-16">
            <h2 class="text-3xl font-bold text-center mb-8 text-white drop-shadow-lg">Plans d'Action Récents</h2>
            @if($actionPlans->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($actionPlans as $plan)
                        <div class="bg-white bg-opacity-90 backdrop-blur-md rounded-lg shadow-xl p-6 hover:shadow-2xl transform hover:scale-105 transition">
                            <div class="flex items-center mb-4">
                                <span class="bg-green text-white px-3 py-1 rounded-full text-sm font-semibold">
                                    {{ $plan->status }}
                                </span>
                                <span class="ml-auto text-gray-600 text-sm">
                                    {{ $plan->start_date->format('d/m/Y') }}
                                </span>
                            </div>
                            <h3 class="text-xl font-semibold mb-3 text-blue">{{ $plan->title }}</h3>
                            <p class="text-gray-600 mb-4">{{ Str::limit($plan->description, 100) }}</p>
                            <a href="{{ route('action.plans') }}" class="text-blue hover:underline font-semibold">
                                Voir les détails →
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center text-white bg-white bg-opacity-20 backdrop-blur-md rounded-lg p-8">
                    <p class="text-lg">Aucun plan d'action disponible pour le moment.</p>
                </div>
            @endif
        </section>

        <!-- Recent Informations -->
        <section class="mb-16">
            <h2 class="text-3xl font-bold text-center mb-8 text-white drop-shadow-lg">Dernières Informations</h2>
            @if($informations->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($informations as $info)
                        <div class="bg-white bg-opacity-90 backdrop-blur-md rounded-lg shadow-xl p-6 hover:shadow-2xl transform hover:scale-105 transition">
                            <div class="text-gray-600 text-sm mb-3">
                                {{ $info->published_at->format('d/m/Y H:i') }}
                            </div>
                            <h3 class="text-xl font-semibold mb-3 text-blue">{{ $info->title }}</h3>
                            <p class="text-gray-600 mb-4">{{ Str::limit($info->content, 100) }}</p>
                            <button class="text-blue hover:underline font-semibold">
                                Lire la suite →
                            </button>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center text-white bg-white bg-opacity-20 backdrop-blur-md rounded-lg p-8">
                    <p class="text-lg">Aucune information disponible pour le moment.</p>
                </div>
            @endif
        </section>

        <!-- Call to Action -->
        <section class="bg-gradient-to-r from-blue-600 to-green-600 bg-opacity-90 backdrop-blur-md rounded-lg p-8 text-white text-center mb-16">
            <h2 class="text-3xl font-bold mb-4">Rejoignez Notre Communauté</h2>
            <p class="text-lg mb-8 max-w-2xl mx-auto">
                Faites partie d'une communauté dynamique d'étudiants mohorois engagés dans l'excellence académique et la solidarité mutuelle.
            </p>
            @guest
                <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition inline-block transform hover:scale-105">
                    S'inscrire Maintenant
                </a>
            @endguest
        </section>
    </div>
</div>
@endsection
