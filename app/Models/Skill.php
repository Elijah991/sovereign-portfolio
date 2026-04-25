<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'category',
        'proficiency_level',
        'is_featured',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'proficiency_level' => 'integer',
            'is_featured' => 'boolean',
        ];
    }
}
