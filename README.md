# PHP - Laravel Backend API

A clean and well-structured Laravel API backend for inventory management with authentication, authorization, and multi-language support.

## 🚀 Features

- **Authentication System**
  - Login with Laravel Sanctum (Token-based)
  - Forgot Password functionality with email support
  - No registration endpoint (admin creates users)
  - Secure password reset with tokens

- **Authorization System**
  - Role-based access control (RBAC)
  - Permission management
  - 4 default roles: Super Admin, Admin, Manager, User
  - Flexible permission system grouped by modules

- **Multi-Language Support**
  - Multiple language support (English, Turkish, German by default)
  - Translation management system
  - User-specific language preferences

- **Mail System**
  - Mail logging for tracking sent emails
  - Password reset email functionality
  - Easy to extend for other email types

## 📁 Project Structure

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── AuthController.php        # Authentication endpoints
│   │   │       └── LanguageController.php    # Language & translation endpoints
│   │   └── Middleware/                       # Custom middleware
│   ├── Models/
│   │   ├── User.php                          # User model
│   │   ├── Role.php                          # Role model
│   │   ├── Permission.php                    # Permission model
│   │   ├── Language.php                      # Language model
│   │   ├── Translation.php                   # Translation model
│   │   ├── PasswordResetToken.php            # Password reset token model
│   │   └── MailLog.php                       # Mail log model
│   └── Providers/                            # Service providers
├── config/
│   ├── app.php                               # Application config
│   ├── auth.php                              # Authentication config
│   ├── database.php                          # Database config
│   ├── mail.php                              # Mail config
│   ├── sanctum.php                           # Sanctum config
│   └── cors.php                              # CORS config
├── database/
│   ├── migrations/                           # Database migrations
│   ├── seeders/                              # Database seeders
│   │   ├── DatabaseSeeder.php                # Main seeder
│   │   ├── LanguageSeeder.php                # Language data
│   │   ├── RoleSeeder.php                    # Role data
│   │   ├── PermissionSeeder.php              # Permission data
│   │   ├── RolePermissionSeeder.php          # Role-Permission relationships
│   │   ├── UserSeeder.php                    # User data
│   │   └── TranslationSeeder.php             # Translation data
│   └── sql/                                  # SQL files for direct import
│       ├── 01_structure.sql                  # Database structure
│       ├── 02_data.sql                       # Default data
│       └── README.md                         # SQL import instructions
├── routes/
│   ├── api.php                               # API routes
│   ├── web.php                               # Web routes
│   └── console.php                           # Console routes
├── public/                                   # Public files
├── storage/                                  # Storage files
├── .env                                      # Environment variables
├── .gitignore                                # Git ignore file
├── composer.json                             # PHP dependencies
├── artisan                                   # Laravel CLI
└── README.md                                 # This file
```

## 🗄️ Database Schema

### Tables

1. **languages** - Stores available languages
   - Fields: id, name, code, flag, is_active, is_default

2. **roles** - User roles
   - Fields: id, name, slug, description, is_active

3. **permissions** - System permissions
   - Fields: id, name, slug, description, group

4. **role_permissions** - Many-to-many relationship between roles and permissions
   - Fields: id, role_id, permission_id

5. **users** - User accounts
   - Fields: id, first_name, last_name, username, email, phone, password, role_id, language_id, is_active, email_verified_at

6. **password_reset_tokens** - Password reset tokens
   - Fields: id, email, token, created_at

7. **translations** - Multi-language translations
   - Fields: id, language_id, key, value, group

8. **mail_logs** - Email tracking
   - Fields: id, to, subject, body, type, status, sent_at, error_message

9. **personal_access_tokens** - Laravel Sanctum tokens
   - Fields: id, tokenable_type, tokenable_id, name, token, abilities, last_used_at, expires_at

## 🔧 Installation

### Prerequisites

- PHP 8.1 or higher
- MySQL 5.7 or higher
- Composer
- XAMPP (or any other local server)

### Step 1: Install Dependencies

```bash
composer install
```

### Step 2: Configure Environment

1. Copy `.env.example` to `.env` (or edit existing `.env`)
2. Configure database connection:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravelapi_db
DB_USERNAME=root
DB_PASSWORD=
```

3. Generate application key:

```bash
php artisan key:generate
```

### Step 3: Database Setup

#### Option A: Using SQL Files (Recommended)

1. Create database `laravelapi_db` in phpMyAdmin
2. Import SQL files in order:
   - First: `database/sql/01_structure.sql`
   - Second: `database/sql/02_data.sql`

See `database/sql/README.md` for detailed instructions.

#### Option B: Using Laravel Migrations

```bash
php artisan migrate
php artisan db:seed
```

### Step 4: Start the Server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## 🔑 Default Users

| Username | Email | Password | Role |
|----------|-------|----------|------|
| superadmin | superadmin@inventory.com | password | Super Administrator |
| admin | admin@inventory.com | password | Administrator |
| manager | manager@inventory.com | password | Manager |
| user | user@inventory.com | password | User |

⚠️ **Important:** Change these passwords in production!

## 📡 API Endpoints

### Authentication

#### Login
```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "superadmin@inventory.com",
  "password": "password"
}

Response:
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": { ... },
    "role": { ... },
    "permissions": [ ... ],
    "token": "1|xxxxxxxxxxxx"
  }
}
```

#### Get Current User
```http
GET /api/auth/me
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "user": { ... },
    "role": { ... },
    "permissions": [ ... ]
  }
}
```

#### Logout
```http
POST /api/auth/logout
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Logout successful"
}
```

#### Forgot Password
```http
POST /api/auth/forgot-password
Content-Type: application/json

{
  "email": "user@inventory.com"
}

Response:
{
  "success": true,
  "message": "Password reset link has been sent to your email",
  "debug": {
    "reset_url": "...",
    "token": "..."
  }
}
```

#### Reset Password
```http
POST /api/auth/reset-password
Content-Type: application/json

{
  "email": "user@inventory.com",
  "token": "token_from_email",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}

Response:
{
  "success": true,
  "message": "Password has been reset successfully"
}
```

### Languages

#### Get All Languages
```http
GET /api/languages

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "English",
      "code": "en",
      "flag": "🇺🇸",
      "is_active": true,
      "is_default": true
    }
  ]
}
```

#### Get Translations
```http
GET /api/languages/{code}/translations
GET /api/languages/{code}/translations?group=auth

Response:
{
  "success": true,
  "data": {
    "language": { ... },
    "translations": {
      "auth.login": "Login",
      "auth.logout": "Logout",
      ...
    }
  }
}
```

## 🔐 Permissions System

### Permission Groups

- **users** - User management
  - users.view
  - users.create
  - users.edit
  - users.delete

- **roles** - Role management
  - roles.view
  - roles.create
  - roles.edit
  - roles.delete

- **permissions** - Permission management
  - permissions.view
  - permissions.assign

- **settings** - System settings
  - settings.view
  - settings.edit

- **inventory** - Inventory management (placeholder)
  - inventory.view
  - inventory.create
  - inventory.edit
  - inventory.delete

### Role Permissions

- **Super Admin**: All permissions
- **Admin**: All permissions except role/user deletion and permission assignment
- **Manager**: User viewing, inventory management
- **User**: Inventory viewing only

## 📧 Mail Configuration

Configure your mail settings in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@inventory.com"
MAIL_FROM_NAME="PHP Laravel Backend API"
```

For development, you can use [Mailtrap](https://mailtrap.io/) or similar services.

## 🛡️ Security Features

- Password hashing with bcrypt
- Token-based authentication (Laravel Sanctum)
- CORS protection
- SQL injection prevention (Eloquent ORM)
- XSS protection
- CSRF protection for web routes

## 📝 Code Style

- All code is in English
- PSR-12 coding standard
- Clean architecture principles
- RESTful API design
- Comprehensive comments

## 🔄 Adding New Features

### Adding a New Model

1. Create model in `app/Models/`
2. Create migration in `database/migrations/`
3. Create seeder in `database/seeders/`
4. Add to `DatabaseSeeder.php`

### Adding a New API Endpoint

1. Create controller in `app/Http/Controllers/Api/`
2. Add route in `routes/api.php`
3. Implement logic in controller
4. Test endpoint

### Adding a New Permission

1. Add to `PermissionSeeder.php`
2. Assign to roles in `RolePermissionSeeder.php`
3. Re-seed database or add manually

## 🐛 Troubleshooting

### Issue: "Composer not found"
**Solution:** Install Composer from https://getcomposer.org/

### Issue: "Class not found"
**Solution:** Run `composer dump-autoload`

### Issue: "Access denied for user"
**Solution:** Check your database credentials in `.env`

### Issue: "Token mismatch"
**Solution:** Clear cache with `php artisan config:clear`

## 📚 Additional Documentation

- Laravel: https://laravel.com/docs
- Laravel Sanctum: https://laravel.com/docs/sanctum
- MySQL: https://dev.mysql.com/doc/

## 👨‍💻 Development

### Running Tests
```bash
php artisan test
```

### Clearing Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

### Database Operations
```bash
# Fresh migration with seeding
php artisan migrate:fresh --seed

# Rollback migrations
php artisan migrate:rollback

# Seed specific seeder
php artisan db:seed --class=UserSeeder
```

## 📄 License

This project is open-source and available under the MIT License.

## 🤝 Contributing

Contributions are welcome! Please follow these guidelines:
1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📞 Support

For issues or questions, please create an issue in the repository.

---

**Note:** This is a backend API only. You'll need to create a separate frontend application to consume these endpoints.

