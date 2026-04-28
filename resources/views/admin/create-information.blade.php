@extends('layouts.app')

@section('title', 'Créer une Information - CEMS')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-blue mb-2">Créer une Information</h1>
            <p class="text-gray-600">Rédigez une information pour les membres de l'association</p>
        </div>
        <a href="{{ route('admin.informations') }}" class="text-blue hover:underline">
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

        <form action="{{ route('admin.informations.store') }}" method="POST">
            @csrf

            <div class="space-y-6">
                <!-- Titre -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Titre de l'information *
                    </label>
                    <input type="text" id="title" name="title" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue"
                        placeholder="Ex: Réunion générale mensuelle"
                        value="{{ old('title') }}">
                </div>

                <!-- Contenu -->
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                        Contenu de l'information *
                    </label>
                    <textarea id="content" name="content" rows="10" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue"
                        placeholder="Rédigez ici le contenu détaillé de votre information...">{{ old('content') }}</textarea>
                </div>

                <!-- Publication -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="flex items-center">
                        <input type="checkbox" id="published" name="published" value="1" 
                               class="mr-3 h-4 w-4 text-blue focus:ring-blue border-gray-300 rounded">
                        <label for="published" class="text-sm font-medium text-gray-700">
                            Publier immédiatement
                        </label>
                    </div>
                    <p class="text-sm text-gray-500 mt-2 ml-7">
                        Si cette case est cochée, l'information sera visible par tous les membres dès sa création.
                        Sinon, elle sera enregistrée en tant que brouillon.
                    </p>
                </div>

                <!-- Aperçu -->
                <div class="border-t pt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Aperçu</h3>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-xl font-semibold text-blue mb-3" id="preview-title">
                            {{ old('title', 'Titre de l\'information') }}
                        </h4>
                        <div class="text-gray-600 whitespace-pre-wrap" id="preview-content">
                            {{ old('content', 'Contenu de l\'information s\'affichera ici...') }}
                        </div>
                        <div class="mt-4 text-sm text-gray-500">
                            Statut: <span id="preview-status" class="font-semibold">
                                {{ old('published') ? 'Publié' : 'Brouillon' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.informations') }}" 
                    class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Annuler
                </a>
                <button type="submit" 
                    class="px-6 py-2 primary-green text-white rounded-lg hover-green transition">
                    Créer l'Information
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Live preview
document.getElementById('title').addEventListener('input', function(e) {
    document.getElementById('preview-title').textContent = e.target.value || 'Titre de l\'information';
});

document.getElementById('content').addEventListener('input', function(e) {
    document.getElementById('preview-content').textContent = e.target.value || 'Contenu de l\'information s\'affichera ici...';
});

document.getElementById('published').addEventListener('change', function(e) {
    document.getElementById('preview-status').textContent = e.target.checked ? 'Publié' : 'Brouillon';
});
</script>
@endsection
