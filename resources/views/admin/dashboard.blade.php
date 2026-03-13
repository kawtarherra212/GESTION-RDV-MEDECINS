<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
           
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-gray-500">Patients</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $stats['patients'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-gray-500">Médecins</p>
                    <p class="text-3xl font-bold text-green-600">{{ $stats['doctors'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-gray-500">Rendez-vous</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ $stats['appointments'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-gray-500">Spécialités</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $stats['specialties'] }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Quick Actions -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Gestion</h3>
                    <div class="flex flex-col gap-4">
                        <a href="{{ route('admin.doctors.index') }}" class="flex items-center justify-between p-4 border rounded hover:bg-gray-50">
                            <span class="font-medium">Gérer les Médecins</span>
                            <span class="text-blue-600">&rarr;</span>
                        </a>
                        <a href="{{ route('admin.specialties.index') }}" class="flex items-center justify-between p-4 border rounded hover:bg-gray-50">
                            <span class="font-medium">Gérer les Spécialités</span>
                            <span class="text-blue-600">&rarr;</span>
                        </a>
                         <a href="{{ route('admin.patients.index') }}" class="flex items-center justify-between p-4 border rounded hover:bg-gray-50">
                            <span class="font-medium">Voir les Patients</span>
                            <span class="text-blue-600">&rarr;</span>
                        </a>
                        <a href="{{ route('admin.appointments.index') }}" class="flex items-center justify-between p-4 border rounded hover:bg-gray-50">
                            <span class="font-medium">Tous les Rendez-vous</span>
                            <span class="text-blue-600">&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Recent Appointments -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Derniers Rendez-vous</h3>
                    <ul class="divide-y divide-gray-200">
                        @foreach($recent_appointments as $appointment)
                            <li class="py-3">
                                <div class="flex justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $appointment->patient->name }}</p>
                                        <p class="text-xs text-gray-500">avec Dr. {{ $appointment->doctor->user->name }}</p>
                                    </div>
                                    <div class="text-right">
                                       <p class="text-sm text-gray-900">
    @if($appointment->slot)
        {{ \Carbon\Carbon::parse($appointment->slot->date)->format('d/m') }}
    @else
        <span class="text-red-500">Date?</span>
    @endif
</p>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            {{ $appointment->status }}
                                        </span>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
