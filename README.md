# Online Voting System

A secure, role-based Online Voting System built with PHP, MySQL, and Bootstrap. Suitable for university projects and small-scale elections.

## Features

-   **Role-Based Access**: Separate modules for Admin and Voters.
-   **Voter Management**: New voters register and await admin verification.
-   **Secure Authentication**: Password hashing (Bcrypt) and session-based auth.
-   **Anonymous Voting**: Votes are recorded without links to voter identity in the `votes` table.
-   **Double-Voting Prevention**: Database-level unique constraints in `voter_history`.
-   **Responsive UI**: Modern interface built with Bootstrap 5.
-   **Election Management**: Admin can create elections with specific start and end times.
-   **Result Visualization**: Real-time progress bars and total vote counts.

## System Requirements

-   PHP 7.4 or higher
-   MySQL 5.7 or higher
-   Apache Server (XAMPP/WAMP/MAMP)

## Installation Guide

1.  **Extract the Files**: Place the project folder in your server's root directory (e.g., `htdocs` for XAMPP).
2.  **Database Setup**:
    -   Open PHPMyAdmin.
    -   Create a new database named `voting_system`.
    -   Import the `database.sql` file provided in the project root.
3.  **Configuration**:
    -   Open `config/database.php`.
    -   Update the database host, user, and password if different from defaults.
4.  **Launch**:
    -   Access the project via `http://localhost/online-voting/index.php`.

## Login Credentials

-   **Admin**: `admin@voting.com` / `12356`
-   **Voter**: Register as a new user and then verify the account using the Admin Panel.

## Folder Structure

-   `/admin`: Administrative control panel.
-   `/voter`: Voter-facing interface and voting logic.
-   `/config`: Database connection and helper functions.
-   `/includes`: Shared header and footer layouts.
-   `/assets`: CSS, JS, and uploaded images.

## Security Implementation

-   **SQL Injection**: All queries use PDO Prepared Statements.
-   **XSS Protection**: Data is sanitized using `htmlspecialchars` before rendering.
-   **Access Control**: Middleware functions `require_admin()` and `require_login()` protect sensitive routes.
-   **Data Integrity**: Used MySQL foreign keys and transactions for voting logic.
