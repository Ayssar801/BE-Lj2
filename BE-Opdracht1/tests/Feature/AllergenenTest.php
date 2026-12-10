<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class AllergenenTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('db:seed', ['--class' => 'JaminSeeder']);
    }

    public function test_manager_can_open_the_allergen_overview_from_dashboard(): void
    {
        $manager = User::factory()->create(['role' => UserRole::Manager]);

        $this->actingAs($manager)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Je bent ingelogd als Manager.')
            ->assertSee(route('allergenen.index'))
            ->assertSee('Overzicht Allergenen')
            ->assertDontSee('Gebruikers beheren');

        $this->actingAs($manager)
            ->get(route('allergenen.index'))
            ->assertOk()
            ->assertSee('Mintnopjes')
            ->assertSee('Allergeen')
            ->assertSee('Maak selectie');
    }

    public function test_manager_can_open_supplier_details_from_the_question_mark_link(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Manager]))
            ->get(route('allergenen.index', ['allergeen' => 4]))
            ->assertOk()
            ->assertSee(route('allergenen.leverancier', 12));

        $this->get(route('allergenen.leverancier', 12))
            ->assertOk()
            ->assertSee('Overzicht leverancier gegevens')
            ->assertSee('De Bron')
            ->assertSee('Lunteren');
    }

    public function test_lactose_filter_shows_only_matching_products_in_alphabetical_order(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Manager]))
            ->get(route('allergenen.index', ['allergeen' => 4]))
            ->assertOk()
            ->assertSeeInOrder(['Honingdrop', 'Kruis Drop', 'Zoute Ruitjes'])
            ->assertDontSee('Mintnopjes')
            ->assertDontSee('Drop ninja');
    }

    public function test_soja_filter_includes_drop_ninjas(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Manager]))
            ->get(route('allergenen.index', ['allergeen' => 5]))
            ->assertOk()
            ->assertSeeInOrder(["Drop ninja's", 'Turtles', 'Zoute Rijen', 'Zoute Ruitjes'])
            ->assertDontSee('Mintnopjes');
    }

    public function test_product_supplier_details_include_contact_address(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Manager]))
            ->get(route('allergenen.leverancier', 12))
            ->assertOk()
            ->assertSee('Kruis Drop')
            ->assertSee('De Bron')
            ->assertSee('Remco Veenstra')
            ->assertSee('06-34291234')
            ->assertSee('Lunteren')
            ->assertSee('Leon van Bonstraat')
            ->assertSee('213');
    }

    public function test_supplier_without_address_shows_notice_and_overview_is_paginated_to_four(): void
    {
        $manager = User::factory()->create(['role' => UserRole::Manager]);

        $this->actingAs($manager)
            ->get(route('allergenen.leverancier', 14))
            ->assertOk()
            ->assertSee("Drop ninja's")
            ->assertSee('Hom Ken Food')
            ->assertSee('Er zijn geen adresgegevens bekend.');

        $pageOne = $this->get(route('allergenen.index'));
        $pageOne->assertOk()
            ->assertSee('rel="next"', false)
            ->assertSee('Drop ninja')
            ->assertSee('Mintnopjes');
        $this->assertSame(4, substr_count($pageOne->getContent(), '<tr class="border-b border-gray-200">'));

        $this->get(route('allergenen.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Mintnopjes')
            ->assertDontSee('Drop ninja');
    }

    public function test_magazijnmedewerker_cannot_open_manager_allergen_pages(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Magazijnmedewerker]))
            ->get(route('allergenen.index'))
            ->assertForbidden();
    }

    public function test_unknown_allergen_filter_is_rejected(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Manager]))
            ->get(route('allergenen.index', ['allergeen' => 999]))
            ->assertSessionHasErrors('allergeen');
    }
}
