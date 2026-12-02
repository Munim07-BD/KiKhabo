# KiKhabo

KiKhabo is a restaurant review website built with PHP and MySQL. Visitors can browse restaurants, read reviews and see a Top 10 chart of the best-rated places. Registered users can write reviews, and an admin panel is used to manage restaurants, users and reviews.

![KiKhabo landing page](images/landingpage.png)

## Features

**For visitors and users**
- Browse restaurants with their location, food, decoration, tags and price
- Read reviews from other users
- Top 10 Charts: restaurants ranked by their average rating from approved reviews
- Register and log in
- Write a review with a rating (reviews stay pending until an admin approves them)
- Blog and Contact Us pages

**For admins**
- Separate admin login
- Dashboard showing totals and recent activity
- Add, edit and delete restaurants
- Add, edit and delete users
- Approve or manage submitted reviews

## Built with

- PHP (mysqli)
- MySQL / MariaDB
- Bootstrap 5, Bootstrap Icons and Google Fonts (loaded from CDNs)
- XAMPP for local development

## Getting started

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Clone this repository into XAMPP's `htdocs` folder:
   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/Munim07-BD/KiKhabo.git kikhabo
   ```
3. Open phpMyAdmin (http://localhost/phpmyadmin) and create a database named `kikhabo`.
4. Create the tables listed under [Database](#database) below.
5. Check the connection settings in `admin/inc/db_config.php`:
   ```php
   $hname = 'localhost:3307';  // change to 'localhost' if MySQL runs on the default port 3306
   $uname = 'root';
   $pass  = '';
   $db    = 'kikhabo';
   ```
6. Open http://localhost/kikhabo in your browser. The admin panel is at http://localhost/kikhabo/admin.

## Database

The database file is not included in this repository. The code expects a database named `kikhabo` with these tables:

| Table | Purpose | Main columns |
| --- | --- | --- |
| `users` | Registered users | `user_id`, `full_name`, `email`, `phone`, `address`, `pincode`, `dob`, `password` (hashed) |
| `restaurants` | Restaurant listings | `restaurant_id`, `r_name`, `location`, `food`, `decoration`, `tags`, `price`, `rating`, `image` |
| `reviews` | User reviews | `id`, `restaurant_id`, `user_id`, `rating`, `review`, `review_date`, `status` (`pending` / `approved`) |
| `admin_cred` | Admin accounts | `admin_name`, `admin_pass` |
| `activity_log` | Recent actions shown on the admin dashboard | `id`, ... |

To log in to the admin panel, add a row to `admin_cred` with your chosen admin name and password.

## Project structure

```
kikhabo/
├── index.php            Home page
├── Restaurants.php      Restaurant listings
├── review.php           Reviews
├── writeareview.php     Review form
├── submit_review.php    Saves a submitted review
├── topcharts.php        Top 10 restaurants
├── blog.php, contact.php
├── login.php, register.php, ui.php   User accounts
├── inc/                 Shared header, footer and CSS/JS links
├── css/                 Site styles
├── images/              Logo, backgrounds and carousel images
└── admin/               Admin panel
    ├── index.php        Admin login
    ├── dashboard.php
    ├── restaurants.php, add/edit/delete_restaurant.php
    ├── add/edit/delete_user.php
    ├── review.php
    └── inc/             Database config and shared helpers
```

## Note

This is a learning project meant to run locally. Before putting it on a public server, set a database password, store admin passwords hashed, and switch the remaining raw SQL queries to prepared statements.
