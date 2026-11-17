<div align="center">

# Contact Subjects

**A Magento 2 extension for required contact subjects and customer address telephone in integrated native contact forms.**

[![Magento](https://img.shields.io/badge/Magento-2.4.6--p15-orange)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-blue)](#requirements)
[![License: MIT](https://img.shields.io/badge/License-MIT-2ea44f)](LICENSE)
[![i18n](https://img.shields.io/badge/i18n-EN%20RO%20FR%20DE%20IT-blue)](#features)

[What it does](#what-it-does) · [Requirements](#requirements) · [Install](#install) · [Features](#features)

</div>

---

<a href="media/readme/contact-form.png"><img src="media/readme/contact-form.png" alt="An integrated contact form with the required subject selector before the message" width="600"></a>

<sub>The native contact form uses the subject provider; the telephone remains empty for anonymous visitors.</sub>

## What it does

| Feature | Behavior |
| --- | --- |
| Required subject | Rejects missing, malformed and unknown subjects before mail delivery. |
| Your own subjects | The list is a setting per Store View (`key|Label`, up to 30), with eight translated subjects shipped as the default. |
| Customer telephone | Uses default shipping, default billing, then the first address with a number. Guests receive an empty value. |
| Localized email | Resolves the chosen title in the email template's store locale and includes it above the message. |
| Native delivery | Keeps the native recipient, mail settings, validation errors and persisted form input. |

## Requirements

- Magento Open Source 2.4.6, tested through 2.4.6-p15.
- PHP 8.1 or later; tested on PHP 8.1.
- SMCstylus Main Core 1.31.0 or later.
- A theme contact template integrated with the `contact_subjects` view model.
  Integrate the field before enabling the module: validation requires it for native contact emails.

## Install

Place the module under `app/code/SMCstylus/ContactSubjects` in an existing Magento
installation, with Main Core installed. Add the subject field to the theme's
`Magento_Contact::form.phtml` before the message:

```php
<?php $subjects = $block->getData('contact_subjects'); ?>
<?php if ($subjects): ?>
<label for="subject"><?= $block->escapeHtml(__('Subject')) ?></label>
<select id="subject" name="subject" required data-validate="{required:true}">
    <option value=""><?= $block->escapeHtml(__('Please select a subject.')) ?></option>
    <?php foreach ($subjects->subjects() as $key => $title): ?>
    <option value="<?= $block->escapeHtmlAttr($key) ?>"><?= $block->escapeHtml(__($title)) ?></option>
    <?php endforeach; ?>
</select>
<?php endif; ?>
```

The provider also exposes `telephone()` for the existing telephone field. Keep
persisted values after form errors using the native Contact helper's `getPostValue()`.
Use `{{var data.comment|escape|nl2br}}` in custom HTML contact email templates
to preserve line breaks safely.

Then run Magento commands as the web-server user:

```sh
bin/magento module:enable SMCstylus_ContactSubjects
bin/magento setup:upgrade --keep-generated
bin/magento cache:clean config layout block_html full_page translate
```

For updates, replace the module files, run setup upgrade and clean these caches.

## Features

The shipped subject keys are `order`, `delivery`, `return`, `warranty`,
`products`, `payment`, `account` and `other`; replace them with your own list in the
settings. English, Romanian, French, German and Italian translations are included
for the module and for the shipped subjects; a subject you write is shown as typed,
so write it per Store View. The selected title is included above the original
message, which is retained for native error persistence.

The provider is attached to native ContactForm blocks before rendering, including
theme redeclarations. Public contact pages bypass full-page caching because they
can display customer details. The module adds no customer-data storage or tables.

## Configuration

**Stores → Configuration → SMCstylus → Contact Subjects**, per Store View:

| Setting | Default | Effect |
| --- | --- | --- |
| Require a subject | Yes | When No, the native contact form and email are left untouched. |
| Subjects | the eight shipped | One `key|Label` per line; the save is refused for a malformed or repeated key, an empty label or more than 30 lines. |
| Add the subject to the email | Yes | Writes `Subject: <label>` above the message, in the store's language. |
| Pre-fill the phone of signed-in customers | Yes | Default shipping, then default billing, then any saved address. |
| Storefront URLs → Help and Contact Page | `help-contact` | The address of the contact form in the customer account, in each store view's language (e.g. `/ajutor-contact`). The native `/customer/account/?section=contact` keeps working. |

Native contact recipient and delivery settings apply. Settings, Help and About are
under **SMCstylus Tools → Contact Subjects**, each with its own ACL resource.

## Uninstall

Disable `SMCstylus_ContactSubjects` (or set Require a subject to No) and clean config/layout caches before removing
its files. Guarded form integration disappears with its provider. No module-owned
tables or customer records need removal; native contact settings remain intact.

## Links

- Repository: <https://github.com/smcstylus/magento2-contact-subjects>
- Changelog: [CHANGELOG.md](CHANGELOG.md)
- Issues: <https://github.com/smcstylus/magento2-contact-subjects/issues>

## License

MIT. See [LICENSE](LICENSE).

© Mihai Calin SIMION · [simion.mihai.calin@gmail.com](mailto:simion.mihai.calin@gmail.com) · [smcstylus.com](https://smcstylus.com) · [github.com/smcstylus](https://github.com/smcstylus)
