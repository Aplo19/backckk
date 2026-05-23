<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Product extends Model
{
    use LogsActivity;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'stock',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('product')
            ->logOnly(['category_id', 'name', 'description', 'price', 'stock'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn (string $eventName) => "Product {$eventName}");
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
