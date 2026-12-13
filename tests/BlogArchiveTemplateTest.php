<?php

namespace ScBudgetWeb\SiteBuilder\Tests;

use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use ScBudgetWeb\SiteBuilder\Blocks\BlockRegistry;
use ScBudgetWeb\SiteBuilder\Blog\Blog;
use ScBudgetWeb\SiteBuilder\Filament\Resources\Templates\Pages\CreateTemplate;
use ScBudgetWeb\SiteBuilder\Filament\Resources\Templates\Pages\EditTemplate;
use ScBudgetWeb\SiteBuilder\Filament\Resources\Templates\Pages\TemplateVisualEditor;
use ScBudgetWeb\SiteBuilder\Filament\Resources\Templates\Schemas\TemplateForm;
use ScBudgetWeb\SiteBuilder\Models\Page;
use ScBudgetWeb\SiteBuilder\Models\Template;
use ScBudgetWeb\SiteBuilder\Pages\PageImport;
use ScBudgetWeb\SiteBuilder\SiteBuilderServiceProvider;
use ScBudgetWeb\SiteBuilder\Templates\HeaderBehaviour;
use ScBudgetWeb\SiteBuilder\Templates\Templates;

/**
 * The Theme Builder's Blog archive template (the blog's page, and each category's): its title and its posts a page at a
 * time, applied by category; and the Latest posts block, for any page.
 */
class BlogArchiveTemplateTest extends BlogTestCase
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    private function template(array $attributes = []): Template
    {
        return $this->blogTemplate(Templates::BLOG_ARCHIVE, ['name' => 'Archive', ...$attributes]);
    }

    /**
     * The archive's template with just a post list.
     *
     * @param  array<string, mixed>  $data
     */
    private function postList(array $data = []): Template
    {
        return $this->template(['blocks' => [self::block('post_list', $data)]]);
    }

    public function test_the_blog_shows_in_its_template(): void
    {
        $this->template();
        $this->blogPost(['title' => 'Older news', 'slug' => 'older-news']);
        $this->blogPost(['title' => 'Summer fair', 'slug' => 'summer-fair', 'blog_post_category_id' => $this->events->id]);
        $this->blogPost(['title' => 'Not out yet', 'slug' => 'not-out-yet', 'is_published' => false]);

        $html = (string) app(Blog::class)->renderArchive();

        $this->assertMatchesRegularExpression('/<div class="text-center">\s*<h1 class="sb-h1 section-heading">Blog<\/h1>\s*<p[^>]*>Check out our latest news and updates.<\/p>/', $html);
        $this->assertMatchesRegularExpression('/Summer fair.*Older news/s', $html, 'Newest first, from every category.');
        $this->assertStringContainsString('<a href="http://localhost/blog/summer-fair"', $html);
        $this->assertStringNotContainsString('Not out yet', $html, 'Never a draft.');
        $this->assertStringNotContainsString('sb-pagination', $html, 'One page: no links to others.');
    }

    public function test_a_categorys_archive_shows_its_name_and_only_its_posts(): void
    {
        $this->template(['blocks' => [
            self::block('archive_title', ['blog_title' => 'From our blog', 'intro' => 'The latest from {{ archive_title }}']),
            self::block('post_list'),
        ]]);
        $this->blogPost(['title' => 'Older news', 'slug' => 'older-news']);
        $this->blogPost(['title' => 'Summer fair', 'slug' => 'summer-fair', 'blog_post_category_id' => $this->events->id]);

        $html = (string) app(Blog::class)->renderArchive($this->events);
        $this->assertStringContainsString('<h1 class="sb-h1 section-heading">Events</h1>', $html, 'The category\'s name, whatever the blog\'s title.');
        $this->assertStringContainsString('The latest from Events', $html);
        $this->assertStringContainsString('Summer fair', $html);
        $this->assertStringNotContainsString('Older news', $html);

        $html = (string) app(Blog::class)->renderArchive();
        $this->assertStringContainsString('<h1 class="sb-h1 section-heading">From our blog</h1>', $html);
        $this->assertStringContainsString('The latest from From our blog', $html);
        $this->assertStringContainsString('Older news', $html);
    }

    public function test_posts_show_a_page_at_a_time(): void
    {
        $this->postList(['per_page' => 2]);
        foreach (['First', 'Second', 'Third'] as $title) {
            $this->blogPost(['title' => "{$title} post", 'slug' => strtolower($title)]);
        }

        $html = (string) app(Blog::class)->renderArchive();
        $this->assertMatchesRegularExpression('/Third post.*Second post/s', $html);
        $this->assertStringNotContainsString('First post', $html);
        $this->assertStringContainsString('aria-label="Pages of posts"', $html);
        $this->assertMatchesRegularExpression('/<span class="site-button site-button-1[^"]*" aria-current="page">1<\/span>/', $html);
        $this->assertMatchesRegularExpression('/<a href="http:\/\/localhost\?page=2" rel="next"[^>]*>Next<\/a>/', $html);

        request()->merge(['page' => 2]);
        $html = (string) app(Blog::class)->renderArchive();
        $this->assertStringContainsString('First post', $html);
        $this->assertStringNotContainsString('Third post', $html);

        request()->merge(['page' => 9]);
        $this->assertStringNotContainsString('sb-items', (string) app(Blog::class)->renderArchive(), 'Past the last page: nothing, as When empty says.');
    }

    public function test_without_page_links_only_the_latest_posts_show(): void
    {
        $this->postList(['per_page' => 2, 'paginate' => false]);
        foreach (['First', 'Second', 'Third'] as $title) {
            $this->blogPost(['title' => "{$title} post", 'slug' => strtolower($title)]);
        }
        request()->merge(['page' => 2]);

        $html = (string) app(Blog::class)->renderArchive();

        $this->assertMatchesRegularExpression('/Third post.*Second post/s', $html);
        $this->assertStringNotContainsString('sb-pagination', $html);
    }

    public function test_a_template_applies_by_category(): void
    {
        $blog = app(Blog::class);

        $this->assertNull($blog->renderArchive(), 'No template: the standard archive view.');

        $this->template(['name' => 'Events', 'applies_to' => Template::ONLY, 'category_ids' => [$this->events->id], 'blocks' => [self::block('text', ['content' => '<p>Events only</p>'])]]);
        $this->assertNull($blog->renderArchive(), 'The blog\'s own page has no category, so one for chosen categories never applies there.');
        $this->assertNull($blog->renderArchive($this->news));
        $this->assertStringContainsString('Events only', (string) $blog->renderArchive($this->events));

        Carbon::setTestNow(now()->addMinute());
        $this->template(['name' => 'Not events', 'applies_to' => Template::EXCEPT, 'category_ids' => [$this->events->id], 'blocks' => [self::block('text', ['content' => '<p>Not events</p>'])]]);
        Carbon::setTestNow();

        $this->assertStringContainsString('Not events', (string) $blog->renderArchive());
        $this->assertStringContainsString('Not events', (string) $blog->renderArchive($this->news));
        $this->assertStringContainsString('Events only', (string) $blog->renderArchive($this->events));
    }

    public function test_archive_blocks_and_tags_belong_to_blog_archive_templates(): void
    {
        $registry = app(BlockRegistry::class);
        $archiveBlocks = ['archive_title', 'post_list'];

        $this->assertSame([], array_intersect($archiveBlocks, array_keys($registry->offered())), 'Not on pages.');
        $this->assertSame([], array_intersect($archiveBlocks, array_keys($registry->editingTemplate(Templates::BLOG_POST)->offered())));
        $this->assertSame($archiveBlocks, array_values(array_intersect(array_keys($registry->editingTemplate(Templates::BLOG_ARCHIVE)->offered()), $archiveBlocks)));

        // A post's page isn't an archive: no archive title.
        $this->blogTemplate(Templates::BLOG_POST, ['blocks' => [self::block('archive_title'), self::block('heading', ['heading' => 'In {{ archive_title | the blog }}'])]]);
        $html = (string) app(Blog::class)->renderPost($this->blogPost());
        $this->assertStringNotContainsString('<h1', $html);
        $this->assertStringContainsString('In the blog', $html);
    }

    public function test_latest_posts_show_on_any_page(): void
    {
        $this->blogPost(['title' => 'Older news', 'slug' => 'older-news']);
        $this->blogPost(['title' => 'Summer fair', 'slug' => 'summer-fair', 'blog_post_category_id' => $this->events->id]);
        $this->blogPost(['title' => 'Latest news', 'slug' => 'latest-news']);
        $this->page(['blocks' => [
            self::block('latest_posts', ['heading' => 'From the blog', 'count' => 2]),
            self::block('latest_posts', ['heading' => 'News', 'count' => 3, 'category_id' => $this->news->id, 'show' => ['date']]),
        ]]);

        $html = $this->get('/about-us')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/From the blog.*Latest news.*Summer fair.*News.*Latest news.*Older news/s', $html);
        $this->assertSame(1, substr_count($html, 'Summer fair'), 'Only the first is from every category.');
        $this->assertSame(1, substr_count($html, 'Older news'), 'Two asked for in the first.');
        $this->assertSame(1, substr_count($html, '<span>Events</span>'), 'The second shows only the date.');
    }

    public function test_latest_posts_is_offered_only_when_the_app_has_a_blog(): void
    {
        $this->assertArrayHasKey('latest_posts', app(BlockRegistry::class)->offered());
        $this->assertArrayHasKey('latest_posts', app(BlockRegistry::class)->editingTemplate('footer')->offered());

        config(['site-builder.blog.post_model' => 'App\\Models\\NoSuchModel']);
        $this->assertArrayNotHasKey('latest_posts', app(BlockRegistry::class)->offered());
        $this->assertArrayHasKey('latest_posts', app(BlockRegistry::class)->all(), 'One already on a page still draws (as When empty says).');
    }

    public function test_admins_make_one_for_chosen_categories_starting_from_the_standard_layout(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs($this->user());

        $this->assertSame(['everywhere' => 'The blog and every category', 'only' => 'The categories chosen', 'except' => 'The blog and every category except those chosen'], TemplateForm::appliesToOptions(Templates::BLOG_ARCHIVE));

        Livewire::test(CreateTemplate::class)
            ->fillForm(['name' => 'Event archive', 'type' => Templates::BLOG_ARCHIVE, 'applies_to' => Template::ONLY])
            ->assertFormFieldVisible('category_ids')
            ->assertFormFieldHidden('page_ids')
            ->fillForm(['category_ids' => [$this->events->id]])
            ->call('create')
            ->assertHasNoFormErrors();

        $template = Template::query()->sole();
        $this->assertSame([$this->events->id], $template->category_ids);
        $this->assertSame(['section'], array_column($template->blocks, 'type'));
        $this->assertSame(['archive_title', 'post_list'], array_column(array_merge(...array_map(fn (array $row): array => array_merge(...array_column($row['columns'], 'blocks')), $template->blocks[0]['data']['rows'])), 'type'), 'Its title, then its posts.');
    }

    public function test_its_canvas_shows_the_whole_blog(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs($this->user());
        $template = $this->template();
        $this->blogPost(['title' => 'Summer fair', 'slug' => 'summer-fair', 'blog_post_category_id' => $this->events->id]);

        $html = Livewire::test(TemplateVisualEditor::class, ['record' => $template->getRouteKey()])->instance()->canvasHtml();

        $this->assertStringContainsString('<h1 class="sb-h1 section-heading">Blog</h1>', $html);
        $this->assertStringContainsString('Summer fair', $html);
        $this->assertStringContainsString('data-sb-node="block"', $html);
    }

    public function test_a_banner_that_starts_a_blog_template_opens_the_page(): void
    {
        $this->template(['blocks' => [
            self::block('banner', ['heading' => 'News from the hall']),
            self::block('banner', ['heading' => 'Book a room']),
            self::block('post_list'),
        ]]);
        $post = $this->blogPost();

        foreach (['drawn', 'cached'] as $time) {
            request()->attributes->remove(HeaderBehaviour::OPENING_BANNER_ATTRIBUTE);
            $html = (string) app(Blog::class)->renderArchive();

            $this->assertSame(1, substr_count($html, 'class="sb-header-space"'), "Only the first leaves room for the header ({$time}).");
            $this->assertTrue(HeaderBehaviour::pageOpensWithBanner(), "So a see-through header sits over it ({$time}).");
        }

        // A banner with the post's own title is drawn on each request, wherever it is.
        $this->blogTemplate(Templates::BLOG_POST, ['blocks' => [
            self::block('banner', ['heading' => '{{ page_title }}']),
            self::block('banner', ['heading' => 'More than {{ page_title }}']),
        ]]);

        foreach (['drawn', 'cached'] as $time) {
            request()->attributes->remove(HeaderBehaviour::OPENING_BANNER_ATTRIBUTE);
            $html = (string) app(Blog::class)->renderPost($post);

            $this->assertSame(1, substr_count($html, 'class="sb-header-space"'), $time);
            $this->assertSame(1, substr_count($html, '<h1'), 'Only the first is the page\'s main heading.');
            $this->assertStringContainsString('More than New kitchen opens', $html);
            $this->assertTrue(HeaderBehaviour::pageOpensWithBanner(), $time);
        }
    }

    public function test_a_template_that_starts_with_anything_else_leaves_the_header_as_normal(): void
    {
        $this->template(['blocks' => [self::block('archive_title'), self::block('banner', ['heading' => 'Book a room'])]]);

        foreach (['drawn', 'cached'] as $time) {
            $this->assertStringNotContainsString('sb-header-space', (string) app(Blog::class)->renderArchive(), $time);
            $this->assertFalse(HeaderBehaviour::pageOpensWithBanner(), $time);
        }
    }

    public function test_the_blogs_page_title_and_description_come_from_its_template(): void
    {
        $blog = app(Blog::class)->showArchive();
        $this->assertSame('Blog', $blog->metaTitle(), 'No template.');
        $this->assertNull($blog->metaDescription());

        $template = $this->template();
        $this->assertSame('Blog', $blog->metaTitle(), 'A blank title.');

        $template->update(['blocks' => [self::block('section', ['rows' => [['layout' => 'stacked', 'blocks' => [self::block('archive_title', ['blog_title' => 'News'])]]]])]]);
        $this->assertSame('News', $blog->metaTitle(), 'Its Archive title block\'s, wherever it is.');

        $template->update(['settings' => ['meta_title' => 'News from the hall', 'meta_description' => 'What\'s on at the hall.']]);
        $this->assertSame('News from the hall', $blog->metaTitle());
        $this->assertSame('What\'s on at the hall.', $blog->metaDescription());

        $blog->showArchive($this->events->id, 'Events');
        $this->assertSame('Events', $blog->metaTitle(), 'A category has its own name.');
        $this->assertNull($blog->metaDescription());
    }

    public function test_one_banner_shows_the_blogs_title_or_the_categorys_name(): void
    {
        $blog = app(Blog::class);
        $heading = fn (?Model $category = null): string => preg_match('/<h1[^>]*>(.*?)<\/h1>/', (string) $blog->renderArchive($category), $match) === 1 ? $match[1] : '';
        $banner = self::block('banner', ['heading' => '{{ archive_title }}']);

        $template = $this->template(['blocks' => [$banner]]);
        $this->assertSame('Blog', $heading(), 'No title set.');

        $template->update(['settings' => ['meta_title' => 'News']]);
        $this->assertSame('News', $heading(), 'The title in the template\'s settings.');
        $this->assertSame('Events', $heading($this->events), 'A category has its own name.');

        $template->update(['blocks' => [$banner, self::block('archive_title', ['blog_title' => 'Latest news', 'level' => 'h2'])]]);
        $this->assertSame('Latest news', $heading(), 'The Archive title block\'s comes first.');
    }

    public function test_the_blogs_page_uses_them(): void
    {
        $this->template(['settings' => ['meta_title' => 'News from the hall', 'meta_description' => 'What\'s on at the hall.']]);

        // The theme's view, in the stand-in layout, without SaaSykit's own components (the standard view's).
        $view = (string) file_get_contents(SiteBuilderServiceProvider::themePath().'/blog/all.blade.php');
        $html = Blade::render((string) preg_replace('/<x-(link|blog)\..*?\/>/', '', $view), ['posts' => collect()]);

        $this->assertStringContainsString('<title>News from the hall</title>', $html);
        $this->assertStringContainsString('<meta name="description" content="What&#039;s on at the hall.">', $html);
    }

    public function test_the_template_form_saves_the_blogs_title_and_description(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs($this->user());

        Livewire::test(CreateTemplate::class)
            ->fillForm(['name' => 'News', 'type' => Templates::BLOG_ARCHIVE, 'applies_to' => Template::EVERYWHERE, 'settings' => ['meta_title' => 'News', 'meta_description' => 'What we are up to.']])
            ->call('create')
            ->assertHasNoFormErrors();

        $template = Template::query()->sole();
        $this->assertEquals(['meta_title' => 'News', 'meta_description' => 'What we are up to.'], $template->settings);

        Livewire::test(EditTemplate::class, ['record' => $template->getRouteKey()])
            ->assertSchemaStateSet(['settings.meta_title' => 'News'])
            ->fillForm(['settings' => ['meta_description' => 'The latest.']])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertEquals(['meta_title' => 'News', 'meta_description' => 'The latest.'], $template->fresh()->settings);
    }

    public function test_a_tick_list_left_out_of_an_imported_page_gets_its_default_and_an_empty_one_stays_empty(): void
    {
        $shown = function (array $data): array {
            $block = ['type' => 'latest_posts', 'data' => $data];
            $result = app(PageImport::class)->import(['title' => 'Village Hall', 'slug' => 'village-hall', 'blocks' => [
                $block,
                ['type' => 'section', 'data' => ['rows' => [['layout' => 'stacked', 'columns' => [['blocks' => [$block]]]]]]],
            ]], update: true);
            $this->assertSame([], $result->errors);

            $blocks = Page::query()->where('slug', 'village-hall')->sole()->blockList();
            $this->assertSame($blocks[0]['data']['show'], $blocks[1]['data']['rows'][0]['columns'][0]['blocks'][0]['data']['show'], 'The same in a Section.');

            return $blocks[0]['data']['show'];
        };

        $this->assertSame(['image', 'date', 'category', 'excerpt'], $shown(['count' => 3]), 'As in the editor.');
        $this->assertSame([], $shown(['count' => 3, 'show' => []]));
        $this->assertSame(['date'], $shown(['count' => 3, 'show' => ['date']]));
    }
}
