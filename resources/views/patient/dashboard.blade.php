<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Espace Patient') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                
                <!-- Sidebar Menu -->
                <div class="md:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-4 bg-blue-50 border-b border-blue-100">
                            <div class="flex items-center space-x-3">
                                <div class="bg-blue-600 text-white rounded-full h-10 w-10 flex items-center justify-center font-bold text-xl">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500">Patient</p>
                                </div>
                            </div>
                        </div>
                        <nav class="p-2 space-y-1">
                            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-md transition">
                                <span class="text-xl">👤</span>
                                <span class="font-medium">Mon Profil</span>
                            </a>
                            
                            <a href="/" class="flex items-center space-x-3 px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-md transition">
                                <span class="text-xl">📅</span>
                                <span class="font-medium">Prendre un RDV</span>
                            </a>

                            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 bg-blue-50 text-blue-600 rounded-md transition">
                                <span class="text-xl">📋</span>
                                <span class="font-medium">Mes Rendez-vous</span>
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="block">
                                @csrf
                                <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-md transition text-left">
                                    <span class="text-xl">🚪</span>
                                    <span class="font-medium">Déconnexion</span>
                                </button>
                            </form>
                        </nav>
                    </div>
                </div>

                <!-- Main Content Area -->
                <div class="md:col-span-3">
                    <!-- Message de succès -->
                    @if(session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-lg font-bold text-gray-900">Mes Rendez-vous</h3>
                                <a href="/" class="text-sm bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 transition">
                                    + Nouveau RDV
                                </a>
                            </div>

                            @if($appointments->isEmpty())
                                <div class="text-center py-10 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                                    <p class="text-gray-500 mb-4">Vous n'avez aucun rendez-vous pour le moment.</p>
                                    <a href="/" class="text-blue-600 hover:text-blue-800 font-medium hover:underline">Trouver un médecin et prendre RDV &rarr;</a>
                                </div>
                            @else
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Heure</th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Médecin</th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($appointments as $appointment)
                                                <tr>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <div class="text-sm font-bold text-gray-900">
                                                            {{ \Carbon\Carbon::parse($appointment->slot->date)->format('d/m/Y') }}
                                                        </div>
                                                        <div class="text-sm text-blue-600">
                                                            {{ \Carbon\Carbon::parse($appointment->slot->start_time)->format('H:i') }}
                                                        </div>
                                                    </td> 
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <div class="text-sm font-medium text-gray-900">Dr. {{ $appointment->doctor->user->name }}</div>
                                                        <div class="text-xs text-gray-500">{{ $appointment->doctor->specialty->name }}</div>
                                                        <div class="text-xs text-gray-400">{{ $appointment->doctor->clinic_name }}</div>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                            {{ $appointment->status === 'confirmed' ? 'bg-green-100 text-green-800' : '' }}
                                                            {{ $appointment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                            {{ $appointment->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                                            {{ $appointment->status === 'completed' ? 'bg-gray-100 text-gray-800' : '' }}">
                                                            @switch($appointment->status)
                                                                @case('confirmed') Confirmé @break
                                                                @case('cancelled')
                                                                    @if($appointment->cancelled_by === 'patient')
                                                                       Annulé (par vous)
                                                                    @elseif($appointment->cancelled_by === 'doctor')
                                                                       Annulé (par le médecin)
                                                                    @else
                                                                       Annulé
                                                                    @endif 
                                                                    @break
                                                                @case('completed') Terminé @break
                                                                @default En attente
                                                            @endswitch
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                        @if(in_array($appointment->status, ['pending', 'confirmed']))
                                                            <form action="{{ route('appointments.cancel', $appointment->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous ?');">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 px-3 py-1 rounded transition">Annuler</button>
                                                            </form>
                                                        @endif
                                                        @if($appointment->status === 'cancelled')
                                                            <span class="text-gray-400">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
