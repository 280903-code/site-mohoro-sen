@extends('layouts.app')

@section('title', 'Créer un Plan d\'Action - CEMS')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-blue mb-2">Créer un Plan d'Action</h1>
            <p class="text-gray-600">Définissez une nouvelle initiative pour l'association</p>
        </div>
        <a href="{{ route('admin.action.plans') }}" class="text-blue hover:underline">
            ← Retour à la liste
        </a>
    </div>

    <!-- Create Form -->
    <div class="bg-white rounded-lg shadow-lg p-6">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.action.plans.store') }}" method="POST">
            @csrf

            <div class="space-y-6">
                <!-- Titre -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Titre du Plan d'Action *
                    </label>
                    <input type="text" id="title" name="title" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue"
                        placeholder="Ex: Programme de tutorat académique"
                        value="{{ old('title') }}">
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description détaillée *
                    </label>
                    <textarea id="description" name="description" rows="6" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue"
                        placeholder="Décrivez en détail le plan d'action, les objectifs, les activités prévues...">{{ old('description') }}</textarea>
                </div>

                <!-- Dates -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Date de début *
                        </label>
                        <input type="date" id="start_date" name="start_date" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue"
                            value="{{ old('start_date') }}">
                    </div>

                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Date de fin *
                        </label>
                        <input type="date" id="end_date" name="end_date" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue"
                            value="{{ old('end_date') }}">
                    </div>
                </div>

                <!-- Statut -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        Statut *
                    </label>
                    <select id="status" name="status" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue">
                        <option value="">Sélectionner un statut...</option>
                        <option value="en_cours" {{ old('status') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                        <option value="planifie" {{ old('status') == 'planifie' ? 'selected' : '' }}>Planifié</option>
                        <option value="termine" {{ old('status') == 'termine' ? 'selected' : '' }}>Terminé</option>
                        <option value="suspendu" {{ old('status') == 'suspendu' ? 'selected' : '' }}>Suspendu</option>
                    </select>
                </div>

                <!-- Informations complémentaires -->
                <div class="bg-blue-light p-4 rounded-lg">
                    <h3 class="text-sm font-semibold text-blue mb-2">Conseils pour un bon plan d'action</h3>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Soyez spécifique dans la description</li>
                        <li>• Définissez des dates réalistes</li>
                        <li>• Précisez les objectifs à atteindre</li>
                        <li>• Mentionnez les ressources nécessaires</li>
                    </ul>
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.action.plans') }}" 
                    class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Annuler
                </a>
                <button type="submit" 
                    class="px-6 py-2 primary-green text-white rounded-lg hover-green transition">
                    Créer le Plan d'Action
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
