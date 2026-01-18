<?php

namespace App\Enums;

enum OrderStatusEnum: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
    case CANCELED = 'canceled';
    case REFUNDED = 'refunded';

    static function getDescription($value): string
    {
        return match ($value) {
            self::PENDING => __('enum.status.pending'),
            self::PROCESSING => __('enum.status.processing'),
            self::COMPLETED => __('enum.status.completed'),
            self::CANCELED => __('enum.status.cancelled'),
            self::REFUNDED => __('enum.status.refunded'),
            default => $value,
        };
    }

    static function getColor($value): string {
        return match ($value) {
            self::PENDING => 'warning',
            self::PROCESSING => 'info',
            self::COMPLETED => 'success',
            self::CANCELED => 'danger',
            self::REFUNDED => 'danger',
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
