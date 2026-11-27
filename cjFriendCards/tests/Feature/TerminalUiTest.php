<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TerminalUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_main_pages_offer_accessible_theme_control_and_navigation(): void
    {
        foreach (['/', route('cards.index'), route('cards.create')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('<main', false)
                ->assertSee('id="theme-toggle"', false)
                ->assertSee('aria-pressed="false"', false)
                ->assertSee('aria-label="Main navigation"', false);
        }
    }

    public function test_form_validation_errors_are_linked_to_their_fields(): void
    {
        $response = $this->withSession(['errors' => new \Illuminate\Support\ViewErrorBag()]);
        $this->from(route('cards.create'))->post(route('cards.store'), [
            'first_name' => 'Ada', 'last_name' => '', 'unique_name' => 'ada'
        ])->assertSessionHasErrors('last_name');
        $this->get(route('cards.create'))->assertOk()
            ->assertSee('value="Ada"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('aria-describedby="last_name-error"', false)
            ->assertSee('id="last_name-error"', false);
    }

    public function test_relationship_search_labels_the_visible_input_and_modal(): void
    {
        $card = \App\Models\Card::factory()->create();
        $this->get(route('cards.show', $card))->assertOk()
            ->assertSee('<label for="unique_name_search"', false)
            ->assertSee('role="dialog"', false)
            ->assertSee('aria-labelledby="edit-modal-title"', false);
    }

    public function test_graph_provides_a_textual_card_list(): void
    {
        \App\Models\Card::factory()->create(['first_name' => 'Ada', 'last_name' => 'Lovelace']);
        $this->get(route('cards.relationship-graph'))->assertOk()
            ->assertSee('aria-label="Cards in relationship graph"', false)
            ->assertSee('Ada Lovelace');
    }

    public function test_cardbox_view_buttons_and_actions_are_accessibly_named(): void
    {
        \App\Models\Card::factory()->create(['first_name' => 'Ada', 'last_name' => 'Lovelace']);
        $this->get(route('cards.index'))->assertOk()
            ->assertSee('Ada Lovelace')
            ->assertSee('aria-label="Grid view"', false)
            ->assertSee('aria-pressed="true"', false)
            ->assertSee('aria-label="View Ada Lovelace"', false);
    }
}
