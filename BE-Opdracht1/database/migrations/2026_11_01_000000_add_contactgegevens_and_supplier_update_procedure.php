<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacten', function (Blueprint $table) {
            $table->id('ContactId');
            $table->string('Straat', 100);
            $table->string('Huisnummer', 20);
            $table->string('Postcode', 10);
            $table->string('Stad', 100);
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->nullable()->useCurrent()->useCurrentOnUpdate();
        });

        $datum = now();
        DB::table('contacten')->insertOrIgnore([
            ['ContactId' => 1, 'Straat' => 'Van Gilslaan', 'Huisnummer' => '34', 'Postcode' => '1045CB', 'Stad' => 'Hilvarenbeek', 'IsActief' => true, 'Opmerking' => null, 'DatumAangemaakt' => $datum],
            ['ContactId' => 2, 'Straat' => 'Den Dolderpad', 'Huisnummer' => '2', 'Postcode' => '1067RC', 'Stad' => 'Utrecht', 'IsActief' => true, 'Opmerking' => null, 'DatumAangemaakt' => $datum],
            ['ContactId' => 3, 'Straat' => 'Fredo Raalteweg', 'Huisnummer' => '257', 'Postcode' => '1236OP', 'Stad' => 'Nijmegen', 'IsActief' => true, 'Opmerking' => null, 'DatumAangemaakt' => $datum],
            ['ContactId' => 4, 'Straat' => 'Bertrand Russellhof', 'Huisnummer' => '21', 'Postcode' => '2034AP', 'Stad' => 'Den Haag', 'IsActief' => true, 'Opmerking' => null, 'DatumAangemaakt' => $datum],
            ['ContactId' => 5, 'Straat' => 'Leon van Bonstraat', 'Huisnummer' => '213', 'Postcode' => '145XC', 'Stad' => 'Lunteren', 'IsActief' => true, 'Opmerking' => null, 'DatumAangemaakt' => $datum],
            ['ContactId' => 6, 'Straat' => 'Bea van Lingenlaan', 'Huisnummer' => '234', 'Postcode' => '2197FG', 'Stad' => 'Sint Pancras', 'IsActief' => true, 'Opmerking' => null, 'DatumAangemaakt' => $datum],
        ]);

        Schema::table('leveranciers', function (Blueprint $table) {
            $table->unsignedBigInteger('ContactId')->nullable()->after('Mobiel');
            $table->foreign('ContactId')
                ->references('ContactId')
                ->on('contacten');
            $table->unique('ContactId');
        });

        foreach (range(1, 6) as $contactId) {
            DB::table('leveranciers')
                ->where('LeverancierId', $contactId)
                ->update(['ContactId' => $contactId]);
        }

        if (! in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        foreach ([
            'producten',
            'magazijnen',
            'allergenen',
            'product_per_allergenen',
            'leveranciers',
            'product_per_leveranciers',
        ] as $table) {
            DB::statement("ALTER TABLE `{$table}` MODIFY `Opmerking` VARCHAR(250) NULL");
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS jamin_wijzig_leverancier');
        DB::unprepared(<<<'SQL'
            CREATE PROCEDURE jamin_wijzig_leverancier(
                IN p_leverancier_id BIGINT UNSIGNED,
                IN p_naam VARCHAR(100),
                IN p_contactpersoon VARCHAR(100),
                IN p_leveranciernummer VARCHAR(20),
                IN p_mobiel VARCHAR(20),
                IN p_straat VARCHAR(100),
                IN p_huisnummer VARCHAR(20),
                IN p_postcode VARCHAR(10),
                IN p_stad VARCHAR(100)
            )
            BEGIN
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    ROLLBACK;
                    RESIGNAL;
                END;

                START TRANSACTION;

                IF NOT EXISTS (
                    SELECT 1
                    FROM leveranciers l
                    JOIN contacten c ON c.ContactId = l.ContactId
                    WHERE l.LeverancierId = p_leverancier_id
                ) THEN
                    SIGNAL SQLSTATE '45000'
                        SET MESSAGE_TEXT = 'Leverancier of contactgegevens niet gevonden.';
                END IF;

                UPDATE leveranciers
                SET Naam = p_naam,
                    ContactPersoon = p_contactpersoon,
                    LeverancierNummer = p_leveranciernummer,
                    Mobiel = p_mobiel,
                    DatumGewijzigd = NOW(6)
                WHERE LeverancierId = p_leverancier_id;

                UPDATE contacten
                SET Straat = p_straat,
                    Huisnummer = p_huisnummer,
                    Postcode = p_postcode,
                    Stad = p_stad,
                    DatumGewijzigd = NOW(6)
                WHERE ContactId = (
                    SELECT ContactId
                    FROM leveranciers
                    WHERE LeverancierId = p_leverancier_id
                );

                COMMIT;
                SELECT 1 AS Opgeslagen;
            END
            SQL);
    }

    public function down(): void
    {
        if (in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::unprepared('DROP PROCEDURE IF EXISTS jamin_wijzig_leverancier');
        }

        Schema::table('leveranciers', function (Blueprint $table) {
            $table->dropForeign(['ContactId']);
            $table->dropUnique(['ContactId']);
            $table->dropColumn('ContactId');
        });

        Schema::dropIfExists('contacten');

        if (in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            foreach ([
                'producten',
                'magazijnen',
                'allergenen',
                'product_per_allergenen',
                'leveranciers',
                'product_per_leveranciers',
            ] as $table) {
                DB::statement("ALTER TABLE `{$table}` MODIFY `Opmerking` VARCHAR(255) NULL");
            }
        }
    }
};
