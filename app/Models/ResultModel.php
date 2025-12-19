<?php

namespace App\Models;

use CodeIgniter\Model;

class ResultModel extends Model
{
    protected $table = 'results';
    protected $primaryKey = 'id';
    protected $allowedFields = ['student_id', 'score', 'ranking', 'created_at'];

    public function truncate()
    {
        $this->db->table($this->table)->truncate();
    }
}
