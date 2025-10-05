<?php

namespace App\Models;

use App\Database\Relations\HasApiCalls;
use Database\Factories\LessonFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    /** @use HasFactory<LessonFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
    ];

    public function comments(): HasApiCalls
    {
        return new HasApiCalls($this, Comment::class, '/comments', 'postId');
    }
}
