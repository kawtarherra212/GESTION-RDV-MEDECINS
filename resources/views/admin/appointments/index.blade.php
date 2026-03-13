<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestion des Rendez-vous') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Tous les Rendez-vous</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Médecin</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($appointments as $appointment)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
    @if($appointment->slot)
        {{ \Carbon\Carbon::parse($appointment->slot->date)->format('d/m/Y') }}
    @else
        <span class="text-red-500">Date indisponible</span>
    @endif
</div>
<div class="text-xs text-gray-500">
    @if($appointment->slot)
        {{ \Carbon\Carbon::parse($appointment->slot->start_time)->format('H:i') }}
    @else
        <span class="text-red-500">Heure ?</span>
    @endif
</div>   </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $appointment->patient->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Dr. {{ $appointment->doctor->user->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                         <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $appointment->status === 'confirmed' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $appointment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $appointment->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                            {{ $appointment->status === 'completed' ? 'bg-gray-100 text-gray-800' : '' }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <div class="mt-4">
                        {{ $appointments->links() }}
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">&larr; Retour au tableau de bord</a>
            </div>
        </div>
    </div>
</x-app-layout>
