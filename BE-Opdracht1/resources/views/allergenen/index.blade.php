<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Overzicht Allergenen
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="GET" action="{{ route('allergenen.index') }}" class="mb-6 flex flex-wrap items-end gap-4">
                    <div>
                        <label for="allergeen" class="block text-sm font-medium text-gray-700">Allergeen</label>
                        <select id="allergeen" name="allergeen" class="mt-1 block h-10 w-64 rounded-md border-gray-300 shadow-sm">
                            <option value="">Alle allergenen</option>
                            @foreach ($allergenen as $allergeen)
                                <option value="{{ $allergeen->AllergeenId }}" @selected($geselecteerdAllergeen === $allergeen->AllergeenId)>
                                    {{ $allergeen->Naam }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="pt-6">
                        <x-primary-button class="h-10 w-64 justify-center">Maak selectie</x-primary-button>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="border border-gray-300 px-4 py-3 text-left">Naam product</th>
                                <th scope="col" class="border border-gray-300 px-4 py-3 text-left">Naam allergeen</th>
                                <th scope="col" class="border border-gray-300 px-4 py-3 text-left">Omschrijving</th>
                                <th scope="col" class="border border-gray-300 px-4 py-3 text-left">Aantal aanwezig</th>
                                <th scope="col" class="border border-gray-300 px-4 py-3 text-left">Info</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($producten as $product)
                                <tr class="border-b border-gray-200">
                                    <td class="px-4 py-3">{{ $product->ProductNaam }}</td>
                                    <td class="px-4 py-3">{{ $product->AllergeenNaam }}</td>
                                    <td class="px-4 py-3">{{ $product->Omschrijving }}</td>
                                    <td class="px-4 py-3">{{ $product->AantalAanwezig ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('allergenen.leverancier', $product->ProductId) }}"
                                           aria-label="Leveranciersgegevens van {{ $product->ProductNaam }}"
                                           class="font-semibold text-indigo-700 underline hover:text-indigo-900">?</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-600">
                                        Geen producten met dit allergeen gevonden.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $producten->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
