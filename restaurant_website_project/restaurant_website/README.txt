SAVANNA TABLE — FIVE-PAGE RESTAURANT WEBSITE
================================================

REQUIREMENTS
- XAMPP (Apache + MySQL)
- PHP 7.4+ (PHP 8+ recommended)
- MySQL / MariaDB
- A modern browser

INSTALLATION
1. Copy the complete restaurant_website folder into:
   C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin/
4. Choose Import, select database/restaurant_db.sql, then click Import/Go.
   The SQL script creates restaurant_db, all three tables and eight sample menu items.
5. If your MySQL username/password is different from the XAMPP default, update:
   includes/db_connect.php
6. Visit:
   http://localhost/restaurant_website/

PAGES
- index.php       Home page; featured dishes are read from MySQL.
- menu.php        Menu loaded dynamically from menu_items; live search and category filters.
- about.php       Restaurant story, mission, vision, services and hours.
- reservation.php Validates and saves table reservations in reservations.
- contact.php    Validates and saves customer messages in messages.

DATABASE
- restaurant_db
- menu_items
- reservations
- messages

NOTES
- The sample restaurant name, address, phone number and email are fictional demo details.
  Replace them with the real restaurant's information before submission.
- Food photographs use remote Unsplash image URLs, so an internet connection is needed
  for those photographs to load. The website and PHP/MySQL features run locally.
- Prices are sample prices in Rwandan francs (RWF).
- For a real production website, add CSRF protection, spam protection, admin authentication,
  reservation confirmation and server-side availability checks.
