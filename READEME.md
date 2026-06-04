# Bincom PHP Assessment

This project is a PHP + MySQL implementation of the Bincom technical assessment.  
It demonstrates basic backend development skills including database querying, aggregation, and data insertion using raw PHP (MySQLi).

---

## 📌 Project Overview

The system consists of three core modules:

### 🟢 Question 1 — Polling Unit Results
- Select a polling unit
- Retrieve and display all party results for that unit

### 🟢 Question 2 — LGA Results Aggregation
- Select a Local Government Area (LGA)
- Compute total votes per party across all polling units in that LGA using SQL aggregation

### 🟢 Question 3 — Store Polling Unit Results
- Create a new polling unit
- Insert results for multiple political parties into the database

---

## 🛠️ Tech Stack

- PHP (Core)
- MySQL (Database)
- MySQLi (Database connection)
- HTML/CSS (Frontend)
- Bootstrap (UI styling)

---

## 🗄️ Database

The project uses the provided Bincom SQL dataset containing tables such as:

- polling_unit
- announced_pu_results
- lga
- ward
- party

Make sure the database is imported into **phpMyAdmin** before running the project.

---

## 🚀 How to Run Locally

1. Install XAMPP
2. Start:
   - Apache
   - MySQL
3. Import the database into phpMyAdmin
4. Place project folder in:
