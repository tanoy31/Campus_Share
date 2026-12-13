# Campus Share

Campus Share is a student-to-student resource sharing website. Students can list items like books, calculators, chargers and lab equipment, and other students can borrow them.

This is my DBMS Lab project.

- **Course:** CSE 2222 (DBMS Lab)
- **Semester:** Spring 2026

## Features

- Student registration and login
- List an item for sharing
- Browse, search and filter items by category
- View item details
- Send a borrow request
- Owner can approve or reject requests
- Reservation is created after approval
- Confirm handover to start a loan
- Return item and view loan history

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- XAMPP

## Database

Database name: `campusshare`

Tables used in this project:

- `users`
- `categories`
- `items`
- `borrow_requests`
- `reservations`
- `loans`
- `ratings`
- `notifications`

## How to Run

1. Install XAMPP and start **Apache** and **MySQL**.
2. Copy the project folder into `C:\xampp\htdocs\` and rename it to&#32;`campusshare\`.
3. Open `http://localhost/phpmyadmin` in your browser.
4. Import the `database.sql` file. It will create the database and all tables.
5. Open `http://localhost/campusshare/` in your browser.

Default database settings are in `config/database.php` (host: localhost, user: root, password: empty). Change them if your MySQL settings are different.

## How to Test

1. Register Account A and list an item.
2. Register Account B and send a borrow request for that item.
3. Log in as Account A, go to **Incoming**, and approve the request.
4. Click **Confirm Handover**.
5. Log in as Account B, go to **My Loans**, and return the item.

## Project Structure

```text
campusshare/
├── index.php
├── database.sql
├── assets/
│   └── style.css
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── config/
│   ├── auth.php
│   ├── database.php
│   ├── header.php
│   └── footer.php
├── items/
│   ├── create.php
│   ├── my_items.php
│   └── view.php
├── requests/
│   ├── create.php
│   ├── incoming.php
│   └── my_requests.php
└── loans/
    ├── handover.php
    ├── my_loans.php
    └── return.php
```

## Author

- **Name:** Tanoy Das Gupta,Shehjad Aktar Noor Pranto and Emu Chowdhury
- **Department:** CSE