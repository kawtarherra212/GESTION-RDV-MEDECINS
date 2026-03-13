<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Espace Médecin') }} - {{ $doctor->user->name }}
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
                                    {{ substr($doctor->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">Dr. {{ $doctor->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $doctor->specialty->name }}</p>
                                </div>
                            </div>
                        </div>
                        <nav class="p-2 space-y-1">
                            <a href="#" onclick="showSection('dashboard')" class="flex items-center space-x-3 px-4 py-3 bg-blue-50 text-blue-600 rounded-md transition" id="nav-dashboard">
                                <span class="text-xl">📊</span>
                                <span class="font-medium">Vue d'ensemble</span>
                            </a>
                            
                            <a href="#" onclick="showSection('slots')" class="flex items-center space-x-3 px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-md transition" id="nav-slots">
                                <span class="text-xl">📅</span>
                                <span class="font-medium">Gérer mes Créneaux</span>
                            </a>

                            <a href="#" onclick="showSection('appointments')" class="flex items-center space-x-3 px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-md transition" id="nav-appointments">
                                <span class="text-xl">📋</span>
                                <span class="font-medium">Mes Rendez-vous</span>
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="block mt-4 border-t pt-2">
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
                    <!-- Messages -->
                    @if(session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    <!-- Section: Dashboard / Vue d'ensemble -->
                    <div id="section-dashboard" class="space-y-6 {{ request()->get('section') === 'dashboard' ? '' : 'hidden' }}">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                                <div class="text-gray-500 text-sm font-medium uppercase">Rendez-vous aujourd'hui</div>
                                <div class="mt-2 text-3xl font-bold text-gray-900">
                                    {{ $appointments->where('status', 'confirmed')->filter(function($a) { 
                                        return $a->slot && \Carbon\Carbon::parse($a->slot->date)->isToday(); 
                                    })->count() }}
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                                <div class="text-gray-500 text-sm font-medium uppercase">Total Patients</div>
                                <div class="mt-2 text-3xl font-bold text-blue-600">
                                    {{ $appointments->unique('patient_id')->count() }}
                                </div>
                            </div>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                                <div class="text-gray-500 text-sm font-medium uppercase">Créneaux Libres</div>
                                <div class="mt-2 text-3xl font-bold text-green-600">
                                    {{ $slots->where('is_available', true)->count() }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section: Gestion des Créneaux -->
                    <div id="section-slots" class="hidden bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">Gérer mes disponibilités</h3>
                            
                            <!-- Formulaire Ajout Créneau -->
                            <div class="bg-blue-50 p-4 rounded-lg mb-8 border border-blue-100">
                                <h4 class="font-semibold text-blue-800 mb-3">Ajouter un nouveau créneau</h4>
                                <form action="{{ route('doctor.slots.store') }}" method="POST" class="flex flex-wrap gap-4 items-end">
                                    @csrf
                                    <div>
                                        <label for="date" class="block text-sm font-medium text-gray-700">Date</label>
                                        <input type="date" name="date" id="date" required min="{{ date('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label for="start_time" class="block text-sm font-medium text-gray-700">Début</label>
                                        <input type="time" name="start_time" id="start_time" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label for="end_time" class="block text-sm font-medium text-gray-700">Fin</label>
                                        <input type="time" name="end_time" id="end_time" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow transition">
                                        + Ajouter
                                    </button>
                                </form>
                            </div>
                            <!-- Liste des Créneaux -->
                            <h4 class="font-semibold text-gray-900 mb-3">Créneaux existants</h4>
                            @if($slots->isEmpty())
                                <p class="text-gray-500 italic">Aucun créneau défini pour le moment.</p>
                            @else
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    @foreach($slots as $slot)
                                        <div class="border rounded-lg p-3 flex justify-between items-center transition hover:shadow-sm {{ $slot->is_available ? 'bg-white border-green-200 shadow-sm' : 'bg-gray-50 border-gray-200' }}">
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <span class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($slot->date)->format('d/m/Y') }}</span>
                                                    @if(!$slot->is_available)
                                                        <span class="px-1.5 py-0.5 rounded text-xs bg-gray-200 text-gray-600">Réservé</span>
                                                    @endif
                                                </div>
                                                <p class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}</p>
                                            </div>
                                            
                                            @if($slot->is_available || \Carbon\Carbon::parse($slot->date)->isPast())
                                                <form action="{{ route('doctor.slots.destroy', $slot->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce créneau ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 p-1 hover:bg-red-50 rounded" title="Supprimer">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Section: Mes Rendez-vous (Améliorée) -->
                    <div id="section-appointments" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">Gestion des Rendez-vous</h3>
                            
                            @php
                                $validAppointments = $appointments->filter(fn($a) => $a->slot);
                            @endphp

                            @if($validAppointments->isEmpty())
                                <div class="text-center py-10 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                                    <p class="text-gray-500">Vous n'avez aucun rendez-vous pour le moment.</p>
                                </div>
                            @else
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Heure</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($validAppointments as $appointment)
                                                <tr class="hover:bg-gray-50 transition">
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <div class="text-sm font-semibold text-gray-900">
                                                            {{ \Carbon\Carbon::parse($appointment->slot->date)->format('d/m/Y') }}
                                                        </div>
                                                        <div class="text-sm text-blue-600 font-medium">
                                                            {{ \Carbon\Carbon::parse($appointment->slot->start_time)->format('H:i') }}
                                                        </div>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <div class="text-sm font-semibold text-gray-900">{{ $appointment->patient->name }}</div>
                                                        <div class="text-xs text-gray-500">{{ $appointment->patient->email }}</div>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                            {{ $appointment->status === 'confirmed' ? 'bg-green-100 text-green-800' : '' }}
                                                            {{ $appointment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                            {{ $appointment->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                                            {{ $appointment->status === 'completed' ? 'bg-gray-100 text-gray-800' : '' }}">
                                                            
                                                            @switch($appointment->status)
                                                                @case('confirmed') Confirmé @break
                                                                @case('cancelled') Annulé @break
                                                                @case('completed') Terminé @break
                                                                @default En attente
                                                            @endswitch
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                        @if($appointment->status === 'pending')
                                                            <div class="flex justify-end gap-2">
                                                                <form action="{{ route('doctor.appointments.update', $appointment->id) }}" method="POST" class="inline">
                                                                    @csrf @method('PATCH')
                                                                    <input type="hidden" name="status" value="confirmed">
                                                                    <button type="submit" class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-3 py-1 rounded-md transition font-medium">✓ Confirmer</button>
                                                                </form>
                                                                <form action="{{ route('doctor.appointments.update', $appointment->id) }}" method="POST" class="inline">
                                                                    @csrf @method('PATCH')
                                                                    <input type="hidden" name="status" value="cancelled">
                                                                    <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1 rounded-md transition font-medium" onclick="return confirm('Refuser ce RDV ?')">✗ Refuser</button>
                                                                </form>
                                                            </div>
                                                        @elseif($appointment->status === 'confirmed')
                                                            <div class="flex justify-end gap-2">
                                                                <form action="{{ route('doctor.appointments.update', $appointment->id) }}" method="POST" class="inline">
                                                                    @csrf @method('PATCH')
                                                                    <input type="hidden" name="status" value="completed">
                                                                    <button type="submit" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded-md transition font-medium">✓ Terminer</button>
                                                                </form>
                                                                <form action="{{ route('doctor.appointments.update', $appointment->id) }}" method="POST" class="inline">
                                                                    @csrf @method('PATCH')
                                                                    <input type="hidden" name="status" value="cancelled">
                                                                    <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1 rounded-md transition font-medium" onclick="return confirm('Annuler ce RDV confirmé ?')">✗ Annuler</button>
                                                                </form>
                                                            </div>
                                                        @else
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

    <script>
        function showSection(sectionName) {
            // Cacher toutes les sections
            document.getElementById('section-dashboard').classList.add('hidden');
            document.getElementById('section-slots').classList.add('hidden');
            document.getElementById('section-appointments').classList.add('hidden');
            
            // Afficher la section choisie
            document.getElementById('section-' + sectionName).classList.remove('hidden');

            // Réinitialiser les styles de navigation
            const navs = ['dashboard', 'slots', 'appointments'];
            navs.forEach(nav => {
                const el = document.getElementById('nav-' + nav);
                el.classList.remove('bg-blue-50', 'text-blue-600');
                el.classList.add('text-gray-600', 'hover:bg-gray-50', 'hover:text-blue-600');
            });

            // Mettre en surbrillance l'onglet actif
            const activeNav = document.getElementById('nav-' + sectionName);
            activeNav.classList.remove('text-gray-600', 'hover:bg-gray-50', 'hover:text-blue-600');
            activeNav.classList.add('bg-blue-50', 'text-blue-600');
        }
    </script>
</x-app-layout>