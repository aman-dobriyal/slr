# SLR Web Application

## Overview

This project is a PHP-based web application designed for managing users and data extraction in a systematic literature review (SLR) workflow. It features user authentication, role-based access, study and outcome data modules, allocation and review management, logging, and CSV export functionality.

## Features

- **User Authentication:** Login and registration system with session management.
- **Role Management:** Admin, user, and reviewer roles with different permissions.
- **Study Module:** Add, update, and review study characteristics.
- **OOP Module:** Extract and manage outcome data.
- **Allocation:** Admins can allocate studies and outcomes to users/reviewers.
- **Logs:** Track user activity and progress.
- **Export:** Download data as CSV files.
- **Guide:** Built-in guide for users.
- **Responsive UI:** Uses Bootstrap and custom CSS.

## Folder Structure

- `index.php` — Login page and entry point.
- `modules/` — Contains all PHP modules for dashboard, user management, study and outcome data, allocation, logs, export, and more.
- `css/style.css` — Custom styles.
- `images/` — Icons and UI images.

## Setup

1. **Requirements:** PHP, MySQL, and a web server (e.g., Apache).
2. **Database:** Update `modules/config.php` with your MySQL credentials or use environment variables for better security.
3. **Run:** Place the project in your web server’s root directory and access via browser.

## Usage

- Register or login as a user.
- Admins can manage users and allocations.
- Users and reviewers can extract and review data.
- Export data as needed.
