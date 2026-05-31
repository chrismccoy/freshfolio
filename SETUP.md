# Setting Up Fresh Folio

## 1. Install the Theme

### Option A: From a ZIP file
1. Compress the `freshfolio` folder into a `.zip`
2. In WordPress admin, go to **Appearance -> Themes -> Add New -> Upload Theme**
3. Pick the zip, click **Install Now**, then **Activate**

### Option B: Manual upload
1. Drop the whole `freshfolio` folder into `wp-content/themes/`
2. Go to **Appearance -> Themes** and click **Activate**

---

## 2. First Look at Your Site

Visit your site's front page. You'll see a fully populated theme with:
- A friendly hero section with placeholder copy ("A short headline goes here...")
- Four skill cards (Frontend / Backend / Data / Tooling)
- Recent posts in the "Featured Work" section
- A contact CTA at the bottom

Everything you see is editable from one screen. Let's go there next.

---

## 3. Open Theme Options

Head to **Appearance -> Fresh Folio Options** in the admin sidebar.

You'll see a tabbed settings page with nineteen sections, each with a little icon:

| Tab | What it controls |
|---|---|
| **Home - Hero** | The big intro section at the top of your home page |
| **Home - Skills** | The skill cards (1-12 of them, your choice) |
| **Home - Featured Work** | The "recent projects" grid + "See all work" button |
| **Home - Contact CTA** | The bottom call-to-action banner - toggle it on/off globally |
| **Single Post** | Labels on individual project pages (Year, Role, Type, Client, Status, "Back to projects"), plus headings for the Project Details cards, Key Features section, and the number of Related projects shown |
| **Projects Page** | The eyebrow and lead on the "All Projects" page |
| **Stats Page** | The portfolio dashboard - meta cards, breakdown labels, everything |
| **Services** | Service cards (1-6) with per-card icon/pill/tone/intro/bullets/CTA, plus a numbered process section (1-6 steps) |
| **Contact Page** | Layout choice, sidebar card copy, form placeholders, budget tiers, project types |
| **Project Statuses** | Pill labels (Live, In progress, Archived, Client work) |
| **Archive Filters** | Show/hide the filter buttons on category/tag/search archives |
| **Contact Page - FAQ** | 1-20 Q/A pairs for the contact page |
| **Social Links** | GitHub, LinkedIn, and Codester URLs |
| **Header** | The "Get in touch" button label |
| **Footer** | Brand line, description, column headings (Navigate / Elsewhere), copyright, plus the floating "back to top" button (on/off, label, reveal threshold) |
| **404 / Error Pages** | The "Page not found" page copy and buttons |
| **Empty States** | What visitors see when a search comes up empty |
| **Archive Pages** | Eyebrow labels on category/tag/search/archive heroes |
| **Search** | Search placeholder + palette heading + hint text |

Every field comes pre-filled with a sensible default. You can save as-is and have a complete-looking site, or edit fields one by one to personalize.

### How saving works

Each tab has its own **Save changes** button - edits stay local to the tab you're editing.

- Edit a field -> an orange dot appears on the tab name (unsaved indicator)
- Click **Save changes** -> green toast in the top-right confirms the save
- Try to switch tabs with unsaved changes -> friendly modal prompt asks before discarding
- Each tab also has a **Reset to defaults** link -> restores every field in that tab to its original value (asks for confirmation first - this can't be undone)

---

## 4. One-Click Demo Setup (Optional)

If you want to see the theme fully populated before customizing - or you want a head start for a senior full-stack engineer persona - visit **Appearance -> Fresh Folio -> Demo Content**.

Two one-click buttons:

### Apply demo options
Writes a complete preset into Theme Options - hero copy, skill cards, stats counts, FAQ, contact info, footer description, all of it. **Overwrites** your current Theme Options.

### Import sample content
Creates 6 sample projects (with all the project meta filled in), 5 page-template pages (Projects, Skills, Stats, Services, Contact), 4 categories, and 8 tags - directly. No manual XML upload, no WordPress Importer plugin required.

Both actions show a confirmation modal before running and a toast notification when done.

> **Note:** The XML does not bundle images. Featured images on demo projects will be empty until you upload your own.

---

## 5. Customize for Yourself

Spend five minutes editing just these fields and your site will feel personal:

### Home - Hero tab
- **Section label** - replace `Developer` with your role (e.g. `iOS Engineer`, `Designer & Developer`)
- **Headline** - your short tagline
- **Lead paragraph** - one or two sentences about what you build

### Social Links tab
- Drop in your GitHub, LinkedIn, and other profile URLs
- Empty fields auto-hide the corresponding social icon

### Contact Page tab
- **Contact email** - where form submissions land (falls back to your WP admin email if blank)
- **Booking calendar URL** - your Cal.com / Calendly / SavvyCal link (empty = card hides)
- **Timezone line** - free-form like "Based in EU (UTC+1). Working hours 9:00-18:00."

### Footer tab
- **Brand description** - short tagline shown in the footer
- **Copyright line** - leave blank and the theme auto-generates `(c) YEAR Site Name`
- **Show floating "scroll to top" button** - leave checked for the floating arrow in the bottom-right corner; uncheck to hide site-wide
- **Scroll-to-top button - accessible label** - what screen readers announce (defaults to `Back to top`)
- **Scroll-to-top reveal threshold (pixels)** - how far the visitor scrolls before the button fades in (default `400`)

### Services tab
- **Hero eyebrow** - short label above the headline (e.g. `Services / What I Build / How I Work`)
- **Hero headline** - supports `<br>` for line breaks and `<span class="text-accent">...</span>` to highlight a phrase in accent blue
- **Hero lead paragraph** - one or two sentences summarising what you offer
- **Number of service cards** - anywhere from 1 to 6. The grid auto-fits - 4 cards lay out 4-up, 5+ wrap cleanly. Saved values for slots beyond this count are kept but not rendered, so trimming the count never destroys copy.
- **Per-card fields** (repeated 1-6 times):
  - **Icon** - Font Awesome class (e.g. `fa-brands fa-react`, `fa-solid fa-server`)
  - **Pill label** - short tag rendered at the top of the card's gradient header
  - **Color tone** - pick from Blue / Purple / Green / Orange / Red. Drives the gradient, icon tint, pill color, bullet checkmark, and CTA hover all at once.
  - **Title** - bold heading inside the card body
  - **Intro paragraph** - one short sentence under the title
  - **Bullets** - one per line; each non-empty line renders as a check-mark bullet
  - **CTA label** - button text at the bottom of the card
  - **CTA URL** - leave empty to fall back to the Contact page URL automatically
- **Show process section** - toggle the numbered process grid on/off
- **Process section label** - eyebrow above the process heading (e.g. `Process`)
- **Process section title** - heading for the process block (e.g. `How I work`)
- **Number of process steps** - 1 to 6; the grid retunes columns per count
- **Per-step fields** - title + body paragraph for each step. Steps are numbered automatically (`01`, `02`, `03`...)

Hit **Save changes** at the bottom of each tab as you edit. Reload your site - done.

---

## 6. Publish Your First Project

Projects are just regular WordPress posts with extra metadata.

1. Go to **Posts -> Add New**
2. Write a title and body as usual
3. Set a **Featured Image** - it shows on the home grid and project page hero
4. Scroll down to the **Project Details** metabox and fill in:
   - **Year** - e.g. `2024` or `2024 -> ongoing` (also used as the "Timeline" line in the Project Details card)
   - **Role** - e.g. `Lead developer`, `Designer`
   - **Type** - e.g. `Client project`, `Open source`
   - **Client** - e.g. `Acme Inc`, `Internal / Personal project` (leave blank to hide the row)
   - **Status** - pick from Live / In progress / Archived / Client work
   - **Live URL** - link to a demo
   - **GitHub URL** - link to source
   - **Overview** - short summary that appears below the hero (optional)
   - **Screenshots** - pick images from your media library, drag to reorder
   - **Tech stack** - add a row per item with an icon class, a name (e.g. `React 18`), an optional role label (e.g. `Frontend`), and an accent color. Add as many or as few as you like - one project might list 3 items, another 8. Leave the section empty and the whole Tech Stack card hides itself.
   - **Key features** - add card-style highlights: each one has an icon, a title, a short description, and an accent color. The grid arranges itself: 1 card spans full width, 2 cards split the row evenly, 3+ lay out 3-up. Skip this section and the Key Features grid disappears.
   - **Feature blocks** - classic blocks with an icon, a title, an accent color, and a bullet checklist underneath (great for digging into what a project does)
5. Publish

The post is now part of your portfolio and appears on the home grid, the Projects page, and category/tag archives.

### What gets rendered where

Once you publish, the single project page lays out like this (top to bottom):
1. **Hero** - title, eyebrow, optional meta row, excerpt, live/GitHub buttons
2. **Featured image**
3. **Overview** - the summary you typed in the metabox
4. **Project Details** - two cards side-by-side: Tech Stack on the left, Role / Timeline / Client / Status on the right (each side hides if its data is empty)
5. **Screenshots** - gallery you picked, opens in lightbox or new tab depending on your Single Post settings
6. **Key Features** - the icon-led card grid (hidden if empty)
7. **Feature blocks** - your 2x2 highlight grid (hidden if empty)
8. **Related projects** - automatic, based on shared categories/tags
9. **Prev / Next** - the two surrounding projects

---

## 7. Publish the Services Page (Optional)

The theme includes a dedicated Services page template - service cards with gradient headers, a numbered process section, and a closing CTA.

If you ran the demo importer in Step 4, a `/services/` page already exists with the template assigned. Skip to **8** below.

Otherwise, create it manually:

1. Go to **Pages -> Add New**
2. Title it `Services` (or whatever you prefer)
3. In the right-hand sidebar, open **Page Attributes -> Template** and pick **Services**
4. **Publish**

The page now renders the cards + process steps from the **Services** Theme Options tab. There's nothing to add inside the page editor - the entire layout is driven by Theme Options. (You can still type into the page body; it shows under the hero when the lead-paragraph option is empty.)

A **Services** link is added to the primary nav automatically whenever a page using this template exists.

---

## 8. Set Up the Menu (Optional)

The theme provides a clean fallback menu out of the box, but you can override it:

1. Go to **Appearance -> Menus**
2. Create a new menu, assign it to the **Primary** location
3. Add your custom links / pages - they render in the header
4. The "Get in touch" button stays put next to the menu - no need to add it

For the footer, assign a menu to the **Footer** location. If you don't, the theme shows a tidy fallback (Skills / Work / Contact).

---

## 9. Common Tweaks

### Change the number of skill cards
**Home - Skills tab -> Number of skill cards** - set anywhere from 1 to 12. Extra fields appear automatically.

### Hide the contact info sidebar
**Contact Page tab -> Page layout** - switch from `Form + info sidebar` to `Full-width form only`.

### Disable the global CTA banner
**Home - Contact CTA tab -> Show global CTA section** - uncheck to hide it across home, skills, and stats pages.

### Add a budget dropdown to the contact form
**Contact Page tab -> Budget options** - paste your tiers, one per line, in `slug|label` format. Example:
```
small|< $5k
medium|$5k-15k
large|$15k-50k
enterprise|$50k+
```
Leave blank to hide the budget field entirely.

### Change the search placeholder everywhere
**Search tab -> Search input placeholder** - one field, used in the header, the keyboard palette, and the search results page.

### Rename Stats stacks
**Stats Page tab** - scroll down to find label, count, subtitle, and icon fields for each of the four stacks. Set counts to `0` to hide a stack from the totals.

### Change how many related projects show on a single post
**Single Post tab -> Related - number of posts shown** - anywhere from 1 to 12 (default 2). The whole Related section hides automatically if no posts qualify.

### Pick accent colors for project details
The Tech Stack icons, Key Features cards, and Feature blocks all share the same accent color picker - six options: blue, green, red, purple, orange, and the default theme blue. Mix and match per item to give each project a distinct visual rhythm.

### Hide a whole section on a single project
Leave the section's metabox empty and the front-end skips it entirely - no orphan "Tech Stack", "Key Features", or "Feature blocks" headings will show up. Same for the Project Details card: if Role, Year, Client, and Status are all blank, the right-hand info card hides too.

### Change how many service cards show on the Services page
**Services tab -> Number of service cards** - set anywhere from 1 to 6. Extra per-card fields appear automatically. The grid auto-fits the count - 4 cards lay out 4-up at desktop, 5+ wrap to a second row.

### Hide an individual service card without losing its copy
On the **Services** tab, clear that card's **Title** and **Intro paragraph** fields. The card vanishes from the front end but your saved bullets, icon, and CTA stay intact for when you want to bring it back.

### Repoint a service card's CTA
**Services tab -> Card N -> CTA URL** - set it to a contact page, a Calendly link, an external form, anywhere. Leave it blank and the button automatically points at your Contact page so it never 404s.

### Highlight a phrase in the Services hero headline
Wrap the words you want colored in `<span class="text-accent">...</span>`. Example: `Senior engineering<br><span class="text-accent">across the stack</span>` - only "across the stack" renders in accent blue. Line breaks use `<br>`.

### Drop the process section from the Services page
**Services tab -> Show process section** - uncheck. The page renders hero -> service cards -> CTA only.

### Disable the floating "back to top" button
**Footer tab -> Show floating "scroll to top" button** - uncheck. Removes the button site-wide.

### Make the "back to top" button appear sooner or later
**Footer tab -> Scroll-to-top reveal threshold** - lower the number (e.g. `200`) for an earlier appearance, raise it (e.g. `1200`) to make it only show up on really long pages.
