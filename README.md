

```markdown
# Cyber Management System

The **Cyber Management System** is a web-based application built with **Yii Framework** and **PHP** to simplify and automate cyber café operations. It provides role-based access for admins, managers, and staff, ensuring secure and efficient management of users, services, and resources.

---

## 🚀 Features
- **Role-Based Access Control (RBAC):** Admin, Manager, and Staff roles with different permissions.
- **User Management:** Register, update, and track users.
- **Inventory Tracking:** Manage and monitor available resources like computers and accessories.
- **Billing & Payments:** Track services, generate bills, and manage transactions.
- **Reporting & Analytics:** Generate reports for usage, revenue, and performance insights.
- **Secure & Scalable:** Built on Yii framework for maintainability and performance.

---

## 🛠️ Tech Stack
- **Backend:** PHP 8+, Yii Framework
- **Frontend:** HTML5, CSS3, JavaScript
- **Database:** MySQL
- **Version Control:** Git & GitHub

---

## 📂 Project Structure
```

CyberSystem/
├── assets/          # Frontend assets
├── config/          # Application configuration
├── controllers/     # Handles requests and responses
├── models/          # Database models
├── views/           # UI templates
├── migrations/      # Database migrations
├── runtime/         # Logs and temporary files
└── web/             # Entry point for the application

````

---

## ⚙️ Installation & Setup

### Prerequisites
- PHP 8.3+
- Composer
- MySQL
- Git

### Steps
1. Clone the repository:
   ```bash
   git clone https://github.com/brianoa/CyberSystem.git
   cd CyberSystem
````

2. Install dependencies:

   ```bash
   composer install
   ```

3. Configure database:

   * Copy `.env.example` to `.env`
   * Update DB credentials (MySQL)

4. Run migrations:

   ```bash
   php yii migrate
   ```

5. Start the development server:

   ```bash
   php yii serve
   ```

6. Open in browser:

   ```
   http://localhost:8080
   ```

---

## 👥 User Roles

* **Admin:** Full control over the system, manages managers and settings.
* **Manager:** Oversees users, inventory, and reports.
* **Staff:** Handles daily tasks like service billing and user interactions.

---

## 📊 Use Cases

* Manage cyber café users and services.
* Track computer usage and resources.
* Generate detailed reports for analysis.
* Simplify payments and billing.

---

## 🤝 Contributing

We welcome contributions!

1. Fork the repo.
2. Create a new branch (`feature-xyz`).
3. Commit your changes.
4. Push the branch and open a pull request.

---

## 📜 License

This project is licensed under the **MIT License**.

---

## 👨‍💻 Authors

* **Brian A.** – [GitHub](https://github.com/brianoa)
* **James Kariuki** – [GitHub](https://github.com/jameskariuki8)
