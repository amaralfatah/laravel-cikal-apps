<?php

namespace Modules\Budgeting\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NotifyBudgetController extends Notification
{
    use Queueable;

   protected $notificationInfo;

	/**
	 * Create a new notification instance.
	 *
	 * @return void
	 */
	public function __construct($notificationInfo = null)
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
        return ['mail','database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $data = $this->notificationInfo;
        return (new MailMessage)
                    ->view('mail.budget_request.tax_notification', compact('data'));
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
            'id' => 'ok',
            'msg' => 'ok'
        ];
    }
}
