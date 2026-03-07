<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingAssessment extends Model
{
    protected $table = 'training_assessments';
    protected $fillable = ["title","description","status"];
}
