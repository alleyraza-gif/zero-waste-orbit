
# ♻️ Zero Waste Orbit
### Food Rescue & Distribution Platform

<p align="center">
  A full-stack web application connecting food donors, volunteers, and administrators to reduce food waste and improve food distribution.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL%20%2F%20SQLite-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/Tailwind%20CSS-38B2AC?style=for-the-badge&logo=tailwindcss&logoColor=white" />
</p>

---

## 📌 Project Overview

Zero Waste Orbit is a food rescue and distribution platform designed to connect food donors with volunteers and administrators.

The platform streamlines the donation process, from creating donation listings to approval, volunteer assignment, pickup, and delivery tracking.

Its goal is to minimize food waste and support efficient food distribution within local communities.

## ✨ Key Features

### 👨‍💼 Admin Dashboard
- Manage donation listings.
- Review and approve donations.
- Assign volunteers to pickups.
- Monitor donation and delivery activities.

### 🤝 Donor Dashboard
- Create food donation listings.
- Manage submitted donations.
- Track donation approval and pickup status.

### 🚴 Volunteer Dashboard
- Discover nearby pickup opportunities.
- View assigned pickups.
- Access distance calculation features.
- Receive urgent pickup alerts.
- Track volunteer performance through a leaderboard.

### 🔄 Donation Management
- End-to-end donation workflow.
- Donation approval and verification.
- Volunteer pickup assignment.
- Delivery status tracking.

## 🛠️ Technology Stack

| Category | Technologies |
|---|---|
| Backend | PHP, Laravel 12 |
| Frontend | HTML5, CSS3, JavaScript |
| Styling | Tailwind CSS |
| Database | MySQL / SQLite |
| Dependency Management | Composer, npm |
| Testing | Pest, PHPUnit |
| Version Control | Git, GitHub |

## 🏗️ Project Structure

```text
zero-waste-orbit/
│
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
│
├── .env.example
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
└── README.md
```

## ⚙️ Installation & Setup

### Prerequisites

Make sure you have installed:

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL (if using MySQL)

### 1. Clone Repository

```bash
git clone https://github.com/alleyraza-gif/zero-waste-orbit.git
```

### 2. Navigate to Project

```bash
cd zero-waste-orbit
```

### 3. Install Backend Dependencies

```bash
composer install
```

### 4. Install Frontend Dependencies

```bash
npm install
```

### 5. Configure Environment

Create your environment file:

```bash
cp .env.example .env
```

On Windows PowerShell, use:

```powershell
Copy-Item .env.example .env
```

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Configure Database

The example environment currently uses SQLite by default.

For MySQL, update your `.env` configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zero_waste_orbit
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the database in MySQL before running migrations.

### 8. Run Database Migrations

```bash
php artisan migrate
```

### 9. Build Frontend Assets

```bash
npm run build
```

### 10. Start Development Server

```bash
php artisan serve
```

Open your browser:

```text
http://127.0.0.1:8000
```

## 🧪 Running Tests

Run the application tests using:

```bash
php artisan test
```

## 🔐 Security

- Keep sensitive credentials inside `.env`.
- Never commit your actual `.env` file.
- Use `.env.example` for environment configuration templates.
- Configure production environment settings before deployment.

## 🚀 Future Improvements

- Enhanced donation analytics and reporting.
- Improved location-based pickup discovery.
- Real-time notifications.
- Additional platform integrations.
- Performance and scalability improvements.

## 👨‍💻 Developer

**Ali Raza**

BSCS Graduate | Full-Stack Web Developer

- GitHub: [@alleyraza-gif](https://github.com/alleyraza-gif)
- LinkedIn: [Ali Raza](https://linkedin.com/in/ali-raza-profile)
- Email: alleyraza.dev@gmail.com

---

<p align="center">
  Built with ❤️ to help reduce food waste and support communities.
</p>
