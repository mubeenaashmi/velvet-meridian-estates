# Velvet Meridian Estates

A full-stack real estate website developed using Laravel,
PHP, MySQL, Bootstrap and JavaScript. The website allows
users to explore property listings, filter properties by
type and location, and submit enquiries through a contact form.

This project was developed as a portfolio project to
demonstrate full-stack web development skills.

## Features

- Responsive website design
- Dynamic property listings from a MySQL database
- Dynamic featured properties on the homepage
- Property filtering by type and location
- Contact enquiry form
- Client-side and server-side form validation
- Database storage for customer enquiries
- Success notifications after form submission
- Database migrations and seeders
- Laravel MVC architecture

## Technologies Used

### Frontend

- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- Laravel Blade

### Backend

- PHP
- Laravel
- Eloquent ORM

### Database

- MySQL

### Development Tools

- Visual Studio Code
- XAMPP
- Git
- GitHub

## Website Screenshots

### Homepage

![Homepage](screenshots/home.png)

### Featured Properties

![Featured Properties](screenshots/featured-properties.png)

### Property Listings

![Property Listings](screenshots/properties.png)

### Property Filtering

![Property Filtering](screenshots/property-filter.png)

### About Us

![About Us](screenshots/about.png)

### Contact Page

![Contact Page](screenshots/contact.png)

### Successful Enquiry Submission

![Contact Success](screenshots/contact-success.png)

## Database

The application uses MySQL to store and manage property
listings and customer enquiries.

Main database tables:

- properties
- contacts

Laravel migrations are used to create the database
structure, and seeders are used to populate sample
property listings.

## Installation and Setup

### 1. Clone the repository

```bash
git clone https://github.com/mubeenaashmi/velvet-meridian-estates.git
```

### 2. Navigate to the project folder

```bash
cd velvet-meridian-estates
```

### 3. Install dependencies

```bash
composer install
```

### 4. Configure the environment

Create a `.env` file by copying `.env.example`.

Configure the MySQL database credentials in the `.env` file.

### 5. Generate the application key

```bash
php artisan key:generate
```

### 6. Run migrations and seeders

```bash
php artisan migrate --seed
```

### 7. Start the development server

```bash
php artisan serve
```

Open http://127.0.0.1:8000/index in your browser.

## Future Enhancements

- Individual property details page
- Admin authentication
- Admin dashboard
- Property management with CRUD operations
- Property image upload functionality
- Customer enquiry management
- Advanced property search and filtering
- Live website deployment

## Developer

Mubeena Ashmi

## Disclaimer

Velvet Meridian Estates is a fictional real estate company.
This website was created for educational and portfolio
demonstration purposes.