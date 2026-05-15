# ShopHub - Full-Featured eCommerce Platform Specification

## Project Overview

**Project Name:** ShopHub  
**Type:** Full-featured eCommerce Online Shop  
**Core Functionality:** A complete eCommerce platform with customer storefront and admin dashboard, built with Laravel 9.x  
**Target Users:** Online shoppers (customers) and store administrators

---

## Technical Stack

- **Framework:** Laravel 9.x
- **PHP Version:** 8.2+
- **Database:** MySQL (MariaDB via XAMPP)
- **Authentication:** Laravel Breeze with role-based access control
- **Templating:** Blade + Bootstrap 5
- **Payment:** Stripe + Cash on Delivery (COD)

---

## Database Schema

### Tables

1. **users** - Extended Laravel users with roles
   - id, name, email, email_verified_at, password, role ('customer', 'admin'), remember_token, created_at, updated_at

2. **categories**
   - id, name, slug, description, image, parent_id (self-reference), is_active, created_at, updated_at

3. **products**
   - id, category_id, name, slug, sku, description, short_description, price, sale_price, stock_quantity, stock_status ('in_stock', 'out_of_stock', 'low_stock'), images (JSON), featured_image, is_featured, is_active, created_at, updated_at

4. **product_images**
   - id, product_id, image_path, alt_text, sort_order, created_at, updated_at

5. **orders**
   - id, user_id, order_number, status ('pending', 'processing', 'shipped', 'delivered', 'cancelled'), subtotal, discount_amount, shipping_fee, total, payment_method ('stripe', 'cod'), payment_status ('pending', 'paid', 'failed', 'refunded'), shipping_address (JSON), billing_address (JSON), notes, created_at, updated_at

6. **order_items**
   - id, order_id, product_id, product_name, product_image, price, quantity, subtotal, created_at, updated_at

7. **cart**
   - id, user_id, session_id, created_at, updated_at

8. **cart_items**
   - id, cart_id, product_id, quantity, created_at, updated_at

9. **wishlists**
   - id, user_id, product_id, created_at, updated_at

10. **reviews**
    - id, user_id, product_id, rating (1-5), title, comment, is_approved, created_at, updated_at

11. **coupons**
    - id, code, type ('percentage', 'fixed'), value, min_order_amount, max_uses, used_count, starts_at, expires_at, is_active, created_at, updated_at

12. **coupon_usage**
    - id, coupon_id, user_id, order_id, created_at

13. **settings**
    - id, key, value, created_at, updated_at

14. **activity_logs**
    - id, user_id, action, model_type, model_id, old_values (JSON), new_values (JSON), ip_address, user_agent, created_at

---

## Customer Features

### Authentication
- User registration with email verification
- Login/logout functionality
- Password reset via email
- Email verification required before first purchase

### Product Browsing
- Homepage with featured products and categories
- Category listing with subcategories
- Product grid with pagination (12 per page)
- Product search with filters (name, category, price range)
- Product detail page with:
  - Image gallery
  - Product information (name, price, stock status)
  - Description and specifications
  - Reviews and ratings
  - Related products

### Shopping Cart
- Add products to cart with quantity
- Update cart item quantities
- Remove items from cart
- Display cart summary (subtotal, items count)
- Persist cart for logged-in users
- Guest cart with session storage

### Checkout Process
- Cart review page
- Shipping address form
- Billing address (same as shipping option)
- Payment method selection (Stripe/COD)
- Order summary with coupon application
- Order confirmation page with order number

### Order Management
- Order history list
- Order detail view
- Order tracking (status updates)
- Download invoice (PDF)

### Wishlist
- Add/remove products to wishlist
- Wishlist page
- Add to cart from wishlist

### Reviews
- Submit product reviews (1-5 stars + comment)
- View approved reviews on product pages

---

## Admin Features

### Authentication
- Separate admin login (/admin/login)
- Session-based authentication
- Role-based access control

### Dashboard
- Sales overview (today, week, month, year)
- Revenue charts
- Recent orders
- Low stock alerts
- Top selling products

### Product Management
- Product list with search and filters
- Create new product (name, category, price, stock, images, description)
- Edit existing product
- Delete product (soft delete optional)
- Bulk actions (activate/deactivate, delete)
- Image upload with multiple images

### Category Management
- Category list with hierarchy display
- Create/edit/delete categories
- Set category featured image
- Activate/deactivate categories

### Order Management
- Order list with status filters
- Order detail view
- Update order status
- Print order invoice
- View customer information

### User Management
- Customer list
- View customer details
- View customer orders
- Enable/disable customer accounts

### Coupon Management
- Create discount codes (percentage or fixed amount)
- Set minimum order amount
- Set expiration date
- Usage limits
- List and manage coupons

### Settings
- Store information (name, logo, contact)
- Email configuration display
- Payment settings display
- Shipping settings

### Activity Logs
- Admin action tracking
- Filter by user, action type, date

---

## API Endpoints (RESTful)

### Products
- GET /api/products - List products with pagination
- GET /api/products/{slug} - Get product details
- GET /api/products/featured - Get featured products
- GET /api/products/search - Search products

### Categories
- GET /api/categories - List all categories
- GET /api/categories/{slug} - Get category with products

### Cart
- GET /api/cart - Get cart contents
- POST /api/cart/add - Add item to cart
- PUT /api/cart/{itemId} - Update cart item
- DELETE /api/cart/{itemId} - Remove cart item
- DELETE /api/cart - Clear cart

### Orders
- POST /api/orders - Create new order
- GET /api/orders - Get user orders
- GET /api/orders/{id} - Get order details

### Wishlist
- GET /api/wishlist - Get user wishlist
- POST /api/wishlist - Add to wishlist
- DELETE /api/wishlist/{productId} - Remove from wishlist

### Reviews
- GET /api/products/{id}/reviews - Get product reviews
- POST /api/products/{id}/reviews - Submit review

---

## UI/UX Design

### Color Palette
- Primary: #0d6efd (Bootstrap Blue)
- Secondary: #6c757d (Gray)
- Success: #198754 (Green)
- Danger: #dc3545 (Red)
- Warning: #ffc107 (Yellow)
- Light: #f8f9fa (Light Gray)
- Dark: #212529 (Dark)

### Typography
- Headings: System font stack
- Body: System font stack
- Font sizes: Bootstrap defaults

### Layout
- Responsive design (mobile-first)
- Container max-width: 1320px
- Sidebar layout for admin dashboard
- Navbar with cart icon for storefront

### Components
- Cards for product display
- Tables for admin listings
- Forms with validation feedback
- Alerts for notifications
- Modals for confirmations

---

## Security Measures

1. CSRF protection on all forms
2. Input validation and sanitization
3. SQL injection prevention (Eloquent ORM)
4. XSS prevention (Blade escaping)
5. Rate limiting on API endpoints
6. Secure password hashing (bcrypt)
7. Email verification requirement
8. Admin middleware for protected routes
9. Role-based access control

---

## File Structure

```
laravelproj/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Frontend/
│   │   │   │   ├── HomeController.php
│   │   │   │   ├── ProductController.php
│   │   │   │   ├── CartController.php
│   │   │   │   ├── CheckoutController.php
│   │   │   │   ├── OrderController.php
│   │   │   │   ├── WishlistController.php
│   │   │   │   └── ReviewController.php
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── ProductController.php
│   │   │   │   ├── CategoryController.php
│   │   │   │   ├── OrderController.php
│   │   │   │   ├── UserController.php
│   │   │   │   ├── CouponController.php
│   │   │   │   ├── SettingController.php
│   │   │   │   └── ActivityLogController.php
│   │   │   └── Auth/
│   │   │       ├── RegisterController.php
│   │   │       ├── LoginController.php
│   │   │       └── ForgotPasswordController.php
│   │   └── Middleware/
│   │       ├── Admin.php
│   │       └── VerifyEmail.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Cart.php
│   │   ├── CartItem.php
│   │   ├── Wishlist.php
│   │   ├── Review.php
│   │   ├── Coupon.php
│   │   ├── CouponUsage.php
│   │   ├── Setting.php
│   │   └── ActivityLog.php
│   └── Mail/
│       ├── OrderPlaced.php
│       ├── OrderShipped.php
│       └── VerifyEmail.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── frontend/
│   │   │   ├── layouts/
│   │   │   ├── home/
│   │   │   ├── products/
│   │   │   ├── cart/
│   │   │   ├── checkout/
│   │   │   ├── orders/
│   │   │   ├── wishlist/
│   │   │   └── auth/
│   │   └── admin/
│   │       ├── layouts/
│   │       ├── dashboard/
│   │       ├── products/
│   │       ├── categories/
│   │       ├── orders/
│   │       ├── users/
│   │       ├── coupons/
│   │       ├── settings/
│   │       └── logs/
│   └── assets/
├── routes/
│   ├── web.php
│   └── api.php
└── tests/
```

---

## Installation & Setup

1. Clone/create Laravel project
2. Configure .env file with database credentials
3. Run migrations: `php artisan migrate`
4. Seed database: `php artisan db:seed`
5. Install dependencies: `composer install`
6. Create admin user: `php artisan make:admin`
7. Generate app key: `php artisan key:generate`
8. Start server: `php artisan serve`

---

## Default Admin Credentials

- Email: admin@shophub.com
- Password: password

---

## Implementation Priority

### Phase 1: Core Infrastructure
1. Database migrations and models
2. Authentication system (customer + admin)
3. Base layout and navigation

### Phase 2: Customer Storefront
1. Homepage and product listing
2. Product details page
3. Shopping cart functionality
4. Checkout process
5. Order management for customers

### Phase 3: Admin Dashboard
1. Admin dashboard with analytics
2. Product management CRUD
3. Category management CRUD
4. Order management
5. User management

### Phase 4: Advanced Features
1. Payment integration (Stripe)
2. Coupons and discounts
3. Wishlist functionality
4. Product reviews
5. Email notifications

### Phase 5: Polish
1. Activity logs
2. API endpoints
3. Testing
4. Performance optimization
