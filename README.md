# YouTube LMS - Learning Management System

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Stripe](https://img.shields.io/badge/Stripe-Payments-635BFF?style=for-the-badge&logo=stripe&logoColor=white)](https://stripe.com)

A modern, feature-rich **Learning Management System (LMS)** built with Laravel 11, supporting multi-role access (Admin, Instructor, Student), course management, Stripe payments, and a responsive frontend.

---

## 📸 Screenshots

| Homepage | Course Details | Admin Dashboard |
|----------|---------------|-----------------|
| ![Home](public/screenshots/home.png) | ![Course](public/screenshots/course-detail.png) | ![Admin](public/screenshots/admin-dashboard.png) |

---

## ✨ Features

### 🎯 **Multi-Role System**
- **Admin** - Full system control: users, courses, categories, settings, payments
- **Instructor** - Create/manage courses, sections, lectures, coupons, view earnings
- **Student** - Browse courses, wishlist, cart, purchase, learn with progress tracking

### 📚 **Course Management**
- Course CRUD with rich metadata (title, description, price, discount, duration, certificate, prerequisites)
- Sections & Lectures with video URLs (YouTube, Vimeo, custom)
- Course goals, categories, subcategories
- Course status (draft/pending/approved/rejected)
- Bestseller, featured, highest-rated flags

### 💳 **Payment & Orders**
- Stripe Checkout integration (test/live mode)
- Secure payment processing with webhooks
- Order history, invoices, payment records
- Coupon system (percentage/fixed, expiry, usage limits)

### 🛒 **Shopping Experience**
- Cart system (guest + authenticated users)
- Wishlist with AJAX add/remove
- Course preview before purchase
- Similar courses & instructor recommendations

### 🎨 **Frontend**
- Responsive design with Tailwind CSS
- Hero slider, category showcase, featured courses
- Course detail page with curriculum, instructor bio, reviews
- Category browsing with course counts
- Dark/Light theme toggle

### ⚙️ **Admin Panel**
- Dashboard with statistics
- User management (roles, status)
- Course approval workflow
- Category/Subcategory management
- Slider & Info Box management
- Partner/Logo management
- Site settings (SEO, contact, social)
- Mail, Stripe, Google OAuth configuration

### 🔐 **Authentication**
- Laravel Breeze (register, login, email verification, password reset)
- Google OAuth (Socialite)
- Role-based middleware protection
- Profile management (avatar, password, settings)

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|------------|
| **Backend** | Laravel 11, PHP 8.2+ |
| **Database** | MySQL 8+ / PostgreSQL |
| **Frontend** | Blade Templates, Tailwind CSS 3, Alpine.js, Vite |
| **Auth** | Laravel Breeze + Socialite (Google) |
| **Payments** | Stripe PHP SDK |
| **Architecture** | Repository + Service Pattern |
| **Testing** | PHPUnit, Laravel Pest |

---

## 📋 Requirements

- **PHP** >= 8.2
- **Composer** >= 2.x
- **Node.js** >= 18.x & **npm** >= 9.x
- **MySQL** >= 8.0 or **PostgreSQL** >= 14
- **Stripe Account** (for payments)
- **Google Cloud Project** (for OAuth - optional)

---

## 🚀 Installation

### 1. Clone Repository
```bash
git clone https://github.com/hasanuzzamanpriyam/youtube_lms.git
cd youtube_lms
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install Frontend Dependencies
```bash
npm install
```

### 4. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Configure `.env`
```env
APP_NAME="YouTube LMS"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=youtube_lms
DB_USERNAME=root
DB_PASSWORD=

# Stripe (get from https://dashboard.stripe.com/test/apikeys)
STRIPE_KEY=pk_test_xxx
STRIPE_SECRET=sk_test_xxx

# Google OAuth (optional)
GOOGLE_CLIENT_ID=xxx
GOOGLE_CLIENT_SECRET=xxx
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google-callback

# Mail (use Mailtrap for local testing)
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=xxx
MAIL_PASSWORD=xxx
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@youtubelms.local"
MAIL_FROM_NAME="YouTube LMS"
```

### 6. Database Setup
```bash
# Create database first
mysql -u root -p -e "CREATE DATABASE youtube_lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Run migrations & seeders
php artisan migrate --seed
```

### 7. Build Assets & Link Storage
```bash
npm run build
# For development with hot reload: npm run dev

php artisan storage:link
```

### 8. Start Server
```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## 👤 Default Credentials (After Seeding)

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@example.com | password |
| **Instructor** | instructor@example.com | password |
| **Student** | user@example.com | password |

> ⚠️ **Change passwords immediately in production!**

---

## 📖 User Manual

### 🎓 **For Students**

#### **Browse & Discover Courses**
1. Visit homepage → Browse featured courses, categories, sliders
2. Click **"All Categories"** → Filter courses by category
3. Click any course → View details, curriculum, instructor, reviews

#### **Purchase a Course**
1. On course detail page → Click **"Add to Cart"** or **"Buy Now"**
2. Go to **Cart** → Review items, apply coupon if available
3. Click **"Proceed to Checkout"**
4. Fill billing details → Pay with **Stripe** (test card: `4242 4242 4242 4242`)
5. After payment → Access course from **My Dashboard**

#### **Learning Experience**
1. Login → **Dashboard** → **My Courses**
2. Click course → View sections & lectures in order
3. Watch videos, mark complete, track progress
4. Download resources (if provided by instructor)

#### **Wishlist**
- Click **♥** on any course card → Added to wishlist
- View wishlist from header icon or **/wishlist/all**
- Move to cart or remove anytime

---

### 👨‍🏫 **For Instructors**

#### **Getting Started**
1. Register → Select **"Instructor"** role (or request upgrade from admin)
2. Login → **Instructor Dashboard** → Complete profile (bio, expertise, social links)

#### **Create a Course**
1. **Courses** → **Create New**
2. Fill: Title, slug, description, category, subcategory, prices, duration
3. Upload: Thumbnail, intro video, resources, certificate template
4. Set: Prerequisites, goals, labels (bestseller, featured)
5. **Save as Draft** or **Submit for Review**

#### **Build Curriculum**
1. Open course → **Sections** → **Add Section** (e.g., "Module 1: Basics")
2. Inside section → **Add Lectures** (title, video URL, duration, resources, preview flag)
3. Reorder sections/lectures via drag-drop (if implemented)

#### **Manage Coupons**
1. **Coupons** → **Create** → Set code, discount type/amount, expiry, usage limit
2. Apply to specific courses or all courses
3. Share with students for promotions

#### **Track Earnings**
- **Dashboard** → View total sales, revenue, enrolled students
- **Orders** → See individual purchases with student details

---

### 🛡️ **For Administrators**

#### **Dashboard Overview**
- Total users, courses, orders, revenue
- Pending course approvals, recent activity

#### **User Management**
- **Users** → View all, filter by role, activate/deactivate, delete
- **Instructors** → Approve/reject instructor applications, view stats

#### **Course Moderation**
- **Courses** → All courses with status badges
- **Approve/Reject** instructor-submitted courses
- Feature/unfeature, toggle bestseller status

#### **Content Management**
- **Categories/Subcategories** → CRUD with icons, ordering
- **Sliders** → Homepage hero banners (image, title, link, order)
- **Info Boxes** → Feature highlights on homepage
- **Partners** → Logo carousel (clients, partners)

#### **System Settings**
| Setting | Description |
|---------|-------------|
| **Mail** | SMTP config, from address/name, test email |
| **Stripe** | Publishable/Secret keys, webhook secret |
| **Google** | OAuth Client ID/Secret for social login |
| **Site Info** | Name, logo, favicon, contact, social links, SEO meta |

---

## 🗂️ Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/           # Laravel Breeze auth
│   │   ├── backend/        # Admin + Instructor panels
│   │   │   ├── Admin*      # Admin-only controllers
│   │   │   ├── Instructor* # Instructor dashboard
│   │   │   └── User*       # User profile
│   │   └── frontend/       # Public frontend
│   ├── Requests/           # Form validation
│   └── Middleware/
│       └── RoleMiddleware  # role:admin|instructor|user
├── Models/                 # 20+ Eloquent models
├── Repositories/           # Data access layer
├── Services/               # Business logic layer
├── Traits/
│   └── FileUploadTrait     # Shared upload handling
└── Helpers/
    └── GlobalHelper.php    # Global functions

resources/views/
├── frontend/               # Public pages
│   ├── pages/
│   │   ├── categories/     # Category listing & courses
│   │   ├── course-details/ # Course detail page
│   │   ├── cart/           # Shopping cart
│   │   └── checkout/       # Stripe checkout
│   └── section/            # Reusable sections
└── backend/                # Admin/Instructor panels
```

---

## 🔧 Configuration

### **Stripe Webhooks** (Production)
```bash
# Install Stripe CLI
stripe listen --forward-to https://yourdomain.com/stripe/webhook

# Add webhook secret to .env
STRIPE_WEBHOOK_SECRET=whsec_xxx
```

### **Queue Workers** (For Async Jobs)
```bash
php artisan queue:work --tries=3
# Or with supervisor for production
```

### **Scheduled Tasks**
```bash
# Add to crontab
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

---

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage

# Specific test file
php artisan test tests/Feature/Auth/AuthenticationTest.php
```

---

## 📦 Deployment

### **Production Checklist**
- [ ] Set `APP_ENV=production` & `APP_DEBUG=false`
- [ ] Configure production database
- [ ] Set strong `APP_KEY`
- [ ] Use HTTPS (SSL certificate)
- [ ] Configure Stripe **live** keys
- [ ] Set up queue worker (Supervisor)
- [ ] Configure cron for scheduler
- [ ] Run `npm run build` for production assets
- [ ] Run `php artisan config:cache && php artisan route:cache && php artisan view:cache`
- [ ] Set file permissions: `chmod -R 775 storage bootstrap/cache`

### **Docker** (Optional)
```dockerfile
# Example Dockerfile
FROM php:8.2-fpm
# ... install extensions, composer, node
COPY . /var/www/html
RUN composer install --optimize-autoloader --no-dev
RUN npm ci && npm run build
RUN php artisan config:cache && php artisan route:cache && php artisan view:cache
```

---

## 🤝 Contributing

1. Fork the repository
2. Create feature branch: `git checkout -b feature/amazing-feature`
3. Commit changes: `git commit -m 'Add amazing feature'`
4. Push to branch: `git push origin feature/amazing-feature`
5. Open a Pull Request

### **Coding Standards**
- Follow **PSR-12** (Laravel Pint: `./vendor/bin/pint`)
- Write tests for new features
- Update documentation

---

## 📄 License

This project is open-sourced software licensed under the **MIT License**.

---

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - The PHP Framework for Web Artisans
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS framework
- [Stripe](https://stripe.com) - Payment infrastructure
- [Laravel Breeze](https://laravel.com/docs/starter-kits) - Auth scaffolding
- [TechyDevs](https://techydevs.com) - Original template design

---

## 📞 Support

- **Issues**: [GitHub Issues](https://github.com/hasanuzzamanpriyam/youtube_lms/issues)
- **Email**: support@youtubelms.com
- **Documentation**: [Wiki](https://github.com/hasanuzzamanpriyam/youtube_lms/wiki)

---

## 🗺️ Roadmap

- [ ] Video streaming with progress tracking
- [ ] Quiz/Assignment system
- [ ] Certificate generation (PDF)
- [ ] Instructor payout system
- [ ] Multi-language support (i18n)
- [ ] Mobile app (React Native/Flutter)
- [ ] Live classes (WebRTC)
- [ ] Affiliate program

---

**Made with ❤️ by [Hasanuzzaman Priyam](https://github.com/hasanuzzamanpriyam)**