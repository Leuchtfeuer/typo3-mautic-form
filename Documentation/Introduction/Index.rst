.. include:: /Includes.rst.txt

.. _introduction:

============
Introduction
============

Mautic generates the HTML of a form and delivers it through a small JavaScript file. The content element "Mautic Form"
renders the matching script tag:

.. code-block:: html

   <script src="//mautic.example.com/form/generate.js?id=5"></script>

The visitor's browser loads the form from the Mautic server, and Mautic receives the submissions.

.. _introduction-features:

Features
========

* No API access or OAuth setup in TYPO3 is needed.
* The Mautic tracking code `mtc.js` and cookies are not needed.
* Editors do not need the content element "Plain HTML", which would allow them to insert arbitrary markup.
* The Mautic server is entered as hostname, optionally with a path. A scheme or trailing slash entered by the editor is
  removed when saving.
* An element without Mautic server or form ID renders nothing.
