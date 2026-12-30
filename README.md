# Formward Forms (WordPress plugin)

Add a [Formward](https://formward.eu) contact form to a page or post with
`[formward_form]`. The plugin is a standalone PHP file.

## What it does

- Adds a settings page under **Settings → Formward** where the admin stores a
  default Formward **Form ID**, an optional endpoint base
  (default `https://forms.formward.eu`), an optional read-only **API key**, and an
  optional API base URL (default `https://formward.eu`), via the options API.
- Registers a `[formward_form]` shortcode that renders an accessible
  name / email / message contact form. The form posts (`method="POST"`) to
  `https://forms.formward.eu/f/<form-id>` and includes the `_gotcha` honeypot
  field that must stay empty.
- Supports per-form overrides: `id` (form ID), `redirect_url` (mapped to the
  hidden `_redirect` field), `button` (submit label), and `class` (one or more
  space-separated CSS classes).
- With an API key set (scopes `forms:read` + `submissions:read`), adds a top-level
  **Formward** admin menu: **Forms** (your forms + IDs, fetched from the REST API)
  and **Submissions** (a read-only `WP_List_Table` of recent submissions per form).

All output is escaped (`esc_attr` / `esc_url` / `esc_html` / `wp_kses`), direct
access is guarded (`if ( ! defined( 'ABSPATH' ) ) exit;`), and inputs are sanitised
before being stored or echoed. Endpoint/API base URLs are **HTTPS-only** (http is
allowed only for `localhost`/`127.0.0.1`), and the saved API key is **never
rendered into the page**. The field shows a masked hint. Leave it blank to keep
the saved key or tick "Clear" to remove it.

Use a relative path such as `/thank-you` to return visitors to your site.
For an absolute URL, add its exact origin (scheme, hostname and port) to the
form's allowed origins in Formward. Add the WordPress site origin there too
so visitors can still submit. Formward ignores unapproved redirect targets.

The shortcode renders plain HTML with a honeypot. It cannot solve Cap or
Cloudflare Turnstile challenges. If the form requires CAPTCHA, enable its
hosted page in Formward and copy the share URL into a WordPress Button block.
For a Custom HTML block, replace the example URL below with the share URL.

```html
<a href="https://formward.eu/s/your-slug">Contact us</a>
```

For Turnstile, make sure the hosted page's hostname is allowed by your site key.

## External services

Rendering the shortcode makes no request to Formward. On submit, the browser
sends the visitor's name, email, message, honeypot and optional redirect URL
directly to the configured endpoint. Formward filters spam, stores submissions
and sends any notifications you configure. The plugin saves no local copy of
the messages.

With an API key saved, opening **Forms** or **Submissions** makes WordPress
request `/api/v1/forms`. **Submissions** also requests
`/api/v1/forms/{form-id}/submissions` for the selected form. Each request sends
the key in the authorization header. A custom API base receives the key, so
only use a server you trust.

See the [Formward Terms of Service](https://formward.eu/terms) and
[Privacy Policy](https://formward.eu/privacy).

## Files

| File | Purpose |
| --- | --- |
| `formward-forms.php` | Main plugin: header, settings page, `[formward_form]` shortcode. |
| `readme.txt` | WordPress.org-format readme (shown on the plugin directory page). |
| `README.md` | This developer note. |

## Shortcode usage

```text
[formward_form]                                  Uses the saved default Form ID.
[formward_form id="abc123"]                      Overrides the Form ID for one form.
[formward_form redirect_url="/thank-you"]        Redirects after submit (hidden _redirect).
[formward_form button="Get in touch" class="my-form"]
```

## Packaging for WordPress.org

WordPress expects the plugin files to live inside a folder named after the slug
(`formward-forms`). Start in the directory containing `formward-forms.php`
with a clean build directory.

```bash
mkdir -p build/formward-forms
cp formward-forms.php readme.txt build/formward-forms/
(cd build && zip -r formward-forms.zip formward-forms)
```

Upload `build/formward-forms.zip`. Only the PHP file and the WordPress.org
readme belong in this ZIP. Bump the version in **both** the
plugin header (`Version:` in `formward-forms.php`) and `readme.txt` (`Stable tag:`) for
each release, and add a `== Changelog ==` entry.

## Local testing

Lint the PHP without a running WordPress:

```bash
php -l formward-forms.php
```

For a full integration test, drop the `formward-forms` folder into a local WordPress
install's `wp-content/plugins/`, activate it, set a Form ID under
**Settings → Formward**, and place `[formward_form]` on a page.

On an isolated site with the default endpoint and the source tree installed,
run the local checks from the WordPress root with a test administrator.

```bash
wp eval-file wp-content/plugins/formward-forms/tests/shortcode.php --user=administrator
```

## License

GPLv2 or later. See [LICENSE](./LICENSE).
