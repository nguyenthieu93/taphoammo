<?php

namespace App\Enums;

enum TransactionTypeEnum: string
{
    case ADMIN_ADD_BALANCE = 'admin_add_balance';
    case ADMIN_SUB_BALANCE = 'admin_sub_balance';
    case DEPOSIT = 'deposit';
    case WITHDRAW = 'withdraw';
    case RECEIVE = 'receive';
    case REFUND = 'refund';
    case PURCHASE = 'purchase';
    case SALE = 'sale';


    public static function getGroup(self $value): string
    {
        return match ($value) {
            self::ADMIN_ADD_BALANCE,
            self::DEPOSIT,
            self::SALE,
            self::REFUND,
            self::RECEIVE => 'income',
            self::ADMIN_SUB_BALANCE,
            self::WITHDRAW,
            self::PURCHASE => 'expense'

        };
    }

    static function getDescription(self $value): string
    {
        return match ($value) {
            self::ADMIN_ADD_BALANCE => __('enum.transaction_type.admin_add_balance'),
            self::ADMIN_SUB_BALANCE => __('enum.transaction_type.admin_sub_balance'),
            self::DEPOSIT => __('enum.transaction_type.deposit'),
            self::WITHDRAW => __('enum.transaction_type.withdraw'),
            self::REFUND => __('enum.transaction_type.refund'),
            self::RECEIVE => __('enum.transaction_type.receive'),
            self::PURCHASE => __('enum.transaction_type.purchase'),
            self::SALE => __('enum.transaction_type.sale'),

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
