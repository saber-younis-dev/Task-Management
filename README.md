# Task Management System

A comprehensive task management application built with Laravel 12 and React using the Breeze starter kit with Inertia.js. This project demonstrates **modern Laravel development practices** with clean architecture and robust service layer implementation.

## 🎯 Key Highlights

- **Comprehensive Unit Testing** with full test coverage
- **Service Layer Architecture** for clean separation of concerns
- **Business Logic Validation** with comprehensive error handling
- **Clean Code Principles** following SOLID design patterns
- **API-First Design** with consistent business logic across interfaces
- **Demo-Ready Setup** with seeded accounts and one-click login

## Features

### ✅ User Authentication
- User registration and login functionality with demo accounts
- Email verification and password reset
- Role-based access control (Admin, User)
- Permission-based task access
- **Demo Login**: Pre-configured accounts for easy testing

### ✅ Task Management
- **CRUD Operations**: Create, read, update, and delete tasks
- **Task Assignment**: Assign tasks to other users with notifications
- **Status Tracking**: Track task progress (Pending, In Progress, Completed)
- **Task Filtering**: Advanced filtering by status, assignee, and creator
- **Search Functionality**: Full-text search across title and description
- **Bulk Operations**: Update multiple tasks simultaneously
- **Business Rule Enforcement**: Validation of status transitions and permissions

### ✅ Dashboard & Analytics
- Comprehensive task statistics and completion rates
- Recent tasks display with real-time updates
- Progress tracking with visual indicators
- User workload calculations and analytics

### ✅ Notifications System
- Email notifications for task assignments
- Database notifications for in-app alerts
- Queue-based processing for scalability

### ✅ Advanced Features
- **Service Layer**: Clean business logic separation
- **Permission System**: Granular access control
- **API Endpoints**: Full REST API with consistent validation
- **Error Handling**: Comprehensive exception management
- **Data Validation**: Multi-layer validation (Request, Service, Model)

### 🚧 Future Features
- Task priority system
- Due dates and overdue detection
- Comment system for task collaboration
- Time tracking functionality
- Task dependencies and workflow management

## Technology Stack

### Backend
- **Laravel 12**: PHP framework with modern features
- **MySQL/SQLite**: Database with comprehensive migrations
- **Inertia.js**: Modern monolith approach
- **Laravel Breeze**: Authentication scaffolding
- **Service Layer Pattern**: Business logic encapsulation

### Frontend
- **React 19**: UI library with TypeScript
- **Inertia.js**: Server-side routing
- **Tailwind CSS**: Utility-first styling
- **Radix UI**: Accessible component library
- **Lucide React**: Modern icon system

### Testing & Quality
- **PHPUnit**: Unit and integration testing
- **Comprehensive Test Suite**: Extensive coverage across all layers
- **Service Layer Testing**: Business logic validation
- **Model Testing**: Relationship and validation testing

## 🏗️ Architecture

### Service Layer Pattern
```
Request → Controller → Service → Model → Database
         ↓
      Response ← View/JSON ← Data Processing
```

### Key Components
- **TaskController**: HTTP request/response handling
- **TaskService**: Business logic and validation
- **Task Model**: Data structure and relationships
- **TaskRequest**: Input validation and sanitization

### Design Principles
- **Single Responsibility**: Each class has one clear purpose
- **Dependency Injection**: Services injected into controllers
- **Interface Segregation**: Clean, focused method signatures
- **Open/Closed**: Easy to extend without modification

## 📋 Installation

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+
- SQLite or MySQL

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/saber-younis-dev/Task-Management.git
   cd task-management
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database setup**
   ```bash
   php artisan migrate --seed
   ```

6. **Build frontend assets**
   ```bash
   npm run build
   # or for development
   npm run dev
   ```

7. **Start the application**
   ```bash
   php artisan serve
   ```

8. **Access the application**
   - Visit `http://localhost:8000`
   - Use demo accounts for quick testing (see Demo Accounts section)

## 🔑 Demo Accounts

The application comes with pre-configured demo accounts for easy testing:

| Role  | Email | Password | Access Level |
|-------|--------|----------|--------------|
| **Admin** | admin@example.com | password | Full system access |
 | **User** | user@example.com | password | Own tasks only |

**Quick Login**: The login page includes "Use" buttons for one-click credential filling.

## 🧪 Testing

This project includes comprehensive unit testing for all major components.

### Run All Tests
```bash
php artisan test
```

### Run Specific Test Suites
```bash
# Unit tests only
php artisan test --testsuite=Unit

# Specific test classes
php artisan test tests/Unit/TaskTest.php
php artisan test tests/Unit/TaskServiceTest.php
php artisan test tests/Unit/UserTest.php
```

## 🔧 Configuration

### Environment Variables
```env
# Database
DB_CONNECTION=mysql
DB_HOST=
DB_PORT=3306
DB_USERNAME=root
DB_PASSWORD=

# Mail (for notifications)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587

# Queue (for background jobs)
QUEUE_CONNECTION=database
```

### User Roles
- **admin**: Full access to all tasks and users
- **user**: Access to assigned tasks and own created tasks

## 🤝 Contributing
1. Fork the repository
2. Create a feature branch (`git checkout -b feature/new-feature`)
3. Write tests for your feature
4. Implement the feature following service layer patterns
5. Ensure all tests pass (`php artisan test`)
6. Commit your changes (`git commit -am 'Add new feature'`)
7. Push to the branch (`git push origin feature/new-feature`)
8. Create a Pull Request

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👥 Authors

- **Development Team** - Laravel + React implementation
- **Architecture Design** - Service layer and clean code implementation

---

**Note**: This project serves as a demonstration of modern Laravel development practices, including clean architecture, service layer patterns, and comprehensive testing. The application is ready for production use and can be easily extended with additional features.
