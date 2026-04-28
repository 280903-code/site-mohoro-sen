@extends('layouts.app')

@section('title', 'Répondre à la Question - CEMS')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-blue mb-2">Répondre à la Question</h1>
            <p class="text-gray-600">Apportez une réponse claire et utile à l'étudiant</p>
        </div>
        <a href="{{ route('admin.questions') }}" class="text-blue hover:underline">
            ← Retour aux questions
        </a>
    </div>

    <!-- Question Details -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
        <div class="border-l-4 border-blue pl-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-2">{{ $question->title }}</h2>
            <p class="text-gray-700 mb-4">{{ $question->content }}</p>
            
            <div class="flex items-center text-sm text-gray-500">
                <div class="flex items-center mr-6">
                    <div class="flex-shrink-0 h-8 w-8">
                        <div class="h-8 w-8 rounded-full bg-blue-light flex items-center justify-center">
                            <span class="text-blue font-semibold text-xs">{{ substr($question->user->name, 0, 1) }}</span>
                        </div>
                    </div>
                    <div class="ml-2">
                        <div class="font-medium text-gray-900">{{ $question->user->name }}</div>
                        <div class="text-gray-500">{{ $question->user->email }}</div>
                    </div>
                </div>
                <div>
                    Posée le: {{ $question->created_at->format('d/m/Y H:i') }}
                </div>
            </div>
        </div>

        <!-- Student Info -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Informations sur l'étudiant</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <span class="font-medium">Université:</span> {{ $question->user->university ?? 'N/A' }}
                </div>
                <div>
                    <span class="font-medium">Filière:</span> {{ $question->user->major ?? 'N/A' }}
                </div>
                <div>
                    <span class="font-medium">Niveau:</span> {{ $question->user->study_level ?? 'N/A' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Response Form -->
    <div class="bg-white rounded-lg shadow-lg p-6">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.questions.storeAnswer', $question->id) }}" method="POST">
            @csrf

            <div class="space-y-6">
                <!-- Answer -->
                <div>
                    <label for="answer" class="block text-sm font-medium text-gray-700 mb-2">
                        Votre réponse *
                    </label>
                    <textarea id="answer" name="answer" rows="8" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200"
                        placeholder="Rédigez votre réponse de manière claire et constructive...">{{ old('answer', $question->answer) }}</textarea>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        Statut de la question *
                    </label>
                    <select id="status" name="status" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue focus:ring-2 focus:ring-blue-200">
                        <option value="en_attente" {{ old('status', $question->status) == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="repondu" {{ old('status', $question->status) == 'repondu' ? 'selected' : '' }}>Répondu</option>
                        <option value="refuse" {{ old('status', $question->status) == 'refuse' ? 'selected' : '' }}>Refusé</option>
                    </select>
                </div>

                <!-- Guidelines -->
                <div class="bg-blue-light p-4 rounded-lg">
                    <h3 class="text-sm font-semibold text-blue mb-2">Directives pour une bonne réponse</h3>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Soyez clair, concis et constructif</li>
                        <li>• Apportez une réelle valeur ajoutée</li>
                        <li>• Respectez un ton professionnel et bienveillant</li>
                        <li>• Si nécessaire, proposez des ressources ou contacts supplémentaires</li>
                        <li>• Vérifiez que votre réponse est complète avant de valider</li>
                    </ul>
                </div>

                <!-- Previous Answer (if exists) -->
                @if($question->answer)
                    <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-lg">
                        <h3 class="text-sm font-semibold text-yellow-800 mb-2">Réponse précédente</h3>
                        <p class="text-sm text-gray-700">{{ $question->answer }}</p>
                        <p class="text-xs text-gray-500 mt-2">
                            Répondue par: {{ $question->answeredBy->name }} le {{ $question->answered_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                @endif
            </div>

            <!-- Actions -->
            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.questions') }}" 
                    class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Annuler
                </a>
                <button type="submit" 
                    class="px-6 py-2 primary-green text-white rounded-lg hover-green transition">
                    {{ $question->answer ? 'Mettre à jour la réponse' : 'Envoyer la réponse' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
