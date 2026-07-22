<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingStatusUpdatedNotification extends Notification
{
    public function __construct(protected Booking $booking)
    {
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
