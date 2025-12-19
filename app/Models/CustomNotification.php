<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomNotification extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];

    public function people()
    {
        return $this->belongsTo(People::class);
    }
    public function scopeSearch($query, $search)
    {
        if (!$search) {
            return $query;
        }
        $query->where('title', 'like', '%' . $search . '%')
            ->orWhere('due_date', 'like', '%' . $search . '%')
            ->orWhereHas('people', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            });
    }
}
