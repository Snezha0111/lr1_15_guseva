<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\View;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

#[Signature('stats:send')]
#[Description('Отправка ежедневной статистики модераторам')]
class SendDailyStats extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
         // количество просмотров статей
        $viewsCount = View::whereDate('created_at', today())
            ->where('url', 'like', '%/article/%')
            ->count();

        // количество новых комментариев
        $commentsCount = Comment::whereDate('created_at', today())->count();

        // модераторы
        $moderators = User::where('role_id', 1)->get();
        
        // текст письма
        $messageMail = "Статистика за " . now()->format('d.m.Y') . ":\n" . 
        "Просмотров статей: {$viewsCount}\n" . 
        "Новых комментариев: {$commentsCount}"; 

        // отправка
        foreach ($moderators as $moderator) {
            Mail::raw($messageMail, function ($message) use ($moderator) {
                $message->to($moderator->email)
                        ->subject('Ежедневная статистика сайта');
            });
        }

        $this->info('Статистика отправлена модераторам.');
    }
}
