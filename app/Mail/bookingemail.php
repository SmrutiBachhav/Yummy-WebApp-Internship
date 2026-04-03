<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class bookingemail extends Mailable
{
    use Queueable, SerializesModels;

    public $mailMessage;
    public $subject;
    private $details;
    public $view;
    /**
     * Create a new message instance.
     */
    public function __construct($message, $details)
    {
        $this->mailMessage = $message;
        $this->details = $details;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        // return new Envelope(
        // subject: match ($this->details['action']) {
        //     'approved' => 'Booking Approved :)',
        //     'declined' => 'Booking Declined :(',
        //     'admin' => 'New Table Booking Received!',
        // };
        // );

        // $subject = ''
        if(($this->details['action'] ?? '')=== 'approved'){
            $this->subject = 'Booking Approved :)';
        } elseif(($this->details['action'] ?? '') === 'declined'){
            $this->subject = 'Booking Declined :(';
        } else {
            $this->subject = 'New Table Booking Received!';
        }

        return new Envelope(
            subject: $this->subject
        );


    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // $view = match ($this->details['action']) {
        //     'approved' => 'user.mail.booking-approved',
        //     'declined' => 'user.mail.booking-declined',
        //     'admin' => 'admin.mail.bookingmail',
        // };

        if(($this->details['action'] ?? '') === 'approved'){
            $this->view = 'user.mail.booking-approved';
        } elseif(($this->details['action'] ?? '') === 'declined'){
            $this->view = 'user.mail.booking-declined';
        } else {
            $this->view = 'admin.mail.bookingmail';
        }


        return new Content(
            view: $this->view,
            with: [
                'details' => $this->details,
                'mailMessage' => $this->mailMessage,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
