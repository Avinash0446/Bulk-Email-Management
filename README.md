<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
  </a>
</p>

<h1 align="center">Bulk Email Management Portal</h1>

<p align="center">
  A scalable bulk email management platform built with Laravel for efficient contact management, dynamic email templating, campaign scheduling, and queue-based email delivery.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-red" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.x-blue" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-Database-orange" alt="MySQL">
  <img src="https://img.shields.io/badge/Queues-Enabled-success" alt="Queues">
  <img src="https://img.shields.io/badge/License-MIT-yellow" alt="License">
</p>

## About The Project

This application was developed as part of the **Makes360 Full Stack PHP Team Lead Hiring Assignment**.

The project demonstrates the design and implementation of a scalable bulk email delivery system capable of handling large recipient lists efficiently while maintaining delivery tracking, failure management, and dynamic personalization.

---

## Objective

Build a platform that allows users to:

* Upload and manage contacts.
* Create reusable email templates.
* Personalize emails using dynamic placeholders.
* Create and schedule campaigns.
* Deliver emails using third-party email providers.
* Maintain logs and delivery reports.
* Handle large-scale email processing using queues.

---

## Features

### Contact Management

* Import contacts via CSV files.
* Manage contact records.
* Support dynamic contact fields stored as JSON.

Example dynamic fields:

```text
{{name}}
{{city}}
{{email}}
{{phone}}
```

---

### Email Template Management

* Create and edit reusable templates.
* Support placeholder-based personalization.

Example Template:

```text
Hello {{name}},

Welcome to our platform from {{city}}.
```

Generated Email:

```text
Hello Sai Sharma,

Welcome to our platform from Mumbai.
```

---

### Campaign Management

* Create campaigns.
* Associate campaigns with templates.
* Schedule campaigns for future delivery.
* Send campaigns immediately.

Campaign statuses:

* Draft
* Scheduled
* Processing
* Completed

---

### Bulk Email Sending

* Third-party email provider integration.
* Queue-based asynchronous processing.
* One email job per recipient.
* Automatic status updates.

Supported providers:

* SendGrid
* Amazon SES
* Mailgun

---

### Logs & Tracking

* Maintain recipient-level delivery statuses.
* Store provider responses.
* Record failures and error messages.

Recipient statuses:

* Pending
* Sent
* Failed

---

## Application Workflow

```text
Import Contacts
        ↓
Create Email Templates
        ↓
Create Campaign
        ↓
Send Campaign
        ↓
SendCampaignJob
        ↓
Retrieve Contacts
        ↓
Create Campaign Tracking Records
        ↓
Dispatch SendEmailJob
        ↓
Replace Dynamic Placeholders
        ↓
Send Emails Through Provider
        ↓
Update Delivery Status
        ↓
Store Email Logs
```

---

## Queue Architecture

### SendCampaignJob

Responsibilities:

* Retrieve campaign information.
* Process recipients in chunks.
* Create tracking records.
* Dispatch individual email jobs.

---

### SendEmailJob

Responsibilities:

* Retrieve campaign and contact information.
* Replace template placeholders dynamically.
* Deliver emails using the configured provider.
* Update campaign delivery statuses.
* Store email logs and provider responses.

---

## Database Structure

### Contacts

Stores recipient information.

| Column        | Description            |
| ------------- | ---------------------- |
| email         | Recipient Email        |
| custom_fields | Dynamic recipient data |
| status        | Active / Inactive      |

---

### Templates

Stores reusable email templates.

| Column  | Description   |
| ------- | ------------- |
| name    | Template Name |
| subject | Email Subject |
| body    | Email Content |

---

### Campaigns

Stores campaign details.

| Column       | Description             |
| ------------ | ----------------------- |
| name         | Campaign Name           |
| template_id  | Associated Template     |
| status       | Campaign Status         |
| scheduled_at | Scheduled Delivery Time |

---

### Campaign Contacts

Tracks delivery status per recipient.

| Column              | Description             |
| ------------------- | ----------------------- |
| campaign_id         | Campaign Reference      |
| contact_id          | Contact Reference       |
| status              | Pending / Sent / Failed |
| provider_message_id | Provider Message ID     |
| error_message       | Failure Reason          |
| sent_at             | Delivery Timestamp      |

---

### Email Logs

Maintains an audit trail of email activity.

| Column      | Description        |
| ----------- | ------------------ |
| campaign_id | Campaign Reference |
| contact_id  | Contact Reference  |
| provider    | Email Provider     |
| status      | Sent / Failed      |
| response    | Provider Response  |

---

## Technology Stack

### Backend

* Laravel
* PHP
* Eloquent ORM

### Database

* MySQL

### Queue System

* Laravel Queues
* Database Queue Driver

### Frontend

* Blade Templates
* Tailwind CSS

### Email Providers

* SendGrid
* Amazon SES
* Mailgun

---

## Installation

Clone the repository:

```bash
git clone https://github.com/your-username/Bulk-Email-Management.git
cd Bulk-Email-Management
```

Install dependencies:

```bash
composer install
```

Create environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Configure database and mail settings in `.env`.

Run migrations:

```bash
php artisan migrate
```

Start the queue worker:

```bash
php artisan queue:work
```

Run the application:

```bash
php artisan serve
```

---

## Environment Configuration

Configure your email provider credentials:

```env
MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="${APP_NAME}"
```

---

## Scalability Considerations

* Queue-driven email processing.
* Chunk-based recipient retrieval.
* Failure tracking and retry capability.
* Separation of campaign orchestration and email delivery responsibilities.
* Designed to support 10,000+ email deliveries efficiently.

---

## Future Enhancements

* Email open tracking.
* Click tracking.
* Recipient segmentation.
* Multi-provider failover support.
* Campaign analytics dashboard.
* Unsubscribe management.
* Batch queue processing.

---

## Leadership & Architectural Decisions

The implementation focuses on:

* Clear separation of concerns.
* Leveraging proven third-party services rather than reinventing infrastructure.
* Designing for scalability from the outset.
* Building maintainable and extensible workflows.
* Maintaining comprehensive delivery auditing.

---

