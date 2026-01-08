# ReflectArt - Professional Portfolio & Project Management Platform

<p align="center">
  <strong>A modern, professional Laravel application for managing creative projects, services, and client portfolios.</strong>
</p>

---

## 📋 Table of Contents

- [About](#about)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [Professional Standards](#professional-standards)
- [Installation](#installation)
- [Running the Application](#running-the-application)
- [API Documentation](#api-documentation)
- [Project Structure](#project-structure)
- [License](#license)

---

## 🎯 About

**ReflectArt** is a comprehensive web application built with Laravel that enables creative professionals to:
- Showcase their portfolio of projects and services
- Manage client information and project briefs
- Organize visual content through categories and images
- Handle client communication through an integrated messaging system
- Provide RESTful APIs for modern frontend applications

The application is built following **enterprise-level Laravel best practices**, ensuring scalability, maintainability, and security.

---

## ✨ Features

### Core Features
- **🎨 Project Management** - Create, edit, and manage creative projects with visual assets
- **🔧 Service Management** - Define and organize offered services with descriptions
- **📂 Category Organization** - Categorize projects and services with multiple images
- **👥 Client Management** - Store and manage client information and relationships
- **💼 Brief Management** - Handle detailed project briefs with comprehensive tracking
- **💬 Messaging System** - Receive and manage client messages
- **📸 Image Upload** - Secure image upload and management with storage optimization

### Professional Features
- **🔐 Role-Based Access Control** - Policy-based authorization system
- **✅ Form Validation** - Centralized validation with FormRequest classes
- **📱 RESTful API** - Complete API endpoints with JSON responses
- **🗄️ Database Seeding** - Pre-populated demo data for development
- **🧪 Automated Testing** - Feature tests for critical functionality
- **📚 API Documentation** - Scribe-generated API documentation

---

## 🛠️ Technology Stack

| Component | Technology |
|-----------|-----------|
| **Backend Framework** | Laravel 11 |
| **Database** | SQLite / MySQL |
| **PHP Version** | 8.2+ |
| **Frontend** | Blade Templates + Tailwind CSS |
| **CSS Framework** | Tailwind CSS |
| **Build Tool** | Vite |
| **Package Manager** | Composer (PHP), NPM (JavaScript) |
| **Testing** | PHPUnit |
| **API Docs** | Scribe |

---

## 🏆 Professional Standards

This project implements industry best practices:

### Architecture Patterns
- ✅ **Resource Controllers** - RESTful routing for all resources
- ✅ **Form Requests** - Centralized validation logic
- ✅ **Policies** - Fine-grained authorization control
- ✅ **Route Model Binding** - Automatic model injection
- ✅ **Service Layer** - Business logic separation (where applicable)

### Code Quality
- ✅ **PSR-12 Compliance** - Standard PHP code style
- ✅ **Type Hints** - Full PHP 8 type declarations
- ✅ **Error Handling** - Proper exception management
- ✅ **Input Validation** - Comprehensive data validation

For detailed standards documentation, see [PROFESSIONAL_STANDARDS.md](PROFESSIONAL_STANDARDS.md)

---

## 📦 Installation

### Prerequisites
- **PHP** 8.2 or higher
- **Composer** latest version
- **Node.js** 18+ and NPM
- **Git**

### Step 1: Clone the Repository

```bash
git clone <repository-url>
cd reflectart-laravel
```

### Step 2: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### Step 3: Environment Configuration

```bash
# Copy the example environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

Update your `.env` file with your database and application settings:

```env
APP_NAME=ReflectArt
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
# Or use MySQL:
# DB_CONNECTION=mysql
# DB_HOST=localhost
# DB_PORT=3306
# DB_DATABASE=reflectart
# DB_USERNAME=root
# DB_PASSWORD=
```

### Step 4: Database Setup

```bash
# Run migrations
php artisan migrate

# Seed the database with sample data
php artisan db:seed
```

---

## 🚀 Running the Application

### Development Server

Open two terminals and run:

**Terminal 1 - PHP Server:**
```bash
php artisan serve
```
The application will be available at `http://localhost:8000`

**Terminal 2 - Frontend Build (Vite):**
```bash
npm run dev
```

### Production Build

```bash
# Build assets for production
npm run build

# Set appropriate environment variables
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Running Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/ProjectsControllerTest.php

# Run with coverage
php artisan test --coverage
```

### Database Operations

```bash
# Run migrations only
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Fresh database (warning: deletes all data)
php artisan migrate:fresh --seed
```

---

## 📚 API Documentation

The API documentation is automatically generated and available at:

```
http://localhost:8000/docs
```

### API Endpoints Overview

**Resources:**
- `GET/POST /api/projects` - Projects list and creation
- `GET/POST /api/services` - Services management
- `GET/POST /api/categories` - Categories with images
- `POST /api/briefs` - Submit project briefs
- `POST /api/messages` - Send messages

**Authentication:**
The API uses Sanctum for API token authentication. Include the token in headers:
```
Authorization: Bearer YOUR_TOKEN_HERE
```

---

## 📁 Project Structure

```
reflectart-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Web/              # Web application controllers
│   │   │   ├── Api/              # API controllers
│   │   │   └── Controller.php     # Base controller
│   │   ├── Requests/             # Form Request validation classes
│   │   ├── Middleware/           # Custom middleware
│   │   └── Resources/            # API resources
│   ├── Models/                   # Eloquent models
│   ├── Policies/                 # Authorization policies
│   └── Providers/                # Service providers
├── database/
│   ├── migrations/               # Database migrations
│   ├── seeders/                  # Database seeders
│   └── factories/                # Model factories for testing
├── resources/
│   ├── views/                    # Blade template files
│   ├── css/                      # Stylesheets
│   └── js/                       # JavaScript files
├── routes/
│   ├── web.php                   # Web application routes
│   ├── api.php                   # API routes
│   └── console.php               # Artisan commands
├── storage/                      # Application storage (uploads, logs)
├── tests/                        # Test files
├── public/                       # Public assets
└── config/                       # Configuration files
```

---

## 🔑 Key Components

### Controllers
- **Web Controllers** - Handle web application requests with view rendering
- **API Controllers** - Handle API requests with JSON responses
- Base controller includes authorization and validation traits

### Models
- `User`, `Project`, `Service`, `Category`, `Client`, `Image`, `Brief`, `Message`, `Information`
- Each model includes relationships and attribute casting

### Policies
- Fine-grained authorization for each resource
- Methods: `viewAny()`, `view()`, `create()`, `update()`, `delete()`

### Form Requests
- Centralized validation rules
- Custom error messages
- Input sanitization

---

## 🔒 Security

- **CSRF Protection** - Enabled on all forms
- **SQL Injection** - Protected through Eloquent ORM
- **XSS Protection** - Output escaping in Blade templates
- **Password Hashing** - Using bcrypt
- **Authorization** - Policy-based access control
- **File Upload Security** - Validated file types and size limits

---

## 🧪 Testing

The project includes comprehensive feature tests:

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test tests/Feature/

# Generate coverage report
php artisan test --coverage
```

---

## 📝 Environment Variables

Key environment variables to configure:

```env
APP_NAME=ReflectArt
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=database.sqlite

MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@reflectart.local
```

---

## 🤝 Contributing

Contributions are welcome! Please follow these guidelines:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## 📄 License

This project is open-source software licensed under the [MIT license](LICENSE).

---

## 🆘 Support

For issues or questions:
- Check existing issues on GitHub
- Review [PROFESSIONAL_STANDARDS.md](PROFESSIONAL_STANDARDS.md) for architecture details
- Check Laravel documentation: https://laravel.com/docs

---

## 📞 Contact & Credits

Built with professional Laravel standards and best practices.

**Last Updated:** January 2026

---

**Happy Coding! 🚀**
