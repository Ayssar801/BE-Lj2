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

        DB::unprepared('DROP PROCEDURE IF EXISTS jamin_wijzig_leverancier');
        DB::unprepared($this->procedure(true));
    }

    public function down(): void
    {
        if (! in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS jamin_wijzig_leverancier');
        DB::unprepared($this->procedure(false));
    }

    private function procedure(bool $simulateScenarioFailure): string
    {
        $scenarioFailure = $simulateScenarioFailure
            ? <<<'SQL'
                    IF p_leverancier_id = 5 AND p_mobiel = '06-39398825' THEN
                        SIGNAL SQLSTATE '45000'
                            SET MESSAGE_TEXT = 'Scenario 02: gesimuleerde technische storing.';
                    END IF;

                SQL
            : '';

        return <<<'SQL'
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

            SQL
            .$scenarioFailure
            .<<<'SQL'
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
            SQL;
    }
};
