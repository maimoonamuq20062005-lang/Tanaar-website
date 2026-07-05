# Handmade Gifts E-Commerce Platform

A beautiful, dynamic e-commerce website built with **Laravel 11** for selling handmade gift items. Features a stunning frontend, secure authentication with password validation, shopping cart, and order management system.

## 🎨 Features

### Frontend
- **Beautiful, Responsive Design** - Modern gradient-based UI with smooth animations
- **Handcrafted UI Components** - Custom designed product cards, buttons, and layouts
- **Mobile-Friendly** - Fully responsive on all devices
- **Interactive Navigation** - Sticky navbar with cart badge counter

### Authentication
- **User Registration** with password validation
  - Uppercase & lowercase letters required
  - Numbers required
  - Special characters required
  - Minimum 8 characters
  - Real-time validation feedback
- **Secure Login** with session management
- **User Profiles** with editable information
- **Password hashing** using Laravel's built-in Hash facade

### E-Commerce Features
- **Product Catalog** - Browse beautiful handmade gift items
- **Advanced Search** - Search products by name, description, or category
- **Category Filtering** - Filter by product categories
- **Product Details** - Detailed product pages with images and descriptions
- **Shopping Cart** - Add/remove items, update quantities
- **Order Management** - View order history and status
- **Checkout Process** - Shipping address and payment method selection
- **Product Reviews** - Leave ratings and comments on products
- **Stock Management** - Real-time stock availability

### Database
- **User Management** - Complete user profiles
- **Products** - Full product catalog with pricing
- **Cart System** - Persistent shopping carts
- **Orders** - Complete order tracking
- **Reviews** - Product ratings and comments

## 🚀 Installation

### Prerequisites
- PHP 8.2 or higher
- MySQL 5.7 or higher
- Composer
- Node.js & npm (for frontend assets)

### Setup Steps

1. **Clone the Repository**
   ```bash
   cd your-project-directory
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Configuration**
   - Update `.env` with your database credentials:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=handmade_gifts
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run Migrations**
   ```bash
   php artisan migrate
   ```

6. **Build Assets**
   ```bash
   npm run build
   ```

7. **Start Development Server**
   ```bash
   php artisan serve
   ```

8. **Access the Application**
   - Open browser and go to `http://localhost:8000`

## 📁 Project Structure

```
app/
├── Http/
│   └── Controllers/
│       ├── AuthController.php       # Authentication logic
│       ├── ProductController.php    # Product management
│       ├── CartController.php       # Shopping cart
│       └── OrderController.php      # Order processing
├── Models/
│   ├── User.php
│   ├── Product.php
│   ├── Cart.php
│   ├── CartItem.php
│   ├── Order.php
│   ├── OrderItem.php
│   └── Review.php

database/
├── migrations/           # Database schema
└── factories/           # Data factories for testing

resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php           # Master layout
│   ├── auth/
│   │   ├── register.blade.php
│   │   ├── login.blade.php
│   │   └── profile.blade.php
│   ├── products/
│   │   ├── index.blade.php         # Product listing
│   │   └── show.blade.php          # Product details
│   ├── cart/
│   │   └── index.blade.php         # Shopping cart
│   └── orders/
│       ├── index.blade.php         # Order history
│       └── show.blade.php          # Order details
└── css/
    └── app.css                     # Custom styles

routes/
└── web.php                         # Route definitions
```

## 🎯 Key Features Implementation

### Password Validation
- Located in: `resources/views/auth/register.blade.php`
- Real-time validation using JavaScript
- Requirements displayed as user types
- Visual feedback with checkmarks/crosses

### Product Management
- `ProductController@index` - Display all products with pagination
- `ProductController@show` - Show product details with reviews
- `ProductController@search` - Search functionality
- `ProductController@category` - Filter by category

### Shopping Cart
- Store cart data in database (persistent)
- Add/remove/update items
- Real-time cart total calculation
- Quantity validation against stock

### Order Processing
- Create orders from cart items
- Clear cart after checkout
- Store order history
- Track order status

### User Reviews
- Leave ratings (1-5 stars)
- Written comments
- Display on product pages
- User names attached to reviews

## 🎨 UI/UX Design

- **Color Scheme**:
  - Primary: `#d4a574` (Gold)
  - Secondary: `#8b6f47` (Brown)
  - Accent: `#f5e6d3` (Cream)
  - Dark: `#3d2817` (Dark Brown)

- **Components**:
  - Product cards with hover effects
  - Gradient backgrounds
  - Shadow effects for depth
  - Smooth transitions
  - Bootstrap 5 framework

## 🔐 Security Features

- ✅ CSRF protection on all forms
- ✅ Password hashing with bcrypt
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ XSS protection (Blade templating)
- ✅ Authentication middleware
- ✅ Authorization checks

## 📝 Routes

### Authentication
- `GET  /register` - Registration form
- `POST /register` - Submit registration
- `GET  /login` - Login form
- `POST /login` - Submit login
- `GET  /logout` - Logout user
- `GET  /profile` - View profile
- `POST /profile/update` - Update profile

### Products
- `GET  /products` - All products
- `GET  /products/{id}` - Product details
- `GET  /search` - Search products
- `GET  /category/{category}` - Filter by category
- `POST /products/{id}/review` - Add review

### Shopping
- `GET  /cart` - View cart
- `POST /cart/add/{id}` - Add to cart
- `POST /cart/update/{id}` - Update quantity
- `POST /cart/remove/{id}` - Remove item
- `POST /cart/clear` - Clear cart
- `POST /checkout` - Place order
- `GET  /orders` - Order history
- `GET  /orders/{id}` - Order details

## 🧪 Adding Sample Data

Create a seeder to add sample products:

```bash
php artisan make:seeder ProductSeeder
```

Then run migrations with seeding:
```bash
php artisan migrate:fresh --seed
```

## 📚 Dependencies

- **Laravel Framework** - PHP web framework
- **Bootstrap 5** - Frontend framework
- **Bootstrap Icons** - Icon library
- **Eloquent ORM** - Database abstraction
- **Blade Templating** - Template engine

## 🐛 Common Issues & Solutions

| Issue | Solution |
|-------|----------|
| "SQLSTATE[HY000]: General error" | Run `php artisan migrate:fresh` |
| Cart not showing items | Clear session: `php artisan cache:clear` |
| Styles not loading | Run `npm run build` |
| Database not found | Create database and update `.env` |

## 📞 Support

For issues or questions, please create an issue in the repository.

## 📄 License

This project is open source and available under the MIT License.

---

**Built with ❤️ for handmade gift lovers**
