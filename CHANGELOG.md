# Changelog

All notable changes to this project are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [1.2.0] - 2026-11-17

### Added

- Settings > Storefront URLs > Help and Contact Page: the address of the contact form in the customer account for each store view, in its language (default `help-contact`). The native `/customer/account/?section=contact` keeps working.
- Requires SMCstylus_MainCore 1.31.0 or later (localized module pages).

## [1.1.0] - 2026-11-17

### Added
- Settings per Store View: require a subject on/off, the subject list (`key|Label`, validated on save), subject in the email on/off, phone pre-fill on/off.
- Help page, and an About page built like the other SMCstylus modules; ACL resources for Settings, Help and About.
- Translations (en, ro, fr, de, it) for everything new.

### Changed
- The subject list is read from the settings instead of the code; the view model exposes `subjects()`. The shipped eight subjects are the default.
- With the module off, or an empty list, the field is not rendered and the native mail is left untouched.

## [1.0.1] - 2026-11-17

### Added
- First public release, under the MIT licence. Required allowlisted contact subjects, customer telephone and localized native contact email rendering.
