# 🧬 Protein Recommendation System

A Laravel-based web application that recommends protein sources based on user dietary goals, preferences, and constraints.

This project helps users make informed nutrition decisions by providing **personalized protein recommendations** tailored to their health and fitness needs.

---

## 📋 Table of Contents

- [About](#about)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [API Endpoints](#api-endpoints)
- [Contributing](#contributing)
- [License](#license)

---

## ℹ️ About

The **Protein Recommendation System** is designed to analyze user inputs such as dietary preferences and health goals, then return suitable protein sources. It is built using Laravel and follows a clean MVC architecture.

This project can be used as:
- A nutrition advisory backend
- A recommendation engine
- A portfolio project demonstrating backend logic and API design

---

## ⭐ Features

- Accepts user dietary and health inputs
- Generates tailored protein recommendations
- RESTful API support
- Input validation and error handling
- Clean Laravel MVC structure

---

## 🛠 Tech Stack

- **Laravel** (PHP Framework)
- **PHP 8.x**
- **MySQL / SQLite** (configurable)
- **Blade Templates**
- **Tailwind CSS**
- **Composer & NPM**

---

## 📥 Installation

### Clone the repository

```
git clone https://github.com/Uwakmfon1/protein_recommendation.git
cd protein_recommendation
```

### Install necessary dependencies
```
composer install
npm install
npm run dev
```

### Create a .env file
``` 
cp .env.example .env
```

### Generate Application key
```
php artisan key:generate
```

### Configure your database in .env:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=protein_db
DB_USERNAME=root
DB_PASSWORD=
```

### Run Database Migrations
```
php artisan migrate
```

### Start the laravel development server
```
php artisan serve
```

### Visit the application in your browser:
```
http://localhost:8000
```
