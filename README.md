# Student Personal Expense Tracker

A web-based personal expense tracking system designed to help International Islamic University Malaysia (IIUM) students manage their daily expenses, monitor their spending habits, and plan their monthly budgets.

---

## Prepared By – CSS Sisters

| No. | Name | Matric Number |
|---|---|---|
| 1. | ASNIMAA SURUURI BINTI MD TAJUDIN | 2320288 |
| 2. | NUR NISA SYA'IRAH BINTI SUBKI LATIF | 2424880 |
| 3. | RAHMAH ZAHRA URFA | 2411820 |

**Institution:** International Islamic University Malaysia (IIUM)

---

## 1. Project Overview

Managing personal finances is an important skill for university students, especially when they need to balance their daily expenses with limited financial resources.

The Student Personal Expense Tracker is developed to provide IIUM students with a convenient and organized platform to record, categorize, and monitor their personal expenses.

The system helps students understand their spending patterns, manage monthly budgets, and make better financial decisions.

## 2. Project Objectives

The objectives of this project are:

- To provide a convenient platform for IIUM students to record their daily expenses.
- To help students categorize and monitor their spending.
- To enable students to manage their monthly budgets.
- To provide expense summaries to support better financial planning.
- To encourage responsible spending and improve financial awareness among students.

## 3. Target Users

The primary target users are students of the International Islamic University Malaysia (IIUM).

The system is designed for students who want to manage their personal finances, track daily expenses, and monitor their monthly budgets more effectively.

## 4. System Features

### 4.1 Developed Features

The following features have been implemented in the current system:

1. **User Authentication**
   - User registration and login.
   - Secure access to personal expense records.

2. **Dashboard**
   - Displays total expenses.
   - Shows monthly spending summaries.
   - Displays monthly budget information.
   - Shows recent expense records and spending visualizations.

3. **Add Expense**
   - Allows users to record new expenses.
   - Includes expense name, amount, category, date, and description.

4. **View Expenses**
   - Displays recorded expense information.

5. **Edit Expense**
   - Allows users to update existing expense records.

6. **Delete Expense**
   - Allows users to remove unwanted expense records.

7. **Search and Filter**
   - Search expenses by name.
   - Filter expenses by category and date.

8. **Monthly Budget Management**
   - Allows users to set a monthly budget.
   - Displays total monthly expenses and remaining balance.
   - Shows budget usage progress.

9. **Media and Saving Tips**
   - Dedicated `/tips` page accessible from the sidebar navigation.
   - Displays practical student saving habits, a 50/30/20 budget guide banner (`public/images/tips-banner.jpeg`), and an embedded budgeting video.

### 4.2 Planned Features / Group Development

The following features are part of the wider project scope and are subject to development and integration:

- Media and Saving Tips Page.
- Financial education resources and budgeting videos.
- Saving tips, including the 50/30/20 budgeting rule.
- Additional financial analytics and visualizations.

### 4.3 Contribution & Media Notes (Saving Tips)
- **Route & View:** Added the authenticated `/tips` route in `routes/web.php` and the Blade view at `resources/views/tips.blade.php`.
- **Navigation:** Linked **Saving Tips** in `resources/views/components/layouts/app/sidebar.blade.php`.
- **Assets:** Added `public/images/tips-banner.jpeg` and an embedded YouTube budgeting guide.

### 4.4 Contribution Notes (Database, Categories & Relationships)
- **Migrations:** Added `create_categories_table` and `update_expenses_table_add_category_id`, which replaces the old text `category` column in `expenses` with a `category_id` foreign key.
- **Model & Seeder:** Added the `Category` model and `CategorySeeder`, which loads the 5 fixed categories. `DatabaseSeeder` now calls `CategorySeeder`.
- **Relationships:** `User` hasMany `Expense` and `Budget`; `Category` hasMany `Expense`; `Expense` belongsTo `User` and `Category`; `Budget` belongsTo `User`.
- **Expense CRUD:** Updated `ExpenseController` and the Add, Edit and My Expenses views to load categories from the database and validate `category_id`. Updated the Dashboard category summary to join the `categories` table.

## 5. Expense Categories

The system supports expense categorization to help students organize their spending. The categories are stored in the `categories` table and loaded by `CategorySeeder`:

- Food
- Transportation
- Education
- Personal
- Others

## 6. Database Design (ERD)

The database has four main tables. The `users` table comes from the Laravel Livewire starter kit; `categories`, `expenses` and `budgets` are created with Laravel migrations.

```mermaid
erDiagram
    USERS ||--o{ EXPENSES : records
    USERS ||--o{ BUDGETS : sets
    CATEGORIES ||--o{ EXPENSES : groups

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES {
        bigint id PK
        string name UK
        timestamp created_at
        timestamp updated_at
    }

    EXPENSES {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        string expense_name
        decimal amount
        date expense_date
        text description
        timestamp created_at
        timestamp updated_at
    }

    BUDGETS {
        bigint id PK
        bigint user_id FK
        decimal amount
        tinyint month
        smallint year
        timestamp created_at
        timestamp updated_at
    }
```

| Relationship | Type | Meaning |
|---|---|---|
| `users` → `expenses` | One-to-Many | One student records many expenses; each expense belongs to one student. |
| `users` → `budgets` | One-to-Many | One student sets one budget per month (`user_id` + `month` + `year` is unique). |
| `categories` → `expenses` | One-to-Many | One category groups many expenses; each expense has one category. |

Each student can only view and change their own expenses and budgets.

## 7. Technologies Used

The project uses the following technologies and development tools:

- **Backend Framework:** Laravel 12
- **Programming Language:** PHP
- **Frontend:** Blade, Livewire, Tailwind CSS
- **Database:** Configured relational database
- **Development Environment:** Visual Studio Code
- **Dependency Management:** Composer and npm
- **Version Control:** Git and GitHub

## 8. System Requirements

Before running the project, ensure that the following tools are installed:

- PHP 8.2 or later
- Composer
- Node.js and npm
- A supported database
- Laravel-compatible development environment

## 9. Installation and Setup

Follow the steps below to run the project locally.

### Step 1: Clone the Repository

```bash
git clone https://github.com/nisacomey/iium-Student-expense-tracker.git
```

### Step 2: Navigate to the Project Folder

```bash
cd iium-Student-expense-tracker
```

### Step 3: Install PHP Dependencies

```bash
composer install
```

### Step 4: Create the Environment File

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### Step 5: Generate the Application Key

```bash
php artisan key:generate
```

### Step 6: Configure the Database

Update the database configuration in the `.env` file according to your local database setup.

### Step 7: Run Database Migrations and Load the Categories

```bash
php artisan migrate
php artisan db:seed
```

`db:seed` loads the 5 expense categories. Without it, the Category dropdown on the Add Expense page is empty.

### Step 8: Install Frontend Dependencies

```bash
npm install
```
If Windows PowerShell blocks `npm.ps1`, run `npm.cmd install` instead.

### Step 9: Run the Application

```bash
composer run dev
```

Open the application in your browser:

`http://localhost:8000`

## 10. Project Purpose and Expected Outcome

This project aims to encourage better financial awareness and responsible spending 
among IIUM students.

Through an organized expense tracking and budgeting platform, students can monitor
their financial activities, understand their spending habits, and develop better
financial management practices.

The expected outcome is a user-friendly system that supports students in managing their personal finances more effectively.

## 11. GitHub Repository

**Project Repository:**

https://github.com/nisacomey/iium-Student-expense-tracker


## 12. References

- Laravel. (n.d.-a). *Laravel 12.x documentation*. Retrieved December 29, 2026, from https://laravel.com/docs/12.x
- Laravel. (n.d.-b). *Livewire starter kit*. Retrieved December 29, 2026, from https://laravel.com/docs/12.x/starter-kits
- Oracle. (n.d.). *MySQL 8.0 reference manual*. Retrieved December 29, 2026, from https://dev.mysql.com/doc/refman/8.0/en/
- The PHP Group. (n.d.). *PHP manual*. Retrieved December 29, 2026, from https://www.php.net/manual/en/
- Stauffer, M. (2017). *Laravel: Up and running*. O'Reilly Media.
- Welling, L., & Thomson, L. (2016). *PHP and MySQL web development* (5th ed.). Sams Publishing.

**Developed as a group academic project at the International Islamic University Malaysia (IIUM).**
