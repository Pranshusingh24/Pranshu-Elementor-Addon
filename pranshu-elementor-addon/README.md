# Pranshu Elementor Addon

A custom Elementor addon plugin that converts every section of any page into a fully editable Elementor widget. No coding required — edit all text, colors, typography, links, and repeatable items directly from the Elementor panel.

---

## Plugin Details

| Field        | Info                          |
|--------------|-------------------------------|
| Plugin Name  | Pranshu Elementor Addon       |
| Version      | 1.0.0                         |
| Author       | Pranshu Singh                 |
| Requires     | WordPress 5.6+, Elementor 3.0+|
| Text Domain  | pranshu-elementor-addon       |

---

## Folder Structure

```
pranshu-elementor-addon/
├── pranshu-elementor-addon.php     ← Main plugin file
└── widgets/
    ├── hero-section.php            ← Hero Section widget
    ├── trust-section.php           ← Trust / Stats Section widget
    ├── what-i-do-section.php       ← What I Do Section widget
    ├── why-work-with-me.php        ← Why Work With Me Section widget
    ├── portfolio-section.php       ← Portfolio Section widget
    ├── testimonials-section.php    ← Testimonials Section widget
    └── cta-section.php             ← CTA / WhatsApp Section widget
```

---

## Installation

### Method 1 — Upload ZIP (Recommended)

1. Download `pranshu-elementor-addon.zip`
2. Go to **WP Admin → Plugins → Add New → Upload Plugin**
3. Choose the ZIP file and click **Install Now**
4. Click **Activate Plugin**

### Method 2 — Manual via FTP / File Manager

1. Extract the ZIP
2. Upload the `pranshu-elementor-addon/` folder to:
   ```
   wp-content/plugins/pranshu-elementor-addon/
   ```
3. Go to **WP Admin → Plugins** and activate **Pranshu Elementor Addon**

---

## Requirements

- **WordPress** 5.6 or higher
- **Elementor** (free) 3.0 or higher — must be installed and active
- **Theme CSS** — this plugin outputs HTML only; all styling comes from your theme's existing CSS file

> ⚠️ If Elementor is not active, the plugin will show an admin notice and no widgets will load.

---

## How to Use

1. Open any page in **Elementor Editor**
2. In the left panel, search for any widget name OR scroll to the **"Pranshu Widgets"** category
3. Drag the widget onto the page
4. Edit all fields in the **Content** and **Style** tabs on the left

---

## Widgets Reference

### 1. Hero Section
**Search name:** `Hero Section`

| Tab | Editable Fields |
|-----|----------------|
| Content | Heading text, Description, Button 1 (label + URL), Button 2 (label + URL), Card logo image, Card heading, Card subtext, Card button (label + WhatsApp URL) |
| Style | Heading color & typography, Highlight/span color, Description color & typography, Button background, text color & typography |

---

### 2. Trust Section
**Search name:** `Trust Section`

| Tab | Editable Fields |
|-----|----------------|
| Content | Section heading, Stats repeater — each stat has: **Number** (e.g. `30+`) and **Label** (e.g. `Happy Clients`) |
| Style | Heading color & typography, Stat number color & typography, Stat label color & typography |

> ➕ Add or remove stats freely using the repeater.

---

### 3. What I Do Section
**Search name:** `What I Do Section`

| Tab | Editable Fields |
|-----|----------------|
| Content | Section title, Subtitle, Feature cards repeater — each card has: **Icon** (Elementor icon picker), **Title**, **Description** |
| Style | Section title color & typography, Subtitle color, Card title color & typography, Card description color, Icon color |

> ➕ Add, remove, or reorder service cards using the repeater.

---

### 4. Why Work With Me
**Search name:** `Why Work With Me`

| Tab | Editable Fields |
|-----|----------------|
| Content | Section title, Subtitle, Process cards repeater — each card has: **Icon**, **Title**, **Description** |
| Style | Section title color & typography, Card title color, Card description color, Icon color |

> ➕ Add, remove, or reorder process steps using the repeater.

---

### 5. Portfolio Section
**Search name:** `Portfolio Section`

| Tab | Editable Fields |
|-----|----------------|
| Content | Section title, Subtitle, Portfolio items repeater — each item has: **Icon**, **Project Title**, **Description**, **Button Label**, **Button URL** |
| Style | Section title color & typography, Card title color & typography, Card description color, Button background & text color |

> ➕ Add new projects or remove old ones anytime using the repeater.

---

### 6. Testimonials Section
**Search name:** `Testimonials Section`

| Tab | Editable Fields |
|-----|----------------|
| Content | Section title, Subtitle, Testimonials repeater — each testimonial has: **Quote text**, **Author Initials** (for avatar), **Author Name**, **Author Role / Company** |
| Style | Section title color & typography, Quote text color & typography, Author name color, Author role color, Avatar background & text color |

> ➕ Add as many testimonials as needed using the repeater.

---

### 7. CTA Section
**Search name:** `CTA Section`

| Tab | Editable Fields |
|-----|----------------|
| Content | Heading, Subtext, Button label, WhatsApp URL, LordIcon JSON URL |
| Style | Heading color & typography, Subtext color & typography, Button background color, Button text color & typography |

> 💡 To change the WhatsApp number, update the URL in the format:
> `https://wa.me/91XXXXXXXXXX?text=Your+message+here`

---

## Important Notes

- **No CSS or JS is included** in this plugin — all styling is handled by your theme's existing CSS files.
- All HTML class names (`.hero`, `.trust-section`, `.features`, `.portfolio`, etc.) are **identical** to the original template, so your theme CSS works without any changes.
- Icons use the **Elementor Icon Picker** — Font Awesome icons are supported if already loaded by your theme or Elementor.
- The **LordIcon** animation in the CTA section requires the LordIcon script to be loaded in your theme.

---

## Troubleshooting

| Problem | Solution |
|---------|----------|
| Widgets not showing in Elementor | Make sure Elementor is installed and active |
| `Failed to open stream` error | Check that the `widgets/` folder exists inside the plugin folder and all 7 PHP files are present |
| Styles not applying | This plugin has no CSS — check your theme's CSS file is enqueued correctly |
| Icons not showing | Ensure Font Awesome is loaded (Elementor loads it by default) |
| LordIcon not animating | Add `<script src="https://cdn.lordicon.com/lordicon.js"></script>` to your theme's `footer.php` |

---

## Adding a New Widget (For Developers)

1. Create a new file in `widgets/` — e.g. `widgets/my-new-section.php`
2. Define a class extending `\Elementor\Widget_Base`
3. Register it in the main plugin file inside `register_widgets()`:
   ```php
   'my-new-section' => 'PEA_Widget_My_New_Section',
   ```
4. The plugin auto-loads it if the file exists — no other changes needed.

---

## Changelog

### v1.0.0
- Initial release
- 7 widgets: Hero, Trust, What I Do, Why Work With Me, Portfolio, Testimonials, CTA
- Full Content + Style tab controls for every widget
- Repeater support for stats, feature cards, portfolio items, and testimonials

---

## License

This plugin is custom-built for personal use by **Pranshu Singh**.  
Not for redistribution or resale.
