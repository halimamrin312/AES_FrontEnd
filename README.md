# AES SMAN 16 PKU
## Automated Essay Scoring System

This is an Automated Essay Scoring (AES) system developed for SMAN 16 PKU. It allows teachers to manage question banks, publish exams, and automatically grade student essay responses using AI.

### Features

- **Bank Soal**: Manage and organize essay questions.
- **Publish Soal**: Create and distribute exam tokens to students.
- **Manajemen Jawaban**: View and manage student submissions.
- **Evaluasi AI**: Evaluate AI scoring performance against human annotations (RMSE/MAE).
- **Branded Dashboard**: Tailored interface for SMAN 16 PKU.

### Tech Stack

- **Backend**: Laravel 11+ (PHP)
- **Frontend**: Blade, JavaScript (Vite), TailwindCSS
- **Database**: MySQL/PostgreSQL

---

### Setup Guide for New Devices

If you are cloning this repository for the first time, follow these steps to get it running:

#### 1. Clone the Repository
```bash
git clone https://github.com/halimamrin312/AES_FrontEnd.git
cd AES_FrontEnd
```

#### 2. Install Dependencies
Install both PHP and JavaScript dependencies:
```bash
# Install PHP dependencies
composer install

# Install JS dependencies
npm install
```

#### 3. Environment Setup
Copy the example environment file and generate a unique application key:
```bash
cp .env.example .env
php artisan key:generate
```

#### 4. Database Configuration
1.  Create a new database in your local MySQL (e.g., `aes_frontend`).
2.  Open the `.env` file and update the database settings:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=aes_frontend
    DB_USERNAME=root
    DB_PASSWORD=your_password
    ```
3.  Run migrations to create the tables:
    ```bash
    php artisan migrate
    ```

#### 5. Storage Link
Create a symbolic link for the storage folder (required for handling file uploads/downloads):
```bash
php artisan storage:link
```

#### 6. Run the Application
You need to run both the Laravel server and Vite for the frontend assets:

**Terminal 1 (Laravel):**
```bash
php artisan serve
```

**Terminal 2 (Vite):**
```bash
npm run dev
```

---

### License

The project is developed for SMAN 16 PKU.
