<?php
return [
    'seller' => [
        'withdraw-success' => 'Withdrawal successful',
        'withdraw-fail' => 'An error occurred, please try again',
        'must-update-bank-info' => 'You have not updated bank information',
        'over-balance' => 'Exceeds balance, current balance is :balance',
        'min-withdraw' => 'Minimum withdrawal amount is :amount',
    ],
    'profile' => [
        'password-wrong' => 'Password is incorrect',
        'update-success' => 'Information updated successfully',
        'bank-name-required' => 'Please enter bank name',
        'bank-number-required' => 'Please enter account number',
        'placeholder-required' => 'Please enter account holder name',
        'bank-update-success' => 'Bank account updated successfully',
    ],
    'auth' => [
        'credentials-wrong' => 'Email or password is incorrect',
        'not-robot' => 'Please confirm you are not a robot',
        'link-reset-password-invalid' => 'Link is invalid or expired. Please try again',
        'password-required' => 'Please enter password',
        'password-min' => 'Password must be at least 6 characters',
        'password-confirmed' => 'Password does not match',
        'password-reset-success' => 'Password changed successfully. You can login with your new password',
        'password-reset-fail' => 'Password change failed, please try again',
    ],
    'order' => [
        'create-success' => 'Order placed successfully',
        'create-fail' => 'Order placement failed, please try again later or contact admin',
    ],
    'general' => [
        'occurred-error' => 'An error occurred, please try again later or contact administrator.',
        'try-again-later' => 'An error occurred, please try again later.',
        'order-not-found' => 'Order not found',
        'can-not-cancel-order' => 'Order cannot be cancelled',
        'can-not-refund-order' => 'Cannot refund order that has been resent',
        'cancel-order-success' => 'Order cancelled successfully',
        'cancel-order-fail' => 'Unable to cancel order at this time, please try again later',
        'email-invalid' => 'Email format is incorrect',
        'email-not-exist' => 'Email does not exist',
        'balance-not-enough' => 'Wallet balance is insufficient to complete the transaction',
        'country-required' => 'Please select country',
        'create-success' => 'Request created successfully',
    ],
    'transaction' => [
        'gift-new-user' => 'Bonus for new user',
        'refunded-order' => 'Refund for order #:id',
    ],
    'conversation' => [
        'welcome' => 'Thank you for joining our system! We are always ready to answer your questions',
    ]
];
