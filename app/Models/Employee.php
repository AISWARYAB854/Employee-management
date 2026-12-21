<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'date_of_birth', 'gender', 'address', 'profile_photo', 'department_id'];

    protected function casts(): array
    {
        return ['date_of_birth' => 'date'];
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
