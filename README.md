# EthioAI Lab

EthioAI Lab is a multilingual AI data annotation and evaluation platform built with PHP.

## Running locally

Open the project through the XAMPP Apache server at `http://localhost/EthioAI%20Lab/` (or the configured virtual host). The front controller in `index.php` serves the landing page by default and routes the interface screens with the `page` query parameter.

Examples:

- `index.php?page=dashboard`
- `index.php?page=tasks`
- `index.php?page=text-annotation`
- `index.php?page=admin`

## Interface

The Stitch screens have been integrated into the corresponding files under `pages/`. The visual system uses the navy and neutral palette, Inter typography, and responsive layout defined in `stitch_ethioai_lab_annotation_platform/ethioai_lab_design_system.md`. Tailwind CSS, Google Fonts, and Material Symbols are loaded from their CDNs by the page designs.

The interface pages are front-end screens; authentication, persistence, and task actions still need backend implementation.
