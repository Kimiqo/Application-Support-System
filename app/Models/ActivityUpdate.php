<?php

namespace App\Models;

use Database\Factories\ActivityUpdateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $activity_id
 * @property int $user_id
 * @property string $status
 * @property string|null $remark
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
#[Fillable(['activity_id', 'user_id', 'status', 'remark'])]
class ActivityUpdate extends Model
{
    use HasFactory;

    /**
     * Get the activity that owns the update.
     */
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    /**
     * Get the user who created the update.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
