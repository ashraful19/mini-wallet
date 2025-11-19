# Mini Wallet - Money Transfer Application

A secure and scalable money transfer application built with **Laravel 11** and **Vue 3**, featuring real-time transaction updates.

## 🎯 Features

- User Authentication & Authorization
- Money Transfer between users
- 1.5% Commission Calculation
- Real-time Balance Updates (Pusher)
- Transaction History
- User Search
- High Concurrency Handling
- Database Locking & Deadlock Prevention
- REST API with Laravel Sanctum
- Beautiful UI with shadcn-vue

## 🛠 Tech Stack

**Backend:** Laravel 11, MySQL, Laravel Sanctum, Laravel Fortify, Pusher PHP  
**Frontend:** Vue 3 (Composition API), Vite, shadcn-vue, Tailwind CSS, Laravel Echo  
**Real-time:** Pusher Channels

---

## 📋 Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+ & npm
- MySQL or PostgreSQL
- Pusher account (free tier)

---

## 🚀 Installation

### 1. Install Dependencies

```bash
composer install
npm install
```

### 2. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure Database

Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mini_wallet
DB_USERNAME=root
DB_PASSWORD=
```

Create database:
```bash
mysql -u root -p -e "CREATE DATABASE mini_wallet;"
```

### 4. Configure Pusher (Real-time Updates)

#### Note: I have already created a free account for you, so you can use the credentials available in the .env file.

Get free account at: https://pusher.com/channels

Add to `.env`:

```env
BROADCAST_CONNECTION=pusher
QUEUE_CONNECTION=database

PUSHER_APP_ID=your-app-id
PUSHER_APP_KEY=your-app-key
PUSHER_APP_SECRET=your-app-secret
PUSHER_APP_CLUSTER=mt1

VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

### 5. Configure Sanctum

Add your domain to `.env`:

```env
SANCTUM_STATEFUL_DOMAINS=localhost,127.0.0.1,mini-wallet.test
```

### 6. Run Migrations & Seeders

```bash
php artisan migrate
php artisan db:seed
```

This creates 5 test users with initial balances:
- `test@example.com` → $5,000
- `john@example.com` → $1,000
- `jane@example.com` → $1,500
- `bob@example.com` → $2,000
- `alice@example.com` → $500

**All passwords:** `password`

### 7. Create Queue Table

```bash
php artisan queue:table
php artisan migrate
```

### 8. Build Frontend

```bash
npm run build
```

### 9. Start Application

**Terminal 1 - Laravel Server:**
```bash
php artisan serve
```

#### Note: after running the server, you will get a url to run the application in your browser, please add it including port number to SANCTUM_STATEFUL_DOMAINS in the .env file

**Terminal 2 - Queue Worker (for Pusher):**
```bash
php artisan queue:work
```

**Terminal 3 - Frontend Dev (optional):**
```bash
npm run dev
```

### 10. Access Application

Open browser: http://localhost:8000 (or the url you get after running the server)

---

## 🧪 Testing

### Automated Tests

Run PHPUnit tests:

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Run with coverage (requires Xdebug/PCOV)
php artisan test --coverage
```

**Test Coverage:**
- ✅ **Unit Tests** (17 tests)
  - TransactionService logic
  - User model relationships
  - Transaction model relationships
  
- ✅ **Feature Tests** (29 tests)
  - Transaction API endpoints
  - User search API
  - Authentication flows
  - API token generation

**All 46 tests passing** ✅ (121 assertions)

---

### Web Interface Testing

1. **Login:** http://localhost:8000 (or the url you get after running the server)
   - Email: `test@example.com`
   - Password: `password`

2. **Send Money:**
   - Search for user (e.g., "John")
   - Enter amount (e.g., 100)
   - Click "Send Money"
   - Balance updates instantly

3. **Real-time Updates:**
   - Open 2 browsers
   - Login as different users
   - Send money from one to another
   - Watch both dashboards update in real-time!

### API Testing with Postman

#### Step 1: Create Token

**POST** `http://localhost:8000/api/tokens/create`

Headers:
```
Content-Type: application/json
Accept: application/json
```

Body:
```json
{
  "email": "test@example.com",
  "password": "password"
}
```

Response:
```json
{
  "token": "1|abc123xyz456...",
  "user": {
    "id": 1,
    "name": "Test User",
    "email": "test@example.com",
    "balance": "5000.00"
  }
}
```

**Copy the token!**

#### Step 2: Get Transactions

**GET** `http://localhost:8000/api/transactions`

Headers:
```
Authorization: Bearer YOUR_TOKEN_HERE
Accept: application/json
```

Response:
```json
{
  "balance": "5000.00",
  "transactions": [...],
  "user": {
    "id": 1,
    "name": "Test User",
    "email": "test@example.com"
  }
}
```

#### Step 3: Send Money

**POST** `http://localhost:8000/api/transactions`

Headers:
```
Authorization: Bearer YOUR_TOKEN_HERE
Content-Type: application/json
Accept: application/json
```

Body:
```json
{
  "receiver_id": 2,
  "amount": 100.00
}
```

Success Response (201):
```json
{
  "message": "Transaction successful",
  "transaction": {
    "id": 1,
    "type": "sent",
    "sender": "Test User",
    "receiver": "John Doe",
    "amount": "100.00",
    "commission_fee": "1.50",
    "created_at": "2024-11-19T10:30:45.000000Z"
  }
}
```

Error Response (422):
```json
{
  "message": "Transaction failed",
  "error": "Insufficient balance."
}
```

#### Step 4: Search Users

**GET** `http://localhost:8000/api/users/search?query=john`

Headers:
```
Authorization: Bearer YOUR_TOKEN_HERE
Accept: application/json
```

Response:
```json
[
  {
    "id": 2,
    "name": "John Doe",
    "email": "john@example.com"
  }
]
```

---

## 📚 API Documentation

### Authentication

All API endpoints require Bearer token authentication.

**Get Token:** `POST /api/tokens/create`

### Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/tokens/create` | Generate authentication token |
| GET | `/api/transactions` | Get user transactions & balance |
| POST | `/api/transactions` | Send money to another user |
| GET | `/api/users/search?query={term}` | Search users by name/email/ID |

### Request Examples

**Send Money:**
```json
{
  "receiver_id": 2,
  "amount": 100.00
}
```

**Validation Rules:**
- `receiver_id`: Required, must exist, cannot be yourself
- `amount`: Required, minimum 0.01, maximum 999999.99

**Commission:** 1.5% of transferred amount  
**Example:** Send $100 → $1.50 commission → $101.50 total deducted

---

## 🏗 Architecture

### Backend Structure

```
app/
├── Events/
│   └── TransactionCreated.php          # Pusher broadcast event
├── Http/
│   ├── Controllers/Api/
│   │   ├── TransactionController.php   # Transaction endpoints
│   │   └── UserController.php          # User search
│   ├── Requests/
│   │   └── StoreTransactionRequest.php # Transaction validation
│   └── Resources/
│       ├── TransactionResource.php     # Single transaction response
│       └── TransactionCollection.php   # Transaction list response
├── Models/
│   ├── User.php                        # User model with balance
│   └── Transaction.php                 # Transaction model
└── Services/
    └── TransactionService.php          # Business logic & DB locking
```

### Database Schema

**users:**
- id, name, email, password, balance (decimal 15,2)

**transactions:**
- id, sender_id, receiver_id, amount, commission_fee, timestamps

### Key Features Implementation

**High Concurrency:**
- Row-level locking with `lockForUpdate()`
- Deadlock detection and retry (up to 3 attempts)
- Atomic database transactions

**Real-time Updates:**
- Pusher broadcasts `TransactionCreated` event
- Both sender and receiver get instant updates
- Private channels for security

**Security:**
- Laravel Sanctum for API authentication
- CSRF protection
- Input validation
- SQL injection prevention (Eloquent ORM)
- Password hashing (bcrypt)

---

## 🔧 Troubleshooting

### Issue: 401 Unauthorized on API

**Solution:**
1. Check token is included: `Authorization: Bearer YOUR_TOKEN`
2. Add domain to `.env`: `SANCTUM_STATEFUL_DOMAINS=localhost,127.0.0.1`
3. Clear cache: `php artisan config:clear`

### Issue: Pusher not working

**Solution:**
1. Verify Pusher credentials in `.env`
2. Ensure queue worker is running: `php artisan queue:work`
3. Rebuild frontend: `npm run build`
4. Check Pusher debug console at pusher.com

### Issue: Transactions not updating in real-time

**Solution:**
1. Make sure `php artisan queue:work` is running
2. Check browser console for "✅ Pusher connected"
3. Verify `QUEUE_CONNECTION=database` in `.env`

### Issue: CSRF Token Mismatch

**Solution:** Clear browser cookies and refresh page

---
