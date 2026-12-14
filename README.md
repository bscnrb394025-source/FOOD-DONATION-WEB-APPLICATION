# FOOD DONATION WEB APPLICATION

## FoodShare

A web-based food donation platform developed using Laravel, PHP, MySQL, Blade, and Bootstrap. The system connects food donors with recipients, NGOs, and community organizations to reduce food wastage and improve food distribution.

## 1. Project Overview

FoodShare provides a centralized platform where donors can post available food donations and recipients can browse, request, and receive food. The system supports donation management, automatic matching, communication, notifications, and delivery tracking.

## 2. Main System Modules

### User Management
- User registration and login.
- Role-based accounts: Donor, Recipient, NGO, and Administrator.
- Secure password hashing.
- Role-based access control.

### Donor Module
- Donor dashboard.
- Post food donations.
- Edit and manage donations.
- View donation requests.
- Track donation progress.
- Communicate with recipients.

### Recipient and NGO Module
- Recipient dashboard.
- Browse available food donations.
- Submit donation requests.
- View request history.
- Track donation progress.
- Communicate with donors.
- Confirm food collection.

### Donation Management
- Record food type and quantity.
- Add food descriptions and expiry dates.
- Record donation locations.
- Manage donation availability and status.

### Matching Module
- Match donors with recipients.
- Consider food type, location, quantity, and urgency.
- Support the distribution of available food to people and organizations in need.

### Tracking Module
The system supports the following donation stages:

1. Pledged
2. Matched
3. In Transit
4. Delivered
5. Confirmed

### Messaging and Notifications
- Private communication between donors and recipients.
- Notification management.
- Updates on donation and request activities.

### Administrator Module
- Manage system users.
- Monitor donations and requests.
- View system statistics.
- Generate reports.
- Support system administration.

### Additional Features
- Donation collection confirmation.
- Receipt generation.
- PDF and CSV reports.
- API endpoints.
- Chatbot functionality.

## 3. Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend programming |
| Laravel 12 | Web application framework |
| MySQL | Database management |
| HTML | Web page structure |
| CSS | Styling |
| Bootstrap 5 | Responsive interface |
| JavaScript | Frontend interactivity |
| Blade | Laravel templating engine |
| Composer | PHP dependency management |
| XAMPP | Local development environment |
| Git and GitHub | Version control and source code hosting |

## 4. System Requirements

- Windows operating system.
- XAMPP with Apache and MySQL.
- PHP 8.2 or compatible Laravel 12 environment.
- Composer.
- Node.js and npm.
- Visual Studio Code or another code editor.
- Web browser.

## 5. Installation and Setup

### Step 1: Clone or Download the Project

Clone the repository:

```bash
git clone https://github.com/bscnrb394025-source/FOOD-DONATION-WEB-APPLICATION.git
```

Move the project into your XAMPP `htdocs` directory.

### Step 2: Install Dependencies

Open the project directory in CMD and run:

```bash
composer install
```

If frontend dependencies are required:

```bash
npm install
```

### Step 3: Configure Environment

Copy `.env.example` to `.env`.

Configure the database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=food_donation
DB_USERNAME=root
DB_PASSWORD=
```

Use the credentials configured on your own computer.

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

### Step 5: Create the Database

Create a MySQL database named:

```text
food_donation
```

### Step 6: Run Database Migrations

```bash
php artisan migrate --seed
```

Only run the seed command when setting up a fresh database. Do not use `migrate:fresh` on an existing database containing important records.

### Step 7: Start the Application

```bash
php artisan serve
```

Open the application in your browser:

http://127.0.0.1:8000

### Step 8: Compile Frontend Assets (If Required)

```bash
npm run build
```

## 6. Demo Accounts

The following demo accounts are defined by the project's database seeder:

| Role | Email | Password |
|---|---|---|
| Administrator | admin@example.com | password |
| Donor | donor@example.com | password |
| Recipient | recipient@example.com | password |
| NGO | ngo@example.com | password |

These credentials are for demonstration only. Change them before deploying the application.

## 7. Database Structure

The application uses MySQL and Laravel migrations to manage its database.

Main entities include:

- Users
- Donors
- Recipients
- Donations
- Requests
- Matches
- Notifications
- Messages
- Receipts

The database design connects users to their respective roles and supports the donation and request management process.

## 8. Security Features

- Password hashing.
- Authentication.
- Role-based authorization.
- CSRF protection.
- Input validation.
- Restricted access to authorized resources.
- Environment variables for sensitive configuration.

Never upload the actual `.env` file or expose application secrets, API keys, or production credentials.

## 9. Project Purpose and Expected Benefits

FoodShare aims to:

- Reduce food wastage.
- Connect food donors with people in need.
- Improve food donation coordination.
- Promote timely distribution of available food.
- Improve transparency through donation tracking.
- Support communication between donors and recipients.
- Encourage community participation in food assistance.

## 10. Future Improvements

- Mobile application integration.
- Improved location-based matching.
- Enhanced analytics and reporting.
- Real-time notifications.
- Improved chatbot capabilities.
- Online deployment and cloud hosting.

## 11. Project Repository

GitHub:

https://github.com/bscnrb394025-source/FOOD-DONATION-WEB-APPLICATION

## 12. License

This project is developed for academic and demonstration purposes.