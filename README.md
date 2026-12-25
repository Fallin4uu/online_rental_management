# Project Title: Online Rental Management System

## Run it

1. Install [XAMPP](https://www.apachefriends.org) with PHP 8.2 or newer and start Apache and MySQL.
2. Copy this folder into `C:\xampp\htdocs\`.
3. Open http://localhost/phpmyadmin, choose Import and import `database.sql`. It creates the `rental_db` database with demo data. An older `logindb` database is not touched.
4. Open http://localhost/online_rental_management/.

Demo accounts, all with the password `password123`: `admin`, `owner` and `renter`. Delete them before putting the site online.

Emails are off until you set the environment variable `MAIL_FROM` to a sender address and configure mail in `php.ini`. Booking requests and answers always appear on the Rentals page. To use another database server, set `DB_HOST`, `DB_USER`, `DB_PASSWORD` and `DB_NAME`.

GitHub Pages can show only the HTML pages. Login, search and bookings need a PHP server.

## Project report

Introduction
This project report shows the development of an Online Rental Management System, a web application designed to help the renting process for different items like properties, cars, bikes etc. The system enables owners to list their items and prospective renters to search, view and book rentals seamlessly. The platform is built using HTML, CSS, JavaScript, PHP, and SQL, hosted locally using XAMPP server.
Objectives
1.	Provide a user-friendly interface for owners and renters.
2.	Simplify rental listing and search functionalities.
3.	Ensure secure storage and retrieval of user and property data.
4.	Facilitate communication between owners and renters.
Tools and Technologies Used
•	Frontend: HTML, CSS, JavaScript
•	Backend: PHP
•	Database: MySQL
•	Server: XAMPP (Apache, MySQL, PHP, Perl)
Features
1. User Management
•	User Registration and Login for both renters and property owners.
•	Session management using PHP.
2. Property Listings
•	Property owners can add, update, and delete property listings.
•	Upload images and detailed descriptions for each property.
3. Search and Filter
•	Search bar for renters to find properties based on location, price, and type.
•	Filters for advanced property search.
4. Booking System
•	Renters can book properties directly through the website.
•	Booking confirmation and email notifications.
5. Admin Panel
•	Admin user can manage users and property listings.
•	View and approve property listings before publishing.
Database Design
The database is designed with the following primary tables:
1.	login
	Columns: id, username, firstname, lastname, email, password, role.
2.	listings 
	Columns: id, username, title, category, location, description, price, price_per, status, time.
3.	Img_multiple
	Columns: id, listing_id, username, img_url.
4.	bookings
	Columns: id, listing_id, username, start_date, end_date, total, note, status, time.
5.	messages and subscribers
	Messages from the contact form and newsletter addresses.
Implementation
Frontend
•	HTML: Used for structuring the web pages.
•	CSS: Styled the website to provide an appealing user interface.
•	JavaScript: Enabled dynamic interactions such as form validation and interactive filters.
Backend
•	PHP: Handled server-side logic such as user authentication, property management, and booking processing.
•	SQL: Managed the storage and retrieval of data.
Hosting
•	The application was hosted locally using the XAMPP server.
•	The MySQL database was accessed and managed via phpMyAdmin.
Challenges and Solutions
1.	Challenge: Ensuring secure user authentication.
o	Solution: Implemented password hashing using PHP's password_hash() function.
2.	Challenge: Managing image uploads for property listings.
o	Solution: Stored image files in a dedicated folder and saved the file paths in the database.
3.	Challenge: Designing a responsive UI.
o	Solution: Used CSS media queries to ensure compatibility with various screen sizes.
Testing and Debugging
•	Performed functionality testing for all major features.
•	Conducted user testing with a small group to gather feedback.
•	Debugged issues related to database connections and form submissions.
Future Enhancements
1.	Integration with payment gateways for online rent payments.
2.	Adding reviews and ratings for properties.
3.	Implementing a mobile app for better accessibility.
4.	Further add owner-renter communication method.
Conclusion
The Online Rental Management System successfully helps with the rental process making it easier for owners and renters to connect. By making a combination of modern web technologies and a database system, the platform provides a reliable and efficient solution for rental management.
