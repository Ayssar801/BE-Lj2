<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Wijzig Leveranciergegevens
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('leveranciers.update', $leverancier->LeverancierId) }}">
                    @csrf
                    @method('PATCH')

                    <table class="w-full border-collapse border border-gray-300">
                        <tbody>
                        @foreach ($velden as $veld)
                                <tr class="border-b border-gray-300 last:border-b-0">
                                    <th scope="row" class="w-1/2 border-r border-gray-300 bg-white px-4 py-3 text-left font-medium text-gray-700">
                                        <label for="{{ $veld['naam'] }}">{{ $veld['label'] }}</label>
                                    </th>
                                    <td class="px-4 py-3">
                                        <input id="{{ $veld['naam'] }}" name="{{ $veld['naam'] }}" type="text" value="{{ old($veld['naam'], $veld['waarde']) }}"
                                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @error($veld['naam'])
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    </td>
                                </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <div class="mt-6 flex flex-wrap justify-between gap-3">
                        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                            Sla op
                        </button>
                        <div class="flex gap-3">
                            <a href="{{ route('leveranciers.show', $leverancier->LeverancierId) }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Terug
                            </a>
                            <a href="{{ route('dashboard') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Home
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
