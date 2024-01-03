<?php

namespace App\Services;

use App\Notifications\DefaultMailNotification;
use App\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Notification;
use Modules\Budgeting\Notifications\NotifyBudgetController;

class EmailService
{

    public string $subject = 'Notification';
    public string $title = '';
    public array $data = [];
    public int $system = 1;
    public string $text = '';
    public User|Collection $to;


    /**
     * @param mixed $data
     */
    public function data(array $data)
    {
        $this->data = $data;
        return $this;
    }

    /**
     * @param mixed $subject
     */
    public function subject(string $subject)
    {
        $this->subject = $subject;
        return $this;
    }

    /**
     * @param mixed $system
     */
    public function system(int $system)
    {
        $this->system = $system;
        return $this;
    }

    /**
     * @param mixed $title
     */
    public function title(string $title)
    {
        $this->title = $title;
        return $this;
    }

    /**
     * @param null $to
     */
    public function to(User|Collection $to)
    {
        $this->to = $to;
        return $this;
    }

    /**
     * @param string $text
     */
    public function text(string $text)
    {
        $this->text = $text;
        return $this;
    }

    public function send()
    {
        Notification::send($this->to, new DefaultMailNotification($this->subject, $this->title, $this->data, $this->system, $this->text));
    }
}