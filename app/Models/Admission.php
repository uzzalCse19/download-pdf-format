<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit',
        'gst_roll',
        'candidate_name',
        'father_name',
        'mother_name',
        'quota',
        'pending_bills',
        'paid_bills',
        'subject_choices',
        'payment_instructions',
    ];

    protected $casts = [
        'pending_bills' => 'array',
        'paid_bills' => 'array',
        'subject_choices' => 'array',
    ];
}