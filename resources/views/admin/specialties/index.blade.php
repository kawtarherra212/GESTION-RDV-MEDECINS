<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestion des Spécialités') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Add New Specialty -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Ajouter une Spécialité</h3>
                    <form action="{{ route('admin.specialties.store') }}" method="POST" class="flex gap-4">
                        @csrf
                        <input type="text" name="name" placeholder="Nom de la spécialité (ex: Cardiologie)" required class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Ajouter
                        </button>
                    </form>
                </div>
            </div>

            <!-- List Specialties -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Liste des Spécialités</h3>
                    <ul class="divide-y divide-gray-200">
                        @foreach($specialties as $specialty)
                            <li class="py-3 flex justify-between items-center">
                                <span class="text-gray-900">{{ $specialty->name }}</span>
                                <form action="{{ route('admin.specialties.destroy', $specialty->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700">Supprimer</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">&larr; Retour au tableau de bord</a>
            </div>
        </div>
    </div>
</x-app-layout>
