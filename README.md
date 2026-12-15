# Badminton Academy WordPress Theme

A standalone responsive theme for WordPress 6+ and PHP 8+. No page builder or third-party plugin is required.

## Installation
1. Upload `badminton-academy.zip` in **Appearance → Themes → Add New → Upload Theme**, or extract the folder into `wp-content/themes/`.
2. Activate **Badminton Academy**.
3. Open **Academy Theme Settings** in the dashboard and review each section.
4. Create WordPress menus under **Appearance → Menus** and assign Primary Menu, Mobile Menu and Footer Menu.
5. Add coach profiles under **Coaches → Add New**. Set a featured image, write the full bio, and complete the Coach Profile Details fields.
6. Add tournaments under **Academy Events → Add New**. Set a featured image and complete the Event Details fields (date, location, status and registration URL).
7. Create a page and assign it as the Posts page if you want a blog. The homepage uses the `front-page.php` template when WordPress is configured to show a static homepage.

## Settings panels
- **Global Settings:** academy identity, colors, fonts, logo/favicon URL, WhatsApp, section visibility/order, SEO description, custom CSS and trusted header/footer scripts.
- **Header:** CTA label and destination, phone number. Menu assignments are managed by WordPress.
- **Hero:** desktop/mobile images and video URLs, overlay, badge, heading, copy, buttons and stats.
- **About Us:** title, subtitle, HTML-safe content, image/video URL, CTA and highlight repeater.
- **Programs:** edit the JSON array to add, remove, reorder or hide program cards. Each item supports title, description, age, batch, duration, fee, image URL, button, URL and `visible`.
- **Why Choose Us:** edit feature objects with `icon`, `title`, and `description`.
- **Coaches Section:** section text, number of coaches and archive CTA. Actual profiles are managed in the Coaches post type.
- **Facilities:** JSON array of image URL, title and description.
- **Achievements:** JSON arrays for awards and counters.
- **Gallery:** separate photo and video toggles and JSON arrays. Photo items use `url`, `alt`, and optional `visible`; video items use `url`, `title`, and optional `visible`. YouTube, Vimeo and MP4 URLs are supported.
- **Tournaments & Events:** section headings. Individual event records are managed in the Academy Events post type.
- **Footer:** contact details, social links JSON, Google Maps embed URL, directions URL, copyright tokens and developer credit.

## Changing colors
Go to **Academy Theme Settings → Global Settings** and edit Primary color, Accent color and Secondary accent. The site uses these values as CSS custom properties throughout the theme. Heading and body font fields accept Google Fonts family names.

## JSON repeaters
Repeaters are stored as JSON arrays in the corresponding text area. Use valid JSON with double quotes. Example:
```json
[
  {
    "title": "Junior Training",
    "description": "Skill development and fun.",
    "age": "8–14 years",
    "batch": "4 PM",
    "duration": "8 weeks",
    "fee": "",
    "image": "https://example.com/junior.jpg",
    "button": "Enquire",
    "url": "#contact",
    "visible": true
  }
]
```
For photo gallery, use objects such as `{"url":"https://example.com/photo.jpg","alt":"Players training","visible":true}`. For videos, use `{"url":"https://youtu.be/VIDEO_ID","title":"Training highlights","visible":true}`.

## Notes
- The theme intentionally avoids bundling stock photos. Upload your own academy photography and use its Media Library URL in the relevant fields.
- For security, header/footer scripts are saved only for administrators with `unfiltered_html`.
- Use HTTPS URLs for media and external links. Keep image dimensions optimized (WebP recommended) and upload descriptive alt text through the gallery fields.
- The theme includes basic SEO description output and SportsActivityLocation / LocalBusiness JSON-LD. For advanced SEO workflows, a dedicated SEO plugin can coexist with the theme.
- Run Lighthouse/PageSpeed after adding real content. Performance scores depend on hosting, image sizes, third-party embeds, fonts and plugins; no theme can guarantee a fixed score in every environment.

## Automatic theme updates (GitHub Releases)
The theme includes a native WordPress updater that checks a public GitHub repository for its latest published release. To enable it:
1. Create a **public** GitHub repository for this theme and upload the theme source.
2. Create a GitHub Release with a semantic version tag such as `v1.1.0`.
3. Attach a ZIP asset named exactly `badminton-academy.zip`. The ZIP must contain the `badminton-academy/` theme folder at its top level (with `style.css` inside that folder); do not attach GitHub's automatically generated Source code ZIP as the named asset.
4. In WordPress, open **Academy Theme Settings → Updates**, enter `owner/repository`, and save.
5. WordPress will check for newer releases and show the normal theme update notice under **Dashboard → Updates** / **Appearance → Themes**. Updates are installed using WordPress' native updater.

The updater checks GitHub every six hours and requires outbound HTTPS access from the WordPress server. It currently supports public GitHub repositories; private repositories and non-GitHub update servers are not configured. Keep a backup before updating.
