.. include:: /Includes.rst.txt

.. _configuration:

=============
Configuration
=============

The extension works without configuration. Its TypoScript is loaded automatically.

.. _configuration-template:

Override the template
=====================

The content element is based on `lib.contentElement` of EXT:fluid_styled_content and uses the template
`MauticForm.html` from `EXT:typo3_mautic_form/Resources/Private/Templates/ContentElements/`. To use your own
template, add a template path with a higher key:

.. code-block:: typoscript

   tt_content.typo3_mautic_form {
       templateRootPaths {
           10 = EXT:my_sitepackage/Resources/Private/Templates/ContentElements/
       }
   }

Name your template `MauticForm.html`. The fields of the record are available as `{data.typo3_mautic_server_url}` and
`{data.typo3_mautic_form_id}`.
