<?php

namespace App\Http\Controllers;

use App\Models\Leverancier;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeverancierController extends Controller
{
    // Toont het overzicht met leveranciers.
    public function index(): View
    {
        $leveranciers = Leverancier::volledigOverzicht();

        return view('leveranciers.index', compact('leveranciers'));
    }

    public function wijzigenIndex(): View
    {
        $leveranciers = Leverancier::overzicht();

        return view('leveranciers.wijzigen', compact('leveranciers'));
    }

    public function show(int $leverancierId): View
    {
        $leverancier = Leverancier::query()
            ->with('contact')
            ->where('IsActief', true)
            ->find($leverancierId);

        if (! $leverancier) {
            abort(404);
        }

        $contactgegevens = [
            'Straat' => $leverancier->contact?->Straat ?? '-',
            'Huisnummer' => $leverancier->contact?->Huisnummer ?? '-',
            'Postcode' => $leverancier->contact?->Postcode ?? '-',
            'Stad' => $leverancier->contact?->Stad ?? '-',
        ];

        return view('leveranciers.show', compact('leverancier', 'contactgegevens'));
    }

    public function edit(int $leverancierId): View
    {
        $leverancier = Leverancier::query()
            ->with('contact')
            ->where('IsActief', true)
            ->find($leverancierId);

        if (! $leverancier || ! $leverancier->contact) {
            abort(404);
        }

        $velden = [
            ['naam' => 'Naam', 'label' => 'Naam', 'waarde' => $leverancier->Naam],
            ['naam' => 'ContactPersoon', 'label' => 'Contactpersoon', 'waarde' => $leverancier->ContactPersoon],
            ['naam' => 'LeverancierNummer', 'label' => 'Leveranciersnummer', 'waarde' => $leverancier->LeverancierNummer],
            ['naam' => 'Mobiel', 'label' => 'Mobiel', 'waarde' => $leverancier->Mobiel],
            ['naam' => 'Straat', 'label' => 'Straatnaam', 'waarde' => $leverancier->contact->Straat],
            ['naam' => 'Huisnummer', 'label' => 'Huisnummer', 'waarde' => $leverancier->contact->Huisnummer],
            ['naam' => 'Postcode', 'label' => 'Postcode', 'waarde' => $leverancier->contact->Postcode],
            ['naam' => 'Stad', 'label' => 'Stad', 'waarde' => $leverancier->contact->Stad],
        ];

        return view('leveranciers.edit', compact('leverancier', 'velden'));
    }

    public function update(Request $request, int $leverancierId): RedirectResponse
    {
        $leverancier = Leverancier::query()
            ->with('contact')
            ->where('IsActief', true)
            ->find($leverancierId);

        if (! $leverancier || ! $leverancier->contact) {
            abort(404);
        }

        $validated = $request->validate([
            'Naam' => ['required', 'string', 'max:100'],
            'ContactPersoon' => ['required', 'string', 'max:100'],
            'LeverancierNummer' => [
                'required',
                'string',
                'max:20',
                Rule::unique('leveranciers', 'LeverancierNummer')->ignore($leverancierId, 'LeverancierId'),
            ],
            'Mobiel' => ['required', 'string', 'max:20'],
            'Straat' => ['required', 'string', 'max:100'],
            'Huisnummer' => ['required', 'string', 'max:20'],
            'Postcode' => ['required', 'string', 'max:10'],
            'Stad' => ['required', 'string', 'max:100'],
        ]);

        try {
            $opgeslagen = $leverancier->wijzigGegevens($validated);
        } catch (QueryException $exception) {
            report($exception);
            $opgeslagen = false;
        }

        if (! $opgeslagen) {
            return redirect()
                ->route('leveranciers.show', $leverancierId)
                ->with('error', 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens.')
                ->with('auto_redirect', true);
        }

        return redirect()
            ->route('leveranciers.show', $leverancierId)
            ->with('success', 'De wijzigingen zijn doorgevoerd')
            ->with('auto_redirect', true);
    }

    // Toont de gegevens en producten van de gekozen leverancier.
    public function producten(int $leverancierId): View
    {
        $leverancier = Leverancier::query()
            ->where('IsActief', true)
            ->find($leverancierId);

        if (! $leverancier) {
            abort(404);
        }

        $producten = $leverancier->geleverdeProducten()->map(function ($product) {
            return [
                'ProductId' => $product->ProductId,
                'Naam' => $product->Naam,
                'AantalAanwezig' => $product->AantalAanwezig ?? 'Geen voorraad',
                'Verpakkingseenheid' => $product->VerpakkingsEenheidInKilogram === null
                    ? 'Onbekend'
                    : $product->VerpakkingsEenheidInKilogram.' kg',
                'LaatsteLevering' => $product->LaatsteLevering
                    ? Carbon::parse($product->LaatsteLevering)->format('d-m-Y')
                    : 'Geen levering bekend',
            ];
        });

        return view('leveranciers.producten', compact('leverancier', 'producten'));
    }

    // Controleert de leverancier/productcombinatie en toont het leveringsformulier.
    public function createLevering(int $leverancierId, int $productId): View
    {
        $leverancierModel = Leverancier::query()->find($leverancierId);
        $leverancier = $leverancierModel?->productVoorLevering($productId);

        if (! $leverancier) {
            abort(404);
        }

        return view('leveranciers.levering', compact('leverancier'));
    }

    // Valideert het formulier en laat het model de levering opslaan.
    public function storeLevering(Request $request, int $leverancierId, int $productId): RedirectResponse
    {
        $leverancierModel = Leverancier::query()->find($leverancierId);
        $leverancier = $leverancierModel?->productVoorLevering($productId);

        if (! $leverancier) {
            abort(404);
        }

        $validated = $request->validate([
            'aantal' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'datum_eerst_volgende_levering' => ['required', 'date_format:Y-m-d'],
        ]);

        $isOpgeslagen = $leverancierModel->voegLeveringToe(
            $productId,
            (int) $validated['aantal'],
            $validated['datum_eerst_volgende_levering']
        );

        if (! $isOpgeslagen) {
            return redirect()
                ->route('leveranciers.levering.create', [$leverancierId, $productId])
                ->withInput($request->only('aantal', 'datum_eerst_volgende_levering'))
                ->with('error', "Het product {$leverancier->ProductNaam} van de leverancier {$leverancier->LeverancierNaam} wordt niet meer geproduceerd.");
        }

        return redirect()
            ->route('leveranciers.producten', $leverancierId)
            ->with('success', "De levering van {$leverancier->ProductNaam} is opgeslagen.");
    }
}
