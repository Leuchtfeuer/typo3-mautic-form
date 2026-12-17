.. include:: /Includes.rst.txt

.. _upgrade:

=======
Upgrade
=======

.. _upgrade-2-0-0:

Upgrade to 2.0.0
================

Flush all caches after the update.

Version 2.0.0 contains these breaking changes:

* The PHP namespace changed from `Leuchtfeuer\Typo3MauticFormular` to `Leuchtfeuer\Typo3MauticForm`.
* `SanitizingHostnameService::normalizeUrlScheme()` is now `removeSchemeAndTrailingSlash()`.
* The template `Form.html` is now `MauticForm.html`. Rename your template if you override it, see
  :ref:`configuration-template`.
* Content elements without Mautic server or with form ID 0 no longer render a script tag.

Only projects that use the PHP classes directly or override the template need to change anything.
