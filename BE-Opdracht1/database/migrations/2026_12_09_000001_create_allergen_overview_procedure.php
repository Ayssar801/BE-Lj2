<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS jamin_overzicht_allergenen');
        DB::unprepared(<<<'SQL'
            CREATE PROCEDURE jamin_overzicht_allergenen(
                IN p_allergeen_id BIGINT UNSIGNED,
                IN p_limiet INT UNSIGNED,
                IN p_offset INT UNSIGNED
            )
            BEGIN
                SELECT p.ProductId, p.Naam AS ProductNaam,
                       a.AllergeenId, a.Naam AS AllergeenNaam,
                       a.Omschrijving, m.AantalAanwezig
                FROM producten p
                JOIN product_per_allergenen pa ON pa.ProductId = p.ProductId
                JOIN allergenen a ON a.AllergeenId = pa.AllergeenId
                LEFT JOIN magazijnen m ON m.ProductId = p.ProductId AND m.IsActief = 1
                WHERE p.IsActief = 1
                  AND pa.IsActief = 1
                  AND a.IsActief = 1
                  AND (p_allergeen_id IS NULL OR a.AllergeenId = p_allergeen_id)
                ORDER BY p.Naam ASC, a.Naam ASC
                LIMIT p_limiet OFFSET p_offset;
            END
            SQL);
    }

    public function down(): void
    {
        if (in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::unprepared('DROP PROCEDURE IF EXISTS jamin_overzicht_allergenen');
        }
    }
};
