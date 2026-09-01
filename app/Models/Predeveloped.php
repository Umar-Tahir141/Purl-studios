<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PredevelopedFit extends Model
{
    protected $fillable = [
        'name', 'category', 'product_type', 'variant_key',
        'step_1_data', 'step_2_data', 'step_3_data', 'step_4_data',
        'step_5_data', 'step_6_data', 'step_7_data',
    ];

    protected $casts = [
        'step_1_data' => 'array',
        'step_2_data' => 'array',
        'step_3_data' => 'array',
        'step_4_data' => 'array',
        'step_5_data' => 'array',
        'step_6_data' => 'array',
        'step_7_data' => 'array',
    ];

    /** Returns all 7 steps keyed 1-7, for handing straight to the frontend. */
    public function toStepsArray(): array
    {
        return [
            1 => $this->step_1_data,
            2 => $this->step_2_data,
            3 => $this->step_3_data,
            4 => $this->step_4_data,
            5 => $this->step_5_data,
            6 => $this->step_6_data,
            7 => $this->step_7_data,
        ];
    }
}