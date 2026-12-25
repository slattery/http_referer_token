# HTTP Referer Token

## Introduction

This module provides tokens for the address of the page a visitor came from
(the HTTP `Referer` header), and for its parts.

| Token | Value |
|---|---|
| `[http_referer:raw]` | The whole referer |
| `[http_referer:path]` | The referer without query string or fragment |
| `[http_referer:query:KEY]` | The value of the query string key `KEY` |
| `[http_referer:fragment]` | The part after the `#` |
| `[http_referer:ext]` | `1` if the referer has a scheme and host |

Before you use them:

- Browsers normally send full addresses, so `ext` is also `1` for pages on your
  own site, and `path` includes the scheme and host.
- Browsers leave the fragment out, so `fragment` is rarely available.
- The tokens do not vary Drupal's cache by referer, so cached text can show a
  value from an earlier visitor's request.
- The referer can be faked. Do not use it to control access.

## Requirements

- Drupal 11.5 or later
- PHP 8.3 or later
- [Token](https://www.drupal.org/project/token)

Sites on Drupal 10 should stay on version 1.4.5.

## Installation

Install as you would any custom Drupal module. If this repository is listed in
your project's `composer.json`:

```bash
composer require slattery/http_referer_token:^3.0
drush pm:install http_referer_token
```

## Configuration

There is nothing to configure. Use the tokens in any field that supports them.

With the core Help module installed, see *Using HTTP Referer tokens* at
`/admin/help/topic/http_referer_token.using_tokens` for examples and details.

## Maintainers

- [slattery](https://github.com/slattery)
