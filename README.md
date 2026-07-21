# 🩸 Blood Bank & Donation Management System (BBDMS)

[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-4.5.2-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)](LICENSE)

> A full-stack web application designed to connect voluntary blood donors with patients in urgent need. Features automated blood group compatibility searching, a custom CMS for medical guidelines, and a secure session-authenticated admin control panel.

---

## 📌 Project Overview

**Blood Bank & Donation Management System (BBDMS)** is a web platform built using **PHP**, **MySQL**, **Bootstrap 4**, and **jQuery**. The system addresses critical healthcare logistical challenges by maintaining an active database of voluntary blood donors and providing real-time donor search matching based on blood compatibility, location, and availability.

---

## ✨ Key Features & Functionalities

### 🩺 Public & Patient Portal
- 🔍 **Real-Time Donor Search**: Filter available donors dynamically by blood group (A+, A-, B+, B-, O+, O-, AB+, AB-).
- 🎲 **Load-Balanced Results**: Implements randomized search query matching (ORDER BY RAND()) to prevent single-donor contact fatigue.
- 🩸 **Voluntary Donor Registration**: Simple registration workflow for individuals to join the active donor roster.
- 📑 **Dynamic Medical CMS**: Educational pages covering blood donation benefits, eligibility tips, and universal compatibility charts.
- 💬 **Emergency Contact & Ticketing**: Public inquiry form allowing users to submit urgent blood requests directly to system administrators.

### 🛡️ Administrative Portal
- 🔒 **Session-Gated Authentication**: Secure admin login portal protecting sensitive donor database records.
- 👥 **Donor Database Management (CRUD)**: Complete control to view, add, edit, or remove donor listings.
- 📥 **Support Ticket Queue**: Real-time tracking of patient inquiries with status toggles (Pending vs Read).
- ✏️ **CMS Page Editor**: Update educational web page content without editing source code files.
- 🔑 **Credential Management**: Built-in admin password change system.

---

## 🛠️ Technology Stack

| Layer | Technologies Used |
| :--- | :--- |
| **Frontend UI/UX** | HTML5, CSS3, JavaScript, jQuery 3.5.1, Bootstrap 4.5.2, FontAwesome |
| **Backend Logic** | PHP 8.x (Procedural / Scripting Paradigm) |
| **Database Server** | MySQL / MariaDB (Relational SQL Schema) |
| **Local Web Server** | Apache (XAMPP / WAMP / MAMP stack) |

---

## 🗄️ Database Schema Architecture

The relational database lood_donation consists of 7 normalized tables:

`
blood_donation/
├── donor_details    # Stores donor demographics, blood group ID, contact numbers & addresses
├── blood            # Pre-populated lookup table for 8 blood group types
├── admin_info       # Stores admin credentials with UNIQUE username constraints
├── pages            # Dynamic HTML storage for educational CMS pages
├── contact_info     # Global website contact details
├── contact_query    # Patient inquiry tickets with auto-updating timestamps
└── query_stat       # Lookup table for ticket resolution status (1 = Read, 2 = Pending)
`

---

## 🚀 Installation & Local Setup Guide

Follow these steps to run the application locally on **XAMPP**:

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) installed (PHP 7.4+ or 8.x, Apache, MySQL/phpMyAdmin).

### Step-by-Step Setup

1. **Clone the Repository**
   Clone this repository into your XAMPP htdocs directory:
   `ash
   cd C:/xampp/htdocs/
   git clone https://github.com/zaforsaadik7/Blood-Bank-And-Donation-Management-System.git
   `

2. **Start Local Server**
   - Open **XAMPP Control Panel**.
   - Start **Apache** and **MySQL** services.

3. **Import Database Schema**
   - Open your browser and navigate to http://localhost/phpmyadmin/.
   - Create a new database named **lood_donation**.
   - Click **Import** ➔ Choose File sql/blood_bank_database.sql.
   - Click **Go** to execute and populate tables.

4. **Configure Database Connection**
   Open config.php and verify your MySQL database credentials:
   `php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'blood_donation');
   `

5. **Launch Application**
   - **Public Portal**: http://localhost/Blood-Bank-And-Donation-Management-System/home.php
   - **Admin Portal**: http://localhost/Blood-Bank-And-Donation-Management-System/admin/login.php

---

## 🔐 Default Admin Credentials

> [!IMPORTANT]
> Change default admin credentials immediately after initial installation for security.

- **Username**: zafor
- **Password**: 123

---

## 👨‍💻 Developer & Attribution

Developed & Maintained by **Md. Emam Zafor Saadik**
- **GitHub**: [@zaforsaadik7](https://github.com/zaforsaadik7)
- **Project Repository**: [Blood-Bank-And-Donation-Management-System](https://github.com/zaforsaadik7/Blood-Bank-And-Donation-Management-System)

---

## 📜 License

This project is open-source and available under the [MIT License](LICENSE).
