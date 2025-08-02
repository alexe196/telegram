<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SetTelegramWebhook extends Command
{
    /**
     * The name and signature of the console command.
     * ngrok http 8000
     * php artisan telegram:set-webhook https://xxxxx.ngrok-free.app/api/webhook
     * @var string
     */
    //protected $signature = 'app:set-telegram-webhook';

    protected $signature = 'telegram:set-webhook {url?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command telegram task';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $url = $this->argument('url') ?? config('app.url') . '/api/webhook';

        $this->info("Устанавливаю webhook: $url");

        $response = Http::post("https://api.telegram.org/bot{$token}/setWebhook", [
            'url' => $url,
        ]);

        if ($response->successful()) {
            $this->info('Webhook успешно установлен');
        } else {
            $this->error('Ошибка при установке webhook');
            $this->error($response->body());
        }
    }
}
