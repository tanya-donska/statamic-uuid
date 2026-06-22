<div align="center">

# Statamic UUID

<img src="https://readme-typing-svg.demolab.com?font=Inter&weight=500&size=15&duration=3600&pause=1200&color=111111&center=true&vCenter=true&width=640&lines=Stable%2C+write-once+unique+IDs+for+your+entries" alt="" />

<p>
  <a href="https://packagist.org/packages/alexhalchenko/uuid"><img src="https://img.shields.io/packagist/v/alexhalchenko/uuid?style=flat-square&color=111111&label=packagist" alt="Packagist"></a>
  <a href="https://packagist.org/packages/alexhalchenko/uuid"><img src="https://img.shields.io/packagist/dt/alexhalchenko/uuid?style=flat-square&color=111111" alt="Downloads"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-MIT-111111?style=flat-square" alt="MIT"></a>
  <img src="https://img.shields.io/badge/PHP-%5E8.3-111111?style=flat-square" alt="PHP ^8.3">
  <img src="https://img.shields.io/badge/Statamic-%5E6.0-111111?style=flat-square" alt="Statamic ^6.0">
  <img src="https://img.shields.io/badge/Laravel-%5E13.0-111111?style=flat-square" alt="Laravel ^13.0">
  <a href="https://dnsk.work"><img src="https://img.shields.io/badge/by-dnsk.work-111111?style=flat-square" alt="by dnsk.work"></a>
</p>

</div>

A UUID fieldtype for Statamic that automatically generates a stable, unique identifier for an
entry — and then leaves it alone. Set it once, reference it forever: ideal for public-facing
IDs, external-system keys, idempotency keys, or anywhere you need an immutable handle that
isn't the slug.

## Features

- **Automatic** — generates an ID the moment an entry is saved; no manual input.
- **Write-once and stable** — once a value exists it's never regenerated, so it's safe to
  reference from other systems.
- **Two formats** — a full UUID (`9b1deb4d-3b7d-4bad-9bdd-2b0d7b3dcb6d`) or a compact short
  ID (8 characters, e.g. `a1b2c3d4`).
- **Optional prefix** — e.g. `POST-`, `USER-`.
- **Defaults and overrides** — set defaults addon-wide and override them per field in any
  blueprint.
- **No custom JS** — reuses Statamic's native text field component in the CP.

## Requirements

| | |
| --- | --- |
| PHP | `^8.3` |
| Statamic | `^6.0` |
| Laravel | `^13.0` |

## Installation

```bash
composer require alexhalchenko/uuid
```

The fieldtype auto-registers via Laravel package discovery.

## Usage

Add a **UUID** field to any blueprint. On the next save the field populates automatically and
then stays fixed for the life of the entry.

### Per-field options

| Option | Description |
| --- | --- |
| **Prefix** | Text prepended to the generated ID (overrides the addon default). |
| **Format** | `UUID` (full) or `Short ID` (8 chars) — overrides the addon default. |

### Addon-wide defaults

Set defaults once under **CP → Addons → UUID → Settings**:

- **Default prefix** — optional text prepended to every generated ID.
- **Default format** — `UUID` or `Short ID` (defaults to `UUID`).

Individual fields override these whenever they specify their own prefix or format.

## How it works

The fieldtype only generates a value when the field is empty, which is what makes the ID
write-once and stable across edits:

```php
$id = $format === 'short'
    ? Str::lower(Str::random(8))   // a1b2c3d4
    : (string) Str::uuid();        // 9b1deb4d-3b7d-4bad-9bdd-2b0d7b3dcb6d

return $prefix . $id;
```

## License

[MIT](LICENSE) — © [dnsk.work](https://dnsk.work).

---

<div align="center">

**[dnsk.work](https://dnsk.work)** — a UI/UX design agency without the agency part.<br>
Senior-led, embedded, no six-week process.

</div>
