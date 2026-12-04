<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'parent_id',
        'user_id',
        'author_name',
        'author_email',
        'content',
        'status',
        'is_read',
        'likes_count',
        'is_author_liked',
        'is_reported',
        'report_reason',
        'reports_count',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'likes_count' => 'integer',
        'is_author_liked' => 'boolean',
        'is_reported' => 'boolean',
        'reports_count' => 'integer',
    ];

    /**
     * Bài viết mà bình luận này thuộc về
     */
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * Tài khoản người dùng đã viết bình luận (nếu có đăng nhập)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Bình luận cha (nếu đây là câu trả lời)
     */
    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    /**
     * Danh sách các câu trả lời thuộc bình luận này
     */
    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id')->orderBy('id', 'asc');
    }
}
