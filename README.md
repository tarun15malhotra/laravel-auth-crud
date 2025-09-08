# Laravel User Authentication & CRUD System with Roles & Permissions

A comprehensive Laravel 11 application featuring user authentication, product CRUD operations, image uploads, and role-based access control (RBAC).

## 🚀 Features

- **User Authentication System**
  - User registration with profile image upload
  - Login/Logout functionality
  - Email verification
  - Password reset via email
  - Profile management

- **Role-Based Access Control (RBAC)**
  - Two roles: `admin` and `user`
  - Granular permissions: `create-product`, `view-product`, `edit-product`, `delete-product`
  - Admin users can manage all products
  - Regular users can only manage their own products

- **Product CRUD System**
  - Create products with image upload
  - View product listings with pagination
  - Update product details and images
  - Delete products (soft deletes)
  - Search/filter products by title
  - Image storage with proper file handling

## 📋 Requirements

- PHP 8.2+
- Composer
- MySQL 5.7+ or MariaDB 10.3+
- Node.js & NPM
- Laravel 11.x

## 🔧 Installation

1. **Clone the repository**
```bash
cd /home/spxlpt171/CascadeProjects/laravel-auth-crud
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install Node dependencies**
```bash
npm install
npm run build
```

4. **Configure environment**
```bash
cp .env.example .env
```

5. **Update .env file with your database credentials**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_auth_crud
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Mail configuration for password reset
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

6. **Generate application key**
```bash
php artisan key:generate
```

7. **Run database migrations**
```bash
php artisan migrate
```

8. **Seed the database with roles, permissions and sample users**
```bash
php artisan db:seed
```

9. **Create storage link for public files**
```bash
php artisan storage:link
```

10. **Start the development server**
```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## 👥 Default Users

After seeding, you can login with:

**Admin User:**
- Email: `admin@example.com`
- Password: `password`

**Regular User:**
- Email: `user@example.com`
- Password: `password`

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   └── RegisteredUserController.php
│   │   └── ProductController.php
│   ├── Requests/
│   │   └── ProductRequest.php
│   └── Policies/
│       └── ProductPolicy.php
├── Models/
│   ├── User.php
│   └── Product.php
│
database/
├── migrations/
│   ├── create_users_table.php
│   ├── create_products_table.php
│   └── create_permission_tables.php
├── seeders/
│   ├── DatabaseSeeder.php
│   └── RolePermissionSeeder.php
│
resources/
├── views/
│   ├── auth/
│   │   └── register.blade.php
│   ├── products/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   └── layouts/
│       └── navigation.blade.php
│
storage/
└── app/public/
    ├── products/     # Product images
    └── profiles/     # User profile images
```

## 🔑 Roles & Permissions

| Role  | Permissions                                                            |
| ----- | ---------------------------------------------------------------------- |
| admin | create-product, view-product, edit-product, delete-product (all products) |
| user  | create-product, view-product, edit-product (own), delete-product (own) |

## 🛠️ Technologies Used

- **Laravel 11** - PHP Framework
- **Laravel Breeze** - Authentication scaffolding
- **Spatie Laravel Permission** - Roles & permissions management
- **Intervention Image** - Image processing library
- **Tailwind CSS** - Utility-first CSS framework
- **Alpine.js** - Lightweight JavaScript framework
- **MySQL** - Database

## 📝 API Endpoints (Web Routes)

| Method | URI | Action | Description |
|--------|-----|--------|-------------|
| GET | `/` | Welcome page | Public landing page |
| GET | `/dashboard` | Dashboard | User dashboard (auth required) |
| GET | `/products` | products.index | List all products |
| GET | `/products/create` | products.create | Show create form |
| POST | `/products` | products.store | Store new product |
| GET | `/products/{id}` | products.show | Show product details |
| GET | `/products/{id}/edit` | products.edit | Show edit form |
| PUT | `/products/{id}` | products.update | Update product |
| DELETE | `/products/{id}` | products.destroy | Delete product |

## 🎯 Usage Examples

### Creating a Product
1. Login to your account
2. Navigate to Products page
3. Click "Add New Product"
4. Fill in the form with title, description, price, and optionally upload an image
5. Click "Create Product"

### Managing Products
- **View**: Click on any product to see its details
- **Edit**: Click "Edit" button (only for your products or if admin)
- **Delete**: Click "Delete" button with confirmation (only for your products or if admin)
- **Search**: Use the search bar to filter products by title

## 🔒 Security Features

- CSRF protection on all forms
- XSS protection via Blade templating
- SQL injection prevention via Eloquent ORM
- File upload validation (type, size)
- Authentication middleware protection
- Authorization policies for resource access
- Password hashing using bcrypt
- Email verification for new accounts

## 📧 Email Configuration

For email features (password reset, email verification) to work, configure your mail settings in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
```

## 🚀 Deployment

For production deployment:

1. Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`
2. Run `php artisan config:cache`
3. Run `php artisan route:cache`
4. Run `php artisan view:cache`
5. Ensure proper file permissions (storage and bootstrap/cache should be writable)
6. Configure a proper web server (Apache/Nginx)
7. Set up SSL certificate
8. Configure database backups

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
