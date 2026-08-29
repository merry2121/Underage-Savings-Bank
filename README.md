# Underage Savings Bank System

A web-based savings management system designed to help guardians manage savings accounts for underage children.

## Overview

The **Underage Savings Bank System** allows guardians to create and manage children's savings accounts, make deposits and withdrawals, and monitor transaction history.

Children have their own accounts and can log in to view their balance and transaction history, while administrators can monitor the overall banking system.

## Features

### Authentication

* User registration
* Secure password hashing
* User login and logout
* Role-based access control

### Guardian

* Guardian dashboard
* Add children
* Automatically create savings accounts
* View children's account balances
* Deposit money
* Withdraw money
* View transaction history

### Child

* Child dashboard
* View account information
* View current balance
* View account number
* View transaction history
* Read-only access to savings

### Admin

* Admin dashboard
* View system statistics
* View all registered users
* View savings accounts
* View transactions

## User Roles

| Role     | Main Responsibilities                  |
| -------- | -------------------------------------- |
| Admin    | Monitor and manage the banking system  |
| Guardian | Manage children's savings accounts     |
| Child    | View personal savings and transactions |

## Technologies Used

* **PHP 8.2**
* **MySQL**
* **HTML5**
* **CSS3**
* **Bootstrap 5**
* **XAMPP**
* **phpMyAdmin**

## Project Structure

```text
Underage-Savings-Bank/
│
├── admin/
│   ├── accounts.php
│   ├── dashboard.php
│   ├── transactions.php
│   └── users.php
│
├── auth/
│   ├── login.php
│   ├── logout.php
│   └── register.php
│
├── child/
│   ├── dashboard.php
│   └── transactions.php
│
├── database/
│   └── schema.sql
│
├── guardian/
│   ├── create_child.php
│   ├── dashboard.php
│   ├── deposit.php
│   ├── transactions.php
│   └── withdraw.php
│
├── includes/
│   ├── footer.php
│   └── header.php
│
├── config/
│   └── database.php
│
├── .gitignore
├── index.php
└── README.md
```

## Database

The system uses MySQL with the following main tables:

* `users` — stores system users and their roles
* `children` — stores child-specific information and guardian relationships
* `accounts` — stores savings account information and balances
* `transactions` — stores deposits and withdrawals

The database schema is available in:

```text
database/schema.sql
```

## Installation

### 1. Install XAMPP

Install XAMPP with:

* Apache
* MySQL
* PHP

### 2. Clone the Repository

```bash
git clone https://github.com/merry2121/Underage-Savings-Bank.git
```

Move the project into:

```text
C:\xampp\htdocs\
```

The final location should be:

```text
C:\xampp\htdocs\underage-savings-bank
```

### 3. Start XAMPP

Open XAMPP Control Panel and start:

* Apache
* MySQL

### 4. Create the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin/
```

Create the required database and import:

```text
database/schema.sql
```

### 5. Configure the Database Connection

Create:

```text
config/database.php
```

with your local MySQL credentials.

Example:

```php
<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "underage_savings_bank"
);

if ($conn->connect_error) {
    die("Database connection failed.");
}
```

**Do not commit database credentials to GitHub.**

The local database configuration is excluded through `.gitignore`.

### 6. Run the Application

Open:

```text
http://localhost/underage-savings-bank/
```

## Security

The project includes several basic security practices:

* Passwords are stored using PHP password hashing.
* Prepared statements are used for database queries.
* Role-based access control protects dashboards.
* Guardians can only access accounts belonging to their children.
* Children have read-only access to their savings.
* Database credentials are excluded from version control.

## Future Improvements

Possible future improvements include:

* Admin account creation and management
* Account activation/deactivation
* Password reset functionality
* Email notifications
* Improved transaction filtering
* Monthly savings reports
* Charts and financial analytics
* Stronger CSRF protection
* Improved input validation
* Production deployment

## Author

**Meron Kidane**

Electrical and Computer Engineer

GitHub: https://github.com/merry2121
