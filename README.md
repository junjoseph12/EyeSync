Here is the complete `README.md` for your **EyeSync** project, followed by the one-line GitHub description.

***

# EyeSync: Mabanag Optical's Centralized Information System

## 📌 Brief Description
**EyeSync** is a web-based clinic management system designed specifically for Mabanag Optical. It replaces traditional, manual processes with a centralized digital platform to streamline daily operations. The system reduces human errors, prevents scheduling conflicts, and ensures efficient inventory tracking. 

### **Key Features:**
*   **Patient Information Management:** Securely stores and organizes patient records, medical histories, and optical prescriptions for quick retrieval.
*   **Appointment Scheduling:** Automates the booking process to prevent conflicts and manages patient queues efficiently.
*   **Sales Monitoring:** Tracks daily transactions and generates financial reports to support data-driven decision-making.
*   **Inventory Management:** Real-time monitoring of stock levels (frames, lenses, contact lenses), supplier details, and low-stock alerts.
*   **Role-Based Access Control:** Distinct views and permissions for Admins/Optometrists and Staff members.

---

## 🛠️ Tech Stack
*   **Backend:** PHP (Object-Oriented Programming with PDO for secure database interactions)
*   **Database:** PostgreSQL (Note: Based on the project structure, MySQL/MariaDB via XAMPP can also be used)
*   **Frontend:** HTML, CSS, Tailwind CSS, JavaScript
*   **Environment:** XAMPP / Local Web Server
*   **Architecture:** Client-Server (MVC-like structure)

---

## 🚀 How to Set Up the Project

Follow these steps to run the project locally using XAMPP (or any standard PHP local server).

### **1. Prerequisites**
*   [XAMPP](https://www.apachefriends.org/index.html) (or WAMP/MAMP) installed on your machine.
*   A web browser (Chrome, Firefox, Edge, etc.).
*   A code editor (e.g., Visual Studio Code) for any configuration changes.

### **2. Move Files to the Server Directory**
*   Locate your XAMPP installation folder (usually `C:\xampp\htdocs\` on Windows or `/Applications/XAMPP/htdocs/` on macOS).
*   Copy the entire `Source Code` folder into the `htdocs` directory. 
*   *Optional:* Rename the folder to something simple like `eyesync` for easier URL access.

### **3. Set Up the Database**
1. Open your XAMPP Control Panel and start the **Apache** and **MySQL** modules.
2. Open your browser and go to `http://localhost/phpmyadmin/`.
3. Create a new database named **`opticalDB`**.
4. Click on the **Import** tab.
5. Choose the `opticalDB.sql` file located inside the `DBmodel` folder of your project.
6. Click **Go** to import the database tables and default data.

### **4. Configure the Database Connection**
1. Open the project in your code editor.
2. Navigate to `DBmodel/connection.php`.
3. Update the database credentials to match your local setup:
   ```php
   // Example configuration for XAMPP default
   $host = 'localhost';
   $dbname = 'opticalDB';
   $username = 'root';
   $password = ''; // Leave blank for XAMPP default
   ```
   *(Note: If you are specifically using PostgreSQL as mentioned in the paper, update the DSN string to `pgsql:host=localhost;dbname=opticalDB`).*

### **5. Run the Application**
1. In your web browser, navigate to the project folder:
   `http://localhost/eyesync/` (or whatever you named the folder).
2. You should see the **LandingPage.php**.
3. To log in as an Admin or Staff, navigate to the login page (e.g., `http://localhost/eyesync/index.php` or `/view/admin/dashboard.php` depending on your routing).
4. *Default Login:* Use the credentials set up in your database under the `ACCOUNT` table.

---

## 📂 Project Structure Overview
*   `assets/` - Contains all static files (CSS, JavaScript, Images).
*   `controller/` - Handles the business logic and acts as a bridge between views and models.
*   `DBmodel/` - Contains the database connection script (`connection.php`) and SQL dumps.
*   `processor/` - Handles form submissions, authentication, and data processing.
*   `view/` - Contains the UI files separated by user roles (`admin/` and `staff/`).
*   `index.php` & `LandingPage.php` - The entry points for the application.

***
