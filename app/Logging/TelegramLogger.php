<?php

namespace App\Logging;

use Monolog\Logger;
use Monolog\Handler\AbstractProcessingHandler;
use Illuminate\Support\Facades\Http;

class TelegramLogger
{
    public function __invoke(array $config)
    {
        return new Logger('telegram', [new TelegramHandler()]);
    }
}

class TelegramHandler extends AbstractProcessingHandler
{
    protected function write(array $record): void
    {
        try {
            Http::post("https://api.telegram.org/bot" . env('TELEGRAM_BOT_TOKEN') . "/sendMessage", [
                'chat_id' => env('TELEGRAM_CHAT_ID'),
                'text' => "🚨 *Laravel Error Log*\n" .
                          "Level: {$record['level_name']}\n" .
                          "Message: {$record['message']}\n\n" .
                          "Context: " . json_encode($record['context'], JSON_PRETTY_PRINT),
                'parse_mode' => 'Markdown',
            ]);
        } catch (\Exception $e) {
            // Ignorar errores al enviar a Telegram
        }
    }
}
