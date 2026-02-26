<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KnowledgeBase extends Model
{
    protected $fillable = [
        'user_id',
        'content',
        'filename',
        'filepath',
        'source'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
