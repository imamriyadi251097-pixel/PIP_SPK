<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table = 'students';
    protected $allowedFields = ['nisn', 'name', 'gender', 'kelas', 'alamat'];
}
