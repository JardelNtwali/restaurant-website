NTWALI HUB - RESTAURANT WEBSITE PROJECT
========================================

PROJECT CONTENTS
- index.php              Home page
- menu.php               Menu loaded dynamically from MySQL
- about.php              Restaurant story, mission, vision and hours
- reservation.php        Reservation form saved to MySQL
- contact.php            Contact form saved to MySQL
- css/style.css          Responsive website styling
- js/script.js           Navigation, menu search/filter and client validation
- includes/db_connect.php PDO database connection
- includes/header.php    Shared page header/navigation
- includes/footer.php    Shared footer
- database/restaurant_db.sql Database and sample records
- images/                Local photorealistic food and restaurant image assets

HOW TO RUN WITH XAMPP
1. Extract the NTWALI_Hub folder into: C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Choose Import, select database/restaurant_db.sql and click Import/Go.
   The SQL file creates restaurant_db and its three required tables:
   menu_items, reservations and messages.
5. If your MySQL username/password differs from the XAMPP defaults,
   edit includes/db_connect.php.
6. Open: http://localhost/NTWALI_Hub/

IMPORTANT
- The project uses PHP and MySQL. Do not open PHP pages by double-clicking
  index.php; run them through localhost with Apache.
- Menu entries are read from MySQL, not hard-coded into the page.
- Reservation and contact submissions are inserted into MySQL using PDO
  prepared statements.
- The phone number, email and address shown on the demo site are sample
  contact details. Replace them with the actual restaurant information.
- Food photographs are local image assets. Replace them with your own
  licensed photographs if needed.

TECHNOLOGIES
HTML5, CSS3, JavaScript, PHP (PDO), MySQL.

IMAGE NOTE
The included food and restaurant visuals are photorealistic AI-generated images,
not documentary photographs of a real restaurant or its actual menu. Replace
them with your own licensed photographs if the assignment requires original
restaurant photography. All images are stored locally in images/ and do not
need an internet connection to display.
