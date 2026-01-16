<?php

namespace App\Models;

use CodeIgniter\Model;

class ColorModel extends Model
{
    protected $table = 'colors';
    protected $primaryKey = 'id';
    protected $allowedFields = ['model_id', 'name'];

    public function getColorsByModel($model_id)
    {
        return $this->where('model_id', $model_id)->findAll();
    }
}
