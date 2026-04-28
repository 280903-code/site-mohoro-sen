@extends('layouts.app')

@section('title', 'Tableau de Bord Admin - CEMS')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center mb-4">
            <img src="{{ asset('img/logo.png') }}" alt="CEMS Logo" class="h-12 w-12 mr-3">
            <div>
                <h1 class="text-3xl font-bold text-blue mb-2">Tableau de Bord Administrateur</h1>
                <p class="text-gray-600">Gérez l'association CEMS depuis votre espace d'administration</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-blue-light rounded-full p-3">
                    <svg class="w-6 h-6 text-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <span class="text-2xl font-bold text-blue">{{ $totalStudents }}</span>
            </div>
            <h3 class="text-gray-600 text-sm font-semibold">Étudiants Inscrits</h3>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-green-light rounded-full p-3">
                    <svg class="w-6 h-6 text-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <span class="text-2xl font-bold text-green">{{ $totalActionPlans }}</span>
            </div>
            <h3 class="text-gray-600 text-sm font-semibold">Plans d'Action</h3>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-blue-light rounded-full p-3">
                    <svg class="w-6 h-6 text-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span class="text-2xl font-bold text-blue">{{ $totalInformations }}</span>
            </div>
            <h3 class="text-gray-600 text-sm font-semibold">Informations</h3>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-green-light rounded-full p-3">
                    <svg class="w-6 h-6 text-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span class="text-2xl font-bold text-green">24/7</span>
            </div>
            <h3 class="text-gray-600 text-sm font-semibold">Disponibilité</h3>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-lg p-6 mt-8">
        <h2 class="text-xl font-semibold text-blue mb-6">Actions Rapides</h2>
        
        <div class="grid grid-cols-2 gap-4">
            <a href="{{ route('admin.action.plans.create') }}"" class="bg-green-light p-4 rounded-lg text-center hover:bg-green-200 transition">
                <svg class="w-8 h-8 text-green mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m0-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-sm font-medium text-green">Ajouter un Plan d'Action</p>
            </a>
            <a href="{{ route('admin.informations.create') }}" class="bg-blue-light p-4 rounded-lg text-center hover:bg-blue-200 transition">
                <svg class="w-8 h-8 text-blue mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-sm font-medium text-blue">Ajouter une Information</p>
            </a>
            <a href="{{ route('admin.students') }}" class="bg-yellow-light p-4 rounded-lg text-center hover:bg-yellow-200 transition">
                <svg class="w-8 h-8 text-yellow mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <p class="text-sm font-medium text-yellow">Gérer les Étudiants</p>
            </a>
            <a href="{{ route('admin.questions') }}" class="bg-red-light p-4 rounded-lg text-center hover:bg-red-200 transition">
                <svg class="w-8 h-8 text-red mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-sm font-medium text-red">Gérer les Questions</p>
            </a>
        </div>
    </div>

    <!-- Recent Questions -->
    <div class="bg-white rounded-lg shadow-lg p-6 mt-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold text-blue">Questions Récentes</h2>
            <a href="{{ route('admin.questions') }}" class="text-blue hover:underline text-sm">
                Voir tout →
            </a>
        </div>
        
        @if($recentQuestions->count() > 0)
            <div class="space-y-4">
                @foreach($recentQuestions as $question)
                    <div class="border-l-4 border-yellow pl-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-medium text-gray-900">{{ $question->title }}</p>
                                <p class="text-sm text-gray-600">{{ Str::limit($question->content, 80) }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Par {{ $question->user->name }} • {{ $question->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $question->status == 'en_attente' ? 'bg-yellow text-white' : '' }}
                                {{ $question->status == 'repondu' ? 'bg-green text-white' : '' }}
                                {{ $question->status == 'refuse' ? 'bg-red text-white' : '' }}">
                                {{ $question->status == 'en_attente' ? 'En attente' : '' }}
                                {{ $question->status == 'repondu' ? 'Répondu' : '' }}
                                {{ $question->status == 'refuse' ? 'Refusé' : '' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <p>Aucune question pour le moment</p>
            </div>
        @endif
    </div>
</div>
@endsection
