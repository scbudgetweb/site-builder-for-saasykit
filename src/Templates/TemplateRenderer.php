<?php

namespace ScBudgetWeb\SiteBuilder\Templates;

use Closure;
use Illuminate\Support\HtmlString;
use ScBudgetWeb\SiteBuilder\Blocks\PageRenderer;
use ScBudgetWeb\SiteBuilder\Blocks\RenderCache;
use ScBudgetWeb\SiteBuilder\Models\Page;
use ScBudgetWeb\SiteBuilder\Models\Template;

/**
 * A template's HTML, cached, so a header or footer on every page costs a cache read: the template is only loaded and
 * rendered when it (or anything it shows, through RenderCache's shared version) changes. A block that depends on the
 * visitor (PageBlock::isCacheable() false, e.g. the account links) is a "hole": left out of the cached HTML and
 * rendered on each request, wherever it sits, even inside a Section.
 */
class TemplateRenderer
{
    public function __construct(private PageRenderer $renderer) {}

    /**
     * $page is what's being shown (for its holes, e.g. {{ page_title }}): the page PageController set, by default.
     * $isWholePage: the template is the page's body (a blog template), so a Banner or Hero that starts it opens the
     * page, with room for a header set to sit over it (HeaderBehaviour).
     */
    public function render(int $templateId, int $updatedAt, ?Page $page = null, bool $isWholePage = false): ?HtmlString
    {
        $built = RenderCache::isEnabled()
            ? cache()->remember(RenderCache::templateKey($templateId, $updatedAt), now()->addDay(), fn (): ?array => $this->build($templateId, $isWholePage))
            : $this->build($templateId, $isWholePage);

        if (! is_array($built) || ! is_string($built['html'] ?? null)) {
            return null;
        }

        $page ??= request()->attributes->get(Templates::PAGE_ATTRIBUTE);

        $page = $page instanceof Page ? $page : new Page;
        $html = $isWholePage
            ? $this->asOpeningPage($page, fn (): string => $this->renderer->fillHoles($built, $page))
            : $this->renderer->fillHoles($built, $page);

        // The opening banner says so while it's drawn, which the cached HTML isn't.
        if ($isWholePage && ($built['opensWithBanner'] ?? false) === true) {
            request()->attributes->set(HeaderBehaviour::OPENING_BANNER_ATTRIBUTE, true);
        }

        return new HtmlString($html);
    }

    /**
     * The template's HTML with markers for its holes, and the holes.
     *
     * @return array{html: string, holes: array<string, mixed>, opensWithBanner: bool}|null
     */
    private function build(int $templateId, bool $isWholePage): ?array
    {
        $template = Template::query()->find($templateId);

        if ($template === null) {
            return null;
        }

        $page = $template->previewPage();
        $holes = [];
        $render = function () use ($page, &$holes): string {
            return implode('', $this->renderer->renderBlocks($page->blockList(), $page, holes: $holes));
        };
        $html = $isWholePage ? $this->asOpeningPage($page, $render) : $render();

        return [
            'html' => $html,
            'holes' => $holes,
            // One that's a hole says so itself, each time it's drawn.
            'opensWithBanner' => $isWholePage && $this->renderer->opensWithBanner($page) && str_contains($html, 'sb-header-space'),
        ];
    }

    /**
     * Draws with $page as the page whose first Banner or Hero opens what's shown.
     *
     * @param  Closure(): string  $draw
     */
    private function asOpeningPage(Page $page, Closure $draw): string
    {
        $attributes = request()->attributes;
        $before = $attributes->get(HeaderBehaviour::OPENING_PAGE_ATTRIBUTE);
        $attributes->set(HeaderBehaviour::OPENING_PAGE_ATTRIBUTE, $page);

        try {
            return $draw();
        } finally {
            $attributes->set(HeaderBehaviour::OPENING_PAGE_ATTRIBUTE, $before);
        }
    }
}
