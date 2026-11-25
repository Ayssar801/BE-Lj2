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

        DB::unprepared('DROP PROCEDURE IF EXISTS jamin_overzicht_leveranciers');
        DB::unprepared(<<<'SQL'
            CREATE PROCEDURE jamin_overzicht_leveranciers(
                IN p_limiet INT UNSIGNED,
                IN p_offset INT UNSIGNED
            )
            BEGIN
                SELECT l.LeverancierId, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel,
                       COUNT(DISTINCT ppl.ProductId) AS AantalVerschillendeProducten
                FROM leveranciers l
                LEFT JOIN product_per_leveranciers ppl
                    ON ppl.LeverancierId = l.LeverancierId AND ppl.IsActief = 1
                WHERE l.IsActief = 1
                GROUP BY l.LeverancierId, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel
                ORDER BY AantalVerschillendeProducten DESC, l.Naam ASC
                LIMIT p_limiet OFFSET p_offset;
            END
            SQL);
    }

    public function down(): void
    {
        if (! in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS jamin_overzicht_leveranciers');
        DB::unprepared(<<<'SQL'
            CREATE PROCEDURE jamin_overzicht_leveranciers()
            BEGIN
                SELECT l.LeverancierId, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel,
                       COUNT(DISTINCT ppl.ProductId) AS AantalVerschillendeProducten
                FROM leveranciers l
                LEFT JOIN product_per_leveranciers ppl
                    ON ppl.LeverancierId = l.LeverancierId AND ppl.IsActief = 1
                WHERE l.IsActief = 1
                GROUP BY l.LeverancierId, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel
                ORDER BY AantalVerschillendeProducten DESC, l.Naam ASC;
            END
            SQL);
    }
};
