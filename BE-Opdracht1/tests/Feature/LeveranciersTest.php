<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LeveranciersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('db:seed', ['--class' => 'JaminSeeder']);
    }

    public function test_leveranciers_overzicht_is_gesorteerd_op_aantal_unieke_producten(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get(route('leveranciers.index'));

        $response->assertOk()
            ->assertSee('Overzicht leveranciers')
            ->assertSee('Aantal verschillende producten')
            ->assertSeeInOrder(['Astra Sweets', 'De Bron', 'Haribo', 'Venco', 'Basset', 'Quality Street'])
            ->assertDontSee('page=2');
    }

    public function test_beheerder_dashboard_link_opent_leveranciersbeheer(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Beheerder]))
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('leveranciers.index'))
            ->assertSee(route('leveranciers.wijzigen.index'))
            ->assertSee('Overzicht Leveranciers')
            ->assertSee('Wijzigen Leveranciers')
            ->assertDontSee('href="'.route('leveranciers.index').'" class="inline-flex items-center px-4 py-2 ms-2 bg-purple-600', false);
    }

    public function test_wijzig_leveranciers_link_opent_eigen_wireframe_overzicht(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('leveranciers.wijzigen.index'))
            ->assertOk()
            ->assertSee('Overzicht leveranciers')
            ->assertSee('Leverancier Details')
            ->assertSee('leveranciers/wijzigen?page=2')
            ->assertSee('Astra Sweets')
            ->assertSee(route('leveranciers.show', 2));
    }

    public function test_detail_en_wijzigformulier_tonen_alle_leveranciergegevens(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('leveranciers.show', 2))
            ->assertOk()
            ->assertSee('Astra Sweets')
            ->assertSee('Den Dolderpad')
            ->assertSee('1067RC')
            ->assertSee('<th scope="row" class="w-1/2 border-r border-gray-300 bg-white px-4 py-3 text-left font-medium">Naam</th>', false)
            ->assertSee('<td class="px-4 py-3">Astra Sweets</td>', false)
            ->assertSee('href="'.route('leveranciers.wijzigen.index').'"', false)
            ->assertDontSee('href="'.route('leveranciers.producten', 2).'"', false);

        $this->get(route('leveranciers.edit', 2))
            ->assertOk()
            ->assertSee('Wijzig Leveranciergegevens')
            ->assertSee('<table class="w-full border-collapse border border-gray-300">', false)
            ->assertSee('bg-white px-4 py-3 text-left font-medium text-gray-700', false)
            ->assertSee('<label for="Naam">Naam</label>', false)
            ->assertSee('name="Naam"', false)
            ->assertSee('value="06-39398734"', false)
            ->assertSee('value="Den Dolderpad"', false)
            ->assertSee('value="Jasper del Monte"', false);
    }

    public function test_wijzig_leveranciers_overzicht_toont_de_resterende_records_op_pagina_twee(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('leveranciers.wijzigen.index', ['page' => 2]))
            ->assertOk()
            ->assertSeeInOrder(['Basset', 'Quality Street']);
    }

    public function test_leverancier_wijzigen_slaat_alle_gegevens_op_en_toont_melding(): void
    {
        $gegevens = [
            'Naam' => 'Astra Sweets',
            'ContactPersoon' => 'Jasper del Monte',
            'LeverancierNummer' => 'L1029284315',
            'Mobiel' => '06-39398825',
            'Straat' => 'Den Dolderlaan',
            'Huisnummer' => '2',
            'Postcode' => '1067RC',
            'Stad' => 'Utrecht',
        ];

        $this->actingAs(User::factory()->create())
            ->patch(route('leveranciers.update', 2), $gegevens)
            ->assertRedirect(route('leveranciers.show', 2));

        $this->assertDatabaseHas('leveranciers', [
            'LeverancierId' => 2,
            'Mobiel' => '06-39398825',
        ]);
        $this->assertDatabaseHas('contacten', [
            'ContactId' => 2,
            'Straat' => 'Den Dolderlaan',
        ]);

        $this->get(route('leveranciers.show', 2))
            ->assertOk()
            ->assertSee('De wijzigingen zijn doorgevoerd')
            ->assertSee('3000');
    }

    public function test_databasefout_toont_foutmelding_en_verandert_de_bron_niet(): void
    {
        DB::statement("CREATE TRIGGER fail_de_bron_update BEFORE UPDATE ON leveranciers WHEN OLD.LeverancierId = 5 AND NEW.Mobiel = '06-39398825' BEGIN SELECT RAISE(ABORT, 'technical failure'); END");

        $this->actingAs(User::factory()->create())
            ->patch(route('leveranciers.update', 5), [
                'Naam' => 'De Bron',
                'ContactPersoon' => 'Remco Veenstra',
                'LeverancierNummer' => 'L1023857736',
                'Mobiel' => '06-39398825',
                'Straat' => 'Leon van Bonstraat',
                'Huisnummer' => '213',
                'Postcode' => '145XC',
                'Stad' => 'Lunteren',
            ])
            ->assertRedirect(route('leveranciers.show', 5));

        $this->assertDatabaseHas('leveranciers', [
            'LeverancierId' => 5,
            'Mobiel' => '06-34291234',
        ]);

        $this->get(route('leveranciers.show', 5))
            ->assertOk()
            ->assertSee('Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens.')
            ->assertSee('3000');
    }

    public function test_leverancier_detail_toont_unieke_producten_voorraad_en_laatste_levering(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get(route('leveranciers.producten', 1));

        $response->assertOk()
            ->assertSee('Geleverde producten')
            ->assertSee('Venco')
            ->assertSee('Mintnopjes')
            ->assertSee('Schoolkrijt')
            ->assertSee('453')
            ->assertSee('Verpakkingseenheid')
            ->assertSee('5 kg')
            ->assertSee('18-11-2024');
    }

    public function test_levering_formulier_plaatst_invoervelden_naast_de_labels(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get(route('leveranciers.levering.create', [1, 1]));

        $response->assertOk()
            ->assertSee('class="flex flex-wrap items-center gap-4"', false)
            ->assertSee('id="aantal"', false)
            ->assertSee('id="datum_eerst_volgende_levering"', false)
            ->assertSee('class="block w-44 rounded-md', false);
    }

    public function test_leverancier_zonder_leveringen_ziet_melding_en_wordt_teruggestuurd(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get(route('leveranciers.producten', 6));

        $response->assertOk()
            ->assertSee('Dit bedrijf heeft tot nu toe geen producten geleverd aan Jamin.')
            ->assertSee('Naam product')
            ->assertSee('Aantal in magazijn')
            ->assertSee('Verpakkingseenheid')
            ->assertSee('Laatste levering')
            ->assertSee('Nieuwe levering')
            ->assertSee('colspan="5"', false)
            ->assertSee('3000');
    }

    public function test_nieuwe_levering_verhoogt_voorraad_en_werkt_laatste_levering_bij(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->post(route('leveranciers.levering.store', [1, 1]), [
                'aantal' => 25,
                'datum_eerst_volgende_levering' => '2024-05-29',
            ]);

        $response->assertRedirect(route('leveranciers.producten', 1));

        $this->assertSame(
            478,
            (int) DB::table('magazijnen')->where('ProductId', 1)->value('AantalAanwezig')
        );
        $this->assertDatabaseHas('product_per_leveranciers', [
            'LeverancierId' => 1,
            'ProductId' => 1,
            'DatumLevering' => now()->toDateString(),
            'Aantal' => 25,
            'DatumEerstVolgendeLevering' => '2024-05-29',
        ]);

        $this->get(route('leveranciers.producten', 1))
            ->assertSee(now()->format('d-m-Y'))
            ->assertSee('De levering van Mintnopjes is opgeslagen.');
    }

    public function test_inactief_product_wordt_niet_opgeslagen_en_toont_melding(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->post(route('leveranciers.levering.store', [4, 10]), [
                'aantal' => 30,
                'datum_eerst_volgende_levering' => now()->toDateString(),
            ]);

        $response->assertRedirect(route('leveranciers.levering.create', [4, 10]))
            ->assertSessionHas(
                'error',
                'Het product Winegums van de leverancier Basset wordt niet meer geproduceerd.'
            )
            ->assertSessionHasInput('aantal', 30)
            ->assertSessionHasInput('datum_eerst_volgende_levering', now()->toDateString());

        $this->assertSame(
            1,
            DB::table('product_per_leveranciers')->where('LeverancierId', 4)->where('ProductId', 10)->count()
        );

        $this->get(route('leveranciers.levering.create', [4, 10]))
            ->assertSee('Het product Winegums van de leverancier Basset wordt niet meer geproduceerd.')
            ->assertSee('value="30"', false)
            ->assertSee('value="'.now()->toDateString().'"', false)
            ->assertSee('4000');
    }
}
