<?php

namespace ScBudgetWeb\SiteBuilder\Tests;

use ScBudgetWeb\SiteBuilder\Blocks\BlockRegistry;
use ScBudgetWeb\SiteBuilder\Blocks\CardStyle;
use ScBudgetWeb\SiteBuilder\Blocks\Core\StatsBlock;
use ScBudgetWeb\SiteBuilder\Blocks\Core\TabsBlock;
use ScBudgetWeb\SiteBuilder\Blocks\Core\TeamBlock;
use ScBudgetWeb\SiteBuilder\Blocks\PageBlock;
use ScBudgetWeb\SiteBuilder\Facades\SiteBuilder as SiteBuilderFacade;
use ScBudgetWeb\SiteBuilder\Tests\Fixtures\Blocks\OpeningHoursBlock;
use ScBudgetWeb\SiteBuilder\Tests\Fixtures\Blocks\TripleButtonBlock;

/**
 * A block's panel finds what it needs from the block's fields (PageBlock::uses()): Design › Buttons from a
 * buttonsRepeater(), the heading settings from headingFields(), the text size from those or richText(). Overrides are
 * only for blocks that draw their own.
 */
class BlockFeaturesTest extends PageTestCase
{
    /**
     * What every core block's panel offered when each declared it by hand: [buttons, heading settings, body text].
     * Finding them from the fields must give the same.
     */
    private const CORE = [
        'banner' => [true, [], false],
        'buttons' => [true, [], false],
        'call_to_action' => [true, ['size'], true],
        'image' => [true, [], false],
        'image_cards' => [true, ['align', 'decoration', 'size'], true],
        'image_text' => [true, ['decoration', 'size'], true],
        'text' => [true, [], true],
        'heading' => [false, ['decoration', 'size'], false],
        'icon' => [false, [], false],
        'toggle' => [false, [], true],
        'countdown' => [true, ['align', 'decoration', 'size'], true],
        'circle_counters' => [false, ['align', 'decoration', 'size'], true],
        'bar_counters' => [false, ['align', 'decoration', 'size'], true],
        'pricing_table' => [true, ['align', 'decoration', 'size'], true],
        'faq' => [false, ['align', 'decoration', 'size'], true],
        'features' => [false, ['align', 'decoration', 'size'], true],
        'gallery' => [false, ['align', 'decoration', 'size'], true],
        'logo_strip' => [false, ['align', 'decoration', 'size'], true],
        'stats' => [false, ['align', 'decoration', 'size'], true],
        'steps' => [false, ['align', 'decoration', 'size'], true],
        'tabs' => [false, ['align', 'decoration', 'size'], true],
        'team' => [false, ['align', 'decoration', 'size'], true],
        'testimonials' => [false, ['align', 'decoration', 'size'], true],
        'video' => [false, ['align', 'decoration', 'size'], true],
        'map' => [false, ['align', 'decoration', 'size'], true],
        'audio' => [false, ['align', 'decoration', 'size'], true],
        'podcast' => [false, ['align', 'decoration', 'size'], true],
        'mailing_list' => [false, [], false],
        'contact_form' => [true, ['align', 'decoration', 'size'], true],
        'section' => [false, [], false],
        'social_follow' => [false, ['decoration', 'size'], false],
        'site_account_links' => [false, [], false],
        'site_copyright' => [false, [], true],
        'site_footer_links' => [false, [], true],
        'site_header' => [true, [], false],
        'site_logo' => [false, [], false],
        'site_menu' => [false, [], false],
        'post_title' => [false, ['decoration', 'size'], false],
        'post_meta' => [false, [], true],
        'post_image' => [false, [], false],
        'post_content' => [false, [], true],
        'post_share' => [false, ['decoration', 'size'], false],
        'post_nav' => [false, [], false],
        'related_posts' => [false, ['align', 'decoration', 'size'], true],
        'latest_posts' => [false, ['align', 'decoration', 'size'], true],
        'archive_title' => [false, ['decoration', 'size'], true],
        'post_list' => [false, ['align', 'decoration', 'size'], true],
    ];

    public function test_core_blocks_offer_what_they_did_when_they_declared_it(): void
    {
        $registry = app(BlockRegistry::class);

        foreach (self::CORE as $name => $expected) {
            $blockClass = $registry->find($name);
            $this->assertNotNull($blockClass, $name);
            $this->assertSame($expected, [$blockClass::hasButtons(), $blockClass::headingSettings(), $blockClass::hasBodyText()], $name);
        }
    }

    public function test_an_apps_block_gets_its_settings_from_the_helpers_it_uses(): void
    {
        $this->assertSame([true, [], true], [TripleButtonBlock::hasButtons(), TripleButtonBlock::headingSettings(), TripleButtonBlock::hasBodyText()]);
        $this->assertSame([false, ['align', 'decoration', 'size'], true], [OpeningHoursBlock::hasButtons(), OpeningHoursBlock::headingSettings(), OpeningHoursBlock::hasBodyText()]);

        $toggles = $this->toggleKeys(TripleButtonBlock::class);
        $this->assertContains('button', $toggles, 'Design › Buttons, from buttonsRepeater().');
        $this->assertContains('text', $toggles, 'Design › Text (text size), from richText().');
        $this->assertNotContains('button', $this->toggleKeys(OpeningHoursBlock::class));
    }

    /**
     * The safety net for every registered block, an app's too: a view that draws buttons, the shared heading or body
     * text means the panel must offer their settings. A block that draws its own declares them (hasButtons(), …).
     */
    public function test_every_blocks_panel_offers_what_its_view_draws(): void
    {
        SiteBuilderFacade::blocks([OpeningHoursBlock::class, TripleButtonBlock::class]);

        foreach (app(BlockRegistry::class)->all() as $name => $blockClass) {
            $view = $this->viewSource($blockClass::view());

            if (preg_match('/partials\.buttons|site-button/', $view) === 1) {
                $this->assertTrue($blockClass::hasButtons(), "{$name} draws buttons, so it needs hasButtons().");
            }

            if (! $blockClass::hasAppearance()) {
                continue;
            }

            if (str_contains($view, 'section-heading')) {
                $this->assertNotSame([], $blockClass::headingSettings(), "{$name} draws a heading, so it needs headingSettings().");
            }

            if (str_contains($view, 'block-text')) {
                $this->assertTrue($blockClass::hasBodyText(), "{$name} draws body text, so it needs hasBodyText().");
            }
        }
    }

    /**
     * Design › Items relies on the part classes (ItemParts), and so does custom CSS: a block that declares its parts
     * must draw each one, and a view with items must declare them.
     */
    public function test_every_block_draws_the_item_parts_it_declares(): void
    {
        foreach (app(BlockRegistry::class)->all() as $name => $blockClass) {
            $view = $this->viewSource($blockClass::view());
            $parts = $blockClass::itemParts();

            if ($parts === null) {
                $this->assertDoesNotMatchRegularExpression('/["\'\s]sb-item["\'\s]/', $view, "{$name} draws items, so it needs itemParts().");

                continue;
            }

            // Card blocks' icon tile comes from CardStyle.
            $source = $view.(str_contains($view, 'CardStyle') || str_contains($view, "\$style['iconWrap']") ? (string) file_get_contents((new \ReflectionClass(CardStyle::class))->getFileName()) : '');

            foreach ($parts->classes() as $class) {
                $this->assertMatchesRegularExpression('/["\'\s]'.preg_quote($class, '/').'["\'\s]/', $source, "{$name} declares {$class} but doesn't draw it.");
            }

            if ($parts->hasBox) {
                $this->assertContains('items', $this->toggleKeys($blockClass), "{$name}: Design › Items.");
            }
        }
    }

    public function test_the_items_toggles_follow_the_declared_parts(): void
    {
        $this->assertSame(['items', 'items_icon', 'items_value', 'items_label', 'items_text'], array_values(array_filter($this->toggleKeys(StatsBlock::class), fn (string $key): bool => str_starts_with($key, 'items'))));
        $this->assertSame(['items', 'items_title', 'items_meta', 'items_text'], array_values(array_filter($this->toggleKeys(TeamBlock::class), fn (string $key): bool => str_starts_with($key, 'items'))), 'No icon, no icon toggle.');
        $this->assertSame([], array_values(array_filter($this->toggleKeys(TabsBlock::class), fn (string $key): bool => str_starts_with($key, 'items'))), 'Tabs have no repeated items.');
    }

    /**
     * @param  class-string<PageBlock>  $blockClass
     * @return array<int, string>
     */
    private function toggleKeys(string $blockClass): array
    {
        $method = new \ReflectionMethod($blockClass, 'toggles');

        // Several parts can make one toggle (a saved style picker and its settings), so each key once.
        return array_values(array_unique(array_map(fn ($toggle): string => $toggle->key, array_filter(
            $method->invoke(null, false),
            fn ($toggle): bool => $toggle !== null && $toggle->fields !== [],
        ))));
    }

    /**
     * The view's source with the partials it includes (one level), so a card partial's buttons count.
     */
    private function viewSource(string $view): string
    {
        $source = (string) file_get_contents(view()->getFinder()->find($view));

        preg_match_all("/(?:@include|view)\\('(site-builder::blocks\\.partials\\.[a-z-]+)'/", $source, $matches);

        foreach ($matches[1] as $partial) {
            $source .= (string) file_get_contents(view()->getFinder()->find($partial));
        }

        return $source;
    }
}
