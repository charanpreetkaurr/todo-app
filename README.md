# Laravel To-Do Application

This is a simple To-Do management application built using Laravel.  
The project demonstrates authentication, CRUD operations, validation, authorization, and clean Laravel practices.


## Features

### Authentication
- User registration
- Login and logout
- Password reset
- Implemented using Laravel Breeze

### To-Do Management
- Create a to-do with title, description, status, and due date
- View all to-dos for the logged-in user
- Edit and update existing to-dos
- Delete to-dos (soft delete)

### Validation & Security
- Input validation using Form Request classes
- Authorization using TodoPolicy
- Users can access only their own to-dos
- All to-do routes are protected by authentication middleware

### Filtering & Sorting
- Filter to-dos by status (All, Pending, Completed)
- Sort to-dos by latest or due date

### Testing
- Feature tests for to-do CRUD operations
- Security tests to ensure users cannot access other users’ data


## Technology Used
- Laravel
- Laravel Breeze
- Blade Templates
- Tailwind CSS
- MySQL / SQLite
- PHPUnit (Feature Tests)


## How to Run the Project

### Step 1: Clone the Repository
```bash
git clone https://github.com/charanpreetkaurr/todo-app.git
cd todo-app
