@extends('layouts.app')

@section('title', 'Gestion des Questions - CEMS')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-blue mb-2">Gestion des Questions Étudiants</h1>
            <p class="text-gray-600">Répondez aux questions des étudiants et gérez les demandes</p>
        </div>
        <div class="flex space-x-4">
            <a href="{{ route('admin.dashboard') }}" class="text-blue hover:underline">
                ← Tableau de bord
            </a>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
            <div class="text-3xl font-bold text-blue mb-2">{{ $questions->count() }}</div>
            <div class="text-gray-600 text-sm">Total Questions</div>
        </div>
        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
            <div class="text-3xl font-bold text-yellow mb-2">{{ $questions->where('status', 'en_attente')->count() }}</div>
            <div class="text-gray-600 text-sm">En Attente</div>
        </div>
        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
            <div class="text-3xl font-bold text-green mb-2">{{ $questions->where('status', 'repondu')->count() }}</div>
            <div class="text-gray-600 text-sm">Répondues</div>
        </div>
        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
            <div class="text-3xl font-bold text-red mb-2">{{ $questions->where('status', 'refuse')->count() }}</div>
            <div class="text-gray-600 text-sm">Refusées</div>
        </div>
    </div>

    <!-- Questions List -->
    @if($questions->count() > 0)
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Question</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Étudiant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($questions as $question)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $question->title }}</div>
                                        <div class="text-sm text-gray-500">{{ Str::limit($question->content, 100) }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-blue-light flex items-center justify-center">
                                                <span class="text-blue font-semibold">{{ substr($question->user->name, 0, 1) }}</span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $question->user->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $question->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $question->status == 'en_attente' ? 'bg-yellow text-white' : '' }}
                                        {{ $question->status == 'repondu' ? 'bg-green text-white' : '' }}
                                        {{ $question->status == 'refuse' ? 'bg-red text-white' : '' }}">
                                        {{ $question->status == 'en_attente' ? 'En attente' : '' }}
                                        {{ $question->status == 'repondu' ? 'Répondu' : '' }}
                                        {{ $question->status == 'refuse' ? 'Refusé' : '' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $question->created_at->format('d/m/Y H:i') }}
                                    @if($question->answered_at)
                                        <br><span class="text-xs">Réponse: {{ $question->answered_at->format('d/m/Y') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('admin.questions.answer', $question->id) }}" 
                                       class="text-blue hover:text-blue-900 mr-3">
                                        {{ $question->answer ? 'Voir/Modifier' : 'Répondre' }}
                                    </a>
                                    <form action="{{ route('admin.questions.delete', $question->id) }}" 
                                          method="POST" class="inline"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette question ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red hover:text-red-900">
                                            Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="text-center py-12 bg-white rounded-lg shadow-lg">
            <div class="text-gray-400 mb-4">
                <svg class="w-24 h-24 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">Aucune question pour le moment</h3>
            <p class="text-gray-500">Les étudiants commenceront à poser des questions bientôt.</p>
        </div>
    @endif
</div>
@endsection
