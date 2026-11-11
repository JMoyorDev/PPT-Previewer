# PPT Previewer

PPT Previewer is a Moodle activity module (`mod_pptpreviewer`) for LearnX and
EduNex LMS. It is intended to let teachers add PowerPoint presentations to a
course and let students view the slides in their browser instead of only
downloading the `.pptx` file.

## Requirements

- Moodle 4.0 or later
- PowerPoint presentations in `.pptx` format

## Installation

Package the plugin directory as a ZIP file named `pptpreviewer.zip`, preserving
the plugin's top-level directory. Install it through **Site administration →
Plugins → Install plugins**, or place the `pptpreviewer` directory in Moodle's
`mod` directory and complete the upgrade through the Moodle administration
interface.

The PPTX viewer's JavaScript libraries are bundled under `vendor/pptxjs`; no
external CDN access is required. Their license notices are included alongside
the files.

## Development status

The `main` branch contains the initial plugin foundation. Activity database
schema, capabilities, upload form, callbacks, privacy provider, and
backup/restore support are implemented in the subsequent Task 1 work.
