<<<<<<< HEAD
# Book_Author_Management_System
=======
# Book and Author Management System

This project is a simple Laravel REST API built to manage Authors and their Books. It was developed as part of a backend assignment, focusing on clean code, proper relationships, and request validation.

---

## Features

* CRUD operations for Authors
* CRUD operations for Books
* One-to-Many relationship (one Author can have many Books)
* Request validation using Laravel
* JSON-based API responses

---

## Tech Stack

* PHP 8.2+
* Laravel 12
* MySQL (can also be configured with SQLite)
* Postman for API testing

---

## Project Structure

* app/Http/Controllers : API controllers
* app/Models : Eloquent models
* routes/api.php : API routes
* database/migrations : Database migrations

---

## Setup Instructions

1. Clone the repository

   git clone <your-git-repo-url>
   cd book-author-system

2. Install PHP dependencies

   composer install

3. Create environment file

   cp .env.example .env

4. Configure database in .env

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=book_author_db
   DB_USERNAME=root
   DB_PASSWORD=

5. Generate application key

   php artisan key:generate

6. Run database migrations

   php artisan migrate

7. Start the development server

   php artisan serve

The application will be available at:
[http://127.0.0.1:8000]

---

## API Endpoints

### Authors

* GET /api/authors : List all authors
* POST /api/authors : Create a new author
* GET /api/authors/{id} : Get a single author with books
* PUT /api/authors/{id} : Update an author (partial updates supported)
* DELETE /api/authors/{id} : Delete an author

### Books

* GET /api/books : List all books
* POST /api/books : Create a new book
* GET /api/books/{id} : Get book details
* PUT /api/books/{id} : Update a book
* DELETE /api/books/{id} : Delete a book

---

## API Testing

* Use Postman Desktop Agent for local testing
* Required headers:

  Accept: application/json
  Content-Type: application/json

Example request body for creating an author:

{
"name": "Rama",
"email": "[rama@gmail.com](mailto:rama@gmail.com)"
}

---

## Validation Notes

* Required fields are validated using Laravel request validation
* Invalid requests return HTTP 422 with validation error messages
* Update APIs support partial updates using sometimes|required rules

---

## Notes

* The .env file is not committed for security reasons
* Database data is not included; only migrations are provided
* The focus of this project is backend functionality and clean code

---

## Author

Sushmitha Sriram

---

This project is created for assignment and evaluation purposes.
>>>>>>> 349e1e5 (Book & Author Management System)
