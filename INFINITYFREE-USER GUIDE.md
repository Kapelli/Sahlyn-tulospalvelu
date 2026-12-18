# 🌐 InfinityFree Hosting – User Guide

This guide explains how to use the InfinityFree hosting service and where to find your website's most important settings. It is intended for ordinary users – no programming skills are required.

## 1. 🔐 Logging In

1. Open the [InfinityFree website](https://www.infinityfree.com/).
2. Click the **Login** button.
3. Log in using the credentials below.
4. Select your hosting account. [Direct link](https://dash.infinityfree.com/accounts/if0_43701574/domains/test-sahly-stats.infinityfree.io) to the account.

### Login Credentials

| Information | Value |
|---|---|
| Username | `LOGIN` |
| Password | `PASSWORD` |

> **Note!** Your login credentials and access details for your InfinityFree hosting account are personal. Do not share them with third parties or publish them online. Keep this guide in a safe place.

## 2. 🖥️ Main Sections of the Control Panel

You can access the control panel after logging in.

The hosting account's control panel contains tools for managing your website:

- **Control Panel** – hosting control panel.
- **File Manager** – view your website's files.
- **MySQL Databases** – database information and settings.

## 3. 📁 Website Files

1. Open your hosting account's control panel.
2. Select `Files` → `File Manager`.
3. Open the website's root directory `htdocs`.
4. The folder contains the website's files and subfolders.

> **Important:** Do not delete, move, rename, or modify files unless you know exactly what you are doing. Changing a single file may prevent the website from working. You do not need to modify files for normal website use.

## 4. 🗄️ Database

The website stores information in a database. This includes, for example, users, players, teams, and match statistics.

> **phpMyAdmin** is used to view and manage the database.

You can access the database as follows:

1. Open your hosting account's control panel.
2. Select `MySQL Databases`.
3. Click the `phpMyAdmin` link on the page.
4. The database will open in a new view.

> **Do not modify or delete database information, tables, or settings without instructions from the website administrator.** An incorrect change may cause data loss or break the website. Primarily use the website's own functions to modify information.

## 5. 💾 Creating a Backup

A backup is a copy of the website's files and database information. It can be used to restore data if a problem occurs.

> **Note!** InfinityFree does not keep backups for free hosting accounts on your behalf. Store your own backups, for example, on your computer or in a secure cloud service.

A backup consists of two parts:

1. **Website files:** Download the website's root directory `htdocs` to your computer. *For example, using the Download function in the root directory or an FTP program.*
2. **Database:** Open phpMyAdmin, select the correct database, click the **Export** tab, and download the export file.

Create backups regularly and **always** before making major changes. Make sure that both the files and the database export file have been saved.

## 6. 🛠️ If the Website Is Not Working

1. Try opening the website again and refreshing the browser window.
2. Check whether an outage has been reported for the InfinityFree service. [Link](https://status.infinityfree.com/) to the InfinityFree Status page.
3. Do not delete or modify the website's files or database to try to solve the problem.
4. Contact the website administrator. Explain what happened (or what you noticed) and what you were trying to do. Include the error message text or a screenshot, if possible.

## 7. 🛡️ Security – Things to Remember

- Keep your password secret. Do not send it by email or in messages to people you do not know.
- Use a strong password that you do not use for other services.
- Do not give unknown people access to your hosting account.
- Do not modify files, the database, domain settings, or SSL settings without clear instructions.
- Make a backup before making changes.
- If you do not know what a setting does, do not change it. Ask the website administrator first.

## 8. 🔗 Useful Links

- Your website address [http://sahlytulos.infinityfree.io](http://sahlytulos.infinityfree.io)
- [InfinityFree – Login](https://dash.infinityfree.com/)
- [InfinityFree – Service Status](https://status.infinityfree.com/)
- [InfinityFree – Documentation and General Support](https://forum.infinityfree.com/c/documentation/11)