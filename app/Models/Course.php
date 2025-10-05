<?php

namespace App\Models;

use App\Database\Relations\HasManyByIds;
use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'instructor_ids',
    ];

    public function instructors(): HasManyByIds
    {
        return new HasManyByIds($this, Instructor::class, 'instructor_ids', 'id');
    }
}
