# ParsVT Requirements Checker

ParsVT CRM requirements checker.

Checks database settings, PHP extensions, PHP configuration, security
configuration and other server information against the ParsVT CRM
requirements.

> Developers: Hamid Rabiei, Mohammad Hadadpour
>
> Copyright (C) 2026 ParsVT

## Requirements

- PHP: ParsVT currently supports 5.6.x – 8.3.x (up to 8.3.38), which is
  what the PHP tab validates against. The checker itself also runs
  unchanged on newer PHP versions (8.4, 8.5, 8.6, ...) so such a server
  is reported as outside the ParsVT-supported range instead of erroring.
- ionCube Loader (the checker reports the latest version it knows about)
- MySQL or MariaDB — only for the Database Information tab
  (recommended collation: `utf8mb4_unicode_ci`)
- Mandatory PHP extensions include IMAP, Zlib, OpenSSL, cURL, GD, XML,
  JSON, Session, DOM, Zip, Multibyte (mbstring), SOAP, Fileinfo and iconv;
  Exif, LDAP and Sockets are optional.

## How to use

1. Place the single-file `check.php` in the root of your server/host.
   If it sits in a ParsVT (vtiger) root, it automatically reads the
   database settings from `config.inc.php` and the CRM version from
   `vtigerversion.php`. Otherwise, enter the MySQL connection details in
   the Database Information tab (submitted via POST and kept only in the
   PHP session).
2. Open the file location in your browser
   (`http://example.com/check.php`).

> **Security warning:** this tool displays server configuration details.
> Access it over HTTPS, and remove `check.php` from the server after you
> have finished checking.

## Files

- `check.php` — single-file, ready-to-deploy version (CSS and JavaScript
  inlined).
- `src/` — the readable sources (`index.php`, `config.php`, `script.js`,
  `style.css`). `check.php` is built from them by inlining `config.php`,
  `style.css` and `script.js` into the `index.php` template.

## License

This program is free software: you can redistribute it and/or modify it
under the terms of the GNU Affero General Public License as published by
the Free Software Foundation, either version 3 of the License, or (at
your option) any later version.

This program is distributed in the hope that it will be useful, but
WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
[GNU Affero General Public License](https://www.gnu.org/licenses/) for
more details. See the `LICENSE` file for the full text.
