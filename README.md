#SahTech Healthcare Platform

## Overview

SahTech is a full-stack healthcare web application developed as an academic team project for the Web Technologies course.

The platform provides a centralized digital healthcare environment where patients, doctors, and pharmacists can interact efficiently through dedicated user spaces. It combines appointment management, online pharmacy services, patient feedback collection, and satisfaction analytics within a single system.

---

## Live Demo

 https://elaa-bou.nfy.fyi/

---

## Key Features

### Patient Portal

* Patient registration and authentication
* Online appointment requests
* Medication browsing and ordering
* Shopping cart management
* Contact form submission
* Satisfaction survey participation

### Doctor Portal

* Appointment request management
* Weekly schedule visualization
* Patient feedback consultation
* Satisfaction dashboard access

### Pharmacist Portal

* Medication inventory management
* Add, update, and delete medications
* Stock monitoring
* Patient feedback consultation
* Satisfaction dashboard access

---

## Online Pharmacy System

The pharmacy module allows patients to:

* Browse medications dynamically from the database
* Filter medications by category
* Manage quantities before purchase
* Add products to a shopping cart
* Validate orders
* Automatically update medication stock after checkout

Medication images are uploaded and managed directly through the pharmacist interface.

---

## Appointment Management System

The appointment system includes:

* Doctor selection during appointment requests
* Automatic generation of available time slots
* Reservation of the first available slot
* Appointment confirmation or rejection by doctors
* Weekly calendar visualization of confirmed appointments

The scheduling process prevents double booking through automatic slot availability management.

---

## Patient Feedback & Analytics

The platform collects user feedback through:

### Contact Form

Patients can submit comments, questions, and suggestions that are stored in the database and made available to medical staff.

### Satisfaction Survey

The survey system gathers user opinions regarding:

* Services used
* Platform strengths
* Recommendation rate
* Improvement suggestions

Results are analyzed and displayed through a dedicated dashboard featuring visual statistics and progress bars.

---

## Database Design

The application uses a MySQL relational database composed of several interconnected tables:

* Patient
* medecin
* Pharmacien
* table_medicament
* rendez_vous
* creneaux
* panier
* table_questionnaire	
* table_avis

Relationships ensure consistency between users, appointments, medications, and orders.

---

## Technologies Used

### Frontend

* HTML5
* CSS3
* JavaScript

### Backend

* PHP

### Database

* MySQL

### Development Tools

* XAMPP
* phpMyAdmin
* Git
* GitHub

---

## Project Architecture

```text
SahTech
│
├── Patient Portal
├── Doctor Portal
├── Pharmacist Portal
├── Online Pharmacy
├── Appointment Management
├── Feedback Management
├── Satisfaction Dashboard
└── MySQL Database
```



## Learning Outcomes

Through this project, we gained practical experience in:

* Full-stack web development
* Database design and normalization
* CRUD operations
* Session management
* User authentication
* Form validation
* Object-oriented PHP
* Dynamic content generation
* Team collaboration using Git

---

## Authors

Elaa Boujemaa
Chaima souissi

Academic Team Project – Web Technologies Course
