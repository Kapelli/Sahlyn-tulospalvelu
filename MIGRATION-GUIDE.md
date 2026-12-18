# 📝 Website Migration Guide

This guide explains how to move **Sahlyn-tulospalvelu** from InfinityFree to another web hosting provider that supports PHP and MySQL.

The migration consists of backing up the website files, exporting and importing the active database, uploading the files to the new server, updating the settings, pointing the domain to the new server, and testing the website.

> **Important:** Export and import the active database, including its data. A database structure alone is not a backup: it does not contain users, players, matches, goals, or statistics.

## 1. 🔍 Check the new hosting provider's requirements

Make sure that the new hosting provider offers:

- PHP 8.0 or newer (or another version whose compatibility with the installed application has been verified);
- A database that is compatible with the application's structure. The supplied structure is intended for MySQL 8.4 and uses InnoDB foreign keys and a generated column;
- The PHP `mysqli` extension;
- An FTP/SFTP connection or a file manager;
- phpMyAdmin or another database export and import tool;
- HTTPS/SSL support (optional, if needed);
- Enough disk space and database capacity.

If password reset by email is in use, check that the server allows outgoing SMTP connections. The current email configuration uses Gmail SMTP, STARTTLS encryption, and port 587.

Ask the new hosting provider for the following information:

- The website's document root (often `public_html` or `htdocs`);
- PHP version;
- Database server, database name, database username, and database password;
- The address of phpMyAdmin for database management.

> The hosting provider may add its own prefix to the database name.

## 2. 💡 Prepare for the migration

1. Choose a suitable time for the migration and inform users about a possible service interruption.
2. Do not enter new match results or make changes to players or settings during the final backup and migration.
3. Keep the old InfinityFree account until the new website has been tested and approved.
4. Save separate copies of the website files and the database export in a secure location.

Only one active installation should be in use during the migration. Changes made to the old website after the final database export will not be transferred automatically to the new website.

## 3. 💾 Download the website files from InfinityFree

1. Log in to the InfinityFree control panel.
2. Open the file manager or connect using FTP.
3. Find the website's document root.
4. Download the **entire** application directory, including all subdirectories. Include any required hidden files as well.

The download must include, among others, the directories `Autentikointi/`, `assets/`, `components/`, `config/`, `css/`, `database/`, `Evaste/`, `functions/`, `js/`, `sivustot/`, and `vendor/`, as well as the files `index.php`, `login.php`, `logout.php`, and `reset.php`.

Do not leave out the `vendor/` directory: it contains the PHPMailer dependency installed with Composer.

> Keep `config/config.php` and `config/mail.php` confidential. They contain credentials and must not be published or sent through public channels.

## 4. 🗄️ Export the active database

1. In the InfinityFree control panel, open phpMyAdmin for the database used by the website.
2. Select the active database. Its name may look something like `if0_..._sahlyn_tulospalvelu`.
3. Select **Export**, then **Quick**, and choose **SQL** as the file format. *For a large database, select **Custom** and include all tables and their data.*
4. Download the resulting `.sql` file.
5. Check that the file is not empty.

The export must include both the table structures and the data rows. Check that it includes, for example, the tables `kayttajat`, `password_reset_tokens`, `pelaajat`, `tiimit`, `kaudet`, `peli`, `peli_tiimi`, `erat`, `maalit`, and `peliasetukset`.

Do not replace this export with the example structure provided in the instructions or with a new, empty database. Exporting the active database preserves the actual user accounts and match history.

> **Data protection:** The SQL file contains personal data and password hashes. Keep it secure and do not publish it.

## 5. 🗄️ Create a database on the new server

1. Create a new `MySQL` database in the new hosting provider's control panel.
2. Create a database user or assign an existing user to the database.
3. Give the user the permissions required by the application (usually all permissions for that application database).
4. Carefully note down the database server, database name, username, and password.
5. Open the new, empty database in `phpMyAdmin`.

> Use the exact database name provided by the hosting provider, including its prefix.

## 6. 🗄️ Import the database to the new server

1. Select the new database in `phpMyAdmin`.
2. Select **Import** and choose the `.sql` file downloaded from InfinityFree.
3. Select `utf8mb4` (or UTF-8) as the character set, if the interface offers this option.
4. Start the import and wait for the success message.
5. Make sure that all expected tables are visible in the database.

### If the import refers to the old database name

The export file may contain commands such as:

```sql
CREATE DATABASE `if0_..._sahlyn_tulospalvelu`;
USE `if0_..._sahlyn_tulospalvelu`;
```

Because the database has a different name on the new server, the import must target the new database selected in phpMyAdmin. If the SQL file tries to select the old database, make a copy of the export file and remove or change only the old `CREATE DATABASE` and `USE` commands. Then select the new database in phpMyAdmin and import the edited file.

Do not remove table definitions, indexes, foreign keys, or data insertion commands to work around an error. The structure uses InnoDB foreign keys and a generated column in the `peli_tiimi` table. If the new server does not support these features, check MySQL version compatibility with the hosting provider before changing the structure.

## 7. 📁 Upload the files to the new server

1. Open the new hosting provider's file manager or connect using FTP.
2. Open the domain's document root (usually `public_html` or `htdocs`).
3. Upload the entire `Sahlyn-tulospalvelu` directory and its contents.
4. Keep file and directory names exactly as they are, including uppercase and lowercase letters. Some servers are case-sensitive.

If the website will be located at `https://example.com/Sahlyn-tulospalvelu/`, the directory structure will look like this:

```text
document-root/
└── Sahlyn-tulospalvelu/
    ├── index.php
    ├── login.php
    ├── config/
    └── ...
```

If the website is installed directly in the domain root (`https://example.com/`), upload the contents of the `Sahlyn-tulospalvelu/` directory directly into the document root. In that case, the directory structure will look like this:

```text
document-root/
  ├── index.php
  ├── login.php
  ├── config/
  └── ...
```

> The public URL and the application's base URL must match the selected location.

## 8. ⚙️ Update the settings

### Database settings

Open `config/config.php` and replace the old database settings with the new hosting provider's details:

- Database server;
- Database name;
- Database username;
- Database password;
- Application base URL, if this setting is used in the version concerned.

In the project, the code that creates the database connection is in `database/db.php`, and the settings are in `config/config.php`. Follow the existing structure and do not create a second database configuration file alongside it.

If `app_base_url` is in use, set it to the application's full public base URL without query parameters or URL fragments. Examples:

- `https://example.com/Sahlyn-tulospalvelu`
- `https://example.com`

Choose the URL according to the directory where the application was uploaded. Do not leave the example domain names in place.

### Email settings

If password reset by email is in use, check `config/mail.php`:

- SMTP server and port;
- Encryption (the current configuration uses `STARTTLS` encryption on port `587`);
- SMTP username and password/app password;
- Sender email address and name.

Some servers block outgoing SMTP connections or restrict ports. If emails are not sent, contact the hosting provider or use an SMTP service permitted by the web host. Keep SMTP credentials confidential.

## 9. 🌐 Point the domain to the new server and enable HTTPS

If the domain name stays the same:

1. Open the domain's DNS settings in the domain registrar's or DNS provider's control panel.
2. Update the records according to the new hosting provider's instructions (usually the `A` record and possibly the `www` record or a CNAME).
3. Use exactly the IP address and DNS values provided by the hosting provider. Do not guess them.
4. Wait for the DNS changes to take effect. This may take from a few minutes to 24–72 hours.
5. Enable the SSL certificate in the new hosting provider's control panel.
6. Test the website using the `https://` address.

If the new hosting provider offers a temporary address, test the website using that address before changing the public domain's DNS whenever possible.

## 10. 🖥️ Test the new website

Before approving the migration, check that:

- The login page opens over an HTTP or HTTPS connection;
- An existing user can log in;
- User roles and navigation work;
- Players and teams are present;
- Seasons and completed matches are visible;
- Match details, period scores, and goals are displayed correctly;
- Player statistics match the data on the old website;
- The administrator can access player management and settings;
- Logging out works;
- The password reset email works, if it is configured;
- No PHP errors or missing-file errors are displayed.

Compare a few known match results and player statistics with the old website. Do not create test matches in the production database unless you intend to delete them after testing.

> If something does not work, check the database credentials, application URL, PHP version and extensions, file paths, filename case, and the new server's error logs.

## 11. 👉 After the migration

1. Make sure that the domain points to the new server and HTTPS works (if it is enabled).
2. Inform users of the new address if it has changed.
3. Keep the old InfinityFree account and backups for the agreed retention period.
4. Make sure users enter data only in the new installation. Do not use two databases in parallel.
5. Once the owner has approved the new website, the old hosting account can be closed.
6. Safely delete temporary export files and unnecessary copies. Keep the backups required by the club.

## 12. 🛠️ Troubleshooting

| Problem | What to check |
|---|---|
| Database connection error | Server, database name, username, password, and database user's permissions |
| Blank page or HTTP 500 | PHP version, PHP error log, required extensions, and file permissions |
| Website opens, but data is missing | Was the active database exported and imported? Is the application pointing to the new database? |
| Database import fails | SQL file size, old `USE` command, database version, and support for foreign keys and generated columns |
| Password reset email is not sent | `config/mail.php`, SMTP credentials, STARTTLS/port 587, and server SMTP restrictions |
| CSS, JavaScript, or images are missing | Upload location, base URL, file paths, and filename case |
| Password reset link points to the old website | Application base URL and email/reset settings |
| Browser displays an HTTPS warning | HTTP in use, SSL certificate, and DNS settings |

## 13. ☑️ Migration checklist

- [ ] The new hosting provider meets the PHP/MySQL requirements;
- [ ] The new database and database user have been created;
- [ ] All website files have been downloaded from InfinityFree;
- [ ] `vendor/` and the required hidden files are included;
- [ ] The active database has been exported with its structure and data;
- [ ] The export file has been imported into the new database;
- [ ] All expected database tables are present;
- [ ] The website files have been uploaded to the correct document root;
- [ ] `config/config.php` has been updated;
- [ ] `config/mail.php` has been checked, if email is used;
- [ ] DNS settings have been updated (if needed);
- [ ] HTTPS/SSL has been enabled (if needed);
- [ ] Login, match history, statistics, and administration functions have been tested;
- [ ] The password reset email has been tested, if configured;
- [ ] A backup of the new files and database has been saved;
- [ ] The old hosting account is kept until the new website has been approved.

---

> **Important:** If the website owner is not familiar with FTP, phpMyAdmin, DNS settings, or other IT-related tasks, ask the new hosting provider's support team or a web developer for assistance. Transfer the files and database export through a secure channel **ONLY** to trusted people. Do not send passwords in the same email as the backup.
