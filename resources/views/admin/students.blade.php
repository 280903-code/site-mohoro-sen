@extends('layouts.app')

@section('title', 'Gestion des Étudiants - CEMS')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-blue mb-2">Gestion des Étudiants</h1>
            <p class="text-gray-600">Consultez et modifiez les informations des étudiants inscrits</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-blue hover:underline">
            ← Retour au tableau de bord
        </a>
    </div>

    <!-- Students Table -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="p-6 border-b">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold text-blue">Liste des Étudiants ({{ $students->count() }})</h2>
                <div class="flex items-center space-x-2">
                    <input type="text" placeholder="Rechercher..." class="px-4 py-2 border rounded-lg focus:outline-none focus:border-blue">
                    <button class="bg-blue text-white px-4 py-2 rounded-lg hover-blue transition">
                        Rechercher
                    </button>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Téléphone</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Université</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date d'inscription</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($students as $student)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-blue-light flex items-center justify-center">
                                            <span class="text-blue font-semibold">{{ substr($student->name, 0, 1) }}</span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $student->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $student->study_level ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $student->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $student->phone ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $student->university ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $student->is_active ? 'bg-green text-white' : 'bg-red text-white' }}">
                                    {{ $student->is_active ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $student->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('admin.students.edit', $student->id) }}" class="text-blue hover:text-blue-900 mr-3">
                                    Modifier
                                </a>
                                <button onclick="confirmDelete({{ $student->id }})" class="text-red hover:text-red-900">
                                    Supprimer
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                Aucun étudiant trouvé
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($students->count() > 10)
            <div class="p-6 border-t">
                <div class="flex justify-between items-center">
                    <div class="text-sm text-gray-700">
                        Affichage de 1 à {{ min(10, $students->count()) }} sur {{ $students->count() }} résultats
                    </div>
                    <div class="flex space-x-2">
                        <button class="px-3 py-1 border rounded hover:bg-gray-50">Précédent</button>
                        <button class="px-3 py-1 bg-blue text-white rounded">1</button>
                        <button class="px-3 py-1 border rounded hover:bg-gray-50">Suivant</button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function confirmDelete(studentId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')) {
        // Implémenter la suppression
        console.log('Supprimer étudiant:', studentId);
    }
}
</script>
@endsection
