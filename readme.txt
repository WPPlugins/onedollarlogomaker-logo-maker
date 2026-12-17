=== OneDollarLogoMaker – Logo Maker ===
Contributors: onedollarlogomaker
Tags: logo, logo maker, branding, site logo, design
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Find a logo for your site in your dashboard. Preview logo templates with your business name, then get the one you like from $1.99.

== Description ==

OneDollarLogoMaker – Logo Maker adds one page to your dashboard: **Logo Maker**. Type your business name, say what your business does, and browse professional logo templates from [OneDollarLogoMaker.com](https://onedollarlogomaker.com) with your own name already on them.

When you find a logo you like, click **Get this logo**. The template opens on OneDollarLogoMaker.com in a new tab with your name and slogan filled in, where you can adjust fonts and colours and download it (single logo from $1.99, or the Brand Kit with business card, flyer and social media graphics). Nothing is sold or paid inside WordPress.

**Features**

* Search thousands of logo templates by what your business does ("coffee shop", "plumbing", "yoga") or by industry.
* Live preview: every template shows your business name and optional slogan as you type.
* Industry filter with more than 50 categories.
* One click to open the template on OneDollarLogoMaker.com with your details filled in.
* Lightweight: one admin page, no settings, no front-end code, nothing added to your visitors' pages.
* No ads, no notices, no pop-ups. The plugin only appears on its own Logo Maker page.

**Who it is for**

Small business owners, freelancers and agencies who are building a WordPress site and still need a logo.

== External services ==

This plugin connects to the **OneDollarLogoMaker.com API** (`https://api.onedollarlogomaker.com`) to search logo templates and to show their artwork. It is needed for the plugin to work: the logo templates are stored on OneDollarLogoMaker.com, not in the plugin.

When it is used: only when a logged-in administrator clicks **Find logos** (or Next/Previous) on the Logo Maker page, and when the results' artwork is loaded right after. Opening the page, activating the plugin or visiting your site sends nothing.

What is sent, from your WordPress server:

* the search words you typed (for example "coffee shop") and the industry you chose,
* the results page number,
* the slug of each template shown (to load its artwork),
* the source "wordpress" and the plugin version (in the user agent), so we know the request comes from this plugin.

Like any web request, the service receives your server's IP address.

Your business name and slogan are not sent to the API: the previews are made inside your browser. If you click **Get this logo**, OneDollarLogoMaker.com opens in a new browser tab, and the link includes the business name and slogan you entered, so the template opens with them filled in. They are placed after the "#" in the address, which your browser reads but does not send to the website's server. The link also carries the labels utm_source=wordpress and utm_medium=plugin, so OneDollarLogoMaker.com can count visits that came from this plugin. As with any website you visit, OneDollarLogoMaker.com then also receives your browser's IP address.

Nothing else is sent: no site content, no WordPress user accounts or email addresses, no information about your site's visitors, no payment details and no tracking data. Results are cached on your site for a few hours (artwork for a week) to avoid repeat requests.

The service is provided by OneDollarLogoMaker.com:

* Terms of Service: https://onedollarlogomaker.com/terms
* Privacy Policy: https://onedollarlogomaker.com/privacy

== Installation ==

1. In your dashboard go to **Plugins → Add New Plugin**, search for "OneDollarLogoMaker" and click **Install Now**, then **Activate**. Or upload the plugin zip from **Plugins → Add New Plugin → Upload Plugin**.
2. Open **Logo Maker** in the admin menu.
3. Type your business name, what your business does, and click **Find logos**.

== Frequently Asked Questions ==

= Do I pay inside WordPress? =

No. The plugin only helps you find and preview a logo. When you click **Get this logo**, the template opens on OneDollarLogoMaker.com, where you can edit it and choose what to buy (single logo from $1.99, Brand Kit, subscription or exclusive rights).

= Do I need an account or an API key? =

No. Searching and previewing work without an account.

= What do I get when I buy a logo? =

High-resolution PNG files and vector files (SVG/PDF) you can use on your site, social media and in print. See OneDollarLogoMaker.com for the current options and prices.

= Is anything added to my site's front end? =

No. The plugin only adds the Logo Maker page in the dashboard, visible to administrators.

= Why do the previews look slightly different on OneDollarLogoMaker.com? =

The previews in WordPress use your computer's standard fonts. The editor on OneDollarLogoMaker.com shows each template with its original fonts, and you can change them there.

= What data does the plugin send? =

When you search: your search words, the chosen industry and the templates shown, plus your server's IP address (as with any web request). When you click "Get this logo": the link that opens OneDollarLogoMaker.com carries the business name and slogan you entered (after the "#", read by your browser) and a label saying the visit came from this plugin. See "External services" above.

= Does the plugin store anything? =

Only temporary cached search results and artwork (WordPress transients). They are removed when you delete the plugin. No settings and no personal data are stored.

== Screenshots ==

1. The Logo Maker page in the dashboard: business name, slogan, what your business does and industry.
2. Search results: every logo template is previewed with your business name.
3. Filter by industry and add a slogan; "Get this logo" opens the template on OneDollarLogoMaker.com with your details filled in.
4. Works on smaller screens too.

== Changelog ==

= 1.0.0 =
* First release: Logo Maker admin page with search, industry filter, live name and slogan preview, and "Get this logo" links.

== Upgrade Notice ==

= 1.0.0 =
First release.
