<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfileModel extends Model
{
    protected $table            = 'profile';
    protected $primaryKey       = 'RecID';
    protected $allowedFields    = [
        'RecID',
        'Uid',
        'Path',
        'UploadDate'
    ];

    public function save_profile($data){
        // return $this->db->insert('profile', $data);
        $sql = $this->insert($data);
        return $sql;
    }

    public function get_uploaded_image($id){
        $sql = "SELECT * FROM profile WHERE Uid = ?";
        return $this->query($sql, array($id))->getResult();
    }

    public function update_prof($data,$id){
        $this->db->table('profile')->update($data);
    }
}
