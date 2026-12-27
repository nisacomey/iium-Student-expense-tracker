# Student Personal Expense Tracker

A web-based personal expense tracking system designed to help International Islamic University Malaysia (IIUM) students manage their daily expenses, monitor their spending habits, and plan their monthly budgets.

---

## Prepared By – Group Members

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

## 5. Expense Categories

The system supports expense categorization to help students organize their spending, including:

- Food
- Transportation
- Education
- Personal Needs

## 6. Technologies Used

The project uses the following technologies and development tools:

- **Backend Framework:** Laravel 12
- **Programming Language:** PHP
- **Frontend:** Blade, Livewire, Tailwind CSS
- **Database:** Configured relational database
- **Development Environment:** Visual Studio Code
- **Dependency Management:** Composer and npm
- **Version Control:** Git and GitHub

## 7. System Requirements

Before running the project, ensure that the following tools are installed:

- PHP 8.2 or later
- Composer
- Node.js and npm
- A supported database
- Laravel-compatible development environment

## 8. Installation and Setup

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

### Step 7: Run Database Migrations

```bash
php artisan migrate
```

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

## 9. Project Purpose and Expected Outcome

This project aims to encourage better financial awareness and responsible spending 
among IIUM students.

Through an organized expense tracking and budgeting platform, students can monitor
their financial activities, understand their spending habits, and develop better
financial management practices.

The expected outcome is a user-friendly system that supports students in managing their personal finances more effectively.

## 10. GitHub Repository

**Project Repository:**

https://github.com/nisacomey/iium-Student-expense-tracker


**Developed as a group academic project at the International Islamic University Malaysia (IIUM).**
