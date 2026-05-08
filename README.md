# Patient Medical Record Management System

A comprehensive Patient Medical Record Management System built with Laravel 11 and FilamentPHP for clinic administration. The system manages patient profiles, medical records, images, videos, documents, and provides a timeline-based patient history view.

## Tech Stack

- **Backend:** Laravel 11
- **Admin Panel:** FilamentPHP 3.x
- **Database:** MySQL
- **Frontend:** Tailwind CSS (via Filament UI)
- **Storage:** AWS S3 for media storage
- **Video Player:** HTML5 native video player

## Features

### Core Modules
- **Authentication** - Secure admin login with session management
- **Dashboard** - Stats overview, recent patients, upload statistics, activity feed
- **Patient Management** - CRUD operations with auto-generated Patient IDs (PAT-YYYY-XXXX)
- **Medical Records** - Visit tracking with diagnosis, prescription, doctor remarks
- **Media Uploads** - Images, videos, and documents stored on AWS S3
- **Patient Timeline** - Chronological view of all visits and media per patient
- **Image Gallery** - Grid layout with fullscreen preview
- **Video Library** - Stream videos directly from S3
- **Document Library** - PDF/DOCX viewing and download
- **Activity Logs** - Track all system actions

### Key Features
- Global search by Patient ID, Name, or Phone
- Auto-generated unique Patient IDs (PAT-2026-0001 format)
- Multiple file uploads per medical record
- Timeline-based patient history view
- Responsive modern UI
- File type validation and size limits (100MB max per file)
- Private S3 storage with secure access

## Installation

### Prerequisites
- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js 18+ (for Vite asset compilation)
- AWS S3 bucket (for file storage)

### Setup

```bash
# Clone the repository
git clone <repository-url>
cd patient-records

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure your database in .env
# DB_DATABASE=patient_records
# DB_USERNAME=your_username
# DB_PASSWORD=your_password

# Configure AWS S3 in .env
# AWS_ACCESS_KEY_ID=your_key
# AWS_SECRET_ACCESS_KEY=your_secret
# AWS_DEFAULT_REGION=us-east-1
# AWS_BUCKET=your_bucket

# Run migrations
php artisan migrate

# (Optional) Seed sample data
php artisan db:seed

# Create admin user
php artisan make:filament-user

# Start the development server
php artisan serve
```

### Access
- Admin Panel: `http://localhost:8000/admin`
- Default credentials (if seeded): `admin@clinic.com` / `password123`

## Database Schema

### patients
| Field | Type | Description |
|-------|------|-------------|
| patient_id | string | Auto-generated unique ID (PAT-YYYY-XXXX) |
| name | string | Patient full name |
| age | integer | Patient age |
| gender | enum | male/female/other |
| phone | string | Contact number |
| address | text | Full address |
| blood_group | string | Blood group |
| emergency_contact | string | Emergency contact number |
| registration_date | date | Registration date |

### medical_records
| Field | Type | Description |
|-------|------|-------------|
| patient_id | foreign key | Links to patients table |
| visit_date | date | Date of visit |
| diagnosis | string | Diagnosis |
| prescription | text | Prescription details |
| doctor_remarks | text | Doctor's remarks |
| notes | text | Additional notes |

### media_files
| Field | Type | Description |
|-------|------|-------------|
| medical_record_id | foreign key | Links to medical_records table |
| file_name | string | Original file name |
| file_type | string | File extension |
| mime_type | string | MIME type |
| file_url | string | S3 file URL/path |
| thumbnail_url | string | Thumbnail URL (for images) |
| file_size | bigint | File size in bytes |
| description | text | File description |

## AWS S3 Configuration

Files are stored in AWS S3 with private visibility. The upload flow:

```
Admin Upload → Laravel → AWS S3 → Save URL in DB → Display in Timeline
```

### Supported File Types
- **Images:** jpg, jpeg, png, webp
- **Videos:** mp4, mov, webm
- **Documents:** pdf, docx

### Upload Limits
- Maximum file size: 100MB per file
- Videos should NOT be stored on the hosting server

## Future Scalability

The architecture is designed for future expansion:
- Doctor roles and permissions
- Appointment system
- WhatsApp reminders
- AI-powered analysis
- Mobile app API

## License

Proprietary - All rights reserved.
