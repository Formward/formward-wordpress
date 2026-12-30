=== Formward Forms ===
Contributors: formward
Tags: contact form, forms, shortcode, spam protection
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.2.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add a contact form with a shortcode and receive messages in Formward. Optionally view recent submissions in WordPress.

== Description ==

Use `[formward_form]` to add a contact form to a page or post. Visitors enter their name, email address and message. You can read the submissions in your Formward dashboard and configure email notifications there.

You need a Formward account and a Form ID. The shortcode works without an API key or JavaScript.

**Features**

* Use one default Form ID or choose a different form for each page.
* Customize the submit button, add CSS classes and redirect visitors to a thank-you page.
* Include a hidden honeypot field to help filter spam.
* With a read-only API key, administrators can copy form IDs and view recent submissions, including a message preview, status and date.

== External services ==

This plugin connects to [Formward](https://formward.eu) to receive messages, filter spam, store submissions and deliver any notifications you configure.

**When a visitor submits a form**, their browser sends the name, email address, message, spam trap (`_gotcha`) and optional thank-you URL (`_redirect`) directly to `https://forms.formward.eu/f/{form-id}`. The URL identifies the form. Displaying the shortcode alone makes no request to Formward.

**When an administrator opens Forms or Submissions**, WordPress uses the optional API key to request the list of accessible forms from `https://formward.eu/api/v1/forms`. Submissions also sends the selected Form ID (or the first available ID) to retrieve recent entries. The key is sent in the authorization header of each request. Without a key, the plugin makes no API requests.

WordPress stores the Form ID, server settings and optional key in its options table. The key is never included in the public form. If you change the endpoint or API base URL, the new server receives the corresponding form data or API requests, including the key for API requests. Use only servers you trust.

[Formward Terms of Service](https://formward.eu/terms)

[Formward Privacy Policy](https://formward.eu/privacy)

== Installation ==

1. Create a form in your Formward dashboard at [formward.eu](https://formward.eu) and copy its **Form ID**.
2. Upload the `formward-forms` folder to `/wp-content/plugins/`, or install the ZIP from **Plugins → Add New → Upload Plugin**.
3. Activate **Formward Forms** through the **Plugins** menu in WordPress.
4. Go to **Settings → Formward** and paste your **Form ID** (leave the endpoint base as the default unless Formward gave you a custom one). Save.
5. Add `[formward_form]` to a Shortcode block. If the form requires Cap or Cloudflare Turnstile, use the hosted page link described below.
6. To browse submissions in WordPress, use a Formward plan with API access. Create a key with only the `forms:read` and `submissions:read` scopes and save it under **Settings → Formward**. Open **Formward → Forms** or **Formward → Submissions**.

== Frequently Asked Questions ==

= Where do submissions go? =

Visitors submit directly to the configured Formward endpoint. The plugin does not keep a local copy of submissions. Review your notification and webhook settings in Formward to see where messages are forwarded.

= How do I use a different form on a specific page? =

Pass the `id` attribute: `[formward_form id="abc123"]`. It overrides the default Form ID from the settings page for that one form.

= Can I redirect visitors to a thank-you page after they submit? =

Use `[formward_form redirect_url="/thank-you"]` for a page on your site. For an absolute URL, include both your WordPress site origin and the redirect destination origin in the form's allowed origins in Formward. The scheme, hostname and port must match.

= Can I use a CAPTCHA-protected form? =

The shortcode only renders a honeypot. It cannot supply the tokens required by Cap or Cloudflare Turnstile. Enable the hosted form in Formward and paste its share URL into a WordPress Button block. For Turnstile, check that the site key allows the hosted page's hostname.

= Can I change the submit button label? =

Yes: `[formward_form button="Get in touch"]`.

= Do I need an account? =

Yes. A free Formward account is enough to use the shortcode. Only the optional admin views require API access.

= Is there any tracking or third-party JavaScript? =

No. The plugin outputs a plain HTML form. There are no analytics or marketing scripts.

== Changelog ==

= 0.2.2 =
* Documented the Formward service, data sent on submission and optional admin requests, with links to the terms and privacy policy.
* Clarified the setup for redirects and forms that require CAPTCHA.

= 0.2.1 =
* Text domain is now formward-forms, matching the plugin slug in the WordPress.org directory.
* Plugin URI points at the WordPress guide on formward.eu.
* Tested with WordPress 7.1.

= 0.2.0 =
* Added a **Formward API key** setting (read-only key, stored via the options API and shown masked) alongside an optional API base URL.
* New **Formward → Forms** admin page: lists your account's forms (name + Form ID + created date) via the REST API so you can copy a Form ID without leaving WordPress.
* New **Formward → Submissions** admin page: pick a form and view its recent submissions in a WordPress list table (received date, status, spam score, and a compact payload preview). Read-only.
* Missing or invalid API keys are handled gracefully with a clear admin notice.

= 0.1.0 =
* Initial release.
* Settings page under Settings → Formward (default Form ID and optional endpoint base, stored via the options API).
* `[formward_form]` shortcode rendering an accessible name/email/message form with the `_gotcha` honeypot.
* `id` attribute to override the default Form ID per form.
* `redirect_url` attribute mapped to the hidden `_redirect` field.
* `button` and `class` attributes for label and styling.

== Upgrade Notice ==

= 0.2.1 =
The main plugin file is now formward-forms.php. If you installed 0.2.0 by hand from GitHub, deactivate and delete that copy before installing the new version, then reactivate. Settings and the shortcode are unchanged.

= 0.2.0 =
Adds an optional read-only API key so you can browse your forms and recent submissions inside WP admin. The shortcode is unchanged.

= 0.1.0 =
First release.
