.. include:: /Includes.rst.txt

.. _installation:

============
Installation
============

.. _installation-requirements:

Requirements
============

* TYPO3 12.4, 13.4 or 14.3 in Composer mode
* The TypoScript of EXT:fluid_styled_content included in the site, for example with its site set
* A Mautic instance with a published form. You need the ID of the form.

.. _installation-composer:

Installation with Composer
==========================

.. code-block:: bash

   composer require leuchtfeuer/typo3-mautic-form

Afterwards, update the database schema, for example with "Analyze Database Structure" in the backend module
:guilabel:`Admin Tools > Maintenance`, or on the command line:

.. code-block:: bash

   vendor/bin/typo3 extension:setup -e typo3_mautic_form

The extension needs no TypoScript setup or site set.

.. toctree::
   :maxdepth: 1
   :hidden:

   Upgrade
