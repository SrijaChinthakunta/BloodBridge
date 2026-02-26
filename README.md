# 🩸 BloodBridge

> Instead of posting in WhatsApp groups and waiting during blood emergencies, BloodBridge provides a faster, structured way to connect blood donors and patients.

🌍 **Live Application:**  
https://bloodbridge-7wxa.onrender.com/

---

## 📌 Overview

BloodBridge is a full-stack web application designed to simplify the process of finding blood donors during emergencies.

The platform allows:
- 🩸 Donors to register and manage availability
- 🔍 Patients to search donors by blood group and city
- 🚨 Emergency blood request submission
- 👨‍⚕️ Admin to manage donors and monitor requests
- 📊 Blood group statistics dashboard

This project is fully cloud-deployed and accessible online.

---

## 🚀 Features

### 👤 Donor Module
- Donor registration
- Availability status tracking
- Last donation date management
- Donor login & dashboard

### 🔎 Search System
- Search donors by blood group
- Filter by city
- Display only available donors

### 🚨 Blood Request Module
- Submit blood requests
- Mark urgency level
- Track request status (Pending / Served)

### 🛠 Admin Dashboard
- Secure admin login
- View all registered donors
- View emergency requests
- Mark requests as served
- Delete donors/requests
- Blood group statistics

---

## 🏗 Tech Stack

### Frontend
- HTML5
- CSS3 

### Backend
- PHP (Core logic & authentication)
- MySQL (Relational database)

### Cloud & Deployment
- Render (Web Hosting)
- Railway (Cloud MySQL Database)
- GitHub (Version Control)

---

## ☁ Deployment Architecture

User → Render (PHP App) → Railway (Cloud MySQL)

The application is hosted on Render and connected to a public Railway MySQL database using secure connection credentials.

---

## 📂 Project Structure

```
bloodbridge/
│
├── assets/
│   └── css/
│       └── style.css
│
├── admin_dashboard.php
├── admin_login.php
├── donor_dashboard.php
├── donor_login.php
├── register_donor.php
├── request_blood.php
├── search_donor.php
├── db.php
├── logout.php
└── Dockerfile
```

---

## 🗄 Database Schema

### admin
| Column | Type |
|--------|------|
| id | INT (Auto Increment, PK) |
| username | VARCHAR(50) |
| password | VARCHAR(50) |

---

### donors
| Column | Type |
|--------|------|
| donor_id | INT (Auto Increment, PK) |
| name | VARCHAR(100) |
| gender | VARCHAR(10) |
| blood_group | VARCHAR(5) |
| city | VARCHAR(100) |
| phone | VARCHAR(15) |
| email | VARCHAR(100) |
| last_donation_date | DATE |
| availability_status | VARCHAR(20) |

---

### requests
| Column | Type |
|--------|------|
| request_id | INT (Auto Increment, PK) |
| patient_name | VARCHAR(100) |
| blood_group | VARCHAR(5) |
| city | VARCHAR(100) |
| contact_phone | VARCHAR(15) |
| urgency | VARCHAR(20) |
| status | VARCHAR(20) (Default: Pending) |

---

## 🔐 Admin Credentials (Demo)

```
Username: admin
Password: admin123
```

---

## 📸 Demo

You can view the live deployed version here:

🔗 https://bloodbridge-7wxa.onrender.com/

---

## 🎯 Learning Outcomes

Through this project, I gained hands-on experience with:

- Full-stack web development
- Cloud database migration
- Docker-based deployment
- Connecting PHP to cloud MySQL
- Debugging production-level errors
- Secure admin authentication systems
- Live application hosting

---

## 🔮 Future Improvements

- 🔔 Notification system
- 📜 Donation history tracking
- 📱 Mobile APK version
- 📊 Advanced analytics dashboard
- 🔐 Password hashing for security
- 📧 Email alerts for emergency requests

---

## 🤝 Contributing

This project is currently in Version 1.  
Suggestions, improvements, and collaboration ideas are welcome!
feel free to reach out:
<p align="left">
  <a href="https://github.com/SrijaChinthakunta" target="_blank">
    <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/github/github-original.svg" width="30" height="30"/>
  </a>
  &nbsp;&nbsp;
  <a href="https://www.linkedin.com/in/srija-chinthakunta-932ba3317" target="_blank">
    <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/linkedin/linkedin-original.svg" width="30" height="30"/>
  </a>
  &nbsp;&nbsp;
  <a href="mailto:srijachinthakunta1@gmail.com">
    <img src="https://cdn-icons-png.flaticon.com/512/732/732200.png" width="30" height="30"/>
  </a>
</p>

---

## 📄 License

This project is created for educational and social impact purposes.

---

### ❤️ Built with purpose — because every second matters in an emergency.
