<?php

namespace App\Mail;

use App\Models\User; // YENİ: User modelini dahil ettik
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewBranchWelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    // YENİ: Mailin içinde kullanılacak verileri tutacak değişkenler
    public User $user;
    public string $password;

    /**
     * Yeni bir mesaj örneği oluştur.
     */
    public function __construct(User $user, string $password)
    {
        // Controller'dan gelen kullanıcı ve şifre bilgilerini alıp bu maile ait yapıyoruz.
        $this->user = $user;
        $this->password = $password;
    }

    /**
     * Mesaj zarfını (konu, kimden vb.) al.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            // YENİ: Konuyu Türkçeleştirdik
            subject: __('Sipariş Yönetim Sistemine Hoş Geldiniz!'),
        );
    }

    /**
     * Mesaj içeriği tanımını al.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.branches.welcome',
        );
    }

    /**
     * Mesaj için ekleri al.
     */
    public function attachments(): array
    {
        return [];
    }
}