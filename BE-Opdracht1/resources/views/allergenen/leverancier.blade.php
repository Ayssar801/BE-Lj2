<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Overzicht leverancier gegevens
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <p class="mb-4 text-gray-700">Product: {{ $product->Naam }}</p>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="border border-gray-300 px-4 py-3 text-left">Naam leverancier</th>
                                <th scope="col" class="border border-gray-300 px-4 py-3 text-left">Contactpersoon</th>
                                <th scope="col" class="border border-gray-300 px-4 py-3 text-left">Mobiel</th>
                                <th scope="col" class="border border-gray-300 px-4 py-3 text-left">Stad</th>
                                <th scope="col" class="border border-gray-300 px-4 py-3 text-left">Straat</th>
                                <th scope="col" class="border border-gray-300 px-4 py-3 text-left">Huisnummer</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($leverancier)
                                <tr>
                                    <td class="px-4 py-3">{{ $leverancier->Naam }}</td>
                                    <td class="px-4 py-3">{{ $leverancier->ContactPersoon }}</td>
                                    <td class="px-4 py-3">{{ $leverancier->Mobiel }}</td>
                                    @if ($leverancier->Stad === null)
                                        <td colspan="3" class="px-4 py-3">Er zijn geen adresgegevens bekend.</td>
                                    @else
                                        <td class="px-4 py-3">{{ $leverancier->Stad }}</td>
                                        <td class="px-4 py-3">{{ $leverancier->Straat }}</td>
                                        <td class="px-4 py-3">{{ $leverancier->Huisnummer }}</td>
                                    @endif
                                </tr>
                            @else
                                <tr>
                                    <td colspan="6" class="px-4 py-3">Er is geen leverancier voor dit product bekend.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('allergenen.index') }}"
                   class="mt-6 inline-flex rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Terug naar Overzicht Allergenen
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
