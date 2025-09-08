# TaskFlow Backend

A Laravel-based task management API with Google Drive integration and AI-powered document descriptions.

## Features

- **Task Management**: Create, read, update, and delete tasks
- **Document Upload**: Upload documents to tasks with Google Drive integration
- **AI Integration**: Automatic document descriptions using Gemini AI
- **Google Drive**: Seamless file storage with fallback to local storage
- **Authentication**: Secure API authentication using Laravel Sanctum

## Requirements

- PHP 8.1+
- Composer
- SQLite (default) or MySQL/PostgreSQL
- Google Cloud Console project with Drive API enabled
- Gemini AI API key

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd taskflow-backend
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure environment variables**
   ```env
   # Database
   DB_CONNECTION=sqlite

   # Google Drive API
   GOOGLE_CLIENT_ID=your_google_client_id
   GOOGLE_CLIENT_SECRET=your_google_client_secret
   GOOGLE_REDIRECT_URI=http://localhost:8000/api/auth/google/callback

   # Gemini AI
   GEMINI_API_KEY=your_gemini_api_key
   ```

5. **Database setup**
   ```bash
   php artisan migrate
   ```

6. **Storage link**
   ```bash
   php artisan storage:link
   ```

7. **Start the server**
   ```bash
   php artisan serve
   ```

## API Endpoints

### Authentication
- `POST /api/register` - Register new user
- `POST /api/login` - User login
- `POST /api/logout` - User logout
- `GET /api/user` - Get authenticated user

### Tasks
- `GET /api/tasks` - List user tasks
- `POST /api/tasks` - Create new task
- `GET /api/tasks/{id}` - Get specific task
- `PUT /api/tasks/{id}` - Update task
- `DELETE /api/tasks/{id}` - Delete task

### Documents
- `POST /api/tasks/{id}/documents` - Upload documents to task
- `DELETE /api/documents/{id}` - Delete document

### Google Drive
- `GET /api/google/auth-url` - Get Google OAuth URL
- `POST /api/google/save-tokens` - Save OAuth tokens
- `GET /api/google/status` - Check connection status
- `POST /api/google/disconnect` - Disconnect Google Drive
- `GET /api/google/test` - Test Google Drive connection

### AI
- `POST /api/generate-description` - Generate AI description

## Google Drive Setup

1. **Create Google Cloud Project**
   - Go to [Google Cloud Console](https://console.cloud.google.com/)
   - Create new project or select existing one

2. **Enable Drive API**
   - Navigate to APIs & Services > Library
   - Search for "Google Drive API" and enable it

3. **Create OAuth Credentials**
   - Go to APIs & Services > Credentials
   - Click "Create Credentials" > "OAuth client ID"
   - Choose "Web application"
   - Add redirect URI: `http://localhost:8000/api/auth/google/callback`

4. **Configure Environment**
   - Copy Client ID and Client Secret to `.env` file

## Testing

Access the test interface at `/google-drive-test` to:
- Test Google Drive connection
- Upload files
- Check authentication status

## Security Features

- **Token Refresh**: Automatic Google token refresh
- **File Permissions**: Proper Google Drive file access control
- **Input Validation**: Request validation for all endpoints
- **Authorization**: User-based resource access control
- **Error Handling**: Comprehensive error logging and user feedback

## File Storage

The application supports dual storage:
- **Primary**: Google Drive (when connected)
- **Fallback**: Local storage (when Google Drive unavailable)

## Development

### Code Structure
```
app/
├── Http/Controllers/Api/     # API Controllers
├── Models/                   # Eloquent Models
├── Services/                 # Business Logic Services
└── Policies/                 # Authorization Policies

config/
├── services.php             # Third-party service configs
└── filesystems.php          # Storage configurations

routes/
├── api.php                  # API routes
└── web.php                  # Web routes
```

### Best Practices Implemented
- Service layer pattern for business logic
- Repository pattern for data access
- Proper error handling and logging
- Input validation and sanitization
- Resource authorization
- Environment-based configuration
- Comprehensive documentation

## Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open Pull Request

## License

This project is licensed under the MIT License.