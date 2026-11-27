<?php

namespace Tests\Feature;

use App\Models\Card;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CardDeleteControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_card_delete_action_is_an_x_at_the_top_of_the_card(): void
    {
        Card::factory()->create(['first_name' => 'Ada', 'last_name' => 'Lovelace']);

        $html = $this->get(route('cards.index'))->assertOk()->getContent();
        $gridStart = strpos($html, '<div id="grid-view"');
        $cardStart = strpos($html, '<article class="terminal-panel terminal-card">', $gridStart);
        $cardEnd = strpos($html, '</article>', $cardStart);
        self::assertNotFalse($gridStart);
        self::assertNotFalse($cardStart);
        self::assertNotFalse($cardEnd);
        $card = substr($html, $cardStart, $cardEnd - $cardStart);

        self::assertStringContainsString('class="terminal-card-delete"', $card);
        self::assertStringContainsString('aria-label="Delete Ada Lovelace"', $card);
        self::assertStringContainsString('<span aria-hidden="true">×</span>', $card);
        self::assertStringContainsString('method="POST"', $card);
        self::assertStringContainsString('name="_method" value="DELETE"', $card);
        self::assertStringNotContainsString('[ delete ]', $html);
        self::assertLessThan(strpos($card, 'class="terminal-panel-label"'), strpos($card, 'class="terminal-card-delete-form"'));
    }
}
