<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelModel extends Model
{
    protected $table = 'models';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name'];
}
