@extends('layouts.app')

@section('title', 'Plans d\'Action - CEMS')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-blue mb-4">Plans d'Action</h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Découvrez nos initiatives et projets pour le développement de la communauté étudiante mohoroise au Sénégal.
        </p>
    </div>

    <!-- Action Plans Grid -->
    @if($actionPlans->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($actionPlans as $plan)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="primary-blue p-4">
                        <div class="flex justify-between items-center">
                            <span class="bg-white text-blue px-3 py-1 rounded-full text-sm font-semibold">
                                {{ $plan->status }}
                            </span>
                            <span class="text-white text-sm">
                                {{ $plan->start_date->format('d/m/Y') }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3 text-blue">{{ $plan->title }}</h3>
                        <p class="text-gray-600 mb-4">{{ $plan->description }}</p>
                        
                        <div class="border-t pt-4">
                            <div class="flex justify-between text-sm text-gray-500 mb-2">
                                <span>Début:</span>
                                <span>{{ $plan->start_date->format('d/m/Y') }}</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>Fin:</span>
                                <span>{{ $plan->end_date->format('d/m/Y') }}</span>
                            </div>
                        </div>
                        
                        @if($plan->status === 'en_cours')
                            <div class="mt-4">
                                <div class="bg-green-light rounded-full h-2">
                                    <div class="primary-green h-2 rounded-full" style="width: 65%"></div>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">En cours de réalisation</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <div class="text-gray-400 mb-4">
                <svg class="w-24 h-24 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">Aucun plan d'action disponible</h3>
            <p class="text-gray-500">Revenez bientôt pour découvrir nos nouveaux projets!</p>
        </div>
    @endif

    <!-- Call to Action -->
    @guest
        <div class="mt-12 text-center bg-gradient-to-r from-blue-600 to-green-600 rounded-lg p-8 text-white">
            <h2 class="text-2xl font-bold mb-4">Participez à Nos Projets</h2>
            <p class="mb-6">Inscrivez-vous pour contribuer à nos initiatives et faire partie du changement.</p>
            <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition inline-block">
                S'inscrire pour Participer
            </a>
        </div>
    @endguest
</div>
@endsection
