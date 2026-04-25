<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'organization',
        'academic_justification',
        'start_date',
        'end_date',
        'image_path',
        'caption',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }
}
