<?php

namespace App\Support;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class GmailMailerHelper
{
    /**
     * Send mail via primary SMTP config, falling back cleanly between port 587 (STARTTLS)
     * and port 465 (SMTPS) without exceeding PHP's execution time.
     *
     * @param  callable(): mixed  $callback
     */
    public static function sendWithFallback(callable $callback): mixed
    {
        @set_time_limit(60);

        $originalScheme = Config::get('mail.mailers.smtp.scheme');
        $originalPort = (int) Config::get('mail.mailers.smtp.port', 587);
        $originalTimeout = Config::get('mail.mailers.smtp.timeout');

        $attempts = [
            ['scheme' => $originalScheme ?: ($originalPort === 465 ? 'smtps' : 'smtp'), 'port' => $originalPort],
            $originalPort === 587
                ? ['scheme' => 'smtps', 'port' => 465]
                : ['scheme' => 'smtp', 'port' => 587],
        ];

        $lastException = null;

        foreach ($attempts as $index => $cfg) {
            try {
                Config::set('mail.mailers.smtp.scheme', $cfg['scheme']);
                Config::set('mail.mailers.smtp.port', $cfg['port']);
                Config::set('mail.mailers.smtp.timeout', 8);
                Config::set('mail.mailers.smtp.verify_peer', '0');

                if ($index > 0) {
                    Mail::purge('smtp');
                }

                return $callback();
            } catch (\Throwable $e) {
                $lastException = $e;
                Log::warning("SMTP attempt failed ({$cfg['scheme']}:{$cfg['port']}): " . $e->getMessage());
            }
        }

        Config::set('mail.mailers.smtp.scheme', $originalScheme);
        Config::set('mail.mailers.smtp.port', $originalPort);
        Config::set('mail.mailers.smtp.timeout', $originalTimeout);

        if ($lastException) {
            throw $lastException;
        }

        return null;
    }
}
