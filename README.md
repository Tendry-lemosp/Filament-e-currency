# E-currency

## Description

E-currency is a web-based application designed to manage multi-currency user accounts with real-time balance updates based on exchange rates. The platform provides a robust admin panel for managing currencies and accounts, as well as a user-facing dashboard to track balances across different currencies.

---

## 🚀 Features

### Admin Side
The administration panel is built with **Filament 5** and provides full CRUD management for:
- Users
- Accounts
- Currencies
- Exchange rates

This allows administrators to easily manage the entire financial ecosystem of the application.

### User Side
Users can:
- Register and log in securely
- Access a personal dashboard
- View their balances in:
  - Malagasy Ariary (MGA)
  - Euro (EUR)
  - US Dollar (USD)
- See balance updates in real time based on exchange rate changes

Real-time updates are handled using **Laravel Broadcasting with Reverb**, ensuring that currency conversions are always up to date.

---

## 🛠️ Technologies Used

- Laravel 12
- Filament 5
- Tailwind CSS
- MySQL / PostgreSQL
- Laravel Reverb (Broadcasting)
- Laravel Socialite
- Node.js & npm

---

## 📦 Installation

### Prerequisites
Make sure you have the following installed:
- PHP >= 8.1
- Composer
- Node.js & npm
- MySQL or PostgreSQL

### Installation Steps

1. **Clone the repository**

    ```bash
    git clone https://github.com/pierrestack/E-currency.git
    cd E-currency
    ```

2. **Install dependencies**

    ```bash
    composer install
    npm install && npm run build
    ```

3. **Configure the environment**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

    Modify the database connection variables in the `.env` file.

4. **Run migrations and seeders**

    ```bash
    php artisan migrate --seed
    ```

5. **Start the server**

    ```bash
    php artisan serve
    php artisan reverb:start
    npm run dev
    ```

    The application will be accessible at `http://127.0.0.1:8000`.


## Usage

-   Access the administration panel: `/admin`
-   Default administrator account:
    -   Email: `admin@example.com`
    -   Password: `Password2026!`
- Users can register and log in from the main interface.
- The user dashboard displays balances in multiple currencies.
- Exchange rate changes are reflected in real time without refreshing the page.


## Authors
**ANDRIANARIVO Pierre Emmanuel**

## Contributing

Contributions are welcome! Please submit a pull request for any improvements or corrections.
