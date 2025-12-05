# CRM - Ticket Module (Simple PHP + MySQL)

## Overview
This is a minimal CRM Ticket Module built in plain PHP (procedural) designed to run on WAMP (Windows Apache MySQL PHP).
It supports Registration, Login, Ticket creation, Assignment, and controlled update permissions:
- Only author can update full ticket details and assign.
- Only assignee can update ticket status.
- Users can only view tickets they created or are assigned to.
- Guests may only access register and login pages.

## Quick setup (WAMP)
1. Put project folder in `C:/wamp64/www/crm_ticket_module` (or appropriate www directory).
2. Import `init_db.sql` using phpMyAdmin or mysql CLI.
3. Ensure `config.php` DB credentials match (DB_USER, DB_PASS).
4. Start WAMP and open http://localhost/crm_ticket_module/ (or the folder name).
5. Register a user and start creating tickets.

## Notes & Security
- Uses PDO with prepared statements to avoid SQL injection.
- Uses `password_hash` for passwords.
- Basic file upload to `uploads/` directory; further validation recommended (MIME checks, size limits).
- No admin role implemented — consider adding roles & CSRF protection for production.
