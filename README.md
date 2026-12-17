# Lightweight TYPO3 Mautic Form Plugin by Leuchtfeuer

* TYPO3 plugin to seamlessly integrate forms generated in Mautic Open Source Marketing Automation.
* Does not require API / OAuth setup, mtc.js tracking code, cookies or anything else.
* Avoids the need for using the "Plain HTML" content element (= avoids security concerns).



## Installation
### Composer (recommended)
For TYPO3 installations using Composer, simply run:

- composer require leuchtfeuer/typo3-mautic-form

### Post-Installation
1. **Apply database schema updates** in the Maintenance module (TYPO3 backend).

That's it. No TypoScript setup needed.

## Requirements
* TYPO3 12.4, 13.4 or 14.3
* Mautic with your prepared form. You need to know the desired form by ID!

## Upgrade to 2.0.0
* Flush all caches after the update.
* The PHP namespace changed from `Leuchtfeuer\Typo3MauticFormular` to `Leuchtfeuer\Typo3MauticForm`.
* `SanitizingHostnameService::normalizeUrlScheme()` is now `removeSchemeAndTrailingSlash()`.
* The template `Form.html` is now `MauticForm.html`. Rename your template if you override it.
* Content elements without Mautic server or with form ID 0 no longer render a script tag.

## Usage
1. In the TYPO3 backend, go to the intended page and create a new content element of type **Mautic Form** (plugin)
2. Enter:
    * The hostname of your Mautic server (e.g. `mautic.example.com`) - maybe followed by a path segment (e.g. `www.example.com/mautic`)
    * The Form ID you want to embed.
3. Save


## Known Limitations, Future Directions
Known Limitations

* none

Ideas / Future Directions

* Allow configuration of a default Mautic Server 
* Allow configuration of multiple Mautic Servers, with dropdown to select from in the plugin
* pre-fetching or caching of Form HTML by TYPO3 (but there would be limitations where JS is still needed, e.g. Captchas)


## Development
Checks and tests run in containers and need Docker or Podman. `Build/Scripts/runTests.sh` installs a TYPO3 version and runs the composer scripts:

```bash
Build/Scripts/runTests.sh -s composerUpdate
Build/Scripts/runTests.sh -s composer check
Build/Scripts/runTests.sh -s composer tests
Build/Scripts/runTests.sh -s composer fix:cs
```

Without options it installs TYPO3 12.4 with PHP 8.1. Select another combination with `-t` and `-p`; the following calls use the PHP version of the last installation:

```bash
Build/Scripts/runTests.sh -t 14.3 -p 8.5 -s composerUpdate
Build/Scripts/runTests.sh -s composer tests
```

`Build/Scripts/runTests.sh -h` lists all options.

## Reporting Issues and Ideas
If you encounter any issues or have other requests, feel free to open an issue:

- [GitHub Issues](https://github.com/Leuchtfeuer/typo3-mautic-form/issues)

## Author and Credits
Developed and maintained by [Leuchtfeuer Digital Marketing](https://Leuchtfeuer.com/typo3-cms), Hannover, Germany
