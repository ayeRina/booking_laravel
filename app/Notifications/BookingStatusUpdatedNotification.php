<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingStatusUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Booking $booking)
    {
        // by default, queue on the 'emails' queue (optional)
        $this->onQueue('emails');
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $b = $this->booking;
        $status = $b->status;

        if ($status === 'Approved') {
            $subject = "🎉 Booking Approved – " . config('app.name');
        } else {
            $subject = "Booking Update – " . config('app.name');
        }

        $mail = (new MailMessage)
            ->subject($subject)
            ->greeting('Hello ' . ($notifiable->name ?? 'Guest') . ',')
            ->line($status === 'Approved'
                ? 'Good news — your booking has been approved.'
                : 'We are writing to let you know that your booking request was not approved.')
            ->line('Here are the booking details:')
            ->line('Booking ID: ' . $b->id)
            ->line('Client Name: ' . ($b->user?->name ?? 'Guest'))
            ->line('Room / Service: ' . ($b->service ?? 'N/A'))
            ->line('Number of Guests: ' . ($b->guests ?? 'N/A'))
            ->line('Check-in Date: ' . ($b->booking_date?->format('M d, Y') ?? 'N/A'))
            ->line('Check-out Date: ' . ($b->check_out?->format('M d, Y') ?? 'N/A'))
            ->line('Booking Status: ' . $status);

        if ($status === 'Declined' && !empty($b->admin_note)) {
            $mail->line('Reason: ' . $b->admin_note);
            $mail->line('If you would like, please try different dates or room types and submit a new booking.');
        }

        $mail->line('Thank you for choosing ' . config('app.name') . '.')
            ->line('If you have any questions, please contact us at ' . config('mail.from.address'));

        return $mail;
    }

    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'status' => $this->booking->status,
        ];
    }
}
<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingStatusUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking $booking)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Your booking status has been updated')
            ->greeting('Hello '.$notifiable->name)
            ->line('Your booking for '.$this->booking->service.' has been updated to '.$this->booking->status.'.')
            ->line('Check-in: '.$this->booking->booking_date->toDateString())
            ->line('Check-out: '.($this->booking->check_out?->toDateString() ?? 'N/A'))
            ->line('Guests: '.($this->booking->guests ?? 'N/A'))
            ->line('Status: '.$this->booking->status);

        if (!empty($this->booking->admin_note)) {
            $mail->line('Admin note: '.$this->booking->admin_note);
        }

        if (strtolower($this->booking->status) === 'approved') {
            $mail->line('Your reservation is confirmed. We look forward to welcoming you!');
        } elseif (strtolower($this->booking->status) === 'declined') {
            $mail->line('Unfortunately, your booking request could not be approved at this time.');
        }

        $mail->line('Thank you for choosing AzulShore.');

        return $mail;
    }
}
