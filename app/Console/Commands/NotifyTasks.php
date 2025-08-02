<?php

namespace App\Console\Commands;

use App\Jobs\SendTelegramNotification;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class NotifyTasks extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan notify:tasks
     * @var string
     */
    //protected $signature = 'app:notify-tasks';

    protected $signature = 'notify:tasks';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Получаем задачи...');
        $response = Http::get('https://jsonplaceholder.typicode.com/todos');

        if ($response->failed()) {
            $this->error('Ошибка при получении задач');
            return;
        }

        $tasks = collect($response->json())
            ->where('completed', false)
            ->where('userId', '<=', 5);

        $users = User::where('subscribed', true)->get();

        foreach ($users as $user) {
            $text = "Список задач:\n\n";
            foreach ($tasks as $task) {
                $text .= "📝 {$task['title']}\n";
            }

            SendTelegramNotification::dispatch($user->telegram_id, $text);
        }

        $this->info('Уведомления отправлены в очередь.');
    }
}
