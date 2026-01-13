# Adspy SaaS

A PHP MVC application for ad monitoring and analytics.

## Features
- User registration with legal consent and payment flow
- Dashboard with premium ad‑spy tools (access controlled by subscription)
- Stripe & PayPal integration for payments
- Dynamic background design and glass‑morphism UI
- Pricing plans with monthly, quarterly, and yearly options
- Admin panel for managing pages, pricing, and settings

## Installation
1. Clone the repository.
2. Run `composer install` to install dependencies (Stripe SDK, etc.).
3. Create a MySQL database and import the provided `adspy_db.sql` dump.
4. Update `config/config.php` with your DB credentials.
5. Set up a web server pointing to the `public` folder.
6. Configure Stripe/PayPal API keys in the `.env` or settings page.

## Usage
- Visit `/users/register` to create an account. You must accept the Terms of Service and Privacy Policy.
- After registration, you will be redirected to the checkout page if you selected a paid plan, otherwise to the pricing page.
- Paid users gain access to the dashboard and premium features.

## Contributing
Feel free to open issues or submit pull requests. Follow the existing coding style and run tests before submitting.

## License
This project is licensed under the MIT License.
