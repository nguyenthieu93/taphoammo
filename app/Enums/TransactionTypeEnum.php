<?php

namespace App\Enums;

enum TransactionTypeEnum: string
{
    case DEPOSIT = 'deposit';
    case WITHDRAW = 'withdraw';
    case REFUND = 'refund';
    case PURCHASE = 'purchase';
    case ESCROW = 'escrow';
    case ADJUSTMENT_ADD = 'adjustment_add';
    case ADJUSTMENT_SUB = 'adjustment_sub';


    public static function getGroup(self $value): string
    {
        return match ($value) {
            self::ADJUSTMENT_ADD,
            self::DEPOSIT,
            self::REFUND => 'income',
            self::ADJUSTMENT_SUB,
            self::WITHDRAW,
            self::ESCROW,
            self::PURCHASE => 'expense'

        };
    }

    static function getDescription(self $value): string
    {
        return match ($value) {
            self::DEPOSIT => __('enum.transaction_type.deposit'),
            self::WITHDRAW => __('enum.transaction_type.withdraw'),
            self::REFUND => __('enum.transaction_type.refund'),
            self::PURCHASE => __('enum.transaction_type.purchase'),
            self::ESCROW => __('enum.transaction_type.escrow'),
            self::ADJUSTMENT_ADD => __('enum.transaction_type.adjustment_add'),
            self::ADJUSTMENT_SUB => __('enum.transaction_type.adjustment_sub'),

            default => __('enum.transaction_type.unknown'),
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
