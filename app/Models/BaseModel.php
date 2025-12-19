<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\DateFormatter;

class BaseModel extends Model
{
    protected function serializeDate(\DateTimeInterface $date): string
    {
        return DateFormatter::format($date);
    }
}