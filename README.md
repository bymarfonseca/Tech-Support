# 🚀 Tech Support Ticket System
A full-stack web application for managing technical support tickets, built as a project for my Web Application Development course. This system provides a complete workflow for handling support requests, including role-based access control for different user types.

## ✨ Key Features
* **Role-Based Access Control:**
    * **Administrator:** Full access to all tickets (pending and solved). Can edit any ticket and register new support technicians.
    * **Support:** A personal dashboard showing only the pending tickets assigned to them.
    * **User:** A simple interface to create and submit new support tickets.

* **Dynamic Ticket Management (CRUD):**
    * **Create:** Users can submit new tickets detailing the issue, department, and contact info.
    * **Read:** Admins and technicians can view ticket details in sortable, auto-refreshing tables.
    * **Update:** Admins can edit ticket status (Pending, Solved, Closed), add resolution notes, and assign inventory numbers via a dynamic modal.

* **Automatic Technician Assignment:**
    * Features a round-robin (rotational) logic in the backend to automatically assign new tickets to the next available technician, ensuring balanced workloads.

* **Dynamic UI with AJAX:**
    * The main ticket dashboard auto-refreshes every 3 seconds using `XMLHttpRequest` (AJAX) to show real-time updates without a page reload.
    * Modals are populated dynamically with ticket data fetched from the server.

* **Security:**
    * **Secure Password Hashing:** Uses `password_hash()` and `password_verify()` for all user authentication.
    * **SQL Injection Prevention:** Implements **prepared statements** for all database queries to protect against SQLi attacks.

## 💻 Tech Stack
* **Backend:** PHP
* **Database:** MySQL
* **Frontend:** HTML5, CSS3, JavaScript (ES6)
* **UI Framework:** Bootstrap 5
* **Local Server:** XAMPP (Apache, MySQL)


## ⚙️ Setup and Installation
1.  Clone the repository:
    ```bash
    git clone [https://github.com/bymarfonseca/Tech-Support.git](https://github.com/bymarfonseca/Tech-Support.git)
    ```
2.  Import the Database:
    * Using a tool like phpMyAdmin, create a new database named `soporte`.
    * Import the `database/soporte.sql` file into this database.
3.  Configure Connection:
    * Rename the `_db.example.php` file to `_db.php`.
    * Edit `_db.php` and add your local database credentials (password).
4.  Run:
    * Move the project folder into your XAMPP `htdocs/` directory.
    * Open `http://localhost/Tech-Support/` in your browser.
