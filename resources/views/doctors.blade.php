<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Médecins - {{ $specialty->name }} | MediCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; }
    </style>
</head>
<body>
    <div class="min-h-screen bg-gray-50">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="flex-shrink-0 flex items-center">
                            <a href="/" class="text-2xl font-bold text-blue-600">MediCare</a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <a href="/" class="text-blue-500 hover:text-blue-700 mb-4 inline-block">&larr; Retour à l'accueil</a>
                <h1 class="text-3xl font-bold text-gray-900">Médecins Spécialistes : {{ $specialty->name }}</h1>
                <p class="mt-2 text-gray-600">Sélectionnez un médecin pour voir ses disponibilités.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($doctors as $doctor)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 text-xl font-bold">
                                    {{ substr($doctor->user->name, 0, 1) }}
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Dr. {{ $doctor->user->name }}</h3>
                                    <p class="text-sm text-gray-500">{{ $doctor->specialty->name }}</p>
                                </div>
                            </div>
                            
                            <div class="space-y-2 text-sm text-gray-600 mb-6">
                                <p class="flex items-center"><span class="mr-2">📍</span> {{ $doctor->city }}, {{ $doctor->address }}</p>
                                <p class="flex items-center"><span class="mr-2">🏥</span> {{ $doctor->clinic_name }}</p>
                                <p class="flex items-center"><span class="mr-2">📞</span> {{ $doctor->phone }}</p>
                            </div>

                            <a href="{{ route('doctors.slots', $doctor->id) }}" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-300">
                                Voir les créneaux disponibles
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <p class="text-gray-500 text-lg">Aucun médecin trouvé pour cette spécialité.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</body>
</html>
