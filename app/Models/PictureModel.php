<?php

namespace App\Models;

use CodeIgniter\Model;

class PictureModel extends Model
{
    protected $table = 'pictures';
    protected $primaryKey = 'id';
    protected $allowedFields = ['color_id', 'image_path'];

    public function getImageByColor($color_id)
    {
        return $this->where('color_id', $color_id)->first();
    }
}
