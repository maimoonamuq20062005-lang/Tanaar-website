# API Routes & Endpoints Documentation

## Overview
Complete list of all routes added and modified in the application.

---

## 🛒 Customer Routes

### Home & Products
```
GET    /                          Home page
GET    /products                  Product listing with filters & sorting
GET    /products/{id}             Product details page
GET    /search                    Search products (query param: q)
GET    /category/{category}       View products by category
```

**Query Parameters for Products Page:**
- `category={category}` - Filter by category
- `min_price={amount}` - Minimum price filter
- `max_price={amount}` - Maximum price filter
- `in_stock=1` - Show only in-stock items
- `sort_by=latest|oldest|price_low|price_high` - Sort products

Example: `/products?category=Jewelry&sort_by=price_low&in_stock=1`

### Authentication
```
GET    /register                  Register form
POST   /register                  Process registration
GET    /login                     Login form
POST   /login                     Process login
GET    /logout                    Logout user
GET    /profile                   View profile
POST   /profile/update            Update profile
```

### Shopping Cart
```
GET    /cart                      View shopping cart
POST   /cart/add/{productId}      Add item to cart (quantity in body)
POST   /cart/update/{itemId}      Update cart item quantity
POST   /cart/remove/{itemId}      Remove item from cart
POST   /cart/clear                Clear entire cart
```

**POST /cart/add/{id} Body:**
```json
{
  "quantity": 2
}
```

### Orders & Checkout
```
GET    /orders                    List user's orders
GET    /orders/{id}               View order details
POST   /checkout                  Create order from cart
POST   /orders/{id}/status        Update order status (admin only)
```

**POST /checkout Body:**
```json
{
  "shipping_address": "123 Main St, City, State 12345",
  "payment_method": "credit_card"
}
```

Payment method options: `credit_card`, `debit_card`, `bank_transfer`

### Reviews
```
POST   /products/{id}/review      Add product review (authenticated)
```

**POST /products/{id}/review Body:**
```json
{
  "rating": 4,
  "comment": "Great product!"
}
```

---

## 💳 Payment Routes

All payment routes require authentication.

```
GET    /payment/{orderId}         Payment form page
POST   /payment/{orderId}/process Process payment
POST   /payment/{orderId}/cancel  Cancel pending order
```

### Payment Form Validation
- `card_number`: Required, exactly 16 digits
- `card_holder`: Required, string
- `expiry`: Required, MM/YY format
- `cvv`: Required, exactly 3 digits

**Example POST /payment/{id}/process:**
```json
{
  "card_number": "4532123456789010",
  "card_holder": "John Doe",
  "expiry": "12/25",
  "cvv": "123"
}
```

---

## 👮 Admin Routes

**Prefix:** `/admin`  
**Middleware:** `auth`, `admin`  
**Authorization:** User must have `is_admin = true`

### Dashboard
```
GET    /admin/dashboard           Admin dashboard with statistics
```

Returns:
- Total users count
- Total products count
- Total orders count
- Total revenue (delivered orders)
- Pending orders count
- Recent 10 orders

### User Management
```
GET    /admin/users               List all users (paginated, 15 per page)
GET    /admin/users/{id}/edit     Edit user form
PUT    /admin/users/{id}          Update user (roles, info)
DELETE /admin/users/{id}          Delete user
```

**PUT /admin/users/{id} Body:**
```json
{
  "first_name": "John",
  "last_name": "Doe",
  "email": "john@example.com",
  "phone": "5551234567",
  "is_admin": false,
  "is_seller": true
}
```

### Product Management
```
GET    /admin/products            List all products (paginated)
GET    /admin/products/create     Create product form
POST   /admin/products            Store new product
GET    /admin/products/{id}/edit  Edit product form
PUT    /admin/products/{id}       Update product
DELETE /admin/products/{id}       Delete product
```

**POST/PUT /admin/products Body (multipart/form-data):**
```json
{
  "name": "Product Name",
  "description": "Detailed description",
  "price": 25.99,
  "category": "Jewelry",
  "stock": 10,
  "seller_id": 2,
  "image": [file]
}
```

### Order Management
```
GET    /admin/orders              List all orders (paginated)
GET    /admin/orders/{id}         View order details
PUT    /admin/orders/{id}/status  Update order status
```

**PUT /admin/orders/{id}/status Body:**
```json
{
  "status": "shipped"
}
```

Valid statuses: `pending`, `processing`, `shipped`, `delivered`, `cancelled`

### Reports
```
GET    /admin/reports             Sales reports & analytics
```

Returns:
- Total revenue from delivered orders
- Orders breakdown by status
- Top 10 best-selling products with units and revenue

---

## 🏪 Seller Routes

**Prefix:** `/seller`  
**Middleware:** `auth`, `seller`  
**Authorization:** User must have `is_seller = true` or `is_admin = true`

### Dashboard
```
GET    /seller/dashboard          Seller dashboard
```

Returns:
- Your products count
- Total order items sold
- Revenue from delivered orders
- Recent 5 orders for your products

### Product Management
```
GET    /seller/products           List your products (paginated)
GET    /seller/products/create    Create product form
POST   /seller/products           Store new product
GET    /seller/products/{id}/edit Edit product form
PUT    /seller/products/{id}      Update product
DELETE /seller/products/{id}      Delete product
```

**POST/PUT /seller/products Body (multipart/form-data):**
```json
{
  "name": "Product Name",
  "description": "Detailed description",
  "price": 25.99,
  "category": "Jewelry",
  "stock": 10,
  "image": [file]
}
```

*Note: `seller_id` is automatically set to authenticated user*

### Order Management
```
GET    /seller/orders             List orders for your products (paginated)
GET    /seller/orders/{id}        View specific order details
```

---

## 📊 Data Models & Relationships

### User
```
- id (Primary Key)
- first_name
- last_name
- email (Unique)
- password
- phone
- address (Nullable)
- is_admin (Boolean, default: false)
- is_seller (Boolean, default: false)
- remember_token
- timestamps

Relations:
- hasOne: Cart
- hasMany: Orders
- hasMany: Reviews
- hasMany: Products (as seller)
```

### Product
```
- id (Primary Key)
- name
- description
- price (Decimal)
- category
- image (Nullable)
- stock (Integer)
- seller_id (Foreign Key → users)
- timestamps

Relations:
- belongsTo: User (seller)
- hasMany: CartItems
- hasMany: OrderItems
- hasMany: Reviews
```

### Order
```
- id (Primary Key)
- user_id (Foreign Key → users)
- total_amount (Decimal)
- status (pending, processing, shipped, delivered, cancelled)
- shipping_address (Text)
- payment_method (credit_card, debit_card, bank_transfer)
- timestamps

Relations:
- belongsTo: User
- hasMany: OrderItems
```

### OrderItem
```
- id (Primary Key)
- order_id (Foreign Key → orders)
- product_id (Foreign Key → products)
- quantity (Integer)
- price (Decimal at time of purchase)
- timestamps

Relations:
- belongsTo: Order
- belongsTo: Product
```

### Cart
```
- id (Primary Key)
- user_id (Foreign Key → users)
- timestamps

Relations:
- belongsTo: User
- hasMany: CartItems
```

### CartItem
```
- id (Primary Key)
- cart_id (Foreign Key → carts)
- product_id (Foreign Key → products)
- quantity (Integer)
- timestamps

Relations:
- belongsTo: Cart
- belongsTo: Product
```

### Review
```
- id (Primary Key)
- product_id (Foreign Key → products)
- user_id (Foreign Key → users)
- rating (Integer, 1-5)
- comment (Text, Nullable)
- timestamps

Relations:
- belongsTo: Product
- belongsTo: User
```

---

## 🔒 Authentication & Authorization

### Middleware
- `auth` - User must be logged in
- `guest` - User must NOT be logged in
- `admin` - User must have `is_admin = true`
- `seller` - User must have `is_seller = true` or `is_admin = true`

### Policies
- `OrderPolicy` - Controls who can view/update orders
  - Users can view own orders
  - Admins can view all orders
  - Only admins can update orders

---

## 📧 Email Events

### OrderConfirmation
**Sent when:** Order is checked out  
**Sent to:** `maimoonamuq20062005@gmail.com`  
**Mailer:** Configurable in `.env` (MAIL_MAILER)

**Email Contents:**
- Order ID and date
- Customer name
- Itemized product list with prices
- Order total
- Shipping address
- Payment method
- Next steps message

---

## 🎯 HTTP Status Codes Used

- `200 OK` - Successful GET/PUT request
- `201 Created` - Resource created successfully
- `302 Found` - Redirect (after successful POST)
- `400 Bad Request` - Validation error
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Authorization denied
- `404 Not Found` - Resource not found
- `422 Unprocessable Entity` - Validation failed

---

## ⚙️ Configuration

### Environment Variables for Email
```
MAIL_MAILER=log|smtp|mailgun|ses|postmark
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@handmadegifts.com
MAIL_FROM_NAME="Handmade Gifts"
```

### Environment Variables for Database
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=handmade_gifts
DB_USERNAME=root
DB_PASSWORD=
```

---

## 📝 Request/Response Examples

### Example: Register User
```
POST /register

Body:
{
  "first_name": "John",
  "last_name": "Doe",
  "email": "john@example.com",
  "password": "Secure123!",
  "password_confirmation": "Secure123!",
  "phone": "5551234567",
  "address": "123 Main St, Anytown, ST 12345"
}

Response: Redirect to / with success message
```

### Example: Add to Cart
```
POST /cart/add/5

Body:
{
  "quantity": 2
}

Headers:
Authorization: Bearer {session}

Response: Redirect to previous page with success message
```

### Example: Checkout
```
POST /checkout

Body:
{
  "shipping_address": "123 Main St, City, State 12345",
  "payment_method": "credit_card"
}

Response: Redirect to /payment/{orderId}
```

### Example: Process Payment
```
POST /payment/15/process

Body:
{
  "card_number": "4532123456789010",
  "card_holder": "John Doe",
  "expiry": "12/25",
  "cvv": "123"
}

Response: Redirect to /orders/15 with success message
         Email sent to maimoonamuq20062005@gmail.com
```

---

**All endpoints require appropriate authentication and authorization.**  
**Always include CSRF token in POST/PUT/DELETE requests using hidden input: `@csrf`**
