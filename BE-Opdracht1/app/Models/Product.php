<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use PDO;

class Product extends Model
{
    // Koppelt dit model aan de eigen tabel- en sleutelnaam in de database.
    protected $table = 'producten';

    protected $primaryKey = 'ProductId';

    protected $fillable = [
        'Naam',
        'Barcode',
        'IsActief',
        'Opmerking',
    ];

    public const CREATED_AT = 'DatumAangemaakt';

    public const UPDATED_AT = 'DatumGewijzigd';

    public static function allergenenOverzicht(?int $allergeenId, int $perPage = 4): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();
        $offset = ($page - 1) * $perPage;

        $query = DB::table('producten as p')
            ->join('product_per_allergenen as pa', 'pa.ProductId', '=', 'p.ProductId')
            ->join('allergenen as a', 'a.AllergeenId', '=', 'pa.AllergeenId')
            ->leftJoin('magazijnen as m', function ($join): void {
                $join->on('m.ProductId', '=', 'p.ProductId')
                    ->where('m.IsActief', true);
            })
            ->where('p.IsActief', true)
            ->where('pa.IsActief', true)
            ->where('a.IsActief', true)
            ->when($allergeenId !== null, fn ($builder) => $builder->where('a.AllergeenId', $allergeenId));

        $total = (clone $query)->count('pa.ProductPerAllergeenId');

        if (in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            $statement = DB::connection()->getPdo()->prepare(
                'CALL jamin_overzicht_allergenen(?, ?, ?)'
            );
            $statement->execute([$allergeenId, $perPage, $offset]);
            $products = $statement->fetchAll(PDO::FETCH_OBJ);
            $statement->closeCursor();
        } else {
            $products = $query
                ->select([
                    'p.ProductId',
                    'p.Naam as ProductNaam',
                    'a.AllergeenId',
                    'a.Naam as AllergeenNaam',
                    'a.Omschrijving',
                    'm.AantalAanwezig',
                ])
                ->orderBy('p.Naam')
                ->orderBy('a.Naam')
                ->offset($offset)
                ->limit($perPage)
                ->get();
        }

        return (new LengthAwarePaginator($products, $total, $perPage, $page, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
        ]))->withQueryString();
    }

    protected function casts(): array
    {
        return [
            'IsActief' => 'boolean',
            'DatumAangemaakt' => 'datetime',
            'DatumGewijzigd' => 'datetime',
        ];
    }

    // Eloquent laadt de gekoppelde voorraadgegevens via deze relatie.
    public function magazijn(): HasOne
    {
        return $this->hasOne(Magazijn::class, 'ProductId', 'ProductId');
    }

    // Producten en leveranciers zijn gekoppeld via de leveringstabel.
    public function leveranciers(): BelongsToMany
    {
        return $this->belongsToMany(
            Leverancier::class,
            'product_per_leveranciers',
            'ProductId',
            'LeverancierId',
            'ProductId',
            'LeverancierId'
        )->withPivot([
            'ProductPerLeverancierId',
            'DatumLevering',
            'Aantal',
            'DatumEerstVolgendeLevering',
            'IsActief',
            'Opmerking',
        ])->withTimestamps('DatumAangemaakt', 'DatumGewijzigd');
    }

    // Bevat de afzonderlijke leveringsregels van dit product.
    public function leveringen(): HasMany
    {
        return $this->hasMany(ProductPerLeverancier::class, 'ProductId', 'ProductId');
    }

    // Producten en allergenen zijn many-to-many gekoppeld via een koppeltabel.
    public function allergenen(): BelongsToMany
    {
        return $this->belongsToMany(
            Allergeen::class,
            'product_per_allergenen',
            'ProductId',
            'AllergeenId',
            'ProductId',
            'AllergeenId'
        )->withPivot([
            'ProductPerAllergeenId',
            'IsActief',
            'Opmerking',
        ])->withTimestamps('DatumAangemaakt', 'DatumGewijzigd');
    }
}
