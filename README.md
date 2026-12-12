# Mohaladitwe Secondary School website

A responsive PHP website for Mohaladitwe Secondary School, built from the supplied school-site files and profile details.

## Run it with XAMPP

1. Copy the `mohaladitwe-school-website` folder into `C:\xampp\htdocs`.
2. Start **Apache** in the XAMPP Control Panel. The public school website works without a database; start **MySQL** and import the portal schema below to use private accounts.
3. Open `http://localhost/mohaladitwe-school-website/`.
4. Open **Staff login** in the footer. The first visit lets you create the staff username and password. Use a password with at least 12 characters.
5. Sign in to post announcements, upload gallery photos from your device, and share downloadable forms or notices.

The `storage` folder must be writable by Apache. If uploads fail, check its folder permissions and make sure PHP allows uploads up to 12 MB. The website accepts JPG, PNG and WebP photos up to 8 MB, plus PDF and Office documents up to 12 MB.

## Set up the learner, parent and teacher portal

1. Start **MySQL** as well as Apache in XAMPP.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`, import `portal/schema.sql`, and confirm the `mohaladitwe_school` database is created.
3. For a default local XAMPP setup, `portal/config.php` uses MySQL user `root` with a blank password. Change those values if your local database uses different credentials.
4. Sign in to the website's **Staff login** and open **Manage learner and parent portal**. School staff create each teacher, admitted learner and parent account; create classes; assign multiple teachers and learners to classes; link parents to learners; and enter timetables, events and portal news.
5. Give each account holder their username and temporary password directly. Their first portal sign-in requires a new password.

Learners and parents only see admitted learners linked to the account. Parents can be linked to more than one learner. Teachers see only their assigned classes and can create additional learning sessions for learners in those classes. Teacher progress notes stay staff-only; learners and linked parents see session times, class details and teacher name.

For a public hosting service, set up a dedicated MySQL user with a strong password and update `portal/config.php`; do not publish the local XAMPP root credentials.

## Included sections

- Home and school overview
- Admissions information
- 2025 NSC results supplied for the site
- News and announcements
- Staff-managed photo gallery
- Downloadable forms and notices
- English / Sesotho language switch across the public pages
- Contact details, office hours and directions

Use the **English | Sesotho** links at the top of the website to change languages. Staff should enter both language versions when publishing announcements and document names; photo captions can also be entered in both languages.

The Sesotho wording is a first draft. Have a fluent Sesotho speaker at the school review the public copy before publishing it.

Website content and uploaded files are stored in `storage`. Back up that folder to preserve the staff account, announcements, notices and photos.
