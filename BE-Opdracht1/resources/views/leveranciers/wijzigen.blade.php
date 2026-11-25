<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Overzicht leveranciers
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <div class="mb-6">
                    <p class="text-gray-700">Selecteer een leverancier om de gegevens te bekijken of te wijzigen.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 px-4 py-3 text-left font-semibold">Naam</th>
                                <th class="border border-gray-300 px-4 py-3 text-left font-semibold">Contactpersoon</th>
                                <th class="border border-gray-300 px-4 py-3 text-center font-semibold">Leveranciersnummer</th>
                                <th class="border border-gray-300 px-4 py-3 text-center font-semibold">Mobiel</th>
                                <th class="border border-gray-300 px-4 py-3 text-center font-semibold">Leverancier Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($leveranciers as $leverancier)
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-300 px-4 py-3 text-left">{{ $leverancier->Naam }}</td>
                                    <td class="border border-gray-300 px-4 py-3 text-left">{{ $leverancier->ContactPersoon }}</td>
                                    <td class="border border-gray-300 px-4 py-3 text-center">{{ $leverancier->LeverancierNummer }}</td>
                                    <td class="border border-gray-300 px-4 py-3 text-center">{{ $leverancier->Mobiel }}</td>
                                    <td class="border border-gray-300 px-4 py-3 text-center">
                                        <a href="{{ route('leveranciers.show', $leverancier->LeverancierId) }}"
                                           title="Details van {{ $leverancier->Naam }}"
                                           aria-label="Toon details van {{ $leverancier->Naam }}"
                                           class="inline-flex items-center justify-center rounded px-2 py-1 text-black hover:bg-gray-100">
                                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="m16.5 3.5 4 4L9 19l-5 1 1-5L16.5 3.5Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="m14 6 4 4" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="border border-gray-300 px-4 py-6 text-center text-gray-600">
                                        Er zijn geen actieve leveranciers gevonden.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 mr-8">
                    {{ $leveranciers->links() }}
                </div>

                <div class="mt-6 flex justify-end">
                    <a href="{{ route('dashboard') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
