# 💸 Client Billing Manager

A lightweight billing and client-management system built with **PHP** and **SQLite**.
It lets a small business register clients, issue invoices/charges, track what is paid
vs. pending, and send (simulated) **WhatsApp billing reminders** — all with **zero setup**:
the database is created and seeded automatically on first run.

> This project mirrors the kind of billing system I built professionally, including
> WhatsApp and payment-gateway integrations. It uses no frameworks so the core
> logic (routing, PDO, prepared statements, MVC-style structure) is easy to read.

---

## ✨ Features

- **Dashboard** with live metrics: total clients, total billed, received, and pending amounts.
- **Client management** — full CRUD (create, read, update, delete).
- **Invoices / charges** — create charges per client, mark them as paid, delete, and filter by status (all / pending / paid).
- **Overdue detection** — pending invoices past their due date are flagged automatically.
- **Simulated WhatsApp reminders** — one click builds a billing message and logs it, mirroring a real WhatsApp Business API / payment-gateway integration.
- **Auto-setup** — SQLite schema and sample data are generated on first load. No migrations to run, no database server to configure.
- **Secure by default** — every query uses PDO prepared statements; all output is HTML-escaped to prevent XSS.

---

## 🖼️ Screenshots

### Dashboard
![Dashboard](screenshots/shot-dashboard.png)

### Invoices
![Invoices](screenshots/shot-invoices.png)

### Clients
![Clients](screenshots/shot-clients.png)

### New invoice
![New invoice](screenshots/shot-invoice-form.png)

---

## 🛠️ Tech stack

| Layer     | Technology                          |
|-----------|-------------------------------------|
| Language  | PHP 8+ (no framework)               |
| Database  | SQLite (via PDO)                    |
| Frontend  | Server-rendered PHP views, plain CSS |
| Patterns  | Front controller + simple router, MVC-style separation, prepared statements |

---

## 🚀 Getting started

You only need **PHP 8+** installed (with the `pdo_sqlite` extension, which ships with PHP by default).

```bash
# 1. Clone the repository
git clone https://github.com/DEV-PHP-MAX/client-billing-manager.git
cd client-billing-manager

# 2. Start the built-in PHP server
php -S localhost:8000 -t public

# 3. Open the app in your browser
#    http://localhost:8000
```

That's it. On the first request the app creates `database/billing.sqlite`
and fills it with sample clients and invoices so you can explore immediately.

To start fresh at any time, just delete the database file:

```bash
rm database/billing.sqlite
```

---

## 📁 Project structure

```
client-billing-manager/
├── public/
│   ├── index.php            # Front controller + router (single entry point)
│   └── assets/style.css     # Stylesheet
├── src/
│   ├── Database.php         # PDO connection, schema migration, seeding
│   ├── Notifier.php         # Simulated WhatsApp billing reminder
│   ├── helpers.php          # View rendering, escaping, formatting, flash messages
│   ├── controllers/
│   │   ├── DashboardController.php
│   │   ├── ClientController.php
│   │   └── InvoiceController.php
│   └── views/               # Server-rendered templates
│       ├── layout.php
│       ├── dashboard.php
│       ├── clients/
│       └── invoices/
├── database/                # SQLite file is created here at runtime
├── screenshots/
├── .gitignore
├── LICENSE
└── README.md
```

---

## 🔒 Notes on security & design

- **SQL injection:** every database call uses prepared statements with bound parameters.
- **XSS:** all dynamic output goes through an `e()` helper (`htmlspecialchars`).
- **Separation of concerns:** controllers handle logic, views handle presentation, a single front controller handles routing.
- The **WhatsApp reminder** is intentionally simulated (it writes to `database/notifications.log`) so the project runs anywhere without external credentials. In production this is where the WhatsApp Business API or a payment gateway would be called.

---

## 📄 License

Released under the [MIT License](LICENSE).

---

Built by **Max Gabriel** · PHP Developer.
