<?php

namespace Modules\Budgeting\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NotifyBudgetCreator extends Notification
{
    use Queueable;

   protected $notificationInfo;

	/**
	 * Create a new notification instance.
	 *
	 * @return void
	 */
	public function __construct($notificationInfo)
	{
		$this->notificationInfo = $notificationInfo;
	}

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database' ];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', 'https://laravel.com')
                    ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'msg' => 'Halo, ada pengajuan budget request dengan deskripsi '.$this->notificationInfo->desc.' ',
            'added_by' => $this->notificationInfo->created_by
        ];
    }
}
