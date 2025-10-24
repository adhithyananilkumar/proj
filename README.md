# RedBite (Modern PHP Order Tracker)

A modern, mobile-optimized procedural PHP app with:
- **Floating cart** with smooth animations
- **AJAX order placement** (no page reloads)
- **SVG icons** and modern gradients
- **Responsive design** optimized for mobile & desktop
- **Admin dashboard** for menu & order management
- **Real-time order tracking** with visual timeline

## Features
- 🎨 Modern UI with red/white theme, animations, and smooth transitions
- 🛒 Floating shopping cart with live updates
- 📱 Mobile-first responsive design with touch optimizations
- ⚡ AJAX architecture for seamless user experience
- 🎯 SVG icons throughout (no icon fonts needed)
- 🔐 Admin authentication with first-run setup
- 📦 Multi-item cart support with quantity controls
- 🔍 Order tracking with visual status timeline
- 🚀 Fast and lightweight (Bootstrap 5 + Vanilla JS)

## Project structure
```
/assets/css/custom.css       # Modern theme with animations
/includes/config.php         # DB and app config
/includes/db.php             # mysqli connection (procedural)
/includes/auth.php           # admin session helpers
/includes/functions.php      # utilities (short id, etc.)
/includes/header.php         # shared header with SVG icons
/includes/footer.php         # shared footer
/index.php                   # homepage with floating cart + AJAX
/public/track.php            # order tracking with timeline
/public/api/place_order.php  # AJAX endpoint for orders
/public/admin/login.php      # admin login + first-run setup
/public/admin/dashboard.php  # orders list + status update
/public/admin/menu.php       # menu management
/schema.sql                  # database schema with auto-create
```

## Requirements
- PHP 8.0+
- MySQL 5.7+/MariaDB 10.3+
- Modern browser (Chrome, Firefox, Safari, Edge)

## Setup
1. **Create MySQL database**
   - The schema will auto-create `redbite_app` database
   
2. **Import schema**
   ```bash
   # Using MySQL CLI
   mysql -u root -p < schema.sql
   ```
   The schema automatically creates the database and all tables.

3. **Configure database**
   - Edit `includes/config.php`
   - Set `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` (default: `redbite_app`)

## Run (Windows PowerShell)
Start the PHP built-in server:

```powershell
# Serve from project root
php -S localhost:8000 -t .
```

Then open in your browser:
- **Homepage**: http://localhost:8000/index.php
- **Track orders**: http://localhost:8000/public/track.php
- **Admin panel**: http://localhost:8000/public/admin/login.php

## First Run
1. Visit http://localhost:8000/public/admin/login.php
2. If no admin exists, you'll see a setup form
3. Create your first admin account
4. Log in to access dashboard and menu management

## Usage

### Customer Experience
1. **Browse menu** on homepage with modern card layout
2. **Add items to cart** using the floating cart button
3. **Adjust quantities** in the cart panel
4. **Checkout** with name, phone, and optional address
5. **Get tracking ID** instantly via modal
6. **Track order** using the tracking page with visual timeline

### Admin Features
1. **Login** at `/public/admin/login.php`
2. **Manage menu** at `/public/admin/menu.php`
   - Add new items with name, description, price
   - Activate/deactivate items
   - Delete items
3. **View orders** at `/public/admin/dashboard.php`
   - See all orders with customer info
   - Update order status (Pending → Preparing → Ready → Completed)
   - Filter and search orders

## Technical Details

### Modern UI Features
- **CSS Variables** for consistent theming
- **CSS Grid & Flexbox** for responsive layouts
- **Custom animations**: fade-in, slide-in, float, spin
- **Smooth transitions** on all interactive elements
- **Box shadows** with multiple layers for depth
- **Gradient backgrounds** on buttons and headers
- **Custom scrollbar** styling
- **Mobile-optimized** touch targets and viewport

### JavaScript Features
- **LocalStorage** for persistent cart
- **Fetch API** for AJAX requests
- **Bootstrap modals** for checkout and success
- **Event delegation** for dynamic cart items
- **JSON** for cart state management
- **Vanilla JS** (no jQuery dependency)

### Security Features
- **Prepared statements** for all SQL queries
- **Password hashing** with bcrypt (PASSWORD_DEFAULT)
- **HTML escaping** via custom `h()` function
- **CSRF protection** ready (can be enabled)
- **Session security** with custom session name
- **Unique order IDs** with collision detection

## Notes
- Short tracking IDs are 8 characters (A-Z, 2-9 without ambiguous chars).
- Basic validation only. For production, consider adding CSRF tokens, tighter validation, and HTTPS.
- In production, set your web server docroot to `public/` so `/includes` is not web-accessible.
