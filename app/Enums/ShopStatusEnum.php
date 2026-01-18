<?php

namespace App\Enums;

enum ShopStatusEnum: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case ACTIVATED = 'activated';
    case CANCELED = 'canceled';
    case SUSPENDED = 'suspended';

    static function getDescription($value): string
    {
        return match ($value) {
            self::PENDING => __('enum.status.pending'),
            self::PROCESSING => __('enum.status.processing'),
            self::ACTIVATED => __('enum.status.activated'),
            self::CANCELED => __('enum.status.canceled'),
            self::SUSPENDED => __('enum.status.suspended'),
            default => $value,
        };
    }

    static function getColor($value): string {
        return match ($value) {
            self::PENDING => 'warning',
            self::PROCESSING => 'info',
            self::ACTIVATED => 'success',
            self::CANCELED => 'danger',
            self::SUSPENDED => 'danger',
            default => 'secondary',
        };
    }
    static function items(): array
    {
        return array_map(fn($item) => [
            'key' => $item->value,
            'name' => $item->getDescription($item),
        ], self::cases());
    }
}
