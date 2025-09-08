# TaskFlow - Modern Task Manager Setup Guide

A modern task management application built with Laravel, featuring Google Drive integration and AI-powered descriptions using Gemini AI.

## Features

- ✅ Modern, responsive UI with Tailwind CSS
- 📁 Document upload to Google Drive
- 🤖 AI-generated task and document descriptions using Gemini AI
- 🔐 User authentication with Laravel Sanctum
- 📱 Mobile-friendly design
- 🎯 Task filtering and management
- 🔗 Google Drive integration

## Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and npm
- SQLite (default) or MySQL/PostgreSQL
- Google Cloud Console account
- Google AI Studio account (for Gemini API)

## Installation Steps

### 1. Clone and Install Dependencies

```bash
git clone <your-repo-url>
cd taskflow-backend
composer install
npm install
```

### 2. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup

```bash
# Create SQLite database (default)
touch database/database.sqlite

# Run migrations
php artisan migrate
```

### 4. Google Drive API Setup

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select existing one
3. Enable Google Drive API
4. Create credentials (OAuth 2.0 Client ID)
5. Add authorized redirect URI: `http://localhost:8000/api/google/callback`
6. Download credentials and add to `.env`:

```env
GOOGLE_CLIENT_ID=your_client_id
GOOGLE_CLIENT_SECRET=your_client_secret
GOOGLE_REDIRECT_URI=http://localhost:8000/api/google/callback
```

### 5. Gemini AI Setup

1. Go to [Google AI Studio](https://makersuite.google.com/app/apikey)
2. Create an API key
3. Add to `.env`:

```env
GEMINI_API_KEY=your_gemini_api_key
```

### 6. Start the Application

```bash
# Start Laravel server
php artisan serve

# In another terminal, start Vite (for assets)
npm run dev
```

## Usage

### 1. Access the Application

- Main app: `http://localhost:8000/app`
- Login page: `http://localhost:8000/login`

### 2. Create Account

1. Visit the login page
2. Click "Sign up" to create a new account
3. Fill in your details and register

### 3. Connect Google Drive

1. After logging in, click "Connect Drive" button
2. Authorize the application in the popup window
3. You can now upload documents to Google Drive

### 4. Create Tasks

1. Click "New Task" button
2. Fill in task details
3. Check "Generate AI description" for automatic description
4. Save the task

### 5. Upload Documents

1. Click "Upload" button on any task
2. Select files to upload
3. Files will be uploaded to Google Drive with AI-generated descriptions

## API Endpoints

### Authentication
- `POST /api/register` - User registration
- `POST /api/login` - User login
- `POST /api/logout` - User logout

### Tasks
- `GET /api/tasks` - List tasks (with filtering)
- `POST /api/tasks` - Create task
- `GET /api/tasks/{id}` - Get task details
- `PUT /api/tasks/{id}` - Update task
- `DELETE /api/tasks/{id}` - Delete task

### Documents
- `POST /api/tasks/{id}/documents` - Upload documents
- `DELETE /api/documents/{id}` - Delete document

### AI
- `POST /api/generate-description` - Generate AI description

### Google Drive
- `GET /api/google/auth-url` - Get Google OAuth URL
- `POST /api/google/callback` - Handle OAuth callback

## Project Structure

```
app/
├── Http/Controllers/Api/
│   ├── AuthController.php
│   ├── TaskController.php
│   ├── DocumentController.php
│   ├── GoogleAuthController.php
│   └── AIController.php
├── Models/
│   ├── User.php
│   ├── Task.php
│   └── Document.php
├── Services/
│   ├── GoogleDriveService.php
│   └── GeminiAIService.php
└── Policies/
    └── TaskPolicy.php

resources/views/
├── app.blade.php (Main task manager UI)
└── login.blade.php (Authentication UI)
```

## Configuration

### Task Statuses
- `pending` - New tasks
- `in_progress` - Tasks being worked on
- `completed` - Finished tasks

### Task Priorities
- `low` - Low priority
- `medium` - Medium priority (default)
- `high` - High priority

### Supported File Types
- Documents: PDF, Word, Excel
- Images: JPEG, PNG
- Text files: TXT
- And more...

## Troubleshooting

### Google Drive Issues
1. Ensure OAuth credentials are correct
2. Check redirect URI matches exactly
3. Verify Google Drive API is enabled

### Gemini AI Issues
1. Verify API key is valid
2. Check API quotas and limits
3. Ensure proper internet connection

### Database Issues
1. Check database file permissions
2. Run migrations: `php artisan migrate`
3. Clear cache: `php artisan cache:clear`

## Security Notes

- Never commit `.env` file to version control
- Keep API keys secure
- Use HTTPS in production
- Regularly update dependencies

## Production Deployment

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false`
3. Configure proper database
4. Set up SSL certificates
5. Configure web server (Apache/Nginx)
6. Set up proper file permissions
7. Use environment-specific Google OAuth URLs

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).