<?php

namespace App\Models;

use Database\Factories\ActivityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
#[Fillable(['title', 'description'])]
class Activity extends Model
{
    use HasFactory;

    /**
     * Get the activity updates for the activity.
     */
    public function updates()
    {
        return $this->hasMany(ActivityUpdate::class);
    }
}
