# Theme builder

**Where:** Admin › Website › Theme builder
**Who can use it:** administrators with the page permissions (*view*, *create*, *update* and *delete pages*), as for pages and the block library.

The Theme builder lets you build the site's **header** and **footer** from blocks, as you build a page, and choose where each one is shown. With a blog, it can also lay out **blog posts** and the **blog's pages of posts** (see [Blog post templates](#blog-post-templates) and [Blog archive templates](#blog-archive-templates)). Wherever a template applies, it's shown in place of the standard header or footer. With no template, the standard ones show, styled in [Branding](branding.md) and filled from [Navigation](navigation.md), so the site looks right without any templates at all.

## The standard header and footer

At the top of the Theme builder, a card for the **standard header** and one for the **standard footer** says where each is shown (on every page, everywhere except where a template applies, or not at all because a template is shown on every page instead). Each has:

- **Edit links:** Website › Navigation, on its Header or Footer tab;
- **Edit colours:** Branding › Header & footer;
- **Customise:** makes a template from the standard one, as blocks you can change, and opens it in the visual builder. A customised header keeps the standard header's behaviour from Branding. The new template is **off** until you turn it on, so visitors keep seeing the standard one meanwhile.
- **Edit "<name>":** in place of Customise when one of your templates is shown on every page instead. It opens that template in the visual builder, rather than making another. With templates on some pages only, Customise stays, as the standard one still shows everywhere else.

Navigation and Branding also say when a template is shown instead of the standard header or footer, naming it with a link to open it.

## Making a template

1. Go to *Website › Theme builder* and click **New template**.
2. Give it a **Name** (only shown in the admin), choose **What it is** (Header or Footer) and where it's **Shown on**:
   - **Every page**;
   - **Only the pages chosen**;
   - **Every page except those chosen**.
3. Under **Start from**, pick a ready-made layout from the pictures:
   - **Headers:** the standard header (logo on the left, links and buttons on the right), links in the middle, logo in the middle with the links underneath, logo between the links, logo and a menu button, a **Top bar** above the standard header, or start empty.
   - **Footers:** the standard footer (logo, tagline and social icons beside the link columns, with the copyright line underneath), simple (the copyright line and social icons in one bar), logo and link columns with a bar underneath, centred, a call to action above the columns, or start empty.

   The layouts are ordinary blocks, so everything in them can be changed. Their links still come from Navigation, and footers sit on the Branding footer colours (**Background › Footer colours**), so later changes there still apply. The footer's tagline is copied in as text.
4. Click **Create**. It opens in the visual builder, on its own (the site's current header and footer are hidden while you work on it).
5. Change it, or add blocks with **+**, as on a page. The quickest header is one **Header bar** block: the logo, links, account links and a button, laid out by its Style. For a layout of your own, use a **Section** with a row of columns (for example ¼ + ½ + ¼): the **Logo** in the first column, the **Menu** in the middle and the **Account links** at the end.
6. **Save**. If the template is on, visitors see it straight away wherever it applies.

**On** (in the list, and in the template's form) turns a template on and off. Turn it off to work on it without visitors seeing it.

What a template is (header or footer) can't change once it's made, because some blocks only fit one or the other.

### How the header behaves

A header template's **Header settings** (in the visual builder's toolbar, or the template's form) choose whether it **stays at the top** (always, or only when scrolling back up), **shrinks** and gets a **shadow** once the page scrolls, and sits **over the first section** when a page opens with a Hero or Banner. They're the same settings as the standard header's in [Branding](branding.md#header--footer), but the template's own. They're saved straight away (not with Save), and the canvas shows the header over a **sample page**, so you can scroll and see them work. The sample page is never shown to visitors.

Over the first section, a **Header bar** on the Branding header colours turns see-through, as do the **Logo**, **Menu** and **Account links** blocks. A Header bar or Section with a **Background** of its own keeps it.

### Header and footer colours as a background

In a template, a Section's (or any block's, row's or column's) **Background** can also be **Header colours (Branding)** or **Footer colours (Branding)**: the background and text colours from Branding › Header & footer, so the template changes with them. On the footer colours, links, social icons and the site's name take the footer's link, social and heading colours, as in the standard footer.

### Which template is shown

Where more than one template could apply to a page, the one for **chosen pages** wins; otherwise the **most recently saved**. Pages that aren't built in the site builder (the blog, for example) use templates shown on **every page** (or every page except those chosen).

## Import and export

**Export** a template from its row in the list, the top of its form, or the visual builder's toolbar. The file holds its blocks, what it is (header, footer, blog post or blog archive) and, for a header, its Header settings. Where it's shown is left out, since it points at this site's pages.

**Import** on the Theme builder list makes a new template from a file: give it a name, choose the file, and it opens in the visual builder. It's made **off**, so choose where it's shown and turn it on when it's ready. Its blocks are checked against what that kind of template offers.

**Import page** in a template's visual builder (or **Import** in its form) replaces its blocks with a template of the same kind, with the same warning and Undo as a page. A header's settings come with it, and are saved straight away. A file of another kind is refused. You can also import and export single parts, as on a [page](pages.md#import-and-export).

## Template blocks

Besides every ordinary block (text, buttons, images, social icons…), templates have blocks of their own. They're only offered in templates.

| Block | In | What it shows and its settings |
|---|---|---|
| **Header bar** | Header | A whole header in one block. **Style:** logo on the left with the links on the right; logo on the left with the links in the middle; logo in the middle with the links underneath; logo in the middle of the links; or the logo and a menu button only (the mobile menu at every size). Each part can be turned off: the **logo** (and its height), the **links** from Navigation (**Edit links** changes them there and then, for the whole site), **Log in** (the account menu once signed in) and a **button** (its text and link, shown to visitors who aren't signed in or to everyone, in the Branding header button's colours or one of the site's button styles, and optionally kept beside the menu button on phones). **Show the menu button** below desktop or tablet width; the links, Log in and the button then move into the mobile menu. Layout: its height, content width, background (the Branding header colours, or see-through) and a line underneath. Its own link and mobile menu colours, as the Menu block's |
| **Top bar** | Header | A slim row above the header: a short line (such as opening hours), a **phone number** and **email** that can be tapped, and **social icons** (from Settings › General Settings › Social Links), styled in Design › Icon buttons and Icons. Contact details on the left and icons on the right, or everything in the middle; its content width; and **Hide on phones**. On the site colour, dark, unless its Background says otherwise |
| **Logo** | Header, footer | The Branding logo (the header's or the footer's), linking to the home page; its height and line-up. With no logo uploaded, the site's name |
| **Menu** | Header, footer | The header links from Navigation, with dropdowns and mega menus, and a menu button for the mobile menu on smaller screens. Its line-up, where the menu button takes over (tablet or desktop size), and its own link, hover and mobile menu colours (blank: the Branding header colours) |
| **Account links** | Header, footer | *Log in* and a button (e.g. *Get started*) for visitors, and the account menu once signed in. Their text, the button's link, and whether to show the button |
| **Footer links** | Footer | The link columns from Navigation › Footer, in up to four columns |
| **Copyright** | Header, footer | The copyright line from Navigation › Footer, or your own text: `{{ current_year }}` becomes this year and `{{ site_name }}` the site's name (the older `:year` still works) |

Everything else works as on a page: design options, copying and pasting styles, undo and redo, and *Edit as a form*.

## Blog post templates

When your app has SaaSykit's blog, the Theme builder offers a third kind of template, **Blog post**. It lays out each post's page: the template's blocks are the page, between the site's header and footer, and the post's title, description and image still go to search engines and share previews.

- **Shown on:** every post, only posts in the categories chosen, or every post except those in the categories chosen. As with pages, one for chosen categories wins, then the most recently saved. With no Blog post template, posts show as they always have.
- **A new one starts with the standard layout:** a narrow Section holding the post's title, details, image, text, share links and links to the previous and next posts, then Related posts under it. Change, move or remove any of them, or add any other block (a Mailing list sign-up, say).
- **On the canvas,** your latest published post fills the blocks, or a sample post before there are any.

Its own blocks:

| Block | What it shows and its settings |
|---|---|
| **Post title** | The post's title, as a Heading block draws one: its level (H1 as standard), alignment and Design › Heading text |
| **Post details** | The date, author and category on one line, each optional; the category, as a pill or a link, goes to its posts |
| **Featured image** | The post's first image, as uploaded or trimmed to a shape, with corners, border and shadow. Nothing shows for a post without one |
| **Post content** | The post's text, as written in Blog › Posts, styled by Design › Heading text and Body text |
| **Share links** | Icons to share the post on X, LinkedIn or Facebook, or by email, with an optional heading. Design › Icon buttons and Icons style them, as on Social follow |
| **Previous and next posts** | Links to the post before this one and the one after it, by date, each with a label (*Previous post*, *Next post*, or your own) and the post's title, and optionally its image. Optionally only from the same category. **When empty** decides what shows when there are no others |
| **Related posts** | Cards for more posts, from the same category first (or just the latest), up to 12, in 2 to 4 columns. Each card can show its image, date, category and description; Design › Items styles them. **When empty** decides what shows when there are no other posts |

Any text can also show the post's details as [dynamic content](pages.md#block-settings): `{{ post_title }}`, `{{ post_excerpt }}` (its description), `{{ post_date }}`, `{{ post_author }}` and `{{ post_category }}`. On other pages they're blank, or their fallback (`{{ post_title | our news }}`).

## Blog archive templates

A **Blog archive** template lays out the blog's own page (`/blog`) and each category's page, in the same way.

- **Shown on:** the blog and every category, only the categories chosen, or the blog and every category except those chosen. The blog's own page has no category, so a template for chosen categories never shows there. With no Blog archive template, they show as they always have.
- **A new one starts with the standard layout:** a Section with the archive's title, then its posts.
- **On the canvas,** the whole blog's posts fill it.
- **In search results:** the template's form has a **Title** and a **Description** for the blog's own page. A blank title uses the Archive title block's, or *Blog*. A category's page uses the category's name.

Its own blocks:

| Block | What it shows and its settings |
|---|---|
| **Archive title** | The category's name on a category's page; on the blog's own page, *The blog's title* (if blank, the title in the template's settings, then *Blog*). An optional line under it, its level (H1 as standard), alignment (centre as standard) and Design › Heading text |
| **Post list** | The archive's posts, newest first, as cards (as Related posts'), a page at a time: *Posts per page* (12 as standard, up to 48) and *Links to more pages*, with Previous and Next and the page numbers (on phones, Previous, Next and *Page 1 of 3*). Off, only the latest show. **When empty** decides what shows when there are none |

A Blog post or Blog archive template can start with a **Banner** or **Hero**. A header set to sit [over the first section](#how-the-header-behaves) then sits over it, as on a page. To match the banner on your other pages, set its background to *Same as inner page banners*, then choose the same under **Design › Layout › Height** and **Design › Text › Heading size**.

Any text can show `{{ archive_title }}`: the category's name, or the blog's title on its own page. That's the title in the Archive title block, then the one in the template's settings, then *Blog*. So one Banner headed `{{ archive_title }}` suits the blog and every category.

### Latest posts on any page

The **Latest posts** block, in the block picker whenever your app has a blog, shows the newest posts as the same cards on any page or template: how many (up to 12), from every category or one, and what each card shows. A home page's *From our blog*, say.

## Speed

A template is cached, so a header and footer on every page add almost nothing to it. Parts that are different for each visitor (the account links, and which menu link is the current page) are filled in on each request. A template is cached again whenever it, a page, the block library, Branding or Navigation is saved.

The post's own blocks are drawn for each post, while the rest of a Blog post template stays cached.

A template that can't be shown (because of a broken block, say) is skipped, and the standard header, footer or post shows instead.
