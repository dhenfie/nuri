# Nuri

A simple PHP template system. No new syntax to learn — layout is controlled with plain PHP functions.

## Features

- **No new syntax** — plain PHP only.
- **Dot notation** — `layout.app` maps to `layout/app.php`.
- **Layouts** — child views extend a master template.
- **Sections** — define content directly or capture output with buffering.
- **Data binding** — arrays passed to `render()` are extracted into view variables.

## Requirements

- PHP >= 8.6
- Composer

## Installation

```bash
composer require dhenfie/nuri
```

## Quick Start

```
resources/
├── layout/
│   └── app.php
└── home.php
```

**`home.php`** — child view:

```php
<?php
extendTheme('layout.app');
section('message', 'Hello world !');
```

**`layout/app.php`** — master template:

```php
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Nuri Template</title>
</head>
<body>
    <h1>Welcome !</h1>
    <?= renderSection('message') ?>
</body>
</html>
```

**`index.php`** — bootstrap:

```php
<?php

use Dhenfie\Nuri\Nuri;

require __DIR__ . '/vendor/autoload.php';

$theme = new Nuri(__DIR__ . '/resources');
$theme->render('home');
```

## API Reference

### `Dhenfie\Nuri\Nuri`

| Method | Description |
| --- | --- |
| `__construct(string $viewPath)` | Creates an instance with the view root directory. |
| `render(string $filename, ?array $data = null)` | Renders a view, then its master template if set. |
| `extend(string $parent)` | Sets the master template (dot notation). Throws if missing. |
| `getMaster(): string` | Returns the active master template name. |
| `getInstance(): self` | Returns the last instance (singleton). |

### Global Helpers

| Function | Description |
| --- | --- |
| `section(string $name, ?string $value = null)` | Starts a buffered section, or creates one with a value. |
| `endSection()` | Closes the open section block. |
| `renderSection(string $name): string` | Returns the section content, or an empty string. |
| `includeTheme(string $filename, ?array $data = null)` | Includes another view file. |
| `extendTheme(string $parent)` | Alias for `Nuri::extend()`. |

## Sections

**Direct value:**

```php
<?php section('title', 'Page Title'); ?>

<h1><?= renderSection('title') ?></h1>
```

**Buffered block:**

```php
<?php section('content') ?>
    <p>This content is captured.</p>
<?php endSection() ?>

<main><?= renderSection('content') ?></main>
```

## Passing Data

```php
$theme->render('home', ['name' => 'Nuri']);
```

```php
<h1>Hello, <?= $name ?> !</h1>
```

## Dot Notation

| Written as | File read |
| --- | --- |
| `home` | `resources/home.php` |
| `layout.app` | `resources/layout/app.php` |
| `partials.header` | `resources/partials/header.php` |

## Notes

- Create a `Nuri` instance before calling helpers such as `section()` or `extendTheme()`, since they use `Nuri::getInstance()`.
- Call `extendTheme()` in the child view; the master is rendered afterwards.

## Testing

```bash
composer test
composer run-example
```

## License

Released under the [MIT license](https://opensource.org/licenses/MIT).
