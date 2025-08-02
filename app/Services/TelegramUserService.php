<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TelegramUserService
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    protected array $data = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function actionUserTelegramAdd(): bool
    {
        if (empty($this->data)) {
            return false;
        }

        $telegramId = (int)$this->data['from']['id'] ?? 0;
        $name = $this->data['from']['first_name'] ?? 'Unknown';
        $username = $this->data['from']['username'] ?? '';
        Log::info($this->data['from']);

        try {
            User::updateOrCreate(
                ['telegram_id' => $telegramId],
                [
                    'name' => $name,
                    'telegram_id' => $telegramId,
                    'username' => $username,
                    'email' => fake()->unique()->safeEmail(),
                    'email_verified_at' => now(),
                    'subscribed' => true,
                    'password' => static::$password ??= Hash::make('password'),
                    'remember_token' => Str::random(10),
                ]
            );
            return true;
        } catch (\Throwable $e) {
            Log::error('Ошибка при создании/обновлении пользователя Telegram: ' . $e->getMessage(), [
                'telegram_id' => $telegramId,
                'name' => $name,
                'username' => $username,
            ]);
        }

        return false;
    }

    public function actionUserTelegramDelete(): bool
    {
        if (empty($this->data)) {
            return false;
        }

        $chatId = $this->data['chat']['id'] ?? 0;
        Log::info($this->data['from']);

        try {
            User::where('telegram_id', $chatId)->update(['subscribed' => false]);
            return true;
        } catch (\Throwable $e) {
            Log::error('Ошибка при отписке пользователя Telegram: ' . $e->getMessage(), [
                'chatId' => $chatId,
            ]);
        }

        return false;
    }
}
