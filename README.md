Simple PHP MySQL CRUD Tutorial 🚀

This repository contains the source code for a Simple CRUD (Create, Read, Update, Delete) application built with PHP and MySQL. This project was created as a coding tutorial for my YouTube channel.

📺 Watch the Full Tutorial here: (https://www.youtube.com/channel/UChJzpsLZBI4B1Vws3JT5BXg)
🛠️ Features

    Create: Add new items to the database using the HTTP POST method.

    Read: Fetch and display a Result Set from MySQL in an HTML table.

    Update: Modify existing records using In-place Editing.

    Delete: Remove records using the HTTP GET method via a Query String.

    Auto-Increment Fix: Logic included to keep IDs organized.

📂 Project Structure

    index.php - Contains all server-side PHP logic and the HTML User Interface.

    database.sql - The SQL script to set up your database environment.

🚀 Getting Started
1. Database Setup

Run the following Data Definition Language (DDL) commands in your MySQL console (phpMyAdmin):
SQL

CREATE DATABASE simple_crud;
USE simple_crud;

CREATE TABLE items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);

2. Configuration

Open index.php and ensure your Connection Parameters match your local server environment (XAMPP/WAMP):
PHP

$host = 'localhost';
$user = 'root';
$pass = ''; // Default is empty for XAMPP
$db   = 'simple_crud';

3. Run the App

    Move the project folder to your htdocs directory.

    Start Apache and MySQL from your Control Panel.

    Open your browser and go to http://localhost/your-folder-name.

📚 Technical Concepts Covered

    Superglobals: Using $_POST and $_GET to handle request payloads.

    DML Statements: Using INSERT, UPDATE, and DELETE queries.

    Persistence: Establishing a connection between the Client and the DBMS.

    The Loop: Iterating through an Associative Array using while.

🤝 Support the Channel

If you found this tutorial helpful, please:

    ✅ Subscribe to the channel.

    🔔 Turn on notifications.

    👍 Like the video to help others find it!

Happy Coding!
