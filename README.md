# Salibandy Score Service

A lightweight web application for recording floorball (salibandy) matches and viewing match and player statistics. The application is built without a PHP or JavaScript framework: the backend uses PHP and MySQL, while the frontend uses vanilla JavaScript, HTML and CSS.

The application is intended for a club or group that plays matches between two teams. An administrator manages players, line-ups and match events; regular users can view statistics.

## ✨ Features

- **Role-based access**
  - Administrator: manage players and user accounts, configure game settings, manage line-ups and operate the live game.
  - Regular user: view match history and statistics.
- **Player management**
  - Add players and manage their names.
  - Remove players from the active roster.
  - Anonymise a player while retaining historical match statistics; restore the name later.
- **Line-up management**
  - Assign players to either of the two teams for the current match.
  - Start a match when both teams have at least one player.
  - Edit the line-up while the match is being prepared or played, subject to the application rules.
- **Live match management**
  - Record and undo goals.
  - View the score by team and period.
  - Reset a team's goal count for the current period.
  - Start the next period, resume a match and finish it.
- **Statistics**
  - Browse completed matches by season and configured weekday.
  - View match results, goals and period details.
  - View player goal statistics and team totals, including goals and match wins.
- **Settings**
  - Configure the number of goals required to win a period.
  - Configure the weekdays on which matches are played.
  - Manage administrator and regular-user accounts.
- **Account support**
  - Password reset by email (requires SMTP configuration).
- **Security measures**
  - Password hashing and verification.
  - Session-based role checks and session cookie protections.
  - CSRF tokens for state-changing forms.
  - Prepared statements for parameterised database queries.
  - Security-related HTTP response headers.

## 🧱 Project structure

The project is organised by responsibility. The main entry point is `index.php`, which checks the session role and routes the user to the appropriate page.

```text
Sahlyn-tulospalvelu/
├── Autentikointi/              # Authentication and administrator access checks
│   ├── admin_auth.php
│   └── auth.php
├── assets/                     # Icons, favicon and other visual assets
├── components/                 # Shared UI components and match-details endpoint
│   ├── dialog.php
│   ├── header.php
│   ├── match_details.php
│   └── navbar.php
├── config/                     # Application and mail configuration
│   ├── config.php
│   └── mail.php.example.php
├── css/                        # Page and component stylesheets
├── database/
│   ├── db.php                  # MySQL connection
│   └── sahlyn_tulospalvelu.sql # Database schema and initial settings
├── Evaste/
│   └── session.php             # Session, CSRF and security-header setup
├── functions/                  # Player and settings operations
│   ├── asetukset.php
│   └── pelaajat.php
├── js/                         # JS functions-helpers
├── sivustot/                   # Application pages
│   ├── Asetukset.php
│   ├── pelaajat.php
│   ├── Pelitila.php
│   ├── tieto.php
│   └── Tilastot.php
├── vendor/                     # Composer dependencies (PHPMailer)
├── index.php                   # Application entry point/router
├── login.php
├── logout.php
├── reset.php                   # Administrator password-reset flow
└── composer.json
```

## ⚙️ Requirements and configuration

### Requirements

- PHP 8.0 or later.
- MySQL 8.4 (the supplied SQL dump is marked for MySQL 8.4).
- A web server with PHP support, such as Apache.
- PHP `mysqli` support.
- Composer, for installing the PHPMailer dependency and other Composer-managed packages.
- For password-reset emails: a Gmail account configured with an app password, or a compatible SMTP setup (the current implementation uses Gmail SMTP).

### Database

1. Create the database by importing `database/sahlyn_tulospalvelu.sql` with phpMyAdmin or the MySQL command line.
2. The SQL script creates the `sahlyn_tulospalvelu` database and its tables, and inserts the two default teams (`Punaiset` and `Mustat`) and a default game-settings row.
3. Edit `config/config.php` and set the database connection details and the public base URL of the application.

Example configuration:

```php
return [
    "db_host" => "localhost",
    "db_name" => "sahlyn_tulospalvelu",
    "db_user" => "your_database_user",
    "db_password" => "your_database_password",
    "app_base_url" => "https://example.com/sahlyn-tulospalvelu"
];
```

The `app_base_url` value must point to the application root and must not contain a query string or fragment. It is used to construct password-reset links.

> **Important:** The SQL file does not create an user accounts. Provision the initial user accounts through the project's approved setup process before making the application available. Do not use a publicly accessible, hard-coded default password.

### Composer and email configuration

Install the Composer dependencies from the project root:

```bash
composer install
```

To enable administrator password-reset emails:

1. Copy `config/mail.php.example.php` to `config/mail.php`.
2. Enter the SMTP account details and sender information in `config/mail.php`.
3. Ensure that `config/mail.php` is not committed to version control and is readable by the PHP application.

The example file is configured for Gmail SMTP. The application expects a Gmail app password and sends through `smtp.gmail.com` using `STARTTLS` on port `587`. Do not put real credentials in the example file or commit them to the repository.

Example configuration:

```php
return [
    "username" => "your_email@gmail.com",
    "app_password" => "app_password",
    "from_email" => "your_email@gmail.com",
    "from_name" => "Salibandy tulospalvelu"
];
```

If email is not configured, the rest of the application can still be used, but password-reset emails will not be sent.

## 🚀 Getting started

1. Clone or copy the repository into your web server's document root.
2. Import `database/sahlyn_tulospalvelu.sql` into MySQL.
3. Update the database settings and `app_base_url` in `config/config.php`.
4. Install dependencies with `composer install`.
5. Create the initial administrator account using the project's approved setup process.
6. (Optional) Configure `config/mail.php` if password-reset email functionality is required.
7. Open the application through the web server, for example:

   `http://localhost/sahlyn-tulospalvelu`

For local development, a PHP-enabled stack such as XAMPP or WAMP can be used. The application should be served through a web server; opening the PHP files directly from the filesystem will not work.

## 🎮 Match workflow

1. The administrator adds players in **Settings**.
2. In **Players**, the administrator assigns players to the two teams for the current match.
3. The administrator starts the match. The application creates the first period.
4. In **Game**, the administrator records goals, corrects them and moves between periods.
5. The administrator finishes the match.
6. Completed matches become available in **Statistics**, where users can filter by season and weekday and inspect match and player statistics.

The game settings define the period-winning goal target and the weekdays shown as filters. *The supplied database defaults are five goals per period and Tuesday, Thursday and Friday as playing days*.

## 🗃️ Database overview

The main tables in the supplied schema are:

| Table | Purpose |
|---|---|
| `kayttajat` | Login accounts and their roles |
| `password_reset_tokens` | Hashed, expiring password-reset tokens |
| `pelaajat` | Player names and anonymisation state |
| `tiimit` | The two teams |
| `kaudet` | Seasons |
| `peli` | Match date, season and match status |
| `peli_tiimi` | Player/team membership for a specific match |
| `erat` | Periods belonging to a match |
| `maalit` | Goals recorded in a period |
| `peliasetukset` | Period goal target and configured playing weekdays |

Match status values are defined in the schema as `0` (being prepared), `1` (in progress) and `2` (finished). Player/team membership is stored per match so historical goals remain associated with the team for which they were scored.

## 🔐 Security and deployment notes

- Use HTTPS in production.
- Set a dedicated MySQL user with only the permissions the application needs; avoid using the MySQL `root` account.
- Keep database and SMTP credentials out of version control.
- Restrict direct web access to configuration files and other non-public project files at the web-server level. The `config/` directory includes an `.htaccess` rule for Apache, but equivalent restrictions should be configured if another server is used.
- Keep PHP, MySQL and Composer dependencies updated.
- Back up the database and site data regularly.
- Review the privacy notice in `sivustot/tieto.php` and replace its placeholder controller/contact details before real-world use.

## 📝 Notes

- The application interface and page content are currently primarily in Finnish.
- The frontend uses plain JavaScript, HTML and CSS; no frontend framework is required.
- PHPMailer is the Composer-managed third-party dependency used by the password-reset flow.
- The SQL file is an initial-install schema. For an existing installation, use a migration appropriate to that database rather than blindly importing the full schema over existing data.

## 🌐 Languages

[English](README.md) | [Suomi](README.fi.md)
