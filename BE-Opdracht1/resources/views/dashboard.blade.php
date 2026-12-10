<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="text-lg font-medium mb-4">
                        Je bent ingelogd als {{ auth()->user()->role->label() }}.
                    </p>
                    @if (auth()->user()->hasRole(\App\Enums\UserRole::Manager))
                        <a href="{{ route('allergenen.index') }}"
                           class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Overzicht Allergenen
                        </a>
                    @endif
                    @if (auth()->user()->hasAnyRole([\App\Enums\UserRole::Manager, \App\Enums\UserRole::Magazijnmedewerker]))
                        <a href="{{ route('magazijn.index') }}"
                           class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Overzicht Magazijn Jamin
                        </a>
                        <a href="{{ route('leveranciers.index') }}"
                           class="inline-flex items-center px-4 py-2 ms-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Overzicht Leveranciers
                        </a>
                        <a href="{{ route('leveranciers.wijzigen.index') }}"
                           class="inline-flex items-center px-4 py-2 ms-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Wijzigen Leveranciers
                        </a>
                    @else
                        <p>Je hebt geen toegang tot de magazijnpagina's.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
