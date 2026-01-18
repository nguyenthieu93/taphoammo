<?php

namespace App\Helpers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CommonHelper
{

    public static function flashError($message): void
    {
        \Session::flash('flash-error', $message);
    }

    public static function flashSuccess($message): void
    {
        \Session::flash('flash-success', $message);
    }

    public static function flashWarning($message): void
    {
        \Session::flash('flash-warning', $message);
    }

    public static function getValueByPath($array, $path)
    {
        $keys = explode('.', $path); // Chia chuỗi đường dẫn thành mảng các key

        $current = $array;

        foreach ($keys as $key) {
            if (isset($current[$key])) {
                $current = $current[$key];
            } else {
                return null; // Trả về null nếu một trong các key không tồn tại
            }
        }

        return $current;
    }

    public static function getDataNotification($title, $content, $icon = 'success', $href = '#', $extra = []): array
    {
        return [
            'icon' => $icon,
            'title' => $title,
            'content' => $content,
            'href' => $href,
            'extra' => $extra,
        ];
    }

    public static function generateTransactionHash(): string
    {
        return \Illuminate\Support\Str::random(32);
    }

    public static function getRateExchange(): int
    {
        // ttl 12h
        $ttl = 60 * 60 * 12;
        return Cache::remember('rate_exchange', $ttl, function () {
            try {
                $url = 'https://v6.exchangerate-api.com/v6/d2eb3a51f17c16048b5cd019/latest/USD';
                $response = \Http::get($url);
                $json = $response->json();
                if ($json['result'] == 'success') {
                    return (int)ceil($json['conversion_rates']['VND']);
                } else {
                    return 28000;
                }
            } catch (\Exception $e) {
                return 28000;
            }
        });
    }


    public static function convertUSDToVND($amount, $parse = 'int'): float|int
    {
        $fee = self::cryptoFee($amount);
        $amountAfterFee = $amount - $fee;
        if ($parse == 'int') {
            return (int)ceil($amountAfterFee * self::getRateExchange());
        }
        return round($amountAfterFee * self::getRateExchange(), 2);
    }

    public static function cryptoFee($amount): float
    {
        if ($amount <= 50) {
            return 0.3; // Phí cố định $1 cho nạp dưới $50
        } elseif ($amount <= 100) {
            return 0.5; // Phí cố định $2 cho nạp $50-$200
        }  elseif ($amount <= 200) {
            return 1; // Phí cố định $2 cho nạp $50-$200
        } elseif ($amount <= 500) {
            return 2; // Phí cố định $3 cho nạp $200-$500
        } else {
            return $amount * 0.01; // Phí 1% cho nạp trên $500
        }
    }

    public static function addPercent($amount, $percent): float|int
    {
        return $amount + ($amount * $percent / 100);
    }

    public static function getCurrentIP(): string
    {
        return trim(file_get_contents('https://checkip.amazonaws.com'));
    }

    public static function setLocaleByUser(User $user): void
    {
        $options = $user->options;
        $locale = $options['lang'] ?? app()->getLocale();
        app()->setLocale($locale);
    }

    static function convertTimeByTimezone($time, $timezone): string
    {
        try {
            return $time->setTimezone($timezone)->format('Y-m-d H:i:s');
        } catch (\Throwable $e) {
            return Carbon::parse($time)->setTimezone($timezone)->format('Y-m-d H:i:s');
        }
    }

    static function getLinkTXByChain($chain, $hash): string
    {
        $chain = strtoupper($chain);
        $link = '';
        if ($chain == 'BNB') {
            $link = 'https://bscscan.com/tx/' . $hash;
        } else if ($chain == 'BTC') {
            $link = 'https://www.blockchain.com/btc/tx/' . $hash;
        } else if ($chain == 'TRON') {
            $link = 'https://tronscan.org/#/transaction/' . $hash;
        } else if ($chain == 'DOGE') {
            $link = 'https://dogechain.info/tx/' . $hash;
        } else if ($chain == 'BSC' || $chain == 'BEP20') {
            $link = 'https://bscscan.com/tx/' . $hash;
        } else if ($chain == 'MATIC' || $chain == 'POLYGON') {
            $link = 'https://polygonscan.com/tx/' . $hash;
        } else if ($chain == 'ATOM') {
            $link = 'https://www.mintscan.io/cosmos/txs/' . $hash;
        } else if ($chain == 'ARBITRUM') {
            $link = 'https://arbiscan.io/tx/' . $hash;
        } else if ($chain == 'TON') {
            $link = 'https://tonscan.io/transactions/' . $hash;
        } else if ($chain == 'SOL') {
            $link = 'https://explorer.solana.com/tx/' . $hash;
        }
        return $link;
    }

    static function sendMessageTelegram($chat_id, $message): void
    {
        $token = config('core.telegram_bot.token');
        $url = "https://api.telegram.org/bot{$token}/sendMessage?chat_id={$chat_id}&text={$message}&parse_mode=HTML&disable_web_page_preview=true";
        echo $url;
        try {
            $response = Http::get($url);
            if ($response->status() != 200) {
                Log::error('Send message telegram error', ['response' => $response->json()]);
            }
        } catch (\Throwable $e) {
            Log::error('Send message telegram error', ['error' => $e->getMessage()]);
        }
    }

    static function markdownEscape($text): array|string
    {
        return str_replace(
            ['_', '*', '[', ']', '(', ')', '~', '`', '>', '#', '+', '-', '=', '|', '{', '}', '.', '!'],
            ['\_', '\*', '\[', '\]', '\(', '\)', '\~', '\`', '\>', '\#', '\+', '\-', '\=', '\|', '\{', '\}', '\.', '\!'],
            $text
        );
    }

    static function getClassMustLogin(): string
    {
        return auth()->check() ? '' : 'must-login';
    }
}
