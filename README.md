# BICS 2305 – WEB APPLICATION DEVELOPMENT

# GROUP PROJECT REPORT

## STUDENT PERSONAL EXPENSE TRACKER
### (IIUM STUDENT EXPENSE TRACKER)

**Section:** 1  
**Group:** CSSisters  
**Lecturer:** Najhan bin Muhammad Ibrahim

### Group Members

| No. | Full Name | Matric Number |
|---|---|---|
| 1 | ASNIMAA SURUURI BINTI MD TAJUDIN | 2320288 |
| 2 | NUR NISA SYA'IRAH BINTI SUBKI LATIF | 2424880 |
| 3 | RAHMAH ZAHRA URFA | 2411820 |

---

# TABLE OF CONTENTS

- [1.0 Introduction](#10-introduction)
- [1.1 Problem Description](#11-problem-description)
- [1.2 Project Objectives](#12-project-objectives)
- [1.3 Project Scope](#13-project-scope)
- [1.4 Project Constraints](#14-project-constraints)
- [1.5 Project Stages (Milestones)](#15-project-stages-milestones)
- [1.6 System Requirements and Technologies](#16-system-requirements-and-technologies)
- [1.7 System Implementation](#17-system-implementation)
- [1.8 System Features](#18-system-features)
- [1.9 Testing](#19-testing)
- [2.0 Significance of the Project](#20-significance-of-the-project)
- [2.1 Summary](#21-summary)
- [2.2 References](#22-references)

---

# 1.0 INTRODUCTION

The Student Personal Expense Tracker, also known as the IIUM Student Expense Tracker, is a web-based application developed by Group CSSisters for students at the International Islamic University Malaysia (IIUM).

The main purpose of this application is to help students manage their personal finances by recording daily expenses, organising spending into different categories, and monitoring their monthly budgets. It provides a convenient platform for students to keep track of their spending instead of relying on manual records or remembering their expenses.

The system includes several features, such as user registration and login, a dashboard displaying expense summaries, expense management (add, view, edit, and delete), and search and filter functions. It also provides monthly budget tracking to help students monitor their spending and remaining balance. In addition, the Saving Tips page provides useful information and guidance to encourage better financial habits.

The application is developed using Laravel 12, PHP, Blade, Tailwind CSS, and a relational database. Through this project, the team aims to provide a simple and user-friendly solution that supports IIUM students in managing their daily expenses and developing better budgeting habits.

# 1.1 PROBLEM DESCRIPTION

## 1.1.1 Background of the Problem

Managing personal finances is an important skill for university students. During their studies, students need to manage their money to cover various daily expenses such as food, transportation, education, accommodation, and personal needs. Most students depend on monthly allowances, scholarships, or financial support from their families. Therefore, managing their money wisely is important to ensure that they have enough funds throughout the semester.

However, some students may find it difficult to keep track of their daily spending. They may forget to record small purchases, have difficulty identifying where their money goes, or spend more than their planned budget. Without proper expense records, students may struggle to understand their spending habits and control unnecessary expenses.

Although students can use notebooks or basic applications to record their expenses, these methods may not provide an organized way to categorize expenses, monitor monthly budgets, and view spending summaries in one place.

Therefore, the Student Personal Expense Tracker is proposed as a web-based application specifically designed for IIUM students. The system provides a convenient platform for recording daily expenses, organizing spending into categories, monitoring monthly budgets, and viewing financial summaries. It also aims to provide saving tips to encourage students to develop better financial habits.

Through this application, students can become more aware of their spending patterns, make better financial decisions, and manage their limited financial resources more effectively.

## 1.1.2 Problem Statement

University students often face challenges in managing their personal finances due to limited financial resources and different daily expenses. Without a proper system to monitor their spending, students may find it difficult to understand their financial situation and control their expenses.

The main problems identified are:

1. Difficulty in Tracking Daily Expenses

Students may forget to record their daily expenses, especially when making small purchases. This makes it difficult for them to know how much money they have spent.

2. Lack of Proper Budget Monitoring

Some students do not have a clear way to monitor their monthly budgets. As a result, they may spend more than planned and have insufficient money for the remaining days of the month.

3. Unorganized Expense Records

Recording expenses manually can be time-consuming and difficult to manage. Students may struggle to organize their transactions according to different categories.

4. Lack of Financial Awareness

Some students may not have enough knowledge about saving money and managing their spending habits. Without proper guidance, they may find it difficult to make better financial decisions.

5. Difficulty in Reviewing Spending Patterns

Students may find it difficult to identify which categories consume most of their money without a clear spending summary. This makes it harder for them to recognize unnecessary expenses and plan their future spending.

Therefore, the Student Personal Expense Tracker is developed to address these problems by providing a centralized platform for recording expenses, monitoring monthly budgets, organizing transactions, and accessing useful saving tips.

# 1.2 PROJECT OBJECTIVES

The objectives of this project are:

1. To develop a web-based application that allows students to record, view, edit, and delete their daily expenses.
2. To organize expenses into categories such as Food, Transportation, Education, and Personal Needs.
3. To provide search and filtering functions to make expense records easier to manage.
4. To calculate monthly expenses, remaining balances, and budget usage.
5. To provide saving tips and financial guidance to encourage better money management habits.

# 1.3 PROJECT SCOPE

## 1.3.1 Scope

The system includes the following functions:

- User registration, login, and logout.
- Dashboard displaying expense summaries.
- Adding, viewing, editing, and deleting expense records.
- Categorizing expenses.
- Searching and filtering expenses by name, category, and date.
- Setting and monitoring monthly budgets.
- Providing a Saving Tips page with financial guidance.

Advanced banking API integration and live multi-currency exchange features are not included in this project.

## 1.3.2 Target Users

The main target users are:

- Undergraduate students at IIUM.
- Postgraduate students at IIUM.
- Students who want to monitor their daily spending and monthly allowance.

The application is particularly useful for students who need a simple way to manage expenses during their studies.

## 1.3.3 Specific Platform

The application is developed as a web-based system that can be accessed through a web browser.

The development tools include Laravel 12, PHP, Composer, Node.js, npm, Vite, SQL, Visual Studio Code, Git, and GitHub.

# 1.4 PROJECT CONSTRAINTS

Several constraints were identified during the development process:

**Time Constraints**

The project must be completed within the limited time provided for the course, including development, testing, and final presentation.

**Team Coordination**

The project involves three group members who need to coordinate their tasks and development schedules.

**Development Environment**

Different computer environments and software configurations may cause issues during installation, development, and testing.

# 1.5 PROJECT STAGES (MILESTONES)

| Stage | Main Deliverables | Target |
|---|---|---|
| Stage 1 | Project proposal, UI mock-ups, ERD, sequence diagram, repository setup, and README | Week 10 |
| Stage 2 | Laravel setup, database migrations, authentication, and expense CRUD | Week 11 |
| Stage 3 | Dashboard, budget tracking, and Saving Tips page | Week 12 |
| Stage 4 | Branch merging, testing, final README, and project demonstration | Week 12–13 |

# 1.6 SYSTEM REQUIREMENTS AND TECHNOLOGIES

The following technologies and tools are used in the development of the system:

| Technology / Tool | Purpose |
|---|---|
| Laravel 12 | Web application framework |
| PHP | Backend programming language |
| Blade | Creating web page layouts |
| Tailwind CSS | User interface styling |
| SQL Database | Storing user and expense records |
| Composer | Managing PHP dependencies |
| Node.js and npm | Managing frontend dependencies |
| Vite | Frontend asset building |
| Visual Studio Code | Development environment |
| Git and GitHub | Version control and team collaboration |

# 1.7 SYSTEM IMPLEMENTATION

The system is implemented as a web application using the Laravel framework.

The development process includes setting up the Laravel project, creating database migrations and models, developing controllers, designing user interfaces, and connecting the system functions to the database.

GitHub is used to manage the source code and support collaboration among the three group members.

## 1.7.1 Database Design (ERD)

The database has four main tables. The `users` table comes from the Laravel Livewire starter kit, while `categories`, `expenses` and `budgets` are created with Laravel migrations. The 5 expense categories are loaded by `CategorySeeder`.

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

## 1.7.2 Sequence Diagram

The diagram below shows how a logged-in IIUM student interacts with the system when recording a new expense and viewing the Saving Tips (`/tips`) page using the Laravel MVC flow.

```mermaid
sequenceDiagram
    actor Student
    participant Browser
    participant Route as Laravel Routes (web.php)
    participant Controller as ExpenseController / View
    participant DB as SQL Database

    Note over Student,DB: Flow 1: Add a New Expense
    Student->>Browser: Fill in expense form & click Save
    Browser->>Route: POST /expenses
    Route->>Controller: Validate input & store()
    Controller->>DB: INSERT into expenses table
    DB-->>Controller: Expense saved
    Controller-->>Browser: Redirect to Dashboard / My Expenses
    Browser-->>Student: Display updated expense list & budget

    Note over Student,DB: Flow 2: View Saving Tips & Media (/tips)
    Student->>Browser: Click "Saving Tips" in sidebar
    Browser->>Route: GET /tips (auth middleware)
    Route->>Controller: Return tips.blade.php view
    Controller-->>Browser: Render 50/30/20 banner, habits & video
    Browser-->>Student: Display Saving Tips page
```

## 1.7.3 Running the Project

After cloning the repository, run:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install
npm run dev
php artisan serve
```

Set the `DB_` lines in `.env` to your local MySQL database before running `php artisan migrate`. `php artisan db:seed` loads the 5 expense categories; without it, the Category dropdown on the Add Expense page is empty.

# 1.8 SYSTEM FEATURES

The main features of the Student Personal Expense Tracker include:

**1. User Authentication**

Allows users to register, log in, and log out securely.

**2. Dashboard**

Displays an overview of expenses, monthly spending, budget information, and recent transactions.

**3. Expense Management**

Allows users to add, view, edit, and delete their expense records.

**4. Expense Categories**

Organizes expenses into Food, Transportation, Education, Personal, and Others. The categories are stored in the `categories` table and loaded by `CategorySeeder`.

**5. Search and Filter**

Allows users to search and filter expense records by expense name, category, and date.

**6. Monthly Budget Tracking**

Allows users to set a monthly budget and monitor their spending, remaining balance, and budget usage.

**7. Saving Tips and Media**

Provides financial guidance, saving habits, a 50/30/20 budgeting guide, and educational media to encourage responsible spending.

# 1.9 TESTING

Testing is an important part of the development process to ensure that the system functions correctly.

The main functions to be tested include:

- User registration and login.
- Adding new expense records.
- Viewing expense records.
- Editing existing expense records.
- Deleting expense records.
- Searching and filtering expenses.
- Setting and calculating monthly budgets.
- Displaying dashboard summaries.
- Accessing the Saving Tips page.

Testing results and any identified issues should be recorded and reviewed before the final demonstration.

# 2.0 SIGNIFICANCE OF THE PROJECT

### 2.0.1 IIUM Students

The Student Personal Expense Tracker helps IIUM students manage their personal finances more effectively. It allows students to record their daily expenses, monitor their monthly spending, and keep track of their remaining budget. This helps them identify unnecessary expenses, control their spending habits, and manage their monthly allowances wisely.

### 2.0.2 Group Members (CSSisters)

This project provides valuable hands-on experience for the group members in developing a web-based application. Throughout the development process, the members gain practical knowledge of Laravel programming, database management, user interface design, and system development. In addition, working together using Git and GitHub improves teamwork, communication, and collaboration skills.

### 2.0.3 Course Learning

This project allows the group members to apply the knowledge and skills learned in the Web Application Development course. It demonstrates how programming concepts, database operations, and user interface design can be integrated to develop a functional web-based application. It also provides a better understanding of the application development process, from planning and designing to implementation and testing.

# 2.1 SUMMARY

In conclusion, the Student Personal Expense Tracker is a web-based application developed to help students at the International Islamic University Malaysia (IIUM) manage their personal finances more effectively. The system provides useful features such as user authentication, expense management, expense categorization, search and 
filter functions, monthly budget tracking, and a Saving Tips page.

Through this application, students can record their daily expenses, monitor their monthly spending, and understand their financial habits more clearly. The system also encourages students to plan their budgets, reduce unnecessary spending, and develop better saving habits.

Throughout this project, the group members gained valuable experience in developing a web application using Laravel 12, PHP, Blade, Tailwind CSS, and SQL. The project also improved the group's technical knowledge, problem-solving abilities, and teamwork skills through the use of Git and GitHub.

Overall, the Student Personal Expense Tracker aims to provide a simple and convenient solution for IIUM students to manage their daily expenses and make better financial decisions.

# 2.2 REFERENCES

1. CSSisters. (2026). *Student Personal Expense Tracker – Group Project Proposal*. BICS 2305 Web Application Development.
3. Laravel. (2026). *Laravel 12.x Documentation*. https://laravel.com/docs
4. GitHub. (2026). *IIUM Student Expense Tracker Repository*. https://github.com/nisacomey/iium-Student-expense-tracker
