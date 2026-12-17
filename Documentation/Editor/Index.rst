.. include:: /Includes.rst.txt

.. _editor:

======
Editor
======

#. Open the page in the page module and add a new content element.
#. Select :guilabel:`Mautic Form` in the new content element wizard.
#. Fill in the two fields described below and save.

The element renders the form at its position on the page. Header and header layout work as for every other content
element.

.. _editor-fields:

Fields
======

.. confval:: Mautic Server
   :name: editor-server
   :type: string
   :required: true

   Hostname of the Mautic instance, optionally followed by a path segment, for example `mautic.example.com` or
   `www.example.com/mautic`.

   A scheme (`https://`, `http://`) and trailing slashes are removed when saving. The browser loads the form with the
   protocol of the current page.

.. confval:: Mautic Form ID
   :name: editor-form-id
   :type: integer
   :required: true

   ID of the form in Mautic. You find it in the form list of Mautic. Allowed values range from 1 to 100000.
