# Money Tracker API

A RESTful API built with **Laravel 12** that allows users to manage personal finances by creating wallets and tracking income/expense transactions. No authentication required.

---

## Tech Stack

- **PHP 8.5**
- **Laravel 12**
- **SQLite** (local) / **MySQL or PostgreSQL** (production)
- **Scramble** – auto-generated API documentation

---

## Features

- Create a user account
- Create one or more wallets per user
- Add income or expense transactions to a wallet
- View a user profile with all wallets and total balance
- View a single wallet with its balance and full transaction history
- Balance is automatically calculated (income adds, expense subtracts)
- Input validation with descriptive error messages
- Interactive API docs at `/docs/api`

---

## Local Setup

### Prerequisites

- PHP >= 8.2
- Composer

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/WaruiAlfred/Money_tracker_API.git
cd Money_tracker_API

# 2. Install PHP dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Run migrations (creates SQLite database automatically)
php artisan migrate

# 6. Start the development server
php artisan serve
```

The API will be available at `http://localhost:8000`

---

## API Documentation

Once the server is running, visit:

```
http://localhost:8000/docs/api
```

Powered by [Scramble](https://scramble.dedoc.co/) — interactive Swagger UI, no setup required.

---

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| `POST` | `/api/users` | Create a new user |
| `GET` | `/api/users/{id}` | View user profile (all wallets + total balance) |
| `POST` | `/api/users/{id}/wallets` | Create a wallet for a user |
| `GET` | `/api/users/{id}/wallets/{walletId}` | View a single wallet (balance + transactions) |
| `POST` | `/api/wallets/{id}/transactions` | Add an income or expense transaction |

---

## Request & Response Examples

### Create a User
```http
POST /api/users
Content-Type: application/json

{
  "name": "Alfred Kahenya",
  "email": "alfred@example.com"
}
```
```json
{
  "message": "User created successfully.",
  "user": { "id": 1, "name": "Alfred Kahenya", "email": "alfred@example.com" }
}
```

### Create a Wallet
```http
POST /api/users/1/wallets
Content-Type: application/json

{
  "name": "Cash Wallet"
}
```
```json
{
  "message": "Wallet created successfully.",
  "wallet": { "id": 1, "name": "Cash Wallet", "balance": 0 }
}
```

### Add a Transaction
```http
POST /api/wallets/1/transactions
Content-Type: application/json

{
  "type": "income",
  "amount": 5000,
  "description": "Monthly salary"
}
```
```json
{
  "message": "Transaction recorded successfully.",
  "transaction": { "id": 1, "type": "income", "amount": 5000 },
  "wallet_balance": 5000
}
```

### View User Profile
```http
GET /api/users/1
```
```json
{
  "user": { "id": 1, "name": "Alfred Kahenya", "email": "alfred@example.com" },
  "total_balance": 5800,
  "wallets": [
    { "id": 1, "name": "Cash Wallet", "balance": 3800 },
    { "id": 2, "name": "Bank Account", "balance": 2000 }
  ]
}
```

### View Single Wallet
```http
GET /api/users/1/wallets/1
```
```json
{
  "wallet": { "id": 1, "name": "Cash Wallet", "balance": 3800 },
  "transactions": [
    { "id": 1, "type": "income", "amount": 5000, "description": "Monthly salary" },
    { "id": 2, "type": "expense", "amount": 1200, "description": "Rent" }
  ]
}
```

---

## Validation Rules

| Field | Rules |
|-------|-------|
| `name` | Required, string |
| `email` | Required, valid email, unique |
| `wallet name` | Required, string |
| `type` | Required, must be `income` or `expense` |
| `amount` | Required, numeric, greater than 0 |
| `description` | Optional, string |

---

## Database Schema

```
users
  id, name, email, created_at, updated_at

wallets
  id, user_id (FK), name, balance, created_at, updated_at

transactions
  id, wallet_id (FK), type (income|expense), amount, description, created_at, updated_at
```

---

## License

[MIT](LICENSE)
