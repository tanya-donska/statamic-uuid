# Statamic UUID

A UUID fieldtype for Statamic that automatically generates a stable, unique identifier for an
entry — and then leaves it alone. Set it once, reference it forever: ideal for public‑facing
IDs, external‑system keys, idempotency keys, or anywhere you need an immutable handle that
isn't the slug.

---

## Features

- 🔑 **Automatic** — generates an ID the moment an entry is saved; no manual input.
- 🧱 **Write‑once & stable** — once a value exists it's never regenerated, so it's safe to
  reference from other systems.
- 🆔 **Two formats** — a full **UUID** (`9b1deb4d-3b7d-4bad-9bdd-2b0d7b3dcb6d`) or a compact
  **Short ID** (8 characters, e.g. `a1b2c3d4`).
- 🏷️ **Optional prefix** — e.g. `POST-`, `USER-`.
- 🎛️ **Defaults + overrides** — set sensible defaults addon‑wide and override them per field
  in any blueprint.
- 🪶 **No custom JS** — reuses Statamic's native text field component in the CP, so there's
  nothing to break on CP upgrades.

## Requirements

| | |
| --- | --- |
| PHP | `^8.3` |
| Statamic | `^6.0` |
| Laravel | `^13.0` |

## Installation

This package isn't on Packagist yet, so add the repository to your project's `composer.json`:

```json
"repositories": [
    {
        "type": "vcs",
        "url": "https://gitlab.com/dnsk.work/statamic-uuid.git"
    }
]
```

Then require it:

```bash
composer require alexhalchenko/uuid
```

The fieldtype auto‑registers via Laravel package discovery.

## Usage

Add a **UUID** field to any blueprint. On the next save the field populates automatically and
then stays fixed for the life of the entry.

### Per‑field options

When configuring the field in a blueprint you can set:

| Option | Description |
| --- | --- |
| **Prefix** | Text prepended to the generated ID (overrides the addon default). |
| **Format** | `UUID` (full) or `Short ID` (8 chars) — overrides the addon default. |

### Addon‑wide defaults

Set defaults once for every UUID field under **CP → Addons → UUID → Settings**:

- **Default prefix** — optional text prepended to every generated ID.
- **Default format** — `UUID` or `Short ID` (defaults to `UUID`).

Individual fields override these whenever they specify their own prefix/format.

## How it works

The fieldtype only generates a value when the field is empty, which is what makes the ID
write‑once and stable across edits:

```php
$id = $format === 'short'
    ? Str::lower(Str::random(8))   // a1b2c3d4
    : (string) Str::uuid();        // 9b1deb4d-3b7d-4bad-9bdd-2b0d7b3dcb6d

return $prefix . $id;
```

## License

[MIT](LICENSE) — © dnsk.work. Built by [dnsk.work](https://dnsk.work).
