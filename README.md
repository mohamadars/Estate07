
=== Real Estate Management System ===

# README.md

Version: 1.0
Author: Mohamad Alarnous
Date: 2026-01-01

Project Overview:
This project is a Real Estate Management System designed to manage properties, offices, contracts, payments, complaints, and services. It provides:
- Users: Search, filter, request properties (sale & rent), submit complaints, pay for services, view subscriptions.
- Real Estate Offices: Manage own properties, view sale/rental requests.
- Employees: Monitor users, offices, contracts, payments, complaints, and property viewing requests.
- Admins: Full control over users, offices, properties, contracts, payments, services, and subscriptions.

Supports authentication (including Google login), contracts, bank & electronic payments, service requests, and complaint tracking.

System Requirements:
- PHP >= 8.0
- MySQL >= 5.7
- Apache / Nginx Web Server
- Composer
- Node.js + npm (optional)

Installation & Setup:
1. Clone the Project
   git clone https://github.com/yourusername/real-estate-system.git
   cd real-estate-system

2. Setup Environment
   cp .env.example .env
   Edit .env:
   DB_HOST=localhost
   DB_NAME=real_estate_db
   DB_USER=root
   DB_PASS=yourpassword

3. Setup Database
   mysql -u root -p real_estate_db < database/schema.sql

4. Install PHP Dependencies
   composer install

5. Optional: Frontend
   cd public
   npm install
   npm run build

Running the Project:
- Apache / Nginx: http://localhost/project-root/public
- PHP Built-in Server:
  cd public
  php -S localhost:8000
  Open browser: http://localhost:8000

Default Users:
- Admin: admin@example.com / admin123
- Employee: employee@example.com / employee123
- User: user@example.com / user123

Key Features:
1. User Management: register, login, profile, picture
2. Property Management: search, filter, view office properties
3. Contracts: sale & rental requests, view contracts
4. Payments: bank & electronic, history
5. Complaints: submit & track status
6. Services & Subscriptions: request services, manage subscriptions
7. Admin Dashboard: full management
8. Employee Dashboard: monitoring
9. Office Dashboard: manage own properties & requests

Documentation:
- Use Case Diagrams: /docs/use_cases/
- Sequence Diagrams: /docs/sequence_diagrams/
- Database Schema: /database/schema.sql

Contribution:
1. Fork repository
2. Create feature branch
3. Commit & push
4. Open PR

License: MIT License

# schema.sql

-- Database: real_estate_db
CREATE DATABASE IF NOT EXISTS real_estate_db;
USE real_estate_db;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('user','employee','admin','office') DEFAULT 'user',
    profile_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name,email,password,role) VALUES
('Admin','admin@example.com','admin123','admin'),
('Employee','employee@example.com','employee123','employee'),
('User','user@example.com','user123','user');

-- Offices Table
CREATE TABLE offices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    address VARCHAR(255),
    phone VARCHAR(20),
    email VARCHAR(100),
    status ENUM('active','inactive') DEFAULT 'inactive',
    subscription_status ENUM('active','inactive') DEFAULT 'inactive',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO offices (name,address,phone,email,status,subscription_status) VALUES
('Office A','Street 1','12345678','officeA@example.com','active','active'),
('Office B','Street 2','87654321','officeB@example.com','inactive','inactive');

-- Properties Table
CREATE TABLE properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    office_id INT,
    title VARCHAR(150),
    description TEXT,
    type ENUM('sale','rent'),
    price DECIMAL(10,2),
    status ENUM('available','sold','rented') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (office_id) REFERENCES offices(id)
);

INSERT INTO properties (office_id,title,description,type,price,status) VALUES
(1,'Apartment 1','Nice apartment','sale',50000,'available'),
(1,'Apartment 2','Rental apartment','rent',500,'available');

-- Contracts Table
CREATE TABLE contracts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    property_id INT,
    type ENUM('sale','rent'),
    status ENUM('pending','approved','cancelled','completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (property_id) REFERENCES properties(id)
);

-- Payments Table
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    amount DECIMAL(10,2),
    method ENUM('bank','electronic'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Complaints Table
CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title VARCHAR(150),
    description TEXT,
    status ENUM('pending','resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Services Table
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Subscriptions Table
CREATE TABLE subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    service_id INT,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (service_id) REFERENCES services(id)
);

-- Viewing Requests Table
CREATE TABLE viewing_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    property_id INT,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (property_id) REFERENCES properties(id)
);

# Use Cases Summary

## User – 30 Use Cases
1. Create Account
2. Login
3. Login via Google
4. Confirm Account
5. Change Password
6. Logout
7. View Profile
8. Edit Profile
9. Add Profile Picture
10. Edit Profile Picture
11. Search Properties
12. Filter Results
13. View Sale Properties
14. View Rental Properties
15. View Real Estate Offices
16. View Office Properties
17. Create Sale Contract Request
18. Create Rental Contract Request
19. Cancel Contract Request
20. View My Contracts
21. Request Property Viewing
22. Bank Payment
23. Electronic Payment
24. View My Payments
25. Submit Complaint
26. View Complaint Status
27. View Services Page
28. Request Service
29. View Subscriptions Page
30. View About Page

## Admin – 35 Use Cases
1. View Users
2. Edit User
3. Delete User
4. View Offices
5. Add Office
6. Edit Office
7. Delete Office
8. Activate Office
9. Change Office Subscription Status
10. Add Property
11. View All Properties
12. View Sale Properties
13. View Rental Properties
14. Edit Property
15. Delete Property
16. View Services
17. Add Service
18. Edit Service
19. Delete Service
20. View Sale Requests
21. Change Sale Request Status
22. View Rental Requests
23. Change Rental Request Status
24. View All Contracts
25. View Sale Contracts
26. View Rental Contracts
27. Delete Sale Contract After Completion
28. Delete Rental Contract After Completion
29. Change Status of Completed Contracts
30. View Payments
31. View Complaints
32. Delete Complaint After Follow-up
33. View Subscription Requests
34. Approve Subscription Request
35. Change Payment Status

## Employee – 12 Use Cases
1. View User Accounts
2. View Offices
3. Print Office Records
4. Print User Information
5. View Office Properties
6. View Sale Contracts
7. View Rental Contracts
8. View Complaints
9. Change Complaint Status
10. View Property Viewing Requests
11. Change Viewing Request Status
12. View Payments

## Real Estate Office – 10 Use Cases
1. View Office Information
2. Update Office Information
3. Add Property
4. Edit Property
5. Delete Property
6. View All Office Properties
7. View Sale Properties
8. View Rental Properties
9. View Sale Requests
10. View Rental Requests


<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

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



