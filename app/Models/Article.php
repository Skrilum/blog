<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Article extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'text',
        'title',
        'description',
        'date',
        'image',
    ];

    protected $casts = [
        'date' => 'date', // для Carbon
    ];

    public function users(): BelongsToMany 
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /**
     * Проверить, является ли пользователь автором статьи.
     *
     * @param User $user
     * @return bool|null
     */
    public function isAuthor(User $user): ?bool
    {
        if ($this->trashed()) {
            return null; // статья удалена
        }
        return $this->users()->where('user_id', $user->id)->exists();
    }
}
