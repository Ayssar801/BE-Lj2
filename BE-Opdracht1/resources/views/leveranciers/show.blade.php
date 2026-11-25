<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Leverancier Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                @if (session('success'))
                    <div role="status" class="mb-5 rounded-md bg-green-50 p-4 text-green-800">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div role="alert" class="mb-5 rounded-md bg-red-50 p-4 text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                <table class="w-full border-collapse border border-gray-300">
                    <tbody>
                        <tr class="border-b border-gray-300">
                            <th scope="row" class="w-1/2 border-r border-gray-300 bg-white px-4 py-3 text-left font-medium">Naam</th>
                            <td class="px-4 py-3">{{ $leverancier->Naam }}</td>
                        </tr>
                        <tr class="border-b border-gray-300">
                            <th scope="row" class="w-1/2 border-r border-gray-300 bg-white px-4 py-3 text-left font-medium">Contactpersoon</th>
                            <td class="px-4 py-3">{{ $leverancier->ContactPersoon }}</td>
                        </tr>
                        <tr class="border-b border-gray-300">
                            <th scope="row" class="w-1/2 border-r border-gray-300 bg-white px-4 py-3 text-left font-medium">Leveranciersnummer</th>
                            <td class="px-4 py-3">{{ $leverancier->LeverancierNummer }}</td>
                        </tr>
                        <tr class="border-b border-gray-300">
                            <th scope="row" class="w-1/2 border-r border-gray-300 bg-white px-4 py-3 text-left font-medium">Mobiel</th>
                            <td class="px-4 py-3">{{ $leverancier->Mobiel }}</td>
                        </tr>
                        <tr class="border-b border-gray-300">
                            <th scope="row" class="w-1/2 border-r border-gray-300 bg-white px-4 py-3 text-left font-medium">Straatnaam</th>
                            <td class="px-4 py-3">{{ $contactgegevens['Straat'] }}</td>
                        </tr>
                        <tr class="border-b border-gray-300">
                            <th scope="row" class="w-1/2 border-r border-gray-300 bg-white px-4 py-3 text-left font-medium">Huisnummer</th>
                            <td class="px-4 py-3">{{ $contactgegevens['Huisnummer'] }}</td>
                        </tr>
                        <tr class="border-b border-gray-300">
                            <th scope="row" class="w-1/2 border-r border-gray-300 bg-white px-4 py-3 text-left font-medium">Postcode</th>
                            <td class="px-4 py-3">{{ $contactgegevens['Postcode'] }}</td>
                        </tr>
                        <tr>
                            <th scope="row" class="w-1/2 border-r border-gray-300 bg-white px-4 py-3 text-left font-medium">Stad</th>
                            <td class="px-4 py-3">{{ $contactgegevens['Stad'] }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="mt-6 flex flex-wrap justify-between gap-3">
                    <a href="{{ route('leveranciers.edit', $leverancier->LeverancierId) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                        Wijzig
                    </a>
                    <div class="flex gap-3">
                        <a href="{{ route('leveranciers.wijzigen.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Terug
                        </a>
                        <a href="{{ route('dashboard') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (session('auto_redirect'))
        <script>
            window.setTimeout(() => {
                window.location.href = @json(route('leveranciers.show', $leverancier->LeverancierId));
            }, 3000);
        </script>
    @endif
</x-app-layout>
