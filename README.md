# EthioAI Lab

EthioAI Lab is a multilingual AI data annotation and evaluation platform built with PHP 8+, MySQL, and the existing Google Stitch interface.

## XAMPP setup

1. Start Apache and MySQL in the XAMPP Control Panel.
2. Open phpMyAdmin, choose **Import**, and import `database/ethioai_lab.sql`. The script creates the `ethioai_lab` database and full schema. For an existing installation, see the integrity migration instructions in `docs/database-design.md`.
3. The default connection targets a local XAMPP installation (`127.0.0.1:3306`, database `ethioai_lab`, user `root`, blank password). For another local setup, define `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` in the Apache/PHP environment. Keep credentials out of browser code and source control.
4. Open the project at its XAMPP `htdocs` URL. The home page is `index.php`; sign in and registration are routed through `index.php?page=login` and `index.php?page=register`.
5. Register an account. New public registrations always receive the `annotator` role. To bootstrap an administrator, register the account, then promote it in phpMyAdmin with `UPDATE users SET role = 'admin' WHERE email = 'your-address@example.com';`.

## Phase 1 foundation

Registration, login, logout, session handling, CSRF validation, database access, activity logging, and role checks are implemented. Dashboard account details are read from the current database account. Dashboard task and evaluation figures are marked as sample placeholders; task workflows, profile editing, and admin user management are not implemented in this phase.

The screens under `pages/` preserve the Stitch markup, styling, and responsive layout. They load Tailwind CSS, Inter, and Material Symbols from their CDNs, so the browser needs internet access to render those design assets.
