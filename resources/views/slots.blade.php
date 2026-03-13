<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disponibilités - Dr. {{ $doctor->user->name }} | MediCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <nav class="bg-white shadow-sm mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="/" class="text-2xl font-bold text-blue-600">MediCare</a>
                <a href="{{ route('dashboard') }}" class="text-sm text-gray-700 hover:text-blue-600">Mon Tableau de bord</a>
            </div>
        </nav>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
                <div class="p-6 border-b border-gray-200">
                    <h1 class="text-2xl font-bold text-gray-900">Dr. {{ $doctor->user->name }}</h1>
                    <p class="text-blue-600">{{ $doctor->specialty->name }}</p>
                    <p class="text-gray-500 mt-2">{{ $doctor->clinic_name }} - {{ $doctor->city }}</p>
                </div>
            </div>

            <h2 class="text-xl font-semibold text-gray-800 mb-4">Créneaux disponibles</h2>

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @if($slots->isEmpty())
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <!-- Heroicon name: solid/exclamation -->
                            <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                Aucun créneau disponible pour le moment.
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($slots as $slot)
                        <div class="bg-white border rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="text-center mb-4">
                                <p class="text-lg font-semibold text-gray-800">{{ \Carbon\Carbon::parse($slot->date)->format('d/m/Y') }}</p>
                                <p class="text-blue-600 font-bold">{{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}</p>
                            </div>
                            
                            <form action="{{ route('appointments.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="slot_id" value="{{ $slot->id }}">
                                <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                                
                                <button type="submit" class="w-full bg-blue-600 text-white font-medium py-2 px-4 rounded hover:bg-blue-700 transition duration-300">
                                    Réserver
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
            
            <div class="mt-8">
                <a href="{{ route('specialties.doctors', $doctor->specialty_id) }}" class="text-gray-600 hover:text-gray-900">&larr; Retour aux médecins</a>
            </div>
        </div>
    </div>
</body>
</html>
