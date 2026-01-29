<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\OrderStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'title',
        'category',
        'content',
        'attachments_file',
        'status',
        'replies',
        'escalated',        // ✅ Thêm
        'escalated_at',     // ✅ Thêm
        'escalated_by',     // ✅ Thêm
    ];

    protected $casts = [
        'attachments_file' => 'array',
        'replies' => 'array',
        'escalated' => 'boolean',           // ✅ Thêm cast
        'escalated_at' => 'datetime',       // ✅ Thêm cast
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // ✅ Thêm relationship cho escalated_by
    public function escalatedBy()
    {
        return $this->belongsTo(User::class, 'escalated_by');
    }

    // Static methods để lấy config
    public static function getCategories()
    {
        return config('core.categories');
    }

    public static function getStatuses()
    {
        return config('core.statuses');
    }

    public static function getCategoryKeys()
    {
        return array_keys(config('core.categories'));
    }

    public static function getStatusKeys()
    {
        return array_keys(config('core.statuses'));
    }

    // Helper methods
    public function getCategoryNameAttribute()
    {
        return config('core.categories')[$this->category] ?? $this->category;
    }

    public function getStatusNameAttribute()
    {
        return config('core.statuses')[$this->status] ?? $this->status;
    }

    // Thêm reply mới
    public function addReply($userId, $userType, $content)
    {
        $replies = $this->replies ?? [];
        
        $replies[] = [
            'user_id' => $userId,
            'user_type' => $userType,
            'content' => $content,
            'created_at' => now()->toDateTimeString(),
        ];
        
        $this->update([
            'replies' => $replies,
            //'status' => $userType === 'admin' ? 'completed' : 'pending',
        ]);
    }

    // Lấy replies với thông tin user
    public function getRepliesWithUserAttribute()
    {
        if (empty($this->replies)) {
            return [];
        }
    
        // Lấy tất cả user một lần để tránh N+1
        $userIds = array_unique(array_column($this->replies, 'user_id'));
        $users = \App\Models\User::whereIn('id', $userIds)->with('shop')->get()->keyBy('id');
    
        // Xác định seller của ticket này (người bán trong đơn hàng)
        $ticketSellerId = $this->order->seller_id ?? null;
    
        return collect($this->replies)->map(function ($reply) use ($users, $ticketSellerId) {
            $user = $users->get($reply['user_id']);
            
            // Xác định vai trò THỰC TẾ trong ticket này
            $actualUserType = $reply['user_type'] ?? 'user';
            
            // Nếu user_type là 'seller', kiểm tra xem có phải seller của ticket này không
            if ($actualUserType === 'seller' && $user) {
                // Nếu user_id = seller_id của đơn hàng → đây là seller thật
                // Nếu không → đây là buyer (dù có role seller ở chỗ khác)
                if ($user->id != $ticketSellerId) {
                    $actualUserType = 'user'; // Đổi thành user/buyer
                }
            }
            
            // Xác định tên hiển thị
            
            if ($user) {
                if ($actualUserType === 'seller' && $user->shop) {
                    // Seller của ticket này → hiển thị tên shop
                    $displayName = $user->shop->name;
                } elseif ($actualUserType === 'admin') {
                    // Admin
                    $displayName = 'Quản trị viên';
                } else {
                    // Buyer (kể cả khi họ có role seller ở nơi khác)
                    $displayName = $user->name;
                }
            } else {
                $displayName = 'Quản trị viên';
            }
            
            return [
                'user_id' => $reply['user_id'],
                'user_type' => $actualUserType, // ✅ Đã được chuẩn hóa
                'user_name' => $displayName,
                'content' => $reply['content'],
                'created_at' => Carbon::parse($reply['created_at']),
            ];
        });
    }

    public function hasReplies()
    {
        return !empty($this->replies);
    }

    // ✅ Thêm helper method cho escalation
    public function isEscalated()
    {
        return $this->escalated === true;
    }

    public function escalate($userId, $reason = null)
    {
        $this->update([
            'escalated' => true,
            'escalated_at' => now(),
            'escalated_by' => $userId,
        ]);

        // Thêm reply ghi nhận
        if ($reason) {
            $this->addReply($userId, 'seller', '🔔 Đã yêu cầu Admin hỗ trợ. Lý do: ' . $reason);
        }
    }

    public static function getPendingTicket()
    {
        $count = self::where('status', OrderStatusEnum::PENDING)
                    ->count();

        return $count;
    }
}