# HR Information System (HRIS)

A web-based Human Resource Information System (HRIS) built using PHP, MySQL, and Bootstrap.  
This project simulates real-world HR business processes such as employee management, attendance tracking, leave approval, and payroll calculation.

---

## ✨ Features

### 👥 Employee Management
- Add, update, and delete employee data
- Store employee position and basic salary
- Centralized employee database

### 🕒 Attendance Management
- Employee check-in and check-out
- Attendance records stored in real-time
- Used as reference for payroll calculation

### 📄 Leave Management
- Employees can submit leave requests
- HR can approve or reject leave requests
- Leave status tracking (pending, approved, rejected)

### 💰 Payroll Management
- Automatic salary calculation
- Payroll overview based on employee data
- Accessible only by HR role

### 🔐 Authentication & Authorization
- Login system using PHP sessions
- Role-based access control:
  - **HR**: full access (employee, leave approval, payroll)
  - **Employee**: limited access (attendance & leave request)

---

## 🛠 Tech Stack

- **Backend:** PHP (Native)
- **Database:** MySQL
- **Frontend:** Bootstrap 5
- **Styling:** Custom CSS
- **Architecture:** Modular PHP (MVC-style separation)
- **UI Concept:** ERP-inspired dashboard layout

---

## 📂 Project Structure

