<?php

namespace App\Http\Controllers;

use App\Models\Allergeen;
use App\Models\Leverancier;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AllergeenController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'allergeen' => [
                'nullable',
                'integer',
                Rule::exists('allergenen', 'AllergeenId')->where('IsActief', true),
            ],
        ]);

        $allergeenId = isset($validated['allergeen']) ? (int) $validated['allergeen'] : null;

        return view('allergenen.index', [
            'allergenen' => Allergeen::query()
                ->where('IsActief', true)
                ->orderBy('Naam')
                ->get(['AllergeenId', 'Naam']),
            'geselecteerdAllergeen' => $allergeenId,
            'producten' => Product::allergenenOverzicht($allergeenId, 4),
        ]);
    }

    public function leverancier(int $productId): View
    {
        $product = Product::query()
            ->where('IsActief', true)
            ->findOrFail($productId);

        $leverancier = Leverancier::query()
            ->join('product_per_leveranciers as ppl', 'ppl.LeverancierId', '=', 'leveranciers.LeverancierId')
            ->leftJoin('contacten as c', 'c.ContactId', '=', 'leveranciers.ContactId')
            ->where('ppl.ProductId', $product->ProductId)
            ->where('ppl.IsActief', true)
            ->where('leveranciers.IsActief', true)
            ->where(function ($query): void {
                $query->whereNull('c.ContactId')
                    ->orWhere('c.IsActief', true);
            })
            ->orderByDesc('ppl.DatumLevering')
            ->orderBy('leveranciers.Naam')
            ->select([
                'leveranciers.LeverancierId',
                'leveranciers.Naam',
                'leveranciers.ContactPersoon',
                'leveranciers.LeverancierNummer',
                'leveranciers.Mobiel',
                'c.Straat',
                'c.Huisnummer',
                'c.Postcode',
                'c.Stad',
            ])
            ->first();

        return view('allergenen.leverancier', compact('product', 'leverancier'));
    }
}
