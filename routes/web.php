<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\User;
use App\Http\Controllers\Seller;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::domain(config('custom.admin_domain'))->middleware(['web', 'admin_domain_check'])->name('admin.')->group(function () {
    Route::middleware('admin')->group(function () {

        Route::prefix('banner')->name('banner.')->group(function () {
            Route::get('/', [Admin\BannerController::class, 'index'])->name('index');
            Route::post('/store', [Admin\BannerController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [Admin\BannerController::class, 'edit'])->name('edit');
            Route::post('/{id}/update', [Admin\BannerController::class, 'update'])->name('update');
            Route::delete('/{id}/delete', [Admin\BannerController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/toggle-status', [Admin\BannerController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/{id}/update-sort', [Admin\BannerController::class, 'updateSort'])->name('update-sort');
            Route::post('/batch-update-sort', [Admin\BannerController::class, 'batchUpdateSort'])->name('batch-update-sort');
        });

        Route::prefix('tickets')->name('tickets.')->group(function() {
            Route::get('/', [Admin\TicketController::class, 'index'])->name('index');
            Route::get('/tickets/{ticket}', [Admin\TicketController::class, 'show'])->name('show');
            Route::post('/tickets/{ticket}/reply', [Admin\TicketController::class, 'reply'])->name('reply');
            Route::post('/tickets/{ticket}/close', [Admin\TicketController::class, 'close'])->name('close');
            Route::post('/{ticket}/completed', [Admin\TicketController::class, 'completed'])->name('completed');
        });

        Route::prefix('alerts')->name('alerts.')->group(function () {
            Route::get('/', [Admin\AlertController::class, 'index'])->name('index');
            Route::get('/create', [Admin\AlertController::class, 'create'])->name('create');
            Route::post('/create', [Admin\AlertController::class, 'store'])->name('store');
            Route::get('/{id}', [Admin\AlertController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [Admin\AlertController::class, 'edit'])->name('edit');
            Route::post('/{id}/edit', [Admin\AlertController::class, 'update'])->name('update');
            Route::get('/{id}/delete', [Admin\AlertController::class, 'destroy'])->name('destroy');
        });
        Route::prefix('category')->name('category.')->group(function () {
            Route::get('/', [Admin\CategoryController::class, 'index'])->name('index');
            Route::get('/create', [Admin\CategoryController::class, 'create'])->name('create');
            Route::post('/create', [Admin\CategoryController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [Admin\CategoryController::class, 'edit'])->name('edit');
            Route::post('/{id}/edit', [Admin\CategoryController::class, 'update'])->name('update');
            Route::get('/{id}/delete', [Admin\CategoryController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('/members')->name('members.')->group(function () {
            Route::get('/', [Admin\MemberController::class, 'index'])->name('index');
            Route::get('/search', [Admin\MemberController::class, 'search'])->name('search');
            Route::get('/{id}', [Admin\MemberController::class, 'show'])->name('show');
            Route::get('/{id}/reset-password', [Admin\MemberController::class, 'resetPassword'])->name('reset-password');
            Route::get('/{id}/edit', [Admin\MemberController::class, 'edit'])->name('edit');
            Route::post('/{id}/edit', [Admin\MemberController::class, 'update'])->name('update');
            Route::get('/{id}/delete', [Admin\MemberController::class, 'destroy'])->name('destroy');
            Route::get('/{id}/update-balance', [Admin\MemberController::class, 'updateBalance'])->name('update-balance');
        });
        
        Route::prefix('seller')->name('seller.')->group(function () {
            Route::get('/transactions', [Admin\SellerTransactionController::class, 'getTransactionsWithdraw'])->name('transactions-withdraw');
            Route::post('/transactions/{id}/update-status', [Admin\SellerTransactionController::class, 'updateStatus'])->name('transactions.update-status');
        });

        Route::prefix('wallet')->name('wallet.')->group(function () {
            Route::get('/', [Admin\WalletController::class, 'index'])->name('index');
        });

        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [Admin\OrderController::class, 'index'])->name('index');
            Route::get('/{id}/show', [Admin\OrderController::class, 'show'])->name('show');
        });
        Route::prefix('shop')->name('shop.')->group(function () {
            Route::get('/', [Admin\ShopController::class, 'index'])->name('index');
            Route::get('/{id}/detail', [Admin\ShopController::class, 'detail'])->name('detail');
            Route::post('/{id}/status', [Admin\ShopController::class, 'updateStatus'])->name('update-status'); // ✅ Thêm route này
        });
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [Admin\ProductController::class, 'index'])->name('index');
            Route::get('/{id}/show', [Admin\ProductController::class, 'show'])->name('show');
        });
    });

    Route::prefix('/account')->group(function () {
        Route::get('/', function () {
            return 'account';
        })->name('account');
    });
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [Admin\AccountController::class, 'profile'])->name('profile');
    Route::post('/profile', [Admin\AccountController::class, 'updateProfile'])->name('profile.post');
    Route::get('/login', [Admin\AuthController::class, 'login'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'posLoginWithEmail'])->name('login.post');
    Route::get('/logout', [Admin\AuthController::class, 'logout'])->name('logout');

    Route::fallback(function () {
        abort(404, 'Trang không tồn tại trong admin domain');
    });
});
Route::domain(config('custom.user_domain'))->middleware(['web'])->name('user.')->group(function () {
    Route::get('lang/{lang}', [User\CommonController::class, 'changeLanguage'])->name('change-lang')->where('lang', 'vi|en');
    Route::get('/coming-soon', [User\CommonController::class, 'coming'])->name('coming-soon');
    Route::get('/privacy-policy', [User\CommonController::class, 'privacy'])->name('privacy');
    Route::get('/terms-of-service', [User\CommonController::class, 'term'])->name('term');
    Route::get('/contact', [User\CommonController::class, 'contact'])->name('contact');
    Route::get('/ticket', [User\TicketController::class, 'index'])->name('ticket');
    Route::post('/ticket', [User\TicketController::class, 'store'])->name('ticket.store');
    Route::post('/{ticket}/escalate', [User\TicketController::class, 'escalate'])->name('ticket.escalate');
    Route::get('/ticket/{ticket}', [User\TicketController::class, 'show'])->name('ticket.show');
    Route::post('/ticket/{ticket}/reply', [User\TicketController::class, 'reply'])->name('ticket.reply');
    Route::patch('/ticket/{ticket}/cancel', [User\TicketController::class, 'cancel'])->name('ticket.cancel');

    Route::group(['middleware' => ['set-locale', 'two-factor-auth']], function () {
        Route::get('/shop/{slug}', [User\ProductController::class, 'detailShop'])->name('detail-shop');
        Route::get('/category/{alias}', [User\ProductController::class, 'category'])->name('category');
        Route::get('/product/{id}', [User\ProductController::class, 'show'])->name('product');
        Route::get('/bank', [User\AccountController::class, 'bank'])->name('bank')->middleware('user');
        Route::post('/bank', [User\AccountController::class, 'bankStore'])->name('bank.store')->middleware('user');

        Route::prefix('/account')->group(function () {
            Route::get('/', function () {
                return 'account';
            })->name('account');
            Route::get('/link-telegram', [User\UserTelegramController::class, 'linkTelegram'])->name('account.link-telegram');
            Route::post('init', [User\AccountController::class, 'initNewUser'])->name('account.init')->middleware('user');
        });

        Route::get('/', [User\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [User\AccountController::class, 'profile'])->name('profile')->middleware('user');
        Route::post('/profile', [User\AccountController::class, 'updateProfile'])->name('profile.post')->middleware('user');
        Route::get('/completed-tour', [User\AccountController::class, 'completedTour'])->name('completed-tour');
        
        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [User\NotificationController::class, 'index'])->name('index');
            Route::get('/delete-all', [User\NotificationController::class, 'destroyAll'])->name('destroy-all');
            Route::get('/mark-all-as-read', [User\NotificationController::class, 'markAllAsRead'])->name('mark-all-as-read');
            Route::get('/mark-all-as-unread', [User\NotificationController::class, 'markAllAsUnread'])->name('mark-all-as-unread');
            Route::get('/{id}', [User\NotificationController::class, 'show'])->name('show');
            Route::get('/{id}/delete', [User\NotificationController::class, 'destroy'])->name('destroy');
            Route::get('/{id}/mark-as-read', [User\NotificationController::class, 'markAsRead'])->name('mark-as-read');
            Route::get('/{id}/mark-as-unread', [User\NotificationController::class, 'markAsUnread'])->name('mark-as-unread');
        });

        Route::prefix('wallet')->name('wallet.')->group(function () {
            Route::get('/', [User\WalletController::class, 'index'])->name('index')->middleware('user');
            Route::get('/create-wallet-crypto/{currency}/{network}', [User\WalletController::class, 'createWalletCrypto'])->name('create-wallet-crypto');
        });

        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [User\OrderController::class, 'index'])->name('index');
            Route::get('/{id}', [User\OrderController::class, 'show'])->name('show');
            Route::post('/create', [User\OrderController::class, 'storeOrder'])->name('create');
            Route::post('/{id}/confirm', [User\OrderController::class, 'confirmOrder'])->name('confirm');
        });

        Route::prefix('reviews')->name('reviews.')->group(function () {
            Route::post('/{orderId}', [User\ReviewController::class, 'store']);
        });

        Route::prefix('create-shop')->name('create-shop.')->group(function () {
            Route::get('/', [User\ShopController::class, 'index'])->name('index')->middleware('user');
            Route::get('/create', [User\ShopController::class, 'create'])->name('create')->middleware('user');
            Route::post('/store', [User\ShopController::class, 'store'])->name('store');
            Route::get('/delete-logo', [User\ShopController::class, 'deleteLogo'])->name('delete-logo')->middleware('user');
            Route::get('/{id}/edit', [User\ShopController::class, 'edit'])->name('edit')->middleware('user');
            Route::post('/{id}/edit', [User\ShopController::class, 'update'])->name('update');
            Route::get('/{id}/stop', [User\ShopController::class, 'stop'])->name('stop')->middleware('user');
        });
        Route::prefix('seller')->name('seller.')->group(function () {
                            // Tickets
            Route::prefix('tickets')->name('tickets.')->group(function () {
                Route::get('/', [Seller\TicketController::class, 'index'])->name('index');
                Route::get('/{ticket}', [Seller\TicketController::class, 'show'])->name('show');
                Route::post('/{ticket}/completed', [Seller\TicketController::class, 'completed'])->name('completed'); 
                Route::post('/{ticket}/reply', [Seller\TicketController::class, 'reply'])->name('reply');
            });
            Route::get('/dashboard', [Seller\DashboardController::class, 'dashboard'])->name('dashboard')->middleware('user');
            Route::get('/change-status', [Seller\DashboardController::class, 'changeStatus'])->name('change-status')->middleware('user');
            Route::get('/profile', [Seller\DashboardController::class, 'profile'])->name('profile')->middleware('user');
            Route::post('/profile', [Seller\DashboardController::class, 'updateProfile'])->name('updateProfile');
            Route::get('/wallet', [Seller\WalletController::class, 'index'])->name('wallet')->middleware('user');
            Route::get('/create-pin', [Seller\WalletController::class, 'createPin'])->name('create-pin')->middleware('user');
            Route::post('/create-pin', [Seller\WalletController::class, 'storePin'])->name('store-pin');
            Route::post('/verify-pin', [Seller\WalletController::class, 'verifyPin'])->name('verify-pin');
            Route::post('/withdraw', [Seller\WalletController::class, 'withdraw'])->name('withdraw')->middleware('user');
            Route::get('/orders', [Seller\OrderController::class, 'index'])->name('order')->middleware('user');
            Route::get('/products', [Seller\ProductController::class, 'index'])->name('product')->middleware('user');
            Route::get('/add-product', [Seller\ProductController::class, 'create'])->name('add-product')->middleware('user');
            Route::post('/add-product', [Seller\ProductController::class, 'store'])->name('store-product');
            Route::get('/{id}/order', [Seller\OrderController::class, 'show'])->name('order.show')->middleware('user');
            Route::get('/{id}/edit-product', [Seller\ProductController::class, 'edit'])->name('edit-product')->middleware('user');
            Route::put('/{id}/edit-product', [Seller\ProductController::class, 'update'])->name('update-product');
            Route::post('/{id}/delete', [Seller\ProductController::class, 'destroy'])->name('destroy-product')->middleware('user');
            Route::post('/product/{id}/quick-update', [Seller\ProductController::class, 'quickUpdate'])->name('quick-update-product')->middleware('user');
            Route::post('/product/{id}/add-items', [Seller\ProductController::class, 'addItems'])->name('product.add-items');
        });
    });

    Route::middleware(['set-locale'])->group(function () {
        Route::prefix('two-factor-auth')->name('two-factor-auth.')->group(function () {
            Route::get('/enable', [User\TwoFactorAuthController::class, 'enable'])->name('enable')->middleware('user');
            Route::post('/enable', [User\TwoFactorAuthController::class, 'posEnable'])->name('enable.post')->middleware('user');
            Route::get('/disable', [User\TwoFactorAuthController::class, 'disable'])->name('disable')->middleware('user');
            Route::get('/verify', [User\TwoFactorAuthController::class, 'verify'])->name('verify')->middleware('user');
            Route::post('/verify', [User\TwoFactorAuthController::class, 'posVerify'])->name('verify.post')->middleware('user');
        });
        Route::get('/register', [User\AuthController::class, 'register'])->name('register');
        Route::post('/register', [User\AuthController::class, 'posRegister'])->name('register.post');
        Route::get('/login', [User\AuthController::class, 'login'])->name('login');
        Route::post('/login', [User\AuthController::class, 'posLoginWithEmail'])->name('login.post');
        Route::get('/login/{provider}', [User\AuthController::class, 'loginProvider'])->name('login.provider');
        Route::get('/login/{provider}/callback', [User\AuthController::class, 'loginProviderCallback'])->name('login.provider.callback');
        Route::get('/logout', [User\AuthController::class, 'logout'])->name('logout');
        Route::get('forgot-password', [User\AuthController::class, 'forgotPassword'])->name('forgot-password');
        Route::post('forgot-password', [User\AuthController::class, 'sendResetPasswordEmail'])->name('forgot-password.post');
        Route::get('forgot-password/success', [User\AuthController::class, 'showSuccessSendMail'])->name('forgot-password.success');
        Route::get('reset-password/{token}', [User\AuthController::class, 'resetPassword'])->name('reset-password');
        Route::post('reset-password/{token}', [User\AuthController::class, 'postResetPassword'])->name('reset-password.post');
    });
});

