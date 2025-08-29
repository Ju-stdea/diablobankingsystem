# 🏦 Online Banking System

A secure and modern **Online Banking System** built with **Laravel**.  
It allows customers to create accounts, manage balances, transfer funds, and view transaction history, while administrators manage users, accounts, and security settings.

---

## 🚀 Features
- User Registration & Authentication (Customers & Admins)  
- Secure Account Management (Savings, Current, etc.)  
- Fund Transfer (internal & external)  
- Transaction History & Statements  
- Balance Enquiry & Mini-Statements  
- Admin Dashboard for:
  - User Management  
  - Account Management  
  - Transaction Monitoring  
- Role-based Access Control  
- Email/SMS Notifications (for transactions & alerts)  

---

## 🛠️ Requirements
- PHP >= 8.0  
- Composer  
- Laravel 10+  
- MySQL / MariaDB  
- Node.js & NPM  
- Mail service (SMTP, Mailgun, etc.)  

---

## ⚙️ Installation

1. **Clone the repository**
   git clone https://github.com/your-username/online-banking-system.git  
   cd online-banking-system  

2. **Install dependencies**
   composer install  
   npm install && npm run dev  

3. **Set up environment**
   cp .env.example .env  
   php artisan key:generate  

   - Update `.env` with:
     - Database credentials  
     - Mail server credentials  
     - Any payment/notification API keys  

4. **Run migrations and seeders**
   php artisan migrate --seed  

5. **Start the server**
   php artisan serve  

   Visit http://127.0.0.1:8000

---

## 🔑 Default Admin Login
- **Email:** admin@bankingsystem.com  
- **Password:** password  

(You can update this via seeder or database.)

---

## 🗄️ Database Schema (Main Tables)
- **users** → stores customer & admin details  
- **accounts** → stores account numbers, types, balances  
- **transactions** → stores deposits, withdrawals, transfers  
- **loans** (optional) → loan requests and approvals  
- **notifications** → stores alerts/messages  

---

## 📸 Screenshots
- Login Page  
- Customer Dashboard  
- Fund Transfer Form  
- Transaction History  
- Admin Dashboard  

---

## 🤝 Contributing
Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change.

---

## 📜 License
This project is licensed under the MIT License.
