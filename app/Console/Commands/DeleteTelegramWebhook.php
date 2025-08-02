<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class DeleteTelegramWebhook extends Command
{
    /**
     * The name and signature of the console command.
     * telegram:delete-webhook
     * @var string
     */
    //protected $signature = 'app:delete-telegram-webhook';
    protected $signature = 'telegram:delete-webhook';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command delete Telegram webhook';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $url = "https://api.telegram.org/bot{$token}/deleteWebhook";

        $response = Http::post($url);

        if ($response->successful()) {
            $this->info('Webhook успешно удалён');
        } else {
            $this->error('Ошибка при удалении webhook');
        }
    }
}
