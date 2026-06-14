# Social-Movie-Review-and-Rating-Database-System
A full-stack social movie review and rating web application featuring SQL-based database automation (triggers and stored procedures) and a MongoDB-backed support ticket system. Built with PHP and XAMPP, this project demonstrates seamless relational and NoSQL database integration.

Setup Instructions
------------------

1. INSTALL XAMPP and start Apache + MySQL from the XAMPP control panel.

2. INSTALL MongoDB Community Edition + MongoDB Compass.
   Default URL: mongodb://localhost:27017

3. ENABLE the MongoDB PHP driver in XAMPP (Windows):
   a. Download php_mongodb.dll matching your PHP version from:
      https://pecl.php.net/package/mongodb
   b. Copy it into xampp/php/ext/
   c. Edit xampp/php/php.ini and add:  extension=mongodb
   d. Restart Apache.

4. INSTALL the MongoDB PHP library (composer) in BOTH project folders:
   - Open XAMPP terminal (or any shell with composer in PATH)
   - cd C:\xampp\htdocs\user
   - composer require mongodb/mongodb
   - cd C:\xampp\htdocs\admin
   - composer require mongodb/mongodb

5. CREATE the MySQL database:
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Run the SQL file: SQLDump.sql
   This creates the database "group56_phase4", populates it with mock data,
   and defines all triggers and stored procedures.

6. COPY the project folders into XAMPP htdocs:
   - Scripts/user/   ->  C:\xampp\htdocs\user
   - Scripts/admin/  ->  C:\xampp\htdocs\admin

7. CREATE the MongoDB database:
   - Open MongoDB Compass and connect to mongodb://localhost:27017
   - Create database "tickets" with collection "entries"
   - (Tickets get inserted by the web app)

8. ACCESS the application:
   - User side:  http://localhost/user
   - Admin side: http://localhost/admin


Group Member Assignments
------------------------

Çağan Aydınyüz:
  - Trigger 1: trg_update_avg_rating (auto-recalculate movie avg_rating after review insert)
  - Stored Procedure 1: sp_get_user_watchlist_movies (return movies in a user's watchlists)

Mikail Çakmak:
  - Trigger 2: trg_validate_comment (validate referenced review before comment insert)
  - Stored Procedure 2: sp_movies_by_genre_rating (movies by genre filtered by min rating)

Yiğit Keskin:
  - Trigger 3: trg_review_delete_audit (audit + recalculate avg_rating after review delete)
  - Stored Procedure 3: sp_add_review (add review with full validation)


### File Structure

```text
social-movie-review-system/
├── Scripts/
│   ├── user/
│   │   ├── admin/
│   │   │   ├── index.php             # Admin homepage (lists ALL active tickets)
│   │   │   ├── mongo_connect.php     # MongoDB connection
│   │   │   ├── ticket_detail.php     # Admin ticket detail & resolution
│   │   │   └── composer.json
│   │   ├── index.php                 # User homepage
│   │   ├── db_connect.php            # MySQL connection
│   │   ├── mongo_connect.php         # MongoDB connection
│   │   ├── trigger1.php              # Trigger 1 (Çağan)
│   │   ├── trigger2.php              # Trigger 2 (Mikail)
│   │   ├── trigger3.php              # Trigger 3 (Yiğit)
│   │   ├── procedure1.php            # Stored Procedure 1 (Çağan)
│   │   ├── procedure2.php            # Stored Procedure 2 (Mikail)
│   │   ├── procedure3.php            # Stored Procedure 3 (Yiğit)
│   │   ├── tickets.php               # Ticket list page
│   │   ├── create_ticket.php         # Ticket creation page
│   │   ├── ticket_detail.php         # Ticket detail & comments
│   │   └── composer.json
├── SQLDump.sql                       # Full DB schema, triggers & procedures
└── Report.pdf                        # Project documentation
