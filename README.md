# Kigali Wildlife Watcher 🦍

**A centralized, web-based platform for monitoring and conserving Rwanda's endangered wildlife through community and ranger-led sightings.**

[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

---

## 📖 Table of Contents

- [The Problem](#-the-problem)
- [The Solution](#-the-solution)
- [Key Features](#-key-features)
- [Tech Stack](#-tech-stack)
- [Architecture Overview](#-architecture-overview)
- [Database Schema](#-database-schema)
- [Getting Started](#-getting-started)
- [Usage](#-usage)
- [Screenshots](#-screenshots)
- [Technical Decisions & Trade-offs](#-technical-decisions--trade-offs)
- [Future Improvements](#-future-improvements)
- [Contributing](#-contributing)
- [License](#-license)

---

## 🎯 The Problem

Rwanda's national parks (Volcanoes, Akagera, Nyungwe, and Gishwati-Mukura) are home to endangered species like the Mountain Gorilla, Lion, and African Elephant. Park rangers and conservationists currently rely on fragmented tools (paper logs, spreadsheets, and WhatsApp groups) to report wildlife sightings. This leads to:

- **Data Silos:** Sightings are not centralized, making it impossible to track animal movement or population trends across parks.
- **Delayed Verification:** Reports are not verified in real-time, allowing unconfirmed data to muddy research.
- **No Public Engagement:** Tourists and citizens have no easy way to contribute to conservation efforts.

---

## 💡 The Solution

**Kigali Wildlife Watcher** is a lightweight, web-based platform that centralizes wildlife sightings into a single, verified database. It provides two interfaces:

1.  **A Public Portal:** For tourists and citizens to report sightings (pending verification) and view a live map of recent, verified wildlife activity.
2.  **A Ranger Dashboard:** A secure, role-based portal for park rangers and administrators to verify sightings, manage data, and monitor conservation metrics across all parks.

The system is built with **PHP and MySQL** to ensure it can be deployed on low-cost, shared hosting—a critical requirement for underfunded conservation agencies.

---

## ✨ Key Features

- **🔐 Role-Based Authentication:** Secure login for `ranger` and `admin` roles using PHP sessions and hashed passwords (`password_hash`).
- **📊 Dynamic Dashboard:** Real-time statistics including total sightings, today's reports, active parks, and online rangers.
- **🗺️ Interactive Sighting Map:** A filterable map (by time range and species) displaying verified sightings across Rwanda.
- **📝 Sighting Reporting & Verification:** Rangers can submit detailed sightings (species, location, time, images) and admins can verify or reject them.
- **📂 Centralized Database:** A structured schema (`users`, `sightings`, `parks`, `species`) that enforces data integrity and relationships.
- **📱 Responsive UI:** A clean, mobile-friendly interface built with Bootstrap, ensuring rangers can report sightings from the field.

---

## 🛠️ Tech Stack

| Layer | Technology | Rationale |
| :--- | :--- | :--- |
| **Backend** | PHP 8.x | Universally supported by low-cost hosting; no complex runtime required. |
| **Database** | MySQL 8.0 | Reliable, widely available, and perfect for structured relational data. |
| **Database Access** | PDO (PHP Data Objects) | Prevents SQL injection via prepared statements; supports multiple DB drivers. |
| **Frontend** | Bootstrap 5, HTML5, CSS3 | Rapid, responsive UI development without a heavy JS framework. |
| **Mapping** | Leaflet.js (via CDN) | Lightweight, open-source map library (inferred from `map.php`). |
| **Server** | Apache (`.htaccess`) | Standard for shared hosting; URL rewriting and security rules. |

---

## 🏗️ Architecture Overview

The application follows a **simple, monolithic PHP architecture** (Model-View-Controller-lite):

```
├── config/
│   └── database.php        # PDO connection singleton
├── includes/               # Reusable header/footer/auth logic
├── schema/
│   └── db.sql              # Full database schema + seed data
├── uploads/                # User-uploaded sighting images
├── assets/                 # CSS, JS, images
├── index.php               # Public landing page + recent sightings
├── dashboard.php           # Ranger/Admin dashboard
├── map.php                 # Interactive sightings map
├── login.php / register.php # Authentication
├── admin_sightings.php     # Admin verification queue
└── ...
```

**Request Flow:**
1.  A user visits `index.php` → PHP queries MySQL for verified sightings → HTML is rendered.
2.  A ranger logs in via `login.php` → Session is created → Redirected to `dashboard.php`.
3.  On `dashboard.php`, a ranger submits a new sighting → Data is inserted into the `sightings` table.
4.  An admin visits `admin_sightings.php` → Sees pending reports → Updates `status` to `verified`.

---

## 🗄️ Database Schema

The core schema is defined in `schema/db.sql`. The main tables are:

- **`users`:** Stores rangers and admins. Passwords are hashed using `password_hash()` (Bcrypt). Role-based access control (`ENUM('ranger', 'admin')`).
- **`sightings`:** The central table. Stores species, location (ENUM of 4 national parks), observer details, status (`pending`/`verified`/`rejected`), and optional coordinates (`latitude`, `longitude`).
- **`parks`:** Reference data for Rwanda's national parks and their operational status.
- **`species`:** Reference data for monitored species, including conservation status.

**Seed Data:** The schema includes a default `admin` user (password: `password`) and a sample `ranger.jean` user, along with initial park and species records for immediate testing.

---

## 🚀 Getting Started

### Prerequisites

- PHP 8.0 or higher
- MySQL 8.0 or MariaDB 10.5+
- Apache web server (XAMPP, WAMP, or MAMP is fine for local development)

### Installation

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/niyonshutiisaac/tourism-sighting.git
    cd tourism-sighting
    ```

2.  **Create the database:**
    - Open phpMyAdmin or your MySQL client.
    - Create a database named `tourism_db`.
    - Import the schema: `schema/db.sql`.

3.  **Configure the database connection:**
    - Open `config/database.php`.
    - Update the `$host`, `$db_name`, `$username`, and `$password` variables to match your local environment.

4.  **Set up the web server:**
    - If using XAMPP, place the project folder inside `htdocs/`.
    - Ensure `mod_rewrite` is enabled (for `.htaccess`).

5.  **Run the application:**
    - Open your browser and navigate to `http://localhost/tourism-sighting`.
    - Log in with the seeded admin account:
        - **Email:** `admin@kigalwildlife.gov.rw`
        - **Password:** `password`

---

## 📸 Usage

### Public User
- Visit the homepage to see recent verified sightings and overall conservation statistics.
- Click **"Report Sighting"** to submit a wildlife observation (requires registration).

### Ranger
- Log in and access the **Dashboard** to view all sightings (including pending).
- Use the **Quick Report** button to submit a new sighting from the field.
- Navigate to the **Map** to see a visual overview of sightings.

### Admin
- Access the **Admin Sightings** page to review `pending` reports.
- Verify or reject submissions, ensuring only accurate data is displayed publicly.

---

## 🖼️ Screenshots

---

## ⚖️ Technical Decisions & Trade-offs

| Decision | Rationale | Trade-off |
| :--- | :--- | :--- |
| **Monolithic PHP** | Simplest deployment model for shared hosting; no build step required. | Harder to scale horizontally compared to a microservices architecture. |
| **PDO with Prepared Statements** | Prevents SQL injection—a critical security requirement for public-facing apps. | Slightly more verbose than raw `mysqli` queries. |
| **Server-Side Rendering** | Fast initial load; works without JavaScript. | Less interactive than a React/Vue SPA. |
| **ENUM for Parks** | Enforces data integrity at the database level. | Requires a schema migration if a new park is added. |
| **Session-Based Auth** | No external dependencies; works out-of-the-box. | Not suitable for distributed, multi-server deployments without sticky sessions. |

---

## 🔮 Future Improvements

- [ ] **AI-Powered Species Identification:** Allow rangers to upload a photo, and use a pre-trained model (e.g., TensorFlow.js or a Python microservice) to auto-suggest the species.
- [ ] **Mobile PWA:** Convert the frontend into a Progressive Web App for offline reporting in remote parks.
- [ ] **Real-Time Notifications:** Use WebSockets or a simple polling mechanism to alert rangers of critical sightings (e.g., poaching activity).
- [ ] **Data Export & Analytics:** Allow researchers to export sighting data as CSV and generate population trend reports.
- [ ] **Multi-Language Support:** Add Kinyarwanda and French translations for broader accessibility.

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1.  Fork the repository.
2.  Create a feature branch (`git checkout -b feature/amazing-feature`).
3.  Commit your changes (`git commit -m 'Add some amazing feature'`).
4.  Push to the branch (`git push origin feature/amazing-feature`).
5.  Open a Pull Request.

---

## 📄 License

This project is licensed under the MIT License. See the `LICENSE` file for details.

---

## 📬 Contact

**Isaac Niyonshuti**

- GitHub: [@niyonshutiisaac](https://github.com/niyonshutiisaac)
- Project Link: [https://github.com/niyonshutiisaac/tourism-sighting](https://github.com/niyonshutiisaac/tourism-sighting)

---

*Built with a focus on conservation, usability, and the realities of deploying software in East Africa.*
