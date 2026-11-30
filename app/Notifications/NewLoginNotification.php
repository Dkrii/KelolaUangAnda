<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewLoginNotification extends Notification
{
    public function __construct(
        public string $ipAddress,
        public ?string $userAgent,
        public string $method = 'Google',
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $time = now()->timezone(config('app.timezone'))->format('d/m/Y H:i T');
        $device = Str::limit($this->userAgent ?? 'Tidak diketahui', 200);

        return (new MailMessage)
            ->subject('Pemberitahuan login baru - '.config('app.name'))
            ->greeting('Halo '.$notifiable->name.',')
            ->line('Akun '.config('app.name').' Anda baru saja digunakan untuk masuk.')
            ->line('Waktu: '.$time)
            ->line('Metode: '.$this->method)
            ->line('Alamat IP: '.$this->ipAddress)
            ->line('Perangkat: '.$device)
            ->action('Buka Dasbor', url('/dashboard'))
            ->line('Jika Anda tidak merasa melakukan ini, segera amankan akun Google Anda dan periksa aktivitas akun.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent,
            'method' => $this->method,
        ];
    }
}
