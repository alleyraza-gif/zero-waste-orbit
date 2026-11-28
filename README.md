# Zero Waste Orbit — Food Rescue & Distribution Platform

A full-stack web platform connecting **food donors, volunteers, and administrators** to minimize food waste and streamline local food distribution.

## ✨ Key Features
- **Role-Based Authentication & Dashboards:** Dedicated interfaces and permissions for Admins, Donors, and Volunteers.
- **End-to-End Donation Workflow:** Donation listing creation, admin verification/approval, volunteer pickup assignment, and delivery status tracking.
- **Smart Volunteer Tools:** Nearby pickup discovery, distance calculation, urgent pickup alerts, and a volunteer performance leaderboard.

## 🛠️ Tech Stack
- **Backend:** PHP, Laravel
- **Frontend:** HTML5, CSS3, Tailwind CSS, JavaScript
- **Database:** MySQL

## ⚙️ Local Setup
1. Clone the repository, install dependencies, and run the server:
```bash
git clone https://github.com/alleyraza-gif/zero-waste-orbit.git
cd zero-waste-orbit
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
