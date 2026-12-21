ABHYUDAYA CMS – WEBSITE SOURCE
============================
Folder structure
  index.php                 Homepage (open this first)
  about.php, contact.php   About and Contact pages
  *.php                     Seven service pages in the same root directory
  header.php, footer.php    Shared header, navigation, footer and scripts
  assets/css/                style.css, pages.css, motion.css, strategic.css
  assets/js/                 script.js, motion.js, strategic.js
  assets/images/             WebP photographs, logo and SVG graphics

Extract the ZIP into your WAMP/Apache document root and open index.php through the local HTTP server (not directly from the file explorer). Keep all directories
together. You can also copy the entire extracted folder to WAMP/Apache www.
All document, image, CSS and JavaScript references use relative paths.
Bootstrap 5, Bootstrap Icons and Figtree use the existing CDN references;
internet access is needed for those resources and the Google Maps iframe.

Inner-page banners use 42px / weight 700 on desktop, 40px on tablet and
clamp(21px, 6.6vw, 31px) on mobile. Existing responsive card breakpoints are retained.

Before launch:
- The enquiry form posts to send-enquiry.php, which emails it to vinodvini934@gmail.com
  using PHP mail() (no SMTP, no captcha). Works on normal live hosting (cPanel etc.);
  local WAMP has no mail server, so test on the live site.
  Anti-spam: From is no-reply@<your-domain>, the visitor goes in Reply-To, the envelope
  sender (-f) matches From, the email has plain-text + HTML parts, and a hidden field blocks bots.
  For best inbox delivery, make sure your domain's SPF record includes your hosting server
  (most cPanel hosts set this up automatically).
- The map shows Bengaluru, Karnataka, India, because an exact company address was not supplied.
  Replace the map iframe with the genuine office location when confirmed.
- Replace the DP monogram with a genuine photograph of the proprietor if available.
  Add genuine team portraits, names and designations once supplied.
- New banner, project and contact-consultant photographs are illustrative, not verified photographs of the company.

New service pages reuse existing illustrative service and industry images. Replace these with client-provided project photography if available.

All ten public PHP pages now require the shared header.php and footer.php. Each page defines its SEO title, description and active navigation. The footer copyright contains the requested linked credit: Designed By Nextwave Creators. The page content, assets and behavior remain unchanged; no new form backend has been introduced.

Generated banner asset notes
- The six new 2172 x 724 WebP banners are in assets/images/ with
  service-specific filenames ending in -banner.webp.
- Generated using the built-in image generation tool. Shared prompt:
  photorealistic natural corporate editorial website hero photography, sharp
  detail, wide landscape, primary people and focal details in the right half,
  uncluttered left portion suitable for white text overlay, generous crop
  safety, no rendered headings, logos, watermark, or graphics.
- Individual subjects: facility manager and staff at commercial office
  campus; financial adviser and client in boardroom; solar engineers at
  commercial solar farm; agricultural advisor and farmer inspecting crops;
  sustainable rural orchard and eco-resort destination; marketing studio
  professionals reviewing a campaign. Images are illustrative, not verified
  company photographs. The original Strategic Business Engineering banner
  is unchanged.

Shared layout QA:
- All ten public page templates resolve the two shared includes in their root directory.
- Template expansion matched the original markup and content except the requested credit. All local assets, links and anchors were checked.
- JavaScript syntax checks passed. PHP runtime and browser rendering could not be executed in this workspace; test via your PHP-enabled WAMP/Apache server.
