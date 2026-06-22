# Property Investment Platform (Laravel)

A full-featured Laravel-based property investment platform where users can register, invest in properties added by admin, and manage funds using integrated payment processing (GoCardless). The system supports wallet-based investing, profit distribution, and 1-year investment holding cycles.

---

## 🚀 Features

### 👤 User System
- User registration and authentication
- Secure user dashboard
- Bank account management (via GoCardless integration)
- Wallet balance system

### 🏢 Property Management (Admin)
- Admin can add and manage investment properties
- Define property details:
  - Investment amount
  - Expected ROI / profit percentage
  - Investment duration (fixed 1 year cycle)
- View all investors per property

### 💰 Investment System
- Users invest in listed properties
- Investment amount is deducted from user wallet
- Funds are locked for 1 year holding period
- After maturity:
  - Profit is calculated
  - Principal + profit is credited back to user

### 💳 Payments & Wallet (GoCardless Integration)
- Secure bank account linking via GoCardless
- Users can deposit funds into their wallet
- Wallet is used for investing in properties
- Automated transaction tracking

### 📊 Profit & Returns
- Fixed investment duration: 1 year
- End-of-term payout:
  - Original investment returned
  - Profit paid based on property performance rules
- Investment history tracking per user

---

## ⚙️ How It Works

1. User registers and logs in
2. User adds bank details via GoCardless
3. User deposits funds into platform wallet
4. Admin lists available properties for investment
5. User invests in a property (wallet balance deducted)
6. Funds are locked for 1 year
7. After maturity:
   - Profit is calculated
   - Funds + profit are released back to user wallet/account

---

## 🛠️ Tech Stack

- Laravel Framework
- MySQL Database
- GoCardless API (Bank payments)
- Blade Templates (Frontend)
- JavaScript (UI interactions)
- Bootstrap (UI styling)