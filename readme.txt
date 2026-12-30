=== Correct Contact - Privacy-First Email Validation for WordPress ===
Contributors: Dan0sz
Tags: email validation, email verification, privacy, woocommerce, easy digital downloads
Requires at least: 5.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Privacy-first email validation for WordPress. Validate emails in real-time on your own server. No third-party services, no setup, no limits.

== Description ==

**Stop losing customers to typos. Validate email addresses in real-time—without compromising privacy.**

Correct Contact validates email addresses **in PHP, on your own WordPress server**. No third-party services. No data sharing. No API limits. Nothing to set up: activate it and it works. Just fast email validation that respects your users' privacy.

### 🔒 Privacy-First by Design

Unlike other email validation services that send your customers' data to external APIs, Correct Contact validates emails **on the server your WordPress site already runs on**. Email addresses never leave your site: the only outside traffic is a DNS lookup of the domain (not the address).

**What this means for you:**
✅ **GDPR-Friendly by Design** - Customer data never leaves your site
✅ **No Third-Party Dependencies** - You're not at the mercy of external services
✅ **Full Data Ownership** - Complete control over your data
✅ **No Vendor Lock-In** - No account, no API key, no subscription

### ⚡ Best-in-Class User Experience

Correct Contact provides **instant, real-time feedback** as users type their email address—catching typos before they hit submit.

**Visual Feedback:**
- ✅ **Green checkmark** - Email validated successfully
- ⚠️ **Orange message** - Invalid email or typo detected, with a suggestion for a known typo
- 🔄 **Loading indicator** - Validation in progress
- 💬 **Helpful messages** - Clear guidance for users

**The result?** Fewer failed transactions, fewer support tickets, and happier customers.

### 🚀 Seamless Integration

Works out-of-the-box with:
- **Any WordPress Form** - Validate any email field using CSS selectors
- **Checkouts (Pro)** - WooCommerce, Easy Digital Downloads, SureCart
- **Forms (Pro)** - Contact Form 7, Formidable Forms, Gravity Forms, Ninja Forms, WPForms
- **Affiliate programs (Pro)** - AffiliateWP, Easy Affiliate, SliceWP, WP Affiliate Manager
- **Bulk Validation (Pro)** - Validate the addresses already in WordPress and your integrations

### 💰 Free, Without Limits

**No per-validation fees. No usage limits. No surprises.**

Validation runs on the server your site already uses, so there's nothing extra to pay for. Validate 10 emails or 10,000 emails—it's free either way.

**Validating 5,000 existing addresses in bulk costs:**
- Correct Contact Pro: €39/year (1 site), as often as you like
- Kickbox: $40, every time
- NeverBounce: $40, every time
- ZeroBounce: $69, every time
- Hunter.io: $149 (a month of the Growth plan: a verification costs half a credit, and Starter's 2,000 credits cover 4,000 addresses), every time

Prices as of December 2026, from the services' own pricing pages (pay-as-you-go where available, excluding VAT). Their real-time checks in your forms are paid per address, too.

With Correct Contact, you get **unlimited real-time validations** for free.

### 🎯 Key Features

**Real-Time Validation**
- Instant feedback as users type
- Catches typos before form submission, and suggests the address that was probably meant: "Did you mean jan@gmail.com?" One click corrects it
- Validates syntax, blocked/mistyped domains, and whether the domain can receive email
- Takes milliseconds (plus the AJAX round trip)

**Flexible Configuration**
- Target any email field using CSS selectors (default: `input[type="email"]`)
- Add your own Blocked Domains
- Enable/disable checkout blocking per platform (Pro)

**Developer-Friendly**
- Clean, modern codebase
- PSR-4 autoloading
- Extensible architecture (e.g. the `correct_contact_blocked_domains` filter)
- Well-documented code

**Zero Setup**
- Activate the plugin and it works
- No external service, account or API token
- No server or infrastructure to run
- No technical expertise required

### 🛠️ How It Works

1. **Install the plugin** - Download and activate from WordPress
2. **Done!** - Real-time validation is now active on every `input[type="email"]` field on your site
3. **Optional: fine-tune** - Change the CSS selectors or add Blocked Domains in **Settings > Correct Contact**

### 🌍 What Gets Checked

Correct Contact validates each address in PHP, on your own server:
- **Syntax validation** - Email format checking with PHP's `filter_var()`. Internationalized addresses (e.g. jan@bücher.de) are supported via punycode when the `intl` extension is available
- **Blocked domains** - Rejects common typos of free email providers' domains (gmial.com, hotmial.com, outlok.com, yahoo.co, …) plus your own Blocked Domains, and suggests the address that was probably meant
- **DNS validation** - Verifies the domain can receive email: MX records, falling back to A/AAAA (RFC 5321), rejecting a null MX (RFC 7505)

There's no mailbox (SMTP) check, on purpose: it says "yes" to anything on catch-all domains and adds little that's reliable, even for the paid services that sell it, at the cost of your customers' privacy. See the FAQ: "Does it check whether the mailbox exists?" Correct Contact catches typos in the domain and invalid addresses, but not a typo in the part before the @ on a real domain.

### 📊 Perfect For

- **E-commerce stores** - Reduce failed orders and cart abandonment
- **Membership sites** - Ensure users can receive login credentials
- **Lead generation** - Improve email list quality
- **SaaS platforms** - Validate user registrations
- **Any WordPress site** - Catch typos in contact forms

### 🔐 Reliability

- **No external service** - Nothing to go down, rate-limit or block you
- **Graceful failure** - If DNS lookups don't work, users can still submit
- **Transient caching** - DNS results are cached (a day; failed lookups 15 minutes)

### 💡 Why Choose Correct Contact?

**Other Email Validation Plugins:**
❌ Send data to third-party APIs
❌ Charge per validation
❌ Have monthly limits
❌ Can be blocked or rate-limited
❌ Require ongoing subscriptions

**Correct Contact:**
✅ Runs on your own WordPress server
✅ Unlimited validations
✅ No usage limits
✅ Full control and privacy
✅ No setup, no costs

### 🎓 Documentation & Support

- **Getting Started** - Activate and go, no setup required
- **Configuration Docs** - Detailed documentation for advanced use cases
- **Developer Resources** - Code examples and integration guides
- **Community Support** - WordPress.org support forums

== Installation ==

### Automatic Installation

1. Log in to your WordPress admin panel
2. Navigate to **Plugins > Add New**
3. Search for "Correct Contact"
4. Click **Install Now** and then **Activate**
5. Done! Email fields (`input[type="email"]`) are now validated in real-time
6. Optional: navigate to **Settings > Correct Contact** to change which fields are validated

### Manual Installation

1. Download the plugin ZIP file
2. Log in to your WordPress admin panel
3. Navigate to **Plugins > Add New > Upload Plugin**
4. Choose the ZIP file and click **Install Now**
5. Click **Activate Plugin**
6. Done! Optional: navigate to **Settings > Correct Contact** to change which fields are validated

### Requirements

- PHP 7.4 or higher, WordPress 5.0 or higher
- DNS lookups allowed on your server (standard on virtually all hosts)
- Optional: the PHP `intl` extension, for internationalized domain names

== Frequently Asked Questions ==

= Do I need an account or API key? =

No. Correct Contact validates email addresses in PHP on your own WordPress server. There's no third-party service, no account, no API key and nothing to set up: activate the plugin and it works.

= How much does it cost? =

Nothing. The plugin is free and validation runs on the server your site already uses. No per-validation fees, no usage limits.

Correct Contact Pro adds one-click integrations, blocking invalid addresses on submit, and Bulk Validation, for €39 a year (1 site). Bulk Validation runs on your own server too, so it has no per-address fees: validating 5,000 existing addresses costs $40 to $149 at the paid verification services (December 2026), every time.

= Is this GDPR compliant? =

Correct Contact is GDPR-friendly by design: email addresses never leave your site. The only outside traffic is a DNS lookup of the domain (not the address), and no third party processes your customers' data. This makes compliance much simpler compared to third-party validation services.

= Will this slow down my forms? =

No. A check takes milliseconds (plus the AJAX round trip) and happens asynchronously as users type. DNS results are cached, so repeated domains are even faster. If validation fails or times out, the form still works — it fails gracefully.

= What happens if DNS lookups don't work on my server? =

The plugin fails silently: users can still submit forms. This ensures your site remains functional even if validation is temporarily unavailable.

= Can I use this with any form plugin? =

Yes! Correct Contact works with any form that has an email field. By default it validates every `input[type="email"]` field; you can change the CSS selectors in the plugin settings. Works with Gravity Forms, Contact Form 7, WPForms, Ninja Forms, and more.

= Does this work with WooCommerce? =

Yes! Correct Contact validates the email field at checkout as users type. Correct Contact Pro adds a one-click WooCommerce integration that validates on the server too: enable "Prevent Submit on Failure" to block checkout when email validation fails.

= Does this work with Easy Digital Downloads? =

Yes! Correct Contact validates the email field at checkout as users type. Correct Contact Pro adds a one-click Easy Digital Downloads integration that validates on the server too: enable "Prevent Submit on Failure" to block checkout when email validation fails.

= Can I validate multiple email fields? =

Yes! Add multiple CSS selectors (comma-separated) in the plugin settings. The plugin will validate all matching fields.

= What email validation checks are performed? =

- **Syntax validation** - Checks the email format with PHP's `filter_var()`, including internationalized addresses (e.g. jan@bücher.de) via punycode when the `intl` extension is available
- **Blocked domains** - Rejects common typos of free email providers' domains (gmial.com, hotmial.com, outlok.com, yahoo.co, …) and the domains you add under **Settings > Correct Contact > Advanced > Blocked Domains** (one per line)
- **DNS validation** - Verifies the domain can receive email: it has MX records, or else A/AAAA records (RFC 5321), and no null MX (RFC 7505)

= Does it check whether the mailbox exists? =

No, on purpose. A mailbox (SMTP) check connects to the domain's mail server, asks whether it would accept mail for the address, and hangs up before sending anything. In practice, it rarely gives a reliable answer, no matter who runs it:

* **Catch-all (accept-all) domains**, especially company domains, accept mail for any address. The server says "yes" to a typo too.
* **Large providers don't play along:** some accept every address at this stage and bounce the message later, others throttle or block servers that keep asking.
* **Greylisting:** many servers refuse the first attempt on purpose, so the answer is "try again later".
* **It's slow:** seconds per address, too slow for checking a field while someone fills in your checkout.

Paid verification services (ZeroBounce, NeverBounce, Hunter.io) run these checks for you and charge per address, but they face the same catch-all domains, providers and greylisting. That's why their results include statuses like "catch-all", "unknown" or "risky": a paid "we don't know". What they catch reliably (invalid syntax, domains that don't exist or don't accept mail, common typos) is what Correct Contact checks for free.

Bulk verification is charged per address too, every time you clean your list: checking 10,000 existing customers costs about as much as 10,000 checks at checkout. Correct Contact Pro's Bulk Validation has no per-address fees.

They also cost your customers' privacy: every address is sent to a third party, often outside the EU, as soon as it's typed. Under the GDPR that makes them a processor of your customers' personal data, with a data processing agreement, a mention in your privacy policy and possibly transfers outside the EU to justify.

And they're one more place your customers' data can leak from: a verification service holds the email addresses of the (would-be) customers of thousands of businesses, an attractive target now that attacks are increasingly automated, AI included. They're one more dependency, too: when the service is down, changes its API or raises its prices, or your credits run out, your validation depends on it.

Correct Contact sends no email address anywhere: the only outside traffic is a DNS lookup of the domain, and there's no service, account or credit balance to depend on.

Correct Contact catches typos in the domain (like gmial.com) and invalid addresses, but not a typo in the part before the @ on a real domain.

= Can I add my own blocked domains? =

Yes. Add them under **Settings > Correct Contact > Advanced > Blocked Domains**, one per line. Developers can also change the list with the `correct_contact_blocked_domains` filter.

= How do I uninstall the plugin? =

Deactivate and delete the plugin from WordPress. Deleting it removes its settings and cached DNS checks. There's no external service or server to clean up.

= Where can I get support? =

- **WordPress.org Forums** - Community support
- **Plugin Documentation** - Setup guides and troubleshooting
- **GitHub Issues** - Bug reports and feature requests

== Screenshots ==

1. **Real-time validation** - Green checkmark shows valid email
2. **Typo detection** - An orange message below the field, with a suggestion for a known typo
3. **Advanced settings** - Add your own Blocked Domains
4. **Settings page** - Configure validation behavior
5. **Field configuration** - Add CSS selectors for email fields
6. **WooCommerce integration** - Block checkout on validation failure

== Changelog ==

= 1.3.0 =
* Added: for a common typo of a free email provider's domain (gmial.com, hotmial.com, outlok.com, …) the message suggests the address that was probably meant: "Did you mean jan@gmail.com?" One click corrects the field and checks it again.
* The message below the field has a new look: an orange warning icon in front, in readable orange text. The field itself only shows the green check for a valid address.
* WPForms' own email suggestion is turned off, so a form shows one suggestion instead of two.
* A check that's still running when the address changes no longer leaves the loader or an old message behind.

= 1.2.3 =
* Security: lookups of domains that aren't cached yet are rate limited (10 per minute per IP address, 30 for the whole site), so nobody can tie up the site by sending addresses at domains whose name servers don't answer. Over the limit, an address isn't checked: nobody is stopped and no message is shown.
* Security: a check no longer stores its result per email address in the database.
* Select2 is bundled with the plugin instead of loaded from a CDN. It's no longer replaced by WooCommerce's older copy.
* Deleting the plugin removes its settings and cached DNS checks.
* Correct Contact Pro can show its own name in Correct Contact's admin.

= 1.2.2 =
* Added: Only Show Invalid Results setting on the Bulk Validation tab (Pro).
* Correct Contact Pro can show its own message when Bulk Validation has no results to list.

= 1.2.1 =
* Fixed: a domain whose name servers don't answer made a check wait up to 30 seconds. It now waits once and counts as "couldn't check" (never refused).
* Bulk Validation results (Pro) show one row per email address, with every source it was found in, each linked to its record.
* The "Available in CorrectContact Pro." notice disappears once Pro is active.
* Fixed: a PHP warning about the scan sources setting.
* Development files are no longer included in the plugin's zip.

= 1.2.0 =
* Email addresses are now validated on your own WordPress server, in PHP: no Truemail server, DigitalOcean account or setup wizard needed anymore, and email addresses never leave your site.
* Checks: syntax (internationalized addresses too), common typos of free email providers' domains (e.g. gmial.com), and whether the domain can receive email (MX, A or AAAA records). A check takes milliseconds.
* Added: Blocked Domains setting, to reject email addresses on domains of your choice.
* Fields added to the page after it loaded (e.g. a checkout loaded with AJAX) are validated too.
* Fixed: saving one settings tab cleared the settings of the other tabs.
* Fixed: Prevent Submit on Failure couldn't be turned off again.
* Added: hooks for Correct Contact Pro's Bulk Validation.
* Requires PHP 7.4.

= 1.1.8 =
* Improved setup wizard UX
* Added region selection for DigitalOcean datacenters
* Enhanced error handling during provisioning
* Updated documentation

= 1.1.7 =
* Added WooCommerce support
* Improved validation feedback messages
* Fixed transient caching issues
* Performance optimizations

= 1.1.6 =
* Added setup wizard for automated server provisioning
* Improved admin UI with tabbed settings
* Enhanced security with nonce verification
* Code refactoring for better maintainability

= 1.1.5 =
* Initial public release
* Real-time email validation
* Easy Digital Downloads integration
* Configurable field selectors

== Upgrade Notice ==

= 1.2.0 =
Correct Contact now validates email addresses on your own WordPress server: you no longer need a Truemail server on DigitalOcean. Requires PHP 7.4.

= 1.1.8 =
This version adds datacenter region selection and improves the setup wizard experience. Recommended for all users.

= 1.1.7 =
WooCommerce support is now available! Update to validate emails in WooCommerce checkout forms.

== Privacy Policy ==

Correct Contact is designed with privacy as a core principle:

- **No third-party services** - Validation happens on your own WordPress server
- **No data sharing** - Customer emails are never sent to external APIs and never leave your site
- **No tracking** - The plugin doesn't collect analytics or usage data
- **Full control** - You own and control all validation data

The only outside traffic is a DNS lookup of the email address's domain (not the address itself), done by your own server.

== Credits ==

Developed by [Daan van den Bergh](https://daan.dev/) with ❤️ for the WordPress community.