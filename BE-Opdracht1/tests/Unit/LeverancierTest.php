<?php

namespace Tests\Unit;

use App\Models\Leverancier;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LeverancierTest extends TestCase
{
    public function test_wijzig_geeft_true_als_de_stored_procedure_slaagt(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection->method('getDriverName')->willReturn('mysql');
        DB::shouldReceive('connection')->once()->andReturn($connection);
        DB::shouldReceive('select')
            ->once()
            ->with(
                'CALL jamin_wijzig_leverancier(?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [2, 'Astra Sweets', 'Jasper del Monte', 'L1029284315', '06-39398825', 'Den Dolderlaan', '2', '1067RC', 'Utrecht']
            )
            ->andReturn([(object) ['Opgeslagen' => 1]]);

        $leverancier = new Leverancier;
        $leverancier->LeverancierId = 2;

        self::assertTrue($leverancier->wijzigGegevens([
            'Naam' => 'Astra Sweets',
            'ContactPersoon' => 'Jasper del Monte',
            'LeverancierNummer' => 'L1029284315',
            'Mobiel' => '06-39398825',
            'Straat' => 'Den Dolderlaan',
            'Huisnummer' => '2',
            'Postcode' => '1067RC',
            'Stad' => 'Utrecht',
        ]));
    }

    public function test_wijzig_geeft_false_als_de_stored_procedure_niets_opslaat(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection->method('getDriverName')->willReturn('mysql');
        DB::shouldReceive('connection')->once()->andReturn($connection);
        DB::shouldReceive('select')
            ->once()
            ->andReturn([(object) ['Opgeslagen' => 0]]);

        $leverancier = new Leverancier;
        $leverancier->LeverancierId = 5;

        self::assertFalse($leverancier->wijzigGegevens([
            'Naam' => 'De Bron',
            'ContactPersoon' => 'Remco Veenstra',
            'LeverancierNummer' => 'L1023857736',
            'Mobiel' => '06-39398825',
            'Straat' => 'Leon van Bonstraat',
            'Huisnummer' => '213',
            'Postcode' => '145XC',
            'Stad' => 'Lunteren',
        ]));
    }
}
