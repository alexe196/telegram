<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class GetTelegramWebhook extends Command
{
    /**
     * The name and signature of the console command.
     * telegram:get-webhook-info
     * @var string
     */
    //protected $signature = 'app:get-telegram-webhook';
    protected $signature = 'telegram:get-webhook';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command get-webhook';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $url = "https://api.telegram.org/bot{$token}/getWebhookInfo";

        $response = Http::get($url);

        if ($response->successful()) {
            $this->info(json_encode($response->json(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        } else {
            $this->error('Ошибка при получении webhook info');
        }
    }
}
