# NoteFlow - Personal Notes Management System

## Features
- User registration, login, logout (PHP sessions)
- Session protection for dashboard and CRUD pages
- Add, view, edit, and delete notes
- Optional PDF attachment per note with preview
- Search notes by title or description
- Responsive, modern dark dashboard UI
- Client-side validation with JavaScript
- Server-side CRUD with PHP + MySQL

## Technologies Used
- HTML5
- Tailwind CSS (CDN)
- Vanilla JavaScript
- PHP (procedural mysqli)
- MySQL

## Database Setup
```sql
CREATE DATABASE noteflow;

USE noteflow;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(150) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title VARCHAR(100),
    description TEXT,
    pdf_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- If you already created the notes table, run:
ALTER TABLE notes ADD COLUMN pdf_path VARCHAR(255);
```

## How to Run on XAMPP/LAMP
1. Copy the project folder to `htdocs` (already done in this workspace).
2. Start Apache and MySQL from XAMPP/LAMP.
3. Open phpMyAdmin and run the SQL from the Database Setup section.
4. Update database credentials in `db.php` if needed.
5. Visit `http://localhost/NotesFlow/register.php` to create a user.
6. Login at `http://localhost/NotesFlow/login.php`.
7. Ensure the `uploads/` folder is writable by PHP (for PDF uploads).

## Folder Structure
```
noteflow/
├── index.php
├── add_note_form.php
├── notes.php
├── view_note.php
├── add_note.php
├── edit_note.php
├── delete_note.php
├── login.php
├── register.php
├── logout.php
├── auth.php
├── db.php
├── script.js
├── style.css
└── README.md
```

## Notes
- This is a beginner-friendly project with simple, readable code.
- All UI styles use Tailwind utilities and a small custom CSS file.
- PDF upload limit is 20 MB. Adjust in `add_note.php` and `edit_note.php` if needed.
