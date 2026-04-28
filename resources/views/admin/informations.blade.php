@extends('layouts.app')

@section('title', 'Gestion des Informations - CEMS')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-blue mb-2">Gestion des Informations</h1>
            <p class="text-gray-600">Publiez et gérez les informations destinées aux membres</p>
        </div>
        <div class="flex space-x-4">
            <a href="{{ route('admin.informations.create') }}" class="primary-green text-white px-4 py-2 rounded-lg hover-green transition">
                + Nouvelle Information
            </a>
            <a href="{{ route('admin.dashboard') }}" class="text-blue hover:underline">
                ← Tableau de bord
            </a>
        </div>
    </div>

    <!-- Informations Table -->
    @if($informations->count() > 0)
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date de publication</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date de création</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($informations as $information)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $information->title }}</div>
                                        <div class="text-sm text-gray-500">{{ Str::limit($information->content, 100) }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $information->published ? 'bg-green text-white' : 'bg-yellow text-white' }}">
                                        {{ $information->published ? 'Publié' : 'Brouillon' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $information->published_at ? $information->published_at->format('d/m/Y H:i') : 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $information->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('admin.informations.edit', $information->id) }}" 
                                       class="text-blue hover:text-blue-900 mr-3">
                                        Modifier
                                    </a>
                                    <form action="{{ route('admin.informations.delete', $information->id) }}" 
                                          method="POST" class="inline"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette information ?')">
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">Aucune information publiée</h3>
            <p class="text-gray-500 mb-6">Commencez par créer votre première information</p>
            <a href="{{ route('admin.informations.create') }}" 
               class="primary-green text-white px-6 py-3 rounded-lg hover-green transition inline-block">
                Créer une Information
            </a>
        </div>
    @endif
</div>
@endsection
