# College Enquiry Portal 🏛️

A streamlined PHP-based portal to manage student admission queries, contact requests, and general enquiries for the college. Designed to be lightweight and fast.

## 🚀 Features
- **Enquiry Submission Form:** Clean and responsive form for students to submit their queries.
- **Server-Side Validation:** Ensures that all submitted data is accurate and secure.
- **Database Integration:** Stores all incoming enquiries securely using a MySQL database setup.
- **Administrative Access:** Simple dashboard layout concept to easily review incoming requests.

## 💻 Tech Stack
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Backend:** PHP, MySQL Database

## 🛠️ Installation & Setup

### Prerequisites
- PHP 7.x or higher
- XAMPP / WAMP / LAMP stack (or any Apache/Nginx local server with MySQL)

### Setup Steps
1. Place the `Enquiry_Portal` folder inside your web server's root directory (e.g., `htdocs` for XAMPP).
2. Start the Apache and MySQL services through your control panel.
3. Import the database schema (if provided) into your MySQL instance to create the necessary tables.
4. Update the `db_connect.php` file with your local database credentials:
   ```php
   $servername = "localhost";
   $username = "root";
   $password = "";
   $dbname = "your_database_name";
   ```
5. Open your web browser and navigate to the project directory:
   ```text
   http://localhost/Enquiry_Portal/index.php
   ```

## 📝 Usage
Simply navigate to the homepage, fill out the enquiry form with genuine details, and submit. The script handles validation on the frontend and data insertion on the backend seamlessly.
