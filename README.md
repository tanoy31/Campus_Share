<<<<<<< HEAD
# CampusShare — DBMS Lab MVP

A basic PHP + MySQL local-host project for student-to-student resource sharing.

## Included
- Student registration/login
- Browse/search/filter resources
- List resources
- Borrow requests
- Owner approve/reject
- Reservation creation on approval
- Basic loan history
- Clean responsive CSS
- MySQL relational schema with PK/FK, indexes and a transaction in approval flow

## XAMPP setup
1. Install/start XAMPP.
2. Start Apache and MySQL.
3. Copy the `CampusShare` folder into:
   `C:\xampp\htdocs\campusshare`
4. Open phpMyAdmin:
   `http://localhost/phpmyadmin`
5. Import `database.sql`.
6. Visit:
   `http://localhost/campusshare/`
7. Register two test accounts:
   - Account A: list an item
   - Account B: request the item
8. Log in as Account A and open `requests/incoming.php` to approve/reject.

## Notes
- Default XAMPP MySQL settings are assumed: host localhost, user root, blank password.
- If your MySQL root password is different, edit `config/database.php`.
- The lab MVP intentionally keeps the UI and workflow basic. The later real-world version can add image uploads, email notifications, QR handover, expiry automation, admin moderation, ratings, disputes, queueing, and stronger security.
=======
# Campus_Share
>>>>>>> a2a4c77dd1cd40f59bd0a33ecc2d4e4c5425caa2
