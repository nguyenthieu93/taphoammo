<?php

namespace App\Helpers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class MenuService
{
    /**
     * Get categories by type
     */
    public static function getCategoriesByType($type)
    {
        return Cache::remember("categories_{$type}", 3600, function () use ($type) {
            $categories = Category::where('type', $type)->get();

            $subMenu = [];
            foreach ($categories as $category) {
                $subMenu[] = [
                    'name' => $category->name,
                    'route' => 'user.category',
                    'route_params' => ['alias' => $category->alias],
                    'type_link' => 'internal',
                ];
            }

            return $subMenu;
        });
    }

    /**
     * Get menu items
     */
    public static function getMenuItems()
    {
        return [
            [
                'name' => __('left_menu.dashboard'),
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-dashboard">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 13m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M13.45 11.55l2.05 -2.05" />
                    <path d="M6.4 20a9 9 0 1 1 11.2 0z" />
                    </svg>',
                'route' => 'user.dashboard',
                'type_link' => 'internal',
                'active' => 'user.dashboard',
                'sub_menu' => []
            ],
            [
                'name' => auth()->check() && User::currentUser()?->role == 'seller' ? __('left_menu.my-shop') : __('left_menu.create-shop'),
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-building-store">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0" />
                    <path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4" />
                    <path d="M5 21l0 -10.15" /><path d="M19 21l0 -10.15" /><path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4" />
                </svg>',
                'route' => auth()->check() && User::currentUser()?->role == 'seller' ? 'user.seller.dashboard' : 'user.create-shop.index',
                'type_link' => 'internal',
                'active' => auth()->check() && User::currentUser()?->role == 'seller' ? 'user.seller.dashboard' : 'user.create-shop.index',
                'sub_title' => 'HOT',
                'sub_menu' => []
            ],
            [
                'name' => __('left_menu.transactions'),
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12"></path>
                    <path d="M20 12v4h-4a2 2 0 0 1 0 -4h4"></path>
                    </svg>',
                'route' => 'user.wallet.index',
                'type_link' => 'internal',
                'active' => 'user.wallet.index',
                'sub_menu' => []
            ],
            [
                'name' => __('left_menu.orders'),
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M15 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M17 17h-11v-14h-2" /><path d="M6 5l14 1l-1 7h-13" />
                    </svg>',
                'route' => 'user.orders.index',
                'type_link' => 'internal',
                'active' => 'user.orders.index',
                'sub_menu' => []
            ],
            [
                'name' => __('left_menu.software'),
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4" />
                    <path d="M4 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4" />
                    <path d="M14 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4" />
                    <path d="M14 7l6 0" /><path d="M17 4l0 6" />
                    </svg>',
                'route' => '#',
                'type_link' => 'internal',
                'active' => 'user.category',
                'sub_menu' => self::getCategoriesByType('software')
            ],
            [
                'name' => __('left_menu.gaming'),
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 5h3.5a5 5 0 0 1 0 10h-5.5l-4.015 4.227a2.3 2.3 0 0 1 -3.923 -2.035l1.634 -8.173a5 5 0 0 1 4.904 -4.019h3.4" />
                    <path d="M14 15l4.07 4.284a2.3 2.3 0 0 0 3.925 -2.023l-1.6 -8.232" /><path d="M8 9v2" /><path d="M7 10h2" /><path d="M14 10h2" />
                    </svg>',
                'route' => '#',
                'type_link' => 'internal',
                'active' => 'user.category',
                'sub_menu' => self::getCategoriesByType('gaming')
            ],
            [
                'name' => __('left_menu.social'),
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 5a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M3 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M17 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M9 14a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" /><path d="M12 7l0 4" /><path d="M6.7 17.8l2.8 -2" /><path d="M17.3 17.8l-2.8 -2" /></svg>',
                'route' => '#',
                'type_link' => 'internal',
                'active' => 'user.category',
                'sub_menu' => self::getCategoriesByType('social')
            ],
            [
                'name' => __('left_menu.email'),
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 19h-5a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v4.5" /><path d="M3 7l9 6l9 -6" /><path d="M17.8 20.817l-2.172 1.138a.392 .392 0 0 1 -.568 -.41l.415 -2.411l-1.757 -1.707a.389 .389 0 0 1 .217 -.665l2.428 -.352l1.086 -2.193a.392 .392 0 0 1 .702 0l1.086 2.193l2.428 .352a.39 .39 0 0 1 .217 .665l-1.757 1.707l.414 2.41a.39 .39 0 0 1 -.567 .411l-2.172 -1.138" /></svg>',
                'route' => '#',
                'type_link' => 'internal',
                'active' => 'user.category',
                'sub_menu' => self::getCategoriesByType('email')
            ],
            [
                'name' => __('left_menu.streaming'),
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 10a4 4 0 0 1 4 -4h10a4 4 0 0 1 4 4v6a4 4 0 0 1 -4 4h-10a4 4 0 0 1 -4 -4v-6" /><path d="M8 3l2 3" /><path d="M16 3l-2 3" /><path d="M9 13v-2" /><path d="M15 11v2" /></svg>',
                'route' => '#',
                'type_link' => 'internal',
                'active' => 'user.category',
                'sub_menu' => self::getCategoriesByType('streaming')
            ],
            [
                'name' => __('left_menu.ticket'),
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-ticket">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 5l0 2" /><path d="M15 11l0 2" /><path d="M15 17l0 2" />
                <path d="M5 5h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-3a2 2 0 0 0 0 -4v-3a2 2 0 0 1 2 -2" />
                </svg>',
                'route' => 'user.ticket',
                'type_link' => 'internal',
                'active' => 'user.ticket',
                'sub_menu' => []
            ],
            [
                'name' => __('left_menu.logout'),
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                   <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                   <path d="M10 8v-2a2 2 0 0 1 2 -2h7a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-2"></path>
                   <path d="M15 12h-12l3 -3"></path>
                   <path d="M6 15l-3 -3"></path>
                </svg>',
                'route' => 'user.logout',
                'type_link' => 'internal',
                'active' => 'user.logout',
                'sub_menu' => []
            ]
        ];
    }
}