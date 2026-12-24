# Campus Events Manager

## Project Overview
Campus Events Manager is a PHP-based web application developed for CIT331 Lab 9. It allows users to manage campus events using PHP, HTML, CSS, JSON file storage, and asynchronous JavaScript.

## Features
- PHP indexed, associative, and multidimensional arrays
- Array functions and data manipulation
- JSON file storage using `events.json`
- Add new campus events
- View and search campus events
- Filter events by category and date
- Delete events with confirmation
- Export events to CSV
- Upload event posters (JPG, PNG, WEBP)
- Live API data retrieval using JavaScript Fetch API
- Reusable PHP header, footer, and functions

## Technologies Used
- HTML5
- CSS3
- PHP
- JavaScript
- JSON
- Fetch API

## Project Structure
```text
campus-events-manager/
│
├── api/
├── data/
│   ├── events.json
│   └── .htaccess
├── includes/
│   ├── functions.php
│   ├── storage.php
│   ├── header.php
│   └── footer.php
├── uploads/
├── css/
│   └── style.css
├── index.php
├── arrays.php
├── events.php
├── add.php
├── delete.php
├── export.php
├── live.html
├── notes.md
└── README.md
```

## How to Run
1. Install and start XAMPP.
2. Start Apache.
3. Place the project inside `C:\xampp\htdocs\`.
4. Open the following URL in your browser:

   `http://localhost/CIT331/campus-events-manager/`

## Data Storage
Events are stored in `data/events.json`. Uploaded event posters are stored in the `uploads/` directory.

## Security
- Input is escaped before displaying.
- Event data is stored using JSON.
- Uploaded images are restricted to JPG, PNG, and WEBP.
- Maximum image size is 2 MB.

## Course
CIT331 – Web Technologies

## Project
Lab 9 – PHP Arrays, Files, and Campus Events Manager
