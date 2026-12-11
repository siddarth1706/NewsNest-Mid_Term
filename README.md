# NewsNest

**Student Name:** H Siddarth Raju  
**Register Number:** 24UG00353  

## About the Project

NewsNest is a simple news website built using PHP, MySQL, HTML, and Bootstrap 5. The idea behind this project is to make a clean and easy-to-use platform where readers can browse news stories by category or search for topics, and an admin can log in to publish, update, or remove articles.

## Technologies Used

- **HTML & Bootstrap 5:** For page structure, responsive layout, cards, forms, tables, and the navigation bar.
- **PHP:** For handling pages, user login sessions, search, and form submissions.
- **MySQL:** For storing user accounts and news articles in the database.

## Project Files

- `config.php` - Connects the website to the MySQL database (`newssphere`) and starts the PHP session.
- `database.sql` - Contains the SQL commands to create the `newssphere` database along with the `users` and `articles` tables.
- `header.php` - Holds the top navigation bar, search box, and category links.
- `index.php` - The home page that displays the latest news articles.
- `article.php` - Displays the full story when a reader clicks on an article.
- `category.php` - Filters and shows articles from a chosen category (World, Politics, Technology, Business, Sports, or Entertainment).
- `search.php` - Searches articles by title, content, or category.
- `register.php` - Allows a new admin to create an account.
- `login.php` - Allows an admin to log in to the dashboard.
- `logout.php` - Logs the admin out and clears the session.
- `manage.php` - The admin dashboard listing all published articles with edit and delete options.
- `add.php` - A form for publishing a new news article.
- `edit.php` - A form for updating an existing article.
- `delete.php` - Deletes a selected article from the database.

## How to Run the Project

1. Copy the `NewsNest` folder into your XAMPP `htdocs` directory (`C:\xampp\htdocs\NewsNest`).
2. Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin/` in your browser and import `database.sql` to create the `newssphere` database and tables.
4. Open `http://localhost/NewsNest/` in your browser to view the website.
5. Go to `http://localhost/NewsNest/register.php` to create an admin account, then log in through `http://localhost/NewsNest/login.php` to start adding news articles.
