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

- **Backend**: Laravel (PHP)
- **Frontend**: Blade, JavaScript (Vite)
- **Database**: MySQL/PostgreSQL
- **AI Integration**: Custom scoring engine

### Installation

1.  Clone the repository:
    ```bash
    git clone [repository-url]
    cd frontend_gravity
    ```

2.  Install dependencies:
    ```bash
    composer install
    npm install
    ```

3.  Configure environment:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  Run migrations:
    ```bash
    php artisan migrate
    ```

5.  Start the development server:
    ```bash
    php artisan serve
    npm run dev
    ```

### License

The project is developed for SMAN 16 PKU.
