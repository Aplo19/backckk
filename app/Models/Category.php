<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Category extends Model
{
    use LogsActivity;

    protected $fillable = [
        'name',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('category')
            ->logOnly(['name'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn (string $eventName) => "Category {$eventName}");
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
