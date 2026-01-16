<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    

    
    protected $DBGroup = 'default'; // this connects to dealership2, based on .env
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    protected $allowedFields = [
        'user_key', 'employee_no', 'first_name', 'middle_name', 'last_name',
        'mobile_nbr', 'email', 'user_name', 'user_password', 'last_login',
        'user_hash', 'user_role', 'company', 'default_branch', 'position',
        'reports_to', 'is_active', 'is_locked', 'created_by', 'created_at'
    ];


    protected $useAutoIncrement = true;
    protected $useTimestamps = false; // Or true if using `created_at`


}
