<?php

namespace App\Http\Controllers;

use App\Services\TelegramUserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    protected TelegramUserService $telegramUserService;

    public function handle(Request $request)
    {
        // Логируем всё, что приходит от Telegram
        Log::info('Webhook received: ' . json_encode($request->getContent()));

        $data = $request->input('message');

        // Если нет сообщения — ничего не делаем
        if (!$data || !isset($data['from'])) {
            return response()->noContent();
        }

        $this->telegramUserService = new TelegramUserService($data);
        $telegramId = (int)$data['from']['id'] ?? 0;
        $name = $data['from']['first_name'] ?? 'Unknown';
        $chatId = $data['chat']['id'] ?? 0;

        if (isset($data['text']) && $data['text'] === '/start') {
            if($this->telegramUserService->actionUserTelegramAdd()) {
                $this->sendMessage($telegramId, "👋 Привет, $name! Вы подписаны на уведомления.");
            }
        }
        elseif (isset($data['text']) && $data['text'] ===  '/stop') {
            if($this->telegramUserService->actionUserTelegramDelete()) {
                $this->sendMessage($chatId, 'Вы отписались от уведомлений');
            }
        }

        return response()->noContent();
    }

    private function sendMessage($chatId, $text)
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $url = "https://api.telegram.org/bot{$token}/sendMessage";

        $payload = [
            'chat_id' => $chatId,
            'text' => $text,
        ];

        try {
            Http::post($url, $payload);
        } catch (\Throwable $e) {
            Log::error('Ошибка при отправке сообщения Telegram: ' . $e->getMessage());
        }
    }
}
