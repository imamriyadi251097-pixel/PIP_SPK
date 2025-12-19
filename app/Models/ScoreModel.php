<?php

namespace App\Models;

use CodeIgniter\Model;

class ScoreModel extends Model
{
    protected $table = 'alternative_scores';
    protected $allowedFields = ['student_id', 'criterion_id', 'value'];
}
