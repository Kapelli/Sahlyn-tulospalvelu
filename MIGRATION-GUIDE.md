# Website Migration Guide

This guide explains how to move **Sahlyn-tulospalvelu** from InfinityFree to another PHP/MySQL web host. The steps are: back up the website files, export the live database, create and import a database on the new host, upload the files, update configuration, point the domain to the new host and test the site.

> **Important:** Export and import the live database, including its data. The SQL schema alone is not a backup: it does not contain your users, players, matches, goals or statistics.

## 1. Check the new hosting plan

Make sure the new host provides:

- PHP 8.0 or later (or a version confirmed compatible with the installed application).
- MySQL compatible with the database schema. The supplied schema targets MySQL 8.4 and uses InnoDB foreign keys and a generated column.
- The PHP `mysqli` extension.
- FTP/SFTP or a file manager.
- phpMyAdmin or another database import/export tool.
- HTTPS/SSL support.
- Sufficient disk space and database capacity.

If password-reset emails are used, check that outbound SMTP is allowed. The current mail setup uses Gmail SMTP, STARTTLS and port 587.

Ask the new host for the website document root (often `public_html` or `htdocs`), PHP version, database host, database name, database username, database password and phpMyAdmin address. The database host may not be `localhost`, and the new host may add a prefix to the database name.

## 2. Prepare the move

1. Choose a quiet time and notify users about the planned downtime.
2. Stop entering match results and changing players or settings during the final backup and move.
3. Keep the old InfinityFree account active until the new site is tested and approved.
4. Save a copy of the website files and database export on a secure computer.

There must be only one active installation during the cutover. Changes made on the old site after the final database export will not automatically appear on the new site.

## 3. Download the website files from InfinityFree

1. Sign in to the InfinityFree control panel.
2. Open its file manager or connect using the supplied FTP details.
3. Locate the website's document root and the `Sahlyn-tulospalvelu` folder.
4. Download the **entire** application folder, including subfolders and hidden files where applicable.

The download should include folders such as `Autentikointi/`, `assets/`, `components/`, `config/`, `css/`, `database/`, `Evaste/`, `functions/`, `js/`, `sivustot/` and `vendor/`, as well as `index.php`, `login.php`, `logout.php` and `reset.php`.

Do not omit `vendor/`: it contains the Composer-installed PHPMailer dependency. If it is not transferred, run `composer install` in a suitable environment before relying on password-reset email functionality.

Keep `config/config.php` and `config/mail.php` private. They contain credentials and must not be published or sent through public channels.

## 4. Export the live database

1. In the InfinityFree control panel, open phpMyAdmin for the database currently used by the website.
2. Select the live database. Its name may resemble `if0_..._sahlyn_tulospalvelu`.
3. Choose **Export**, then **Quick** and **SQL**. For a large database, use **Custom** and include all tables and data.
4. Download the resulting `.sql` file.
5. Check that the file is not empty and has a plausible size.

The export must contain both table definitions and rows. Check for tables including `kayttajat`, `password_reset_tokens`, `pelaajat`, `tiimit`, `kaudet`, `peli`, `peli_tiimi`, `erat`, `maalit` and `peliasetukset`.

Do not substitute the example schema or a fresh database for this export. The live export is what preserves the actual accounts and match history.

**Privacy:** The SQL file contains personal information and password hashes. Store it securely and do not publish it.

## 5. Create a database on the new host

1. Create a new MySQL database in the new hosting control panel.
2. Create or assign a database user.
3. Grant that user the permissions required for this application database (normally all privileges on that database).
4. Record the exact database host, name, username and password.
5. Open the new, empty database in phpMyAdmin.

Use the exact database name supplied by the new host, including any account prefix.

## 6. Import the database

1. Select the new database in phpMyAdmin.
2. Choose **Import** and select the `.sql` file exported from InfinityFree.
3. Use `utf8mb4`/UTF-8 character encoding if the interface offers the option.
4. Start the import and wait for the success message.
5. Confirm that all expected tables appear.

### If the import refers to the old database name

An export may contain statements such as:

```sql
CREATE DATABASE `if0_..._sahlyn_tulospalvelu`;
USE `if0_..._sahlyn_tulospalvelu`;
```

Since the new database has a different name, the import should run against the new database selected in phpMyAdmin. If the SQL file attempts to select the old database, make a copy of the export and remove or adjust only the old `CREATE DATABASE` and `USE` statements. Then select the new database in phpMyAdmin and import the edited copy.

Do not remove table definitions, indexes, foreign keys or data statements just to bypass an error. The schema uses InnoDB foreign keys and a generated column in `peli_tiimi`. If the new server does not support these features, ask the host about its MySQL/MariaDB version and compatibility before changing the schema.

## 7. Upload the files to the new host

1. Open the new host's file manager or connect through FTP/SFTP.
2. Open the document root for the domain (commonly `public_html` or `htdocs`).
3. Upload the complete `Sahlyn-tulospalvelu` folder and its contents.
4. Preserve file and folder names exactly, including uppercase/lowercase letters. Some servers are case-sensitive.

If the site should be available at `https://example.com/Sahlyn-tulospalvelu/`, the folder should sit inside the document root:

```text
document-root/
└── Sahlyn-tulospalvelu/
    ├── index.php
    ├── login.php
    ├── config/
    └── ...
```

If the site should be at the domain root (`https://example.com/`), upload the contents of `Sahlyn-tulospalvelu/` directly into the document root instead. The public URL and application base URL must match this choice.

## 8. Update configuration

### Database settings

Open `config/config.php` and replace the old database settings with the values from the new host:

- database host;
- database name;
- database username;
- database password;
- application base URL, if this setting exists in the installed version.

The project uses `database/db.php` for database connection logic and `config/config.php` for configuration. Keep the existing structure; do not create a second competing configuration file.

If `app_base_url` is present, set it to the full public URL of the application root, without a query string or fragment. Examples:

- `https://example.com/Sahlyn-tulospalvelu`
- `https://example.com`

Use the URL that matches the upload location. Do not leave example credentials in the live configuration.

### Email settings

If password-reset email is enabled, check `config/mail.php`:

- SMTP server and port;
- encryption (the current setup uses STARTTLS on port `587`);
- SMTP username and password/app password;
- sender email address and sender name.

Some hosts block outbound SMTP or restrict ports. If email does not work, contact the provider or use an SMTP service permitted by the hosting plan. Keep SMTP credentials private.

## 9. Point the domain to the new host and enable HTTPS

If the domain name stays the same:

1. Open DNS settings at the domain registrar or DNS provider.
2. Update the records as instructed by the new host (usually an A record and possibly a `www` record or CNAME).
3. Use the exact IP address and DNS values supplied by the host; do not guess them.
4. Allow time for DNS propagation. Depending on caching and DNS settings, this can take minutes or up to 24–48 hours.
5. Enable the SSL certificate in the new hosting control panel.
6. Test the site using `https://`.

If the new host offers a temporary URL, test the site there before changing public DNS, if possible.

## 10. Test the new site

Before considering the move complete, check:

- The login page opens over HTTPS.
- An existing user can log in.
- User roles and navigation are correct.
- Players and teams are present.
- Seasons and completed matches are present.
- Match details, period scores and goals display correctly.
- Player statistics match the old site.
- The administrator can access player management and settings.
- Logout works.
- Password reset email works, if configured.
- There are no PHP errors or missing-file errors.

Compare a few known match results and player statistics with the old site. Do not create test matches in the production database unless you intend to remove them afterwards.

If something fails, check database credentials, the application URL, PHP version/extensions, file paths, filename case and the new host's error logs.

## 11. After the move

1. Confirm that the domain points to the new host and HTTPS works.
2. Tell users the new address if it has changed.
3. Keep the old InfinityFree account and backups for an agreed safety period.
4. Make sure users enter data only on the new installation. Do not operate both databases in parallel.
5. Once the owner has approved the new site, the old hosting account can be closed.
6. Securely delete temporary exports and unnecessary copies, while keeping backups required by the club.

## 12. Troubleshooting

| Problem | Check |
|---|---|
| Database connection error | Host, database name, username, password and database-user permissions |
| Blank page or HTTP 500 | PHP version, PHP error log, required extensions and file permissions |
| Site opens but data is missing | Was the live database exported/imported? Does the application point to the new database? |
| Database import fails | SQL file size, old `USE` statement, database version, foreign-key and generated-column support |
| Password-reset email is not sent | `config/mail.php`, SMTP credentials, STARTTLS/port 587 and host SMTP restrictions |
| CSS, JavaScript or images are missing | Upload location, base URL, file paths and filename case |
| Reset link points to the old site | Application base URL and mail/reset configuration |
| Browser shows an HTTPS warning | SSL certificate and DNS configuration |

## 13. Migration checklist

- [ ] New hosting plan meets the PHP/MySQL requirements.
- [ ] New database and database user have been created.
- [ ] All website files have been downloaded from InfinityFree.
- [ ] `vendor/` and required hidden files have been included.
- [ ] The live database has been exported with structure and data.
- [ ] The export has been imported into the new database.
- [ ] All expected database tables are present.
- [ ] Website files have been uploaded to the correct document root.
- [ ] `config/config.php` has been updated.
- [ ] `config/mail.php` has been checked, if email is used.
- [ ] DNS has been updated, if required.
- [ ] HTTPS/SSL is enabled.
- [ ] Login, match history, statistics and administration have been tested.
- [ ] Password-reset email has been tested, if configured.
- [ ] A backup of the new files and database has been saved.
- [ ] The old hosting account is retained until the new site is approved.

**Recommendation:** If the site owner is unfamiliar with FTP, phpMyAdmin or DNS, ask the new hosting provider or a web developer to assist. Share files and database exports securely. Do not send passwords in the same email as the backup.
