@extends('layouts.app')

@section('title', 'Modifier Étudiant - CEMS')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-blue mb-2">Modifier l'Étudiant</h1>
            <p class="text-gray-600">Mettez à jour les informations de l'étudiant</p>
        </div>
        <a href="{{ route('admin.students') }}" class="text-blue hover:underline">
            ← Retour à la liste
        </a>
    </div>

    <!-- Edit Form -->
    <div class="bg-white rounded-lg shadow-lg p-6">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nom -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom complet *
                    </label>
                    <input type="text" id="name" name="name" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue"
                        value="{{ old('name', $student->name) }}">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email *
                    </label>
                    <input type="email" id="email" name="email" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue"
                        value="{{ old('email', $student->email) }}">
                </div>

                <!-- Téléphone -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                        Téléphone
                    </label>
                    <input type="tel" id="phone" name="phone"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue"
                        value="{{ old('phone', $student->phone) }}">
                </div>

                <!-- Université -->
                <div>
                    <label for="university" class="block text-sm font-medium text-gray-700 mb-2">
                        Université
                    </label>
                    <input type="text" id="university" name="university"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue"
                        value="{{ old('university', $student->university) }}">
                </div>

                <!-- Filière -->
                <div>
                    <label for="major" class="block text-sm font-medium text-gray-700 mb-2">
                        Filière
                    </label>
                    <select id="major" name="major"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue">
                        <option value="">Sélectionner...</option>
                        <option value="Informatique" {{ old('major', $student->major) == 'Informatique' ? 'selected' : '' }}>Informatique</option>
                        <option value="Gestion" {{ old('major', $student->major) == 'Gestion' ? 'selected' : '' }}>Gestion</option>
                        <option value="Économie" {{ old('major', $student->major) == 'Économie' ? 'selected' : '' }}>Économie</option>
                        <option value="Droit" {{ old('major', $student->major) == 'Droit' ? 'selected' : '' }}>Droit</option>
                        <option value="Médecine" {{ old('major', $student->major) == 'Médecine' ? 'selected' : '' }}>Médecine</option>
                        <option value="Pharmacie" {{ old('major', $student->major) == 'Pharmacie' ? 'selected' : '' }}>Pharmacie</option>
                        <option value="Sciences" {{ old('major', $student->major) == 'Sciences' ? 'selected' : '' }}>Sciences</option>
                        <option value="Lettres" {{ old('major', $student->major) == 'Lettres' ? 'selected' : '' }}>Lettres</option>
                        <option value="Langues" {{ old('major', $student->major) == 'Langues' ? 'selected' : '' }}>Langues</option>
                        <option value="Ingénierie" {{ old('major', $student->major) == 'Ingénierie' ? 'selected' : '' }}>Ingénierie</option>
                        <option value="Agronomie" {{ old('major', $student->major) == 'Agronomie' ? 'selected' : '' }}>Agronomie</option>
                        <option value="Autre" {{ old('major', $student->major) == 'Autre' ? 'selected' : '' }}>Autre</option>
                    </select>
                </div>

                <!-- Niveau d'études -->
                <div>
                    <label for="study_level" class="block text-sm font-medium text-gray-700 mb-2">
                        Niveau d'études
                    </label>
                    <select id="study_level" name="study_level"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue">
                        <option value="">Sélectionner...</option>
                        <option value="Licence 1" {{ old('study_level', $student->study_level) == 'Licence 1' ? 'selected' : '' }}>Licence 1</option>
                        <option value="Licence 2" {{ old('study_level', $student->study_level) == 'Licence 2' ? 'selected' : '' }}>Licence 2</option>
                        <option value="Licence 3" {{ old('study_level', $student->study_level) == 'Licence 3' ? 'selected' : '' }}>Licence 3</option>
                        <option value="Master 1" {{ old('study_level', $student->study_level) == 'Master 1' ? 'selected' : '' }}>Master 1</option>
                        <option value="Master 2" {{ old('study_level', $student->study_level) == 'Master 2' ? 'selected' : '' }}>Master 2</option>
                        <option value="Doctorat" {{ old('study_level', $student->study_level) == 'Doctorat' ? 'selected' : '' }}>Doctorat</option>
                    </select>
                </div>

                <!-- Adresse -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                        Adresse
                    </label>
                    <input type="text" id="address" name="address"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue"
                        value="{{ old('address', $student->address) }}">
                </div>

                <!-- Statut -->
                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" 
                            {{ old('is_active', $student->is_active) ? 'checked' : '' }}
                            class="mr-2">
                        <span class="text-sm font-medium text-gray-700">Compte actif</span>
                    </label>
                </div>
            </div>

            <!-- Informations supplémentaires -->
            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                <h3 class="text-sm font-semibold text-gray-700 mb-2">Informations système</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                    <div>
                        <span class="font-medium">ID:</span> {{ $student->id }}
                    </div>
                    <div>
                        <span class="font-medium">Filière:</span> {{ $student->major ?? 'N/A' }}
                    </div>
                    <div>
                        <span class="font-medium">Date d'inscription:</span> {{ $student->created_at->format('d/m/Y H:i') }}
                    </div>
                    <div>
                        <span class="font-medium">Dernière mise à jour:</span> {{ $student->updated_at->format('d/m/Y H:i') }}
                    </div>
                    <div>
                        <span class="font-medium">Email vérifié:</span> 
                        {{ $student->email_verified_at ? 'Oui (' . $student->email_verified_at->format('d/m/Y') . ')' : 'Non' }}
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.students') }}" 
                    class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Annuler
                </a>
                <button type="submit" 
                    class="px-6 py-2 primary-blue text-white rounded-lg hover-blue transition">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
