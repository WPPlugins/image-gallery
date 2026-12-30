=== ImagePress – Front-End Photo Uploads & Member Galleries ===
Contributors: butterflymedia
Donate link: https://buymeacoffee.com/wolffe
Website: https://getbutterfly.com/
Tags: user submitted, frontend upload, photo contest, image upload, gallery
Requires at least: 6.3
Tested up to: 7.2
Stable tag: 1.6.2
Requires PHP: 7.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

For communities, clubs and photographers: let members upload photos from the front end, moderate them, and show them in responsive galleries.

== Description ==

ImagePress lets your visitors and members upload photos from the front end of your site, then shows them in a responsive gallery. No dashboard access needed: people pick a photo, add a caption and a category, and submit. You review the upload, approve it, and it appears in the gallery.

Use it for:

* **Photo contests and competitions**: collect entries through an upload form, moderate them, and show them in a gallery. Each photo is a regular WordPress post, so any voting, rating or "like" plugin that works with posts works with ImagePress
* **User-submitted photos and user-generated content**: let your audience share their pictures on your site
* **Camera clubs and photography communities**: member galleries, author profiles and portfolios
* **Clubs, schools, charities and events**: collect photos from members, parents or attendees in one place
* **Client and customer uploads**: before and after photos, product photos, project photos

[PosterSpy](https://posterspy.com/), the community for poster artists, was built on ImagePress.

### Features

* Front-end photo upload form, with drag and drop
* Two blocks, **ImagePress Gallery** and **ImagePress Upload Form**, with all options in the block sidebar (WordPress 7.0+), plus shortcodes for any editor, widget or template
* Moderation queue, with email notifications for new, approved and rejected photos
* Optional terms and conditions checkbox on the upload form
* Upload limits per user and site-wide, spam protection (honeypot and rate limit) and server-side file checks
* Image categories, with filters and sorting on the gallery
* CSS grid or masonry layout, columns and images per page set per gallery
* Author profiles and portfolios
* Lightweight: no jQuery on the front end, and scripts and styles load only on pages that use ImagePress
* Works with your theme, on phones, tablets and desktops

Phone photos just work: WordPress 7.1 converts HEIC and AVIF images in the browser before they are uploaded.

### Getting started

1. Install and activate ImagePress
2. Create a page called "Submit a photo" and add the **ImagePress Upload Form** block (or the `[imagepress-add]` shortcode)
3. Create a page called "Gallery" and add the **ImagePress Gallery** block (or the `[imagepress-loop]` shortcode)
4. Go to **ImagePress → ImagePress Settings** to turn on moderation, require registration, set upload limits and change the form labels

The **Shortcode Generator** tab in the settings builds a shortcode for you.

### Tutorials

* [How to let users upload photos to WordPress](https://getbutterfly.com/how-to-let-users-upload-photos-to-wordpress/)
* [How to run a photo contest in WordPress](https://getbutterfly.com/how-to-run-a-photo-contest-in-wordpress/)
* [How to build a camera club website with WordPress](https://getbutterfly.com/how-to-build-a-camera-club-website-with-wordpress/)
* [Collect photos from your community with WordPress](https://getbutterfly.com/collect-photos-from-your-community-wordpress/)

### ImagePress PRO

[ImagePress PRO](https://getbutterfly.com/wordpress-plugins/imagepress/) adds likes, collections, awards, user following, notifications, bulk uploads, detail and progress shots, and front-end account features. View the [demo](https://getbutterfly.com/wordpress-plugins/imagepress/).

If ImagePress has helped your site, please [leave a review on WordPress.org](https://wordpress.org/support/plugin/image-gallery/reviews/#new-post).

### From the same author

* [Lighthouse - WordPress Performance & Speed Optimization Plugin](https://getbutterfly.com/wordpress-plugins/lighthouse/)
* [eCards - WordPress eCard Plugin with Email Designer](https://getbutterfly.com/wordpress-plugins/wordpress-ecards-plugin/)
* [Repeater for Gravity Forms - Repeater Field Add-on](https://getbutterfly.com/wordpress-plugins/gravity-forms-repeater-plugin/)
* [Fixtures & Results - WordPress Sports League & GAA Club Plugin](https://getbutterfly.com/wordpress-plugins/fixtures-and-results/)
* [WP Google Consent Platform (GCP)](https://getbutterfly.com/wordpress-plugins/wp-gcp-a-wordpress-plugin-for-google-consent-mode-v2/)

Explore more [WordPress Plugins](https://getbutterfly.com/wordpress-plugins/).

== Installation ==

1. Upload `/image-gallery/` to the `/wp-content/plugins/` directory, or install it from **Plugins → Add New**
2. Activate the plugin through the **Plugins** menu in WordPress
3. Add the **ImagePress Upload Form** and **ImagePress Gallery** blocks to your pages (see "Getting started" above)

== Frequently Asked Questions ==

= How do I create my first gallery? =

Create a page and add the **ImagePress Gallery** block, or the `[imagepress-loop]` shortcode. Add the **ImagePress Upload Form** block, or the `[imagepress-add]` shortcode, to another page so people can submit photos. Uploaded photos appear in the gallery once they are approved (or straight away if moderation is off). The full walkthrough is in [How to let users upload photos to WordPress](https://getbutterfly.com/how-to-let-users-upload-photos-to-wordpress/).

= Can I run a photo contest with ImagePress? =

Yes. Add the upload form to a contest page, turn on moderation, and optionally turn on the terms and conditions checkbox for your contest rules. Use a category for each contest (the upload form can fix the category, so every entry lands in the right place), and show that category with the gallery block. Each photo is a WordPress post (custom post type), so you can add voting or ratings with any voting plugin that supports custom post types. See [How to run a photo contest in WordPress](https://getbutterfly.com/how-to-run-a-photo-contest-in-wordpress/) for a step-by-step guide.

= Can visitors upload photos without an account? =

Yes. In **ImagePress Settings → Settings**, choose whether uploads need a registered, logged-in user. With registration off, anyone can upload; the honeypot, the rate limit (20 uploads per hour per visitor) and moderation keep spam out.

= How do I moderate uploads? =

Turn on **Image moderation** in the settings. New photos are saved as pending and you get an email. Approve them from **ImagePress → All images**. Authors can get an email when their photo is approved or rejected.

= Can I limit how many photos each person uploads? =

Yes. Set a site-wide limit in **ImagePress Settings → Upload**, or a limit for one user in their profile. You can also set the maximum file size.

= Can I organize photos into separate galleries? =

Yes. Use image categories, then show one category per gallery block (or `[imagepress-loop category="your-category-slug"]`). Turn on the filters to let visitors search, sort and filter the gallery.

= Which shortcodes are available? =

* `[imagepress-add]`: the upload form
* `[imagepress-add category="landscapes"]`: the upload form, with a fixed (hidden) category
* `[imagepress-loop]`: the gallery
* `[imagepress-loop category="landscapes" count="12" columns="4" filters="yes"]`: one category, 12 images, 4 columns, with filters
* `[imagepress-loop user="7"]`: photos by one user

= Do the blocks work on older WordPress versions? =

The blocks need WordPress 7.0 or newer. On older versions, use the shortcodes; they have the same options.

= Will ImagePress work with my theme? =

Yes. The gallery and form use your theme's fonts and colours and adapt to phones, tablets and desktops.

== Screenshots ==

1. A photo gallery in a CSS grid, with filters, titles, categories, views and comments
2. The front-end upload form, with drag and drop
3. Submitted photos in the WordPress dashboard, with thumbnails, authors and categories
4. General settings: registration, moderation, redirects and email notifications
5. The grid configurator: layout, thumbnail size, what each image box shows, columns and sorting
6. Form labels and upload success messages, all editable or translatable
7. Upload settings: file size, terms and conditions, and per-user and site-wide upload limits

== Changelog ==
= 1.6.2 =
* SECURITY: Password-protected images are no longer shown in galleries and related images, and their page asks for the password (reported by Neil Feng)

= 1.6.1 =
* SECURITY: Shortcodes typed in the title or description of an uploaded image are shown as text
* SECURITY: New installs only accept uploads from registered users and moderate them, as the Setup tab recommends; existing settings do not change
* FIX: Image pages gave a 404 on new installs until the permalinks were saved
* FIX: Fatal error with themes that have their own `pagination()` function
* FIX: A failed upload no longer creates an empty image and says "Image uploaded!"
* FIX: The Delete button on the image page also removes the file from the Media Library, and works after an update
* FIX: Moderated uploads sent two emails to the administrator
* FIX: "More by the same author" showed everyone's images for guest uploads
* FIX: "Most views" lists the images with no views last instead of leaving them out
* FIX: Empty heading on image pages
* PERFORMANCE: The image quality setting only applies to ImagePress uploads, not to every JPEG on the site
* PERFORMANCE: Fewer database queries in the admin menu and no database writes when a gallery is shown

= 1.6.0 =
* FEATURE: New Setup tab with installation checks (image slug, single image template, default user role) and the registration and moderation settings
* FEATURE: New Image Settings tab with the single image page width and image size
* FEATURE: All 11 Pro card styles in the Configurator, with card height, corner radius, gap and accent colour
* FEATURE: Grid width (default, wide, full width), 1 to 12 images per row and a minimum card width; the grid adapts to smaller screens
* FEATURE: New large square (480x480) thumbnail size
* UPDATE: "Always moderate one category" is now a category dropdown, like in Pro; select the category again after updating
* UPDATE: The "Sort images" Configurator setting now sets the gallery order
* UPDATE: Removed the delete redirect setting; after deleting an image, users go to the home page
* UPDATE: Removed the "Most liked" gallery filter, as likes are a Pro feature
* UPDATE: Removed an unused script (jquery.main.js) and unused functions
* FIX: Upload limits were never enforced, and the Users column always showed 0 images
* FIX: An empty image quality setting saved every new JPEG on the site at the lowest quality
* FIX: The redirect after upload failed with a "headers already sent" warning and cut the page off
* FIX: Status emails were sent for normal posts too, and guest uploads gave PHP warnings
* UPDATE: The approved and declined emails are on by default on new installs (the old default value never matched the checkbox)
* FIX: Gallery filter dropdowns went blank after filtering, and filtering by date alone gave a PHP warning
* FIX: Pagination showed inside the grid instead of below it
* FIX: Galleries set to 1 image per row showed 2 columns on tablets
* FIX: PHP warnings for images with no category or no featured image, and for settings saved by older versions
* FIX: Related author images had an invalid height and no alt text
* FIX: Removed a stray byte order mark from cinnamon-users.php
* SECURITY: Escaped the upload button label and the terms checkbox message

= 1.5.0 =
* FEATURE: ImagePress Gallery and ImagePress Upload Form blocks, registered in PHP only (no build step); the editor builds the sidebar controls (category, number of images, columns, user, filters) and previews the block with the same code as the shortcodes; needs WordPress 7.0, shortcodes still work everywhere
* FIX: `[imagepress-loop sort="views"]` showed an empty gallery; it now sorts by views, and images with no views yet are listed last
* FIX: The "Most comments" gallery filter now sorts by comment count
* DOCS: New plugin description, use cases (photo contests, user-submitted photos, camera clubs), getting started steps, FAQs and screenshot captions

= 1.4.1 =
* UPDATE: Tested up to WordPress 7.2

= 1.4.0 =
* SECURITY: Server-side image type and size checks on upload; upload login and quota settings are enforced on the server
* SECURITY: Remove an unused AJAX action that let anyone change the order of posts
* SECURITY: Escape image titles and URLs in galleries and the editor
* FEATURE: Honeypot field and per-visitor upload rate limit (20 per hour, `imagepress_rate_limit` filter)
* FEATURE: Shortcode generator in Settings
* PERFORMANCE: CSS grid and CSS columns replace jQuery Masonry and the equal-height script; no jQuery or jQuery UI on the front end; scripts and styles only load on pages that use ImagePress
* ACCESSIBILITY: Labels on the upload form fields; native confirmation dialog
* UPDATE: Requires WordPress 6.3

= 1.3.3 =
* SECURITY: Strengthen front-end image editing and AJAX request validation
* UPDATE: Tested up to WordPress 7.1
* DOCS: Improve the plugin overview, add FAQs, and add WordPress Plugins and donation links

= 1.3.2 =
* CLEANUP: Removed unused code

= 1.3.1 =
* UPDATE: Update WordPress compatibility

= 1.3.0 =
* FIX: Fix Authenticated (Administrator+) Stored Cross-Site Scripting via Plugin Settings CVE ID: CVE-2024-9776 (props å®¶æ¡¥ çŽ‹)
* FIX: Fix Cross-Site Request Forgery to Plugin Settings Update CVE ID: CVE-2024-9778 (props Michelle Porter)
* FIX: Fix Missing Authorization to Authenticated (Subscriber+) Arbitrary Post Deletion and Post Title Update CVE ID: CVE-2024-9824 (props Michelle Porter)

= 1.2.2 =
* FIX: Fix textdomain
* UPDATE: Reduce WordPress requirement to 4.9 (from 5.0)
* UPDATE: Replace external Font Awesome icons with local Akar icons
* UPDATE: Remove obsolete functionality (legacy widgets and SlickJS library)

= 1.2.1 =
* FIX: Fix gallery filter placeholders
* UPDATE: Update WordPress compatibility

= 1.2.0 =
* UPDATE: Update Upgrade tab
* UPDATE: Update WordPress compatibility

= 1.1.1 =
* FIX: Fix console error due to non-initialized element
* UPDATE: Update screenshots
* UPDATE: Update readme.txt
* UPDATE: Update demo links

= 1.1.0 =
* FIX: Fix missing thumbnails in specific configurations
* FIX: Fix nonce being echoed instead of returned, breaking the page editor
* UPDATE: Update WordPress compatibility

= 1.0.8 =
* UPDATE: Updated WordPress compatibility

= 1.0.7 =
* UPDATE: Updated WordPress compatibility

= 1.0.6 =
* UPDATE: Updated WordPress compatibility
* UPDATE: Updated plugin assets
* UPDATE: Set up plugin demo

= 1.0.5 =
* UPDATE: Updated WordPress compatibility

= 1.0.4 =
* UPDATE: Updated PHP requirements
* UPDATE: Updated WordPress compatibility

= 1.0.3 =
* UPDATE: Updated PHP requirements
* UPDATE: Updated WordPress compatibility

= 1.0.2 =
* UPDATE: Updated WordPress compatibility
* UPDATE: Updated PHP compatibility
* UPDATE: Added plugin assets
* UPDATE: Updated FontAwesome (5.0.13 -> 5.1.1)
* UPDATE: Code compliance/standards updates

= 1.0.1 =
* UPDATE: Removed unnecessary installation steps
* UPDATE: Grouped email options together
* UPDATE: Moved installation steps to plugin dashboard
* UPDATE: Cleaned up CSS

= 1.0.0 =
* UPDATE: Added settings page and shortcodes

= 0.9.4 =
* UPDATE: Updated WordPress compatibility
* UPDATE: Updated PHP compatibility

= 0.9.3 =
* UPDATE: Updated readme.txt file (relevant tags)
* UPDATE: Updated WordPress compatibility

= 0.9.2 =
* FIX: Fixed readme.txt file (changelog and relevant tags)
* UPDATE: Updated WordPress version requirement to include hosted translations

= 0.9.1 =
* FIX: Fixed readme.txt typo
* FIX: Moved SlickJS to plugin folder (from CDN)
* FIX: Renamed plugin file to have the same folder name (for WordPress.org-hosted translations)

= 0.9.0 =
* FIX: Fixed class constructor for PHP 7 compatibility
* FIX: Fixed plugin header, compatibility and requirements
* FIX: Removed obsolete, hardcoded jQuery script
* FIX: Fixed broken, unquoted field, injecting unwanted strings
* UPDATE: Moved admin CSS to external file
* UPDATE: Moved frontend CSS to external file
* UPDATE: Refactored gallery script (switched to SlickJS)

= 0.8b =
* FIX: Fixed minor bug with delayed image loading on Google Chrome

= 0.8a =
* FIX: Fixed compatibility for jQuery

= 0.8 =
* First release

