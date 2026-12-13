<?php

namespace ScBudgetWeb\SiteBuilder\Blocks\Core;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;
use ScBudgetWeb\SiteBuilder\Blocks\BlockAppearance;
use ScBudgetWeb\SiteBuilder\Blocks\PageBlock;
use ScBudgetWeb\SiteBuilder\Blocks\Panel\PanelToggle;
use ScBudgetWeb\SiteBuilder\Models\Page;
use ScBudgetWeb\SiteBuilder\Support\Colour;

/**
 * A full-width page banner. Uses the Branding hero or inner-page banner by default, or its own image.
 * As the page's first block it holds the page's h1, and the standard page banner is left out.
 *
 * An app can extend it and register the subclass under the same name ("banner") to replace it: add fields with
 * [...parent::fields(), ...], add view data with [...parent::viewData($data, $page), ...], and show its own content
 * below or beside the banner's text with extraContentView() and extraContentPosition().
 */
class BannerBlock extends PageBlock
{
    /** Block types that are full-width banners: a page opening with one skips the standard page banner. */
    public const TYPES = ['banner', 'hero'];

    /** Heading size => [label, classes]. */
    public const HEADING_SIZES = [
        'small' => ['Small', 'text-3xl sm:text-4xl'],
        'standard' => ['Standard', 'text-4xl sm:text-5xl lg:text-6xl'],
        'large' => ['Large', 'text-4xl sm:text-6xl lg:text-7xl'],
        'xl' => ['Extra large', 'text-5xl sm:text-7xl lg:text-8xl'],
    ];

    /** Subtitle size => [label, classes]. */
    public const SUBTITLE_SIZES = [
        'small' => ['Small', 'text-base sm:text-lg'],
        'standard' => ['Standard', 'text-lg sm:text-xl'],
        'large' => ['Large', 'text-xl sm:text-2xl'],
    ];

    public const STYLES = [
        'hero' => 'Same as the home page banner (Branding › Banners › Hero)',
        'inner' => 'Same as inner page banners (Branding › Banners › Inner pages)',
        'image' => 'Custom image',
    ];

    /** Where a subclass's extra content sits: under the text and buttons, or beside them on wide screens. */
    public const EXTRA_CONTENT_POSITIONS = [
        'below' => 'Below the text',
        'beside' => 'Beside the text',
    ];

    /** Height => [label, classes]. */
    public const HEIGHTS = [
        'compact' => ['Compact', 'py-10 sm:py-14'],
        'standard' => ['Standard', 'py-16 sm:py-24'],
        'tall' => ['Tall', 'py-24 sm:py-36'],
        'screen' => ['Full screen', 'min-h-[calc(100svh-4rem)] flex flex-col justify-center py-16'],
    ];

    /**
     * The heading and height of the standard page banner, so a Banner can match the site's other pages: offered in the
     * Banner's own lists only, as apps use the lists above for their banners. Key => [label, classes].
     */
    public const MATCH_PAGES = 'page';

    public const PAGE_HEADING = ['Same as inner page banners', 'sb-h1'];

    public const PAGE_HEIGHT = ['Same as inner page banners', 'py-14 sm:py-20'];

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    private static function headingSizes(): array
    {
        return [...self::HEADING_SIZES, self::MATCH_PAGES => self::PAGE_HEADING];
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    private static function heights(): array
    {
        return [...self::HEIGHTS, self::MATCH_PAGES => self::PAGE_HEIGHT];
    }

    public static function name(): string
    {
        return 'banner';
    }

    public static function label(): string
    {
        return __('Banner');
    }

    public static function icon(): Heroicon
    {
        return Heroicon::OutlinedPresentationChartBar;
    }

    public static function hasAppearance(): bool
    {
        return false;
    }

    protected static function defaultHeight(): string
    {
        return 'standard';
    }

    protected static function defaultHeadingSize(): string
    {
        return 'standard';
    }

    protected static function defaultSubtitleSize(): string
    {
        return 'standard';
    }

    public static function view(): string
    {
        return 'site-builder::blocks.banner';
    }

    /**
     * A view to show with the banner's text, for a subclass that adds its own content (a form, a search, a card…).
     * It's included with the banner view's data, including the subclass's own viewData() keys. Null shows nothing.
     *
     * @param  array<string, mixed>  $data
     */
    protected static function extraContentView(array $data): ?string
    {
        return null;
    }

    /**
     * Where extraContentView() sits: a key of EXTRA_CONTENT_POSITIONS ("below" or "beside").
     *
     * @param  array<string, mixed>  $data
     */
    protected static function extraContentPosition(array $data): string
    {
        return 'below';
    }

    protected static function fields(): array
    {
        return [
            TextInput::make('eyebrow')
                ->label(__('Small text above the heading (optional)'))
                ->helperText(__('A short label, e.g. "New" or "For community groups".'))
                ->maxLength(60),
            TextInput::make('heading')->label(__('Heading'))->required()->maxLength(150)->live(onBlur: true),
            Textarea::make('subtitle')->label(__('Subtitle'))->rows(2)->maxLength(300),
            static::buttonsRepeater(2),
        ];
    }

    /**
     * Its background on the Content tab, its layout and text sizes on Design, and its CSS classes on Advanced.
     */
    protected static function blockToggles(): array
    {
        $isImage = fn (Get $get): bool => $get('style') === 'image';
        $sizeOptions = fn (array $sizes): array => array_map(fn (array $size): string => __($size[0]), $sizes);

        return [
            PanelToggle::content('background', __('Background'), [
                Grid::make(['default' => 1, 'sm' => 2])
                    ->schema([
                        Select::make('style')
                            ->label(__('Background'))
                            ->hintIcon(self::HELP_ICON, __('Use the banner style from Branding, so it matches the rest of the site, or your own image.'))
                            ->options(array_map(fn (string $label): string => __($label), self::STYLES))
                            ->default('hero')
                            ->selectablePlaceholder(false)
                            ->live(),
                        Select::make('image_position')
                            ->label(__('Keep in view when cropped'))
                            ->hintIcon(self::HELP_ICON, __('On narrower screens the picture is trimmed to fit. Choose the part that must stay in view, e.g. a face on the left.'))
                            ->options(array_map(fn (string $label): string => __($label), Colour::IMAGE_POSITIONS))
                            ->default('center')
                            ->selectablePlaceholder(false)
                            ->visible($isImage),
                        static::imageUpload('image', __('Background image'))
                            ->helperText(__('JPG, PNG, WebP or AVIF, up to 2 MB. A wide image around 1920 × 800 pixels works best.'))
                            ->required($isImage)
                            ->visible($isImage)
                            ->columnSpanFull(),
                        ...BlockAppearance::overlayFields($isImage, opacityHelperText: __('Text is easier to read on a busy image with an overlay of 40% or more.')),
                    ]),
            ], 80),
            PanelToggle::content('social_proof', __('Social proof'), [
                Grid::make(['default' => 1, 'sm' => 2])->schema([
                    static::imageUpload('proof_avatars', __('Faces'))
                        ->multiple()
                        ->maxFiles(5)
                        ->reorderable()
                        ->helperText(__('Up to 5 small photos, shown overlapping, e.g. of happy customers.'))
                        ->columnSpanFull(),
                    Select::make('proof_stars')
                        ->label(__('Star rating'))
                        ->options([5 => '★★★★★', 4 => '★★★★', 3 => '★★★', 2 => '★★', 1 => '★'])
                        ->placeholder(__('None')),
                    TextInput::make('proof_text')
                        ->label(__('Text'))
                        ->placeholder(__('e.g. Join 900+ happy customers'))
                        ->maxLength(120),
                ]),
            ]),
            PanelToggle::content('feature_image', __('Image'), [
                Grid::make(['default' => 1, 'sm' => 2])->schema([
                    static::imageUpload('feature_image', __('Image under the text'))
                        ->helperText(__('Optional, e.g. a screenshot of your product. Shown below the buttons, as wide as the text area.'))
                        ->columnSpanFull(),
                    TextInput::make('feature_image_alt')
                        ->label(__('Alternative text'))
                        ->helperText(__('Describes the image for people who can\'t see it.'))
                        ->requiredWith('feature_image')
                        ->maxLength(200)
                        ->columnSpanFull(),
                ]),
            ]),
            PanelToggle::design('layout', __('Layout'), static::layoutFields()),
            PanelToggle::design('text', __('Text'), [
                Grid::make(['default' => 1, 'sm' => 2])
                    ->schema([
                        Select::make('heading_size')
                            ->label(__('Heading size'))
                            ->hintIcon(self::HELP_ICON, __('Same as inner page banners follows Branding\'s heading size and weight, like the titles of your other pages.'))
                            ->options($sizeOptions(self::headingSizes()))
                            ->default(static::defaultHeadingSize())
                            ->selectablePlaceholder(false),
                        Select::make('subtitle_size')
                            ->label(__('Subtitle size'))
                            ->options($sizeOptions(self::SUBTITLE_SIZES))
                            ->default(static::defaultSubtitleSize())
                            ->selectablePlaceholder(false),
                    ]),
            ], 49),
            PanelToggle::advanced('classes', __('CSS ID & classes'), static::advancedFields()),
        ];
    }

    protected static function layoutFields(): array
    {
        return [
            Grid::make(2)->schema([
                Select::make('height')
                    ->label(__('Height'))
                    ->hintIcon(self::HELP_ICON, __('How tall the banner is. Full screen fills the visitor\'s screen below the menu.'))
                    ->options(array_map(fn (array $height): string => __($height[0]), self::heights()))
                    ->default(static::defaultHeight())
                    ->selectablePlaceholder(false),
                Select::make('align')
                    ->label(__('Text alignment'))
                    ->options(['center' => __('Centre'), 'left' => __('Left')])
                    ->default('center')
                    ->selectablePlaceholder(false),
            ]),
        ];
    }

    protected static function advancedFields(): array
    {
        return [
            BlockAppearance::cssClassField(),
        ];
    }

    public static function viewData(array $data, Page $page): array
    {
        $style = static::pick($data['style'] ?? null, self::STYLES, 'hero');
        $extraContentView = static::extraContentView($data);
        $imageUrl = $style === 'image' ? static::imageUrl($data['image'] ?? null) : null;

        return [
            'variant' => $style === 'inner' ? 'inner' : 'hero',
            'imageUrl' => $imageUrl,
            'imageOverlay' => $imageUrl ? BlockAppearance::imageOverlay($data) : null,
            'imagePosition' => static::pick($data['image_position'] ?? null, Colour::IMAGE_POSITIONS, 'center'),
            'headingClass' => self::headingSizes()[static::pick($data['heading_size'] ?? null, self::headingSizes(), static::defaultHeadingSize())][1],
            'subtitleClass' => self::SUBTITLE_SIZES[static::pick($data['subtitle_size'] ?? null, self::SUBTITLE_SIZES, static::defaultSubtitleSize())][1],
            'heightClass' => self::heights()[static::pick($data['height'] ?? null, self::heights(), static::defaultHeight())][1],
            'cssClass' => BlockAppearance::cssClasses($data['css_class'] ?? null),
            'isLeftAligned' => ($data['align'] ?? 'center') === 'left',
            'buttons' => static::validButtons($data['buttons'] ?? null),
            'proofAvatars' => collect(is_array($data['proof_avatars'] ?? null) ? $data['proof_avatars'] : [])
                ->map(fn (mixed $path): ?string => static::imageUrl($path))
                ->filter()
                ->take(5)
                ->values()
                ->all(),
            'featureImageUrl' => static::imageUrl($data['feature_image'] ?? null),
            'blockName' => static::name(),
            'extraContentView' => $extraContentView,
            'isExtraContentBeside' => $extraContentView !== null
                && static::pick(static::extraContentPosition($data), self::EXTRA_CONTENT_POSITIONS, 'below') === 'beside',
        ];
    }
}
