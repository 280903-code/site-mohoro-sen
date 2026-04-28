@extends('layouts.app')

@section('title', 'Gestion des Plans d\'Action - CEMS')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-blue mb-2">Gestion des Plans d'Action</h1>
            <p class="text-gray-600">Créez et modifiez les plans d'action de l'association</p>
        </div>
        <div class="flex space-x-4">
            <a href="{{ route('admin.action.plans.create') }}" class="primary-green text-white px-4 py-2 rounded-lg hover-green transition">
                + Nouveau Plan
            </a>
            <a href="{{ route('admin.dashboard') }}" class="text-blue hover:underline">
                ← Tableau de bord
            </a>
        </div>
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
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.action.plans.edit', $plan->id) }}" 
                                   class="text-white hover:text-blue-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                <form action="{{ route('admin.action.plans.delete', $plan->id) }}" method="POST" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce plan d\'action ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-white hover:text-red-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3 text-blue">{{ $plan->title }}</h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($plan->description, 150) }}</p>
                        
                        <div class="border-t pt-4 space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Début:</span>
                                <span class="font-medium">{{ $plan->start_date->format('d/m/Y') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Fin:</span>
                                <span class="font-medium">{{ $plan->end_date->format('d/m/Y') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Durée:</span>
                                <span class="font-medium">{{ $plan->start_date->diffInDays($plan->end_date) }} jours</span>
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
        <div class="text-center py-12 bg-white rounded-lg shadow-lg">
            <div class="text-gray-400 mb-4">
                <svg class="w-24 h-24 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">Aucun plan d'action créé</h3>
            <p class="text-gray-500 mb-6">Commencez par créer votre premier plan d'action</p>
            <a href="{{ route('admin.action.plans.create') }}" 
               class="primary-green text-white px-6 py-3 rounded-lg hover-green transition inline-block">
                Créer un Plan d'Action
            </a>
        </div>
    @endif
</div>
@endsection
