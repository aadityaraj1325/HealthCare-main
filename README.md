# 🚑 Smart Healthcare & Biomedical Device Integration System

> A full-stack real-time healthcare platform built with **Laravel 12 (MVC)** featuring IoT device integration, WebSocket-powered live monitoring, AI health risk predictions, blockchain-secured medical records, and doctor-patient chat.

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![WebSocket](https://img.shields.io/badge/WebSocket-Reverb-6C5CE7?logo=websocket&logoColor=white)
![Tailwind](https://img.shields.io/badge/Tailwind_CSS-3.x-06B6D4?logo=tailwindcss&logoColor=white)

---

## 📋 Table of Contents

- [Problem Statement](#-problem-statement)
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [System Architecture](#-system-architecture)
- [Database Schema](#-database-schema)
- [Prerequisites](#-prerequisites)
- [Installation & Setup](#-installation--setup)
- [Running the Project](#-running-the-project)
- [Test Accounts](#-test-accounts)
- [API Reference](#-api-reference)
- [Screenshots](#-screenshots)

---

## 🧠 Problem Statement

Traditional healthcare systems:

- ❌ Store only static data
- ❌ No real-time monitoring
- ❌ No integration with medical devices
- ❌ No tamper-proof records
- ❌ No predictive analytics

**This project solves all of the above** by enabling continuous patient tracking using biomedical devices, real-time WebSocket dashboards, AI-driven risk prediction, and blockchain-based record integrity.

---

## ✨ Features

### Core Modules
| Module | Description |
|--------|-------------|
| **Role-Based Access** | Admin, Doctor, and Patient roles with separate dashboards and middleware protection |
| **Patient Management** | Registration, medical history, vitals tracking |
| **Doctor Dashboard** | View patients, live vitals feed, manage appointments |
| **Appointment System** | Book/cancel appointments with status tracking (pending → confirmed → completed) |

### 🔥 Advanced Features (What Makes This Project Stand Out)

| Feature | Description |
|---------|-------------|
| **📡 Real-Time WebSocket Monitoring** | Live ICU-style dashboard powered by Laravel Reverb + Laravel Echo. No page refresh — vitals appear instantly. |
| **💓 Biomedical Device API** | REST API (`POST /api/device-data`) to receive data from IoT devices (heart rate, blood pressure, glucose) |
| **🤖 IoT Device Simulator** | Built-in Artisan command (`php artisan iot:simulate`) to simulate real hardware sending vitals |
| **🚨 Smart Alert System** | Threshold-based alerts (e.g., HR > 120, Glucose > 180) with real-time notifications to doctors |
| **🧬 AI Health Risk Prediction** | Rule-based engine analyzing vitals history to predict risk for heart disease, diabetes, hypertension, and respiratory issues |
| **🔗 Blockchain Medical Records** | SHA-256 hash chain securing medical records. Tamper detection via chain verification. |
| **💬 Doctor-Patient Chat** | Real-time messaging system with file/image sharing |
| **🆘 Emergency SOS** | Patients can trigger emergency alerts with GPS location |
| **📊 Data Visualization & Analytics** | Graphs of patient vitals, daily/weekly trends |
| **🏥 Multi-Hospital Admin (SaaS)** | Super admin can manage multiple hospitals with subscription plans |

---

## 🧱 Tech Stack

| Layer | Technology |
|-------|-----------|
| **Backend** | PHP 8.2+, Laravel 12 |
| **Architecture** | MVC (Model-View-Controller) |
| **Database** | MySQL 8.0 |
| **Frontend** | Blade Templates, Tailwind CSS, Alpine.js |
| **Real-Time** | Laravel Reverb (WebSockets), Laravel Echo, Pusher.js |
| **API** | REST API (Laravel Sanctum) |
| **Build Tool** | Vite |
| **Package Manager** | Composer (PHP), npm (JS) |

---

## 🏗 System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                     BROWSER (Client)                        │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐   │
│  │  Doctor   │  │ Patient  │  │  Admin   │  │   Chat   │   │
│  │Dashboard  │  │Dashboard │  │  Panel   │  │Interface │   │
│  └────┬─────┘  └────┬─────┘  └────┬─────┘  └────┬─────┘   │
│       │ WebSocket    │ WebSocket   │              │ WS      │
└───────┼──────────────┼─────────────┼──────────────┼─────────┘
        │              │             │              │
┌───────▼──────────────▼─────────────▼──────────────▼─────────┐
│                  Laravel Reverb (WS Server)                  │
│                    ws://localhost:8080                        │
└──────────────────────────┬──────────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────────┐
│              LARAVEL APPLICATION (MVC)                        │
│  ┌───────────────┐  ┌──────────────┐  ┌──────────────────┐  │
│  │  Controllers  │  │    Models    │  │    Services       │  │
│  │  - Doctor     │  │  - User      │  │  - HealthRisk    │  │
│  │  - Patient    │  │  - Patient   │  │    Engine (AI)   │  │
│  │  - Appointment│  │  - Doctor    │  │  - Blockchain    │  │
│  │  - Chat       │  │  - Device    │  │    Service       │  │
│  │  - Emergency  │  │  - Alert     │  └──────────────────┘  │
│  │  - Analytics  │  │  - ChatMsg   │                         │
│  │  - DeviceAPI  │  │  - Hospital  │  ┌──────────────────┐  │
│  └───────────────┘  └──────────────┘  │  Broadcast Events│  │
│                                        │  - VitalRecorded │  │
│                                        │  - AlertTriggered│  │
│                                        │  - ChatMessage   │  │
│                                        └──────────────────┘  │
└──────────────────────────┬──────────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────────┐
│                    MySQL Database                            │
│  users · patients · doctors · appointments · devices         │
│  device_data_logs · alerts · medical_records · chat_messages │
│  risk_predictions · emergency_locations · hospitals          │
└─────────────────────────────────────────────────────────────┘
        ▲
        │  POST /api/device-data
┌───────┴─────────────────────────────────────────────────────┐
│          IoT Devices / Simulator (php artisan iot:simulate)  │
│    💓 Heart Rate    🫀 Blood Pressure    🩸 Glucose Meter    │
└─────────────────────────────────────────────────────────────┘
```

---

## 🗄 Database Schema

| Table | Purpose |
|-------|---------|
| `users` | Authentication + role (admin/doctor/patient) |
| `patients` | Patient profiles (DOB, blood group, medical history) |
| `doctors` | Doctor profiles (specialization, qualification, experience) |
| `appointments` | Patient-doctor appointment bookings |
| `medical_records` | Diagnoses, prescriptions + blockchain hash fields |
| `devices` | Registered IoT device types |
| `device_data_logs` | All incoming vitals data from devices |
| `alerts` | Smart alerts triggered by threshold breaches |
| `alert_thresholds` | Configurable alert thresholds per device type |
| `chat_messages` | Doctor-patient chat messages with file attachments |
| `risk_predictions` | AI-generated health risk scores |
| `emergency_locations` | Emergency SOS triggers with GPS |
| `hospitals` | Multi-hospital management (SaaS) |

---

## 📦 Prerequisites

Make sure you have the following installed on your machine:

- **PHP** >= 8.2
- **Composer** >= 2.x
- **MySQL** >= 8.0
- **Node.js** >= 18.x
- **npm** >= 9.x

---

## ⚙ Installation & Setup

### 1. Clone the repository

```bash
git clone https://github.com/sunnylpu/heathcare.git
cd heathcare
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install JavaScript dependencies

```bash
npm install
```

### 4. Environment configuration

```bash
cp .env.example .env
php artisan key:generate
```

Then edit `.env` and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=healthcare
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Create the database

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS healthcare;"
```

### 6. Run migrations & seed data

```bash
php artisan migrate --seed
```

This will create all tables and seed the database with a test doctor and patient account.

### 7. Build frontend assets

```bash
npm run build
```

### 8. Create storage link (for file uploads in chat)

```bash
php artisan storage:link
```

---

## 🚀 Running the Project

You need **4 separate terminal windows** running simultaneously:

### Terminal 1 — Vite Dev Server (CSS/JS hot reload)

```bash
cd heathcare
npm run dev
```

### Terminal 2 — Laravel Application Server

```bash
cd heathcare
php artisan serve
```

> App will be available at: **http://localhost:8000**

### Terminal 3 — WebSocket Server (Laravel Reverb)

```bash
cd heathcare
php artisan reverb:start
```

> WebSocket server runs at: **ws://localhost:8080**

### Terminal 4 — IoT Device Simulator

```bash
cd heathcare
php artisan iot:simulate
```

> This simulates heart rate, blood pressure, and glucose readings being sent to the API every 3 seconds. Alerts will trigger when values cross thresholds.

---

## 👤 Test Accounts

| Role | Email | Password |
|------|-------|----------|
| 👨‍⚕️ **Doctor** | `doctor@example.com` | `password` |
| 🧑‍🦱 **Patient** | `patient@example.com` | `password` |

> You can also register new accounts via the `/register` page. New users are assigned the **patient** role by default.

---

## 🔌 API Reference

### POST `/api/device-data`

Receives biomedical device data from IoT hardware or the simulator.

**Request Body:**

```json
{
  "patient_id": 1,
  "device": "heart_rate",
  "value": "92",
  "time": "2026-05-04 12:30:00"
}
```

**Supported device types:**

| Device Type | Value Format | Alert Thresholds |
|-------------|-------------|-----------------|
| `heart_rate` | Integer (bpm) | > 120 or < 50 |
| `blood_pressure` | `systolic/diastolic` (e.g., `120/80`) | systolic > 140 or diastolic > 90 |
| `glucose` | Float (mg/dL) | > 180 or < 70 |

**Response:**

```json
{
  "success": true,
  "message": "Data logged successfully.",
  "log": { ... }
}
```

---

## 🧪 Testing

```bash
# Run all tests
php artisan test

# API testing with curl
curl -X POST http://localhost:8000/api/device-data \
  -H "Content-Type: application/json" \
  -d '{"patient_id": 1, "device": "heart_rate", "value": "135", "time": "2026-05-04 12:30:00"}'
```

---

## 📁 Project Structure

```
healthcare/
├── app/
│   ├── Console/Commands/
│   │   └── SimulateIoTData.php         # IoT device simulator
│   ├── Events/
│   │   ├── VitalRecorded.php           # WebSocket: vitals broadcast
│   │   ├── AlertTriggered.php          # WebSocket: alert broadcast
│   │   ├── ChatMessageSent.php         # WebSocket: chat broadcast
│   │   └── EmergencyAlertBroadcast.php # WebSocket: emergency SOS
│   ├── Http/Controllers/
│   │   ├── Api/DeviceDataController.php # REST API for IoT
│   │   ├── DoctorController.php         # Doctor dashboard & logic
│   │   ├── PatientController.php        # Patient dashboard & logic
│   │   ├── AppointmentController.php    # Appointment CRUD
│   │   ├── ChatController.php           # Real-time chat
│   │   ├── AnalyticsController.php      # Data visualization
│   │   ├── MedicalRecordController.php  # Blockchain records
│   │   ├── RiskPredictionController.php # AI predictions
│   │   └── EmergencyController.php      # Emergency SOS
│   ├── Models/                          # Eloquent ORM models
│   ├── Services/
│   │   ├── HealthRiskEngine.php         # AI risk prediction engine
│   │   └── BlockchainService.php        # SHA-256 hash chain
│   └── Http/Middleware/
│       └── RoleMiddleware.php           # Role-based access control
├── database/
│   ├── migrations/                      # 19 migration files
│   └── seeders/DatabaseSeeder.php       # Test data seeder
├── resources/views/
│   ├── doctor/                          # Doctor blade templates
│   ├── patient/                         # Patient blade templates
│   ├── admin/                           # Admin blade templates
│   └── layouts/                         # App layout & navigation
├── routes/
│   ├── web.php                          # Web routes (auth protected)
│   ├── api.php                          # REST API routes
│   └── channels.php                     # WebSocket channel auth
└── .env                                 # Environment configuration
```

---

## 📄 License

This project is built for academic purposes as a **Final Year Project**.

---

## 🤝 Author

**Sunny Tyagi**
- GitHub: [@sunnylpu](https://github.com/sunnylpu)
