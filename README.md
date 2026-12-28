# Hospital Management System

A role-based hospital management web application built with PHP and MySQL. Built solo as a full-stack project — no starter templates or frameworks, written from scratch.

**Demo video:** https://shu.cloud.panopto.eu/Panopto/Pages/Viewer.aspx?id=0f6d3567-d3ba-4024-b056-b2d800dc9052

## Features

- **Role-based authentication** — four distinct roles: Admin, Doctor, Lab Technician, and Patient, each with their own dashboard and access restrictions
- **Patient management** — add, edit, delete, and view full patient records
- **Appointments** — scheduling, editing, starting, and completing appointments
- **Prescriptions** — doctors can prescribe medication linked directly to appointments
- **Lab tests** — request, start, and complete lab test workflows with lab technician dashboards
- **Staff management** — admin panel to manage users, roles, and access
- **Session-based PHP authentication** throughout, with bcrypt-hashed staff passwords

## Tech Stack

- **Backend:** PHP (session auth, prepared statements, role-based routing)
- **Database:** MySQL with a relational schema (`hms.sql`)
- **Frontend:** HTML, CSS, Bootstrap
- **Tools:** phpMyAdmin, XAMPP (local dev)

## Project Structure

```
/
├── index.php               # Entry point / redirect to login
├── logout.php
├── includes/
│   ├── db.example.php      # Copy to db.php and add your DB details
│   ├── header.php
│   └── footer.php
├── pages/
│   ├── login.php           # Auth with role-based redirect
│   ├── dashboard.php       # Admin dashboard
│   ├── doctor_dashboard.php
│   ├── lab_dashboard.php
│   ├── labtech_dashboard.php
│   ├── patients.php
│   ├── appointments.php
│   ├── prescription.php
│   ├── lab-tests.php
│   ├── staff.php
│   └── ...                 # Full CRUD pages for all entities
├── assets/
│   └── style.css
└── hms.sql                 # Full database schema
```

## Setup

1. Clone the repo
2. Import `hms.sql` into MySQL via phpMyAdmin
3. Copy `includes/db.example.php` to `includes/db.php` and add your local DB credentials
4. Serve with XAMPP — put this folder in `htdocs` and name it `hmss`
5. Go to `localhost/hmss` and log in

On Linux, set `lower_case_table_names=1` in MySQL, because the queries and the schema use different capitals in table names.

## Context

Built as a solo university project for the Databases & Web module at Sheffield Hallam University. Demonstrates: relational database design, PHP session authentication, role-based access control, and full CRUD across linked entities.

All patients and staff in `hms.sql` are made-up sample data. Demo logins all use the password `demo1234`: `johndoe` (admin), `alicesmith` (doctor), `bobjohn` (lab technician).
