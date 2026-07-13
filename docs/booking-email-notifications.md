Booking Email Notifications

Overview

When an administrator updates a booking's status to Approved or Declined, the system automatically sends an email to the client's registered email address using Laravel Notifications (mail). The notification job is queued (implements ShouldQueue).

What was added

- `App\Notifications\BookingStatusUpdatedNotification` — queued notification that sends the Approval/Decline email and includes booking details and admin note when applicable.
- `Booking` model already triggers the notification when `status` changes (uses `wasChanged('status')`).
- Admin booking update flow now saves `admin_note` and shows a success message: "Booking status updated successfully. Email notification has been sent to the client." when the status actually changed.
- Small UI script on the admin booking page to manage the admin note field visibility.

SMTP / Mail setup

Set these values in your `.env` file for Gmail (or use Mailtrap for development):

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=your_app_password_or_smtp_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=info@azulshore.example
MAIL_FROM_NAME="AzulShore Beach Resort"

If using Mailtrap, use the Mailtrap credentials instead.

Queue (recommended)

The notification is queued. If your `QUEUE_CONNECTION` is `sync`, the notification will be sent immediately. For production-like behavior, use `database` or a queue driver and run a worker.

1. Configure queue driver in `.env`:

QUEUE_CONNECTION=database

2. Create the jobs table if using the `database` driver:

```bash
php artisan queue:table
php artisan migrate
```

3. Run a worker during development:

```bash
php artisan queue:work --queue=emails
```

Testing the flow

1. As an admin, open a booking in the Admin dashboard and change the status to `Approved` or `Declined`.
2. Optionally enter a reason in the "Admin Note" field if declining.
3. Save — you should see a success flash. The email will be sent immediately (sync) or queued for delivery (database queue).

Notes

- Duplicate emails are prevented because the notification is only triggered when the `status` attribute actually changes (`wasChanged('status')`).
- You can adjust the mail content in `App\Notifications\BookingStatusUpdatedNotification` if you want a markdown template or richer HTML.

