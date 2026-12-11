# ShopGenie – PHP & MySQL E-Commerce Platform

ShopGenie is a web-based e-commerce platform developed using PHP, MySQL, HTML, CSS, and JavaScript. It provides an online shopping environment where customers can browse products, manage their shopping carts, and place orders. Sellers can manage their products, while administrators can manage users and oversee the platform.

The project follows the **Model–View–Controller (MVC)** architectural pattern to keep database operations, application logic, and user interfaces organized and maintainable.

---

## Table of Contents

- [Project Overview](#project-overview)
- [Key Features](#key-features)
- [User Roles](#user-roles)
- [Technology Stack](#technology-stack)
- [Project Architecture](#project-architecture)
- [Installation and Setup](#installation-and-setup)
- [Database Configuration](#database-configuration)
- [Running the Project](#running-the-project)
- [Application Workflow](#application-workflow)
- [Security Considerations](#security-considerations)
- [Future Improvements](#future-improvements)

---

## Project Overview

ShopGenie aims to make online shopping easier by connecting customers and sellers through a centralized e-commerce platform.

Customers can explore available products, add products to their carts, and place orders. Sellers can manage their product listings and handle their sales-related activities. Administrators have broader control over users and platform operations.

The main objective is to build a functional, user-friendly, and maintainable e-commerce application using PHP and MySQL.

## Key Features

### Authentication and Account Management
- User registration and login.
- User logout.
- Session-based authentication.
- Role-based access control.
- User account and profile management.

### Product Management
- Browse available products.
- View product details.
- Add new products as a seller.
- Update existing product information.
- Delete product listings.
- Manage product categories.
- Store product images.

### Shopping Cart
- Add products to the shopping cart.
- View cart items.
- Update product quantities.
- Remove products from the cart.
- Calculate cart totals.

### Order Management
- Place customer orders.
- Store order information.
- View order history.
- Manage order-related information.
- Track order status where supported.

### Dashboard Management
- Role-specific dashboards.
- Seller product management.
- Administrative management features.
- Customer shopping and order activities.

## User Roles

### 1. Admin
The Admin manages the overall platform.

Responsibilities:
- Manage user accounts.
- Oversee sellers and customers.
- Manage product listings.
- Manage product categories.
- Monitor platform activities and orders.
- Maintain overall platform administration.

### 2. Seller
The Seller manages products and sales-related activities.

Responsibilities:
- Access the seller dashboard.
- Add new products.
- Edit product information.
- Delete products.
- Manage product images and details.
- View and manage relevant orders.

### 3. Customer
The Customer uses the platform for online shopping.

Responsibilities:
- Register and log in.
- Browse available products.
- View product details.
- Add products to the shopping cart.
- Update or remove cart items.
- Place orders.
- View order history.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| MySQL | Relational database |
| HTML5 | Website structure |
| CSS3 | Website styling |
| JavaScript | Frontend interactions |
| XAMPP | Local development environment |
| Apache | Local web server |
| phpMyAdmin | Database administration |

## Project Architecture

ShopGenie follows the MVC (Model–View–Controller) architectural pattern.

```text
ShopGenie/
│
├── index.php
│
├── database.sql
│
└── app/
    ├── models/
    │   ├── Database.php
    │   ├── UserModel.php
    │   ├── ProductModel.php
    │   ├── CategoryModel.php
    │   ├── CartModel.php
    │   └── OrderModel.php
    │
    ├── controllers/
    │   ├── Auth.php
    │   ├── Login.php
    │   ├── Register.php
    │   ├── Logout.php
    │   ├── ProductController.php
    │   ├── CartController.php
    │   ├── CheckoutController.php
    │   └── OrderController.php
    │
    └── views/
        ├── css/
        ├── js/
        ├── images/
        ├── customer/
        ├── seller/
        ├── admin/
        └── authentication/
```

*Note: The structure above illustrates the main architectural organization. Update the example file names and folders to match the latest source code.*

### Model
The Model layer handles:
- Database connections.
- SQL queries.
- Data retrieval and storage.
- CRUD operations.
- Database-related functionality.

### View
The View layer handles:
- HTML templates.
- CSS styling.
- JavaScript interactions.
- Forms and user interfaces.
- Product displays and dashboards.

### Controller
The Controller layer handles:
- Request processing.
- Form validation.
- Authentication.
- Session management.
- Business logic.
- Communication between Models and Views.
- Application navigation and redirects.

## Installation and Setup

Follow these steps to run ShopGenie locally.

### Prerequisites

Install the following software:

- XAMPP
- PHP (included with XAMPP)
- MySQL/MariaDB (included with XAMPP)
- A modern web browser
- Code editor (VS Code or another editor)

### Step 1: Clone or Download the Project

Download the ShopGenie source code and place the project folder inside the XAMPP `htdocs` directory.

For macOS:

```bash
/Applications/XAMPP/htdocs/ShopGenie
```

For Windows:

```text
C:\xampp\htdocs\ShopGenie
```

### Step 2: Start XAMPP

Open the XAMPP Control Panel or Manager.

Start:
- Apache
- MySQL

### Step 3: Create the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Create the database using the name expected by the project's database connection configuration.

Import the provided SQL file:

```text
database.sql
```

The SQL file should contain the required database tables and initial data, if included.

### Step 4: Configure the Database Connection

Open the database connection file inside:

```text
app/models/Database.php
```

Configure the database credentials according to your local MySQL setup.

Example configuration:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "your_database_name";
```

Make sure the database name matches the database you created.

### Step 5: Run the Application

Open your browser and visit:

```text
http://localhost/ShopGenie/
```

The application should load through its main entry point.

## Database Configuration

ShopGenie uses MySQL to store application data.

The database is responsible for storing information related to:

- Users and authentication.
- User roles.
- Products.
- Product categories.
- Shopping cart items.
- Customer orders.
- Order details.

The actual table names, relationships, and constraints are defined in the project's `database.sql` file.

## Application Workflow

The general application workflow is:

1. A user visits the ShopGenie website.
2. The user registers or logs in.
3. The system identifies the user's role.
4. The user is redirected to the appropriate interface.
5. Customers browse products and manage their shopping carts.
6. Sellers manage their product listings.
7. Customers proceed through checkout and place orders.
8. Order information is stored in the database.
9. Administrators oversee platform activities.

## Security Considerations

Security is important for an e-commerce application.

Recommended practices include:

- Validate all user input on the server side.
- Use prepared statements for database queries.
- Protect restricted pages with authentication and role checks.
- Keep database credentials outside publicly accessible files.
- Use secure session management.
- Store passwords using PHP's `password_hash()` and verify them using `password_verify()`.
- Validate uploaded images and restrict file types and sizes.
- Use HTTPS when deploying the application publicly.
- Apply CSRF protection to sensitive form submissions.

**Important:** Plain-text password storage is not safe for production applications.

## Future Improvements

Potential future enhancements include:

- AI-powered shopping assistant.
- Chatbase chatbot integration.
- Advanced product search and filtering.
- Product reviews and ratings.
- Online payment gateway integration.
- Wishlist functionality.
- Email notifications.
- Improved order tracking.
- Sales analytics and reporting.
- Responsive UI improvements.

## Project Status

ShopGenie is a PHP and MySQL e-commerce project developed for learning and practical web application development.

Some features and integrations may require further development or configuration depending on the current project version.

---

**Developed with PHP, MySQL, HTML, CSS, and JavaScript.**

**Project Name:** ShopGenie  
**Project Type:** E-Commerce Web Application  
**Architecture:** Model–View–Controller (MVC)  
**Development Environment:** XAMPP  



Author
Rejowan Al Shadid
GitHub: rejowanshadid
