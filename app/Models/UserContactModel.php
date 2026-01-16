<?php

namespace App\Models;

use CodeIgniter\Model;


class UserContactModel extends Model
{
    protected $table = 'user_contacts';  // The main table
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email', 'phone_number', 'image'];
    public $timestamps = true;

    // Method to insert image into the 'uploaded_images' table
    public function insertImage($filename)
    {
        // Insert into uploaded_images table
        $db = \Config\Database::connect();
        $builder = $db->table('uploaded_images');
        
        $builder->insert([
            'filename'    => $filename,
            'uploaded_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
