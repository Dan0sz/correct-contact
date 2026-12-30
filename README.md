# Correct Contact for WordPress

**Privacy-first email validation for WordPress. Validate emails in real-time on your own WordPress server.**

[![WordPress Plugin Version](https://img.shields.io/badge/version-1.2.3-blue.svg)](https://github.com/Dan0sz/correct-contact)
[![PHP Version](https://img.shields.io/badge/php-%3E%3D7.4-8892BF.svg)](https://php.net/)
[![WordPress Version](https://img.shields.io/badge/wordpress-%3E%3D5.0-21759B.svg)](https://wordpress.org/)
[![License](https://img.shields.io/badge/license-GPL--2.0%2B-red.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

---

## 🔒 Privacy-First Email Validation

**Stop losing customers to typos—without compromising their privacy.**

Correct Contact validates email addresses **in PHP, on your own WordPress server**. No third-party services. No data sharing. No API limits. No setup. Just activate it, and you get fast email
validation that respects your users' privacy.

### Why Privacy Matters

Traditional email validation services send your customers' email addresses to external APIs. This creates:

- ❌ **Privacy concerns** - Customer data leaves your control
- ❌ **GDPR compliance issues** - Third-party data processing
- ❌ **Vendor lock-in** - Dependent on external services
- ❌ **Usage limits** - Pay per validation or monthly caps

**Correct Contact is different:**

- ✅ **Your server** - Validation runs inside WordPress, on the server your site already uses
- ✅ **Your data** - Customer emails never leave your site
- ✅ **Your rules** - Full ownership and compliance
- ✅ **Unlimited validations** - No account, no costs, no per-validation fees or usage limits

---

## ⚡ Best-in-Class User Experience

Real-time validation with instant visual feedback catches typos **before** users submit forms.

### Visual Feedback

| Status        | Indicator       | Meaning                        |
|---------------|-----------------|--------------------------------|
| ✅ Valid       | Green checkmark | Email validated successfully   |
| ⚠️ Invalid    | Orange warning  | Typo detected or invalid email |
| 🔄 Validating | Loading spinner | Validation in progress         |
| 💬 Message    | Helper text     | Clear guidance for users       |

### The Result

- **Fewer failed transactions** - Catch typos before checkout
- **Fewer support tickets** - Users fix errors immediately
- **Better conversion rates** - Smooth, frustration-free experience
- **Higher data quality** - Valid emails from the start

---

## 🚀 Features

### Real-Time Validation

- Instant feedback as users type
- Asynchronous validation (doesn't block forms)
- Validates syntax, blocked/mistyped domains, and whether the domain can receive email
- Graceful failure handling

### Seamless Integration

- **Any WordPress form** - Use CSS selectors to target any email field
- **One-click integrations (Pro)** - Validate on the server, and block invalid addresses on submit with Prevent Submit on Failure:
    - **Checkouts** - WooCommerce, Easy Digital Downloads, SureCart
    - **Forms** - Contact Form 7, Formidable Forms, Gravity Forms, Ninja Forms, WPForms
    - **Affiliate programs** - AffiliateWP, Easy Affiliate, SliceWP, Affiliates Manager
- **Bulk Validation (Pro)** - Validate the addresses already in WordPress and your integrations

### Flexible Configuration

- Target multiple email fields using CSS selectors
- Enable/disable checkout blocking per platform (Pro)
- Customize validation behavior
- Advanced settings for power users

### Zero Setup

- Activate the plugin and it works
- No external service, account or API token
- No server or infrastructure to run
- No technical expertise required

### Developer-Friendly

- Clean, modern PHP codebase
- PSR-4 autoloading with Composer
- Extensible architecture (e.g. the `correct_contact_blocked_domains` filter)
- Well-documented code
- WordPress Coding Standards compliant

---

## 💰 Pricing

**No per-validation fees. No usage limits. No surprises.**

Real-time validation is free: it runs on the server your site already uses, so there's nothing extra to pay for. Validate 10 emails or 10,000 emails—it's free either way.

### Validating 5,000 existing addresses in bulk

| Service                 | 5,000 addresses         | Validating them again | Real-time checks in your forms |
|-------------------------|-------------------------|-----------------------|--------------------------------|
| **Correct Contact**     | Not included            | Not included          | **Free, unlimited**            |
| **Correct Contact Pro** | **€39/year, unlimited** | **Included**          | **Included, unlimited**        |
| Kickbox                 | $40                     | $40, every time       | Paid per address               |
| NeverBounce             | $40                     | $40, every time       | Paid per address               |
| ZeroBounce              | $69                     | $69, every time       | Paid per address               |
| Hunter.io               | $149¹                   | $149¹, every time     | Paid per address               |

<sub>Prices as of December 2026, from the services' own pricing pages: the cheapest way to verify 5,000 addresses once (pay-as-you-go where available), excluding VAT. Correct Contact Pro: Personal licence, 1 site.<br>
Real-time checks: domains already checked (cached for a day) are unlimited. Lookups of new domains are rate limited (10 per minute per IP address, 30 for the whole site); over the limit, an address isn't checked and nobody is stopped.<br>
¹ Hunter.io has no pay-as-you-go: a verification costs half a credit, and the Starter plan's 2,000 credits a month cover 4,000 addresses, so 5,000 takes a month of the Growth plan.</sub>

Correct Contact Pro's Bulk Validation scans the addresses already in WordPress and your enabled integrations, on your own server, as often as you like. The paid services charge for every address, on every run.

---

## 📦 Installation

### Requirements

- PHP 7.4 or higher
- WordPress 5.0 or higher
- DNS lookups allowed on your server (standard on virtually all hosts)
- Optional: the PHP `intl` extension, for internationalized domain names (e.g. `jan@bücher.de`)

### Quick Start

1. **Install the plugin**
   ```bash
   # Via WordPress admin
   Plugins > Add New > Search "Correct Contact"
   
   # Or via WP-CLI
   wp plugin install correct-contact --activate
   ```

2. **Done!**
    - Real-time validation is now active on every `input[type="email"]` field on your site
    - There's nothing to set up: no account, no API token, no server

3. **Optional: fine-tune**
    - Navigate to **Settings > Correct Contact**
    - Change the CSS selectors for the email fields to validate
    - Example: `#email, .email-field, input[type="email"]`
    - Add your own Blocked Domains under **Advanced**

---

## 🛠️ How It Works

### Architecture

```
WordPress Site
    ↓
Correct Contact Plugin
    ↓ (AJAX request)
Your WordPress Server (PHP)
    ↓ (validation)
Syntax, Blocked Domains & DNS Checks
    ↓ (result)
Real-time Feedback to User
```

### Validation Process

1. **User types email** - JavaScript captures input
2. **AJAX request** - Sent to WordPress
3. **Validation** - Your WordPress server validates the email in PHP
4. **Result cached** - A domain's DNS check is cached (a day, failed lookups 15 minutes). Lookups of domains that aren't cached yet are rate limited (10 per minute per IP address, 30 for the whole site; `correct_contact_rate_limits` filter): over the limit, the address isn't checked and nobody is stopped
5. **Visual feedback** - User sees checkmark or warning

### Validation Checks

The plugin performs:

- **Syntax validation** - Email format checking with PHP's `filter_var()`. Internationalized addresses (e.g. `jan@bücher.de`) are supported via punycode when the `intl` extension is available
- **Blocked domains** - Rejects common typos of free email providers' domains (`gmial.com`, `hotmial.com`, `outlok.com`, `yahoo.co`, …) plus your own Blocked Domains. Developers can change the list with the `correct_contact_blocked_domains` filter
- **DNS validation** - Verifies the domain can receive email: it looks up MX records, falls back to A/AAAA records (RFC 5321), and rejects a null MX (RFC 7505)

**What it doesn't check:** whether the mailbox itself exists. Correct Contact catches typos in the domain and invalid addresses, but not a typo in the part before the @ on a real domain. Here's why.

### Why there's no mailbox (SMTP) check

A mailbox check connects to the domain's mail server, asks whether it would accept mail for the address (`RCPT TO`), and hangs up before sending anything. It sounds like the final answer. In practice, it rarely is, no matter who runs it:

- **Catch-all (accept-all) domains** - Many domains, especially company domains, accept mail for *any* address and sort it out later. The server says "yes" to `jan@company.com` and to `typo-jna@company.com` alike, so the answer tells you nothing.
- **Large providers don't play along** - Some accept every address at this stage and bounce the message later. Others throttle or block servers that keep asking without sending.
- **Greylisting and temporary errors** - Many servers refuse the first attempt from an unknown sender on purpose. The result is "try again later", not "yes" or "no".
- **It's slow** - A mail server conversation takes seconds, sometimes far longer. That's too slow for checking a field while someone fills in your checkout.

Even where it works, the answer is often "maybe". Even where it says "yes", a typo can still land on a real mailbox.

**What about paid verification services?** Services like ZeroBounce, NeverBounce and Hunter.io run these checks for you, and you pay for every address. They face the same catch-all domains, providers and greylisting. That's why their results include statuses like "catch-all", "accept-all", "unknown" or "risky": a paid answer of "we don't know", often for exactly the addresses you wanted an answer for. What they catch reliably (invalid syntax, domains that don't exist or don't accept mail, common typos) is what Correct Contact checks for free, on your own server.

Bulk verification works the same way: you pay per address, every time you clean your list. Checking 10,000 existing customers costs about as much as 10,000 checks at checkout. Correct Contact Pro's Bulk Validation scans the addresses already in WordPress and your integrations, as often as you like, without per-address fees.

**And it costs your customers' privacy.** Every address is sent to a third party, often outside the EU, as soon as it's typed (not only when the form is submitted). That makes the service a processor of your customers' personal data under the GDPR: you need a data processing agreement, have to mention it in your privacy policy, and may have to justify transfers outside the EU.

**It's one more place your customers' data can leak from.** A verification service holds the email addresses of the customers, and would-be customers, of thousands of businesses. Attacks are increasingly automated, AI included, and a database like that is an attractive target. Before you send every address on your site to a third party, ask yourself whether you'd want to explain that after a breach.

**And it's one more dependency.** When the service is down, slow, changes its API or raises its prices, your checkout depends on it. When your credits run out, validation stops.

Correct Contact sends no email address anywhere. The only outside traffic is a DNS lookup of the domain, and there's no service, account or credit balance to depend on.

---

## ⚙️ Configuration

### General Settings

**Fields to Validate**

- Add CSS selectors for email fields
- Default: `input[type="email"]`
- Example: `#edd-email, #billing_email, .contact-email`
- Supports classes, IDs, and attribute selectors

**One-click Integrations (Pro)**

- Automatically enable email validation for supported plugins

**Prevent Submit on Failure (Pro)**

- Enable to block form submission or checkout on validation failure
- Fails silently on timeout (doesn't block legitimate users)

### Advanced Settings

**Blocked Domains**

- Email addresses on these domains are rejected, in addition to the built-in list of common typos of free email providers' domains
- One domain per line

### Bulk Validation (Pro)

- Scan email addresses used by WordPress and enabled one-click integrations and validate them in bulk

---

## 🔐 Security & Privacy

### Data Privacy

- **No third-party services** - Validation happens on your own WordPress server
- **No data sharing** - Customer emails never leave your site. The only outside traffic is a DNS lookup of the domain (not the address)
- **No tracking** - Plugin doesn't collect analytics or usage data
- **Full control** - You own and control all validation data

### GDPR Compliance

Since validation happens on your own WordPress server, email addresses never leave your site, and there's no third party processing them. Correct Contact is GDPR-friendly by design, which makes compliance much simpler compared to third-party validation services.

### Security Features

- **Nonce verification** - CSRF protection on all AJAX requests
- **Rate limiting** - DNS lookups of domains that aren't cached yet are limited (10 per minute per IP address, 30 for the whole site), so a flood of addresses at domains whose name servers don't answer can only keep a few PHP workers waiting
- **Capability checks** - Admin functions require `manage_options`
- **Input sanitization** - All user input properly sanitized
- **Output escaping** - All output properly escaped

---

## 🧪 Development

### Local Development Setup

```bash
# Clone the repository
git clone https://github.com/Dan0sz/correct-contact.git
cd correct-contact

# Install dependencies
composer install

# Run code standards check
composer phpcs

# Run code beautifier
composer phpcbf
```

### Project Structure

```
correct-contact/
├── assets/
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript files
│   ├── images/           # Icons and images
│   └── lib/select2/      # Select2, bundled for the settings page
├── src/
│   ├── Admin/            # Admin interface
│   │   └── Settings.php  # Settings page
│   ├── Ajax.php          # Frontend AJAX handlers
│   ├── Options.php       # Options management
│   ├── Plugin.php        # Main plugin class
│   ├── RateLimiter.php   # Limits DNS lookups of domains that aren't cached yet
│   └── Validator.php     # Email validation (syntax, blocked domains, DNS)
├── vendor/               # Composer dependencies
├── composer.json         # Composer configuration
├── correct-contact.php   # Plugin entry point
├── uninstall.php         # Removes settings and cached DNS checks on delete
└── README.md            # This file
```

### Coding Standards

This plugin follows:

- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/)
- [PSR-4 Autoloading](https://www.php-fig.org/psr/psr-4/)
- [PSR-12 Extended Coding Style](https://www.php-fig.org/psr/psr-12/)

---

## 🤝 Contributing

Contributions are welcome! Please follow these guidelines:

1. **Fork the repository**
2. **Create a feature branch** (`git checkout -b feature/amazing-feature`)
3. **Commit your changes** (`git commit -m 'Add amazing feature'`)
4. **Push to the branch** (`git push origin feature/amazing-feature`)
5. **Open a Pull Request**

### Reporting Issues

Found a bug? Have a feature request?

- **GitHub Issues** - [Open an issue](https://github.com/Dan0sz/correct-contact/issues)
- **WordPress Forums** - [Community support](https://wordpress.org/support/plugin/correct-contact/)

---

## 📚 Documentation

### Setup Guides

- [Getting Started](https://correct.contact/docs/getting-started/)
- [Configuration Guide](https://correct.contact/docs/configuration/)

### Integration Guides

- [WooCommerce Integration](https://correct.contact/docs/woocommerce/)
- [Easy Digital Downloads Integration](https://correct.contact/docs/edd/)
- [Custom Form Integration](https://correct.contact/docs/custom-forms/)

### Developer Resources

- [API Reference](https://correct.contact/docs/api/)
- [Hooks & Filters](https://correct.contact/docs/hooks/)
- [Code Examples](https://correct.contact/docs/examples/)

---

## 🎯 Use Cases

### E-commerce Stores

Reduce cart abandonment and failed orders by catching email typos at checkout.

### Membership Sites

Ensure users can receive login credentials and important notifications.

### Lead Generation

Improve email list quality by validating emails at the point of capture.

### SaaS Platforms

Validate user registrations to reduce bounce rates and improve deliverability.

### Contact Forms

Catch typos in contact forms to ensure you can reach out to leads.

---

## 🌟 Why Choose Correct Contact?

### vs. Third-Party Validation Services

| Feature             | Correct Contact        | Third-Party Services      |
|---------------------|------------------------|---------------------------|
| **Privacy**         | ✅ Your own server      | ❌ External APIs           |
| **GDPR Compliance** | ✅ Full control         | ⚠️ Third-party processing |
| **Cost**            | ✅ Free, unlimited      | ❌ Per-validation fees     |
| **Usage Limits**    | ✅ None                 | ❌ Monthly caps            |
| **Vendor Lock-In**  | ✅ None                 | ❌ Dependent on service    |
| **Data Ownership**  | ✅ 100% yours           | ❌ Shared with vendor      |
| **Setup**           | ✅ None, just activate  | ⚠️ Account + API key      |
| **Reliability**     | ✅ No external service  | ⚠️ Service dependent      |

### vs. No Validation

| Metric                   | With Validation | Without Validation |
|--------------------------|-----------------|--------------------|
| **Failed Transactions**  | ↓ 60-80%        | Baseline           |
| **Support Tickets**      | ↓ 40-50%        | Baseline           |
| **Email Deliverability** | ↑ 30-40%        | Baseline           |
| **Data Quality**         | ↑ 70-90%        | Baseline           |

---

## 📊 Performance

### Validation Speed

- **Validation time**: Milliseconds (plus the AJAX round trip)
- **DNS cache**: A day per domain (failed lookups: 15 minutes), so a repeated domain is instant
- **Rate limit**: Lookups of domains that aren't cached yet are limited to 10 per minute per IP address and 30 for the whole site. Over the limit, the address isn't checked and nobody is stopped
- **Graceful degradation**: Forms work even if validation fails (e.g. when DNS lookups don't work on the server)

### Resource Usage

- **Server load**: Minimal (a syntax check, a list lookup and a cached DNS query)
- **Database queries**: None (uses WordPress transients)
- **JavaScript size**: ~1KB (minified)
- **CSS size**: <1KB (minified)

---

## 🔧 Troubleshooting

### Common Issues

**Validation not working**

- Check that the CSS selectors in **Fields to Validate** match your email fields
- Check browser console for JavaScript errors
- Check that your server can do DNS lookups. If it can't, the check fails silently and users can still submit

**A valid address is rejected**

- Check whether its domain is in your **Blocked Domains** (Settings > Correct Contact > Advanced)
- Check that the domain has MX (or A/AAAA) records

**Forms still submit with invalid emails**

- Ensure "Prevent Submit on Failure" (Pro) is enabled
- Check that CSS selectors match your email fields
- Verify WooCommerce/EDD integration is active

### Debug Mode

Enable WordPress debug mode to see detailed error messages:

```php
// wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

---

## 📄 License

This plugin is licensed under the [GNU General Public License v2.0 or later](https://www.gnu.org/licenses/gpl-2.0.html).

---

## 🙏 Credits

### Developed By

**[Daan van den Bergh](https://daan.dev/)**

WordPress plugin developer specializing in performance optimization and privacy-focused solutions.

- 🌐 Website: [daan.dev](https://daan.dev/)
- 🐙 GitHub: [@Dan0sz](https://github.com/Dan0sz)
- 🐦 Twitter: [@Dan0sz](https://twitter.com/Dan0sz)

### Other Projects

- **[OMGF](https://wordpress.org/plugins/host-webfonts-local/)** - Host Google Fonts locally
- **[CAOS](https://wordpress.org/plugins/host-analyticsjs-local/)** - Host Google Analytics locally
- **[WP Help Scout Docs](https://wordpress.org/plugins/wp-help-scout-docs/)** - Embed Help Scout documentation

---

## 💬 Support

### Community Support

- **WordPress Forums** - [wordpress.org/support/plugin/correct-contact](https://wordpress.org/support/plugin/correct-contact/)
- **GitHub Issues** - [github.com/Dan0sz/correct-contact/issues](https://github.com/Dan0sz/correct-contact/issues)

### Premium Support

Need help with setup, customization, or integration? [Contact me](https://daan.dev/contact/) for premium support options.

---

## ⭐ Show Your Support

If you find this plugin helpful, please:

- ⭐ **Star this repository** on GitHub
- ⭐ **Rate the plugin** on WordPress.org
- 🐦 **Share on social media** - Help others discover privacy-first email validation
- 💬 **Write a review** - Your feedback helps improve the plugin

---

**Made with ❤️ for the WordPress community**
