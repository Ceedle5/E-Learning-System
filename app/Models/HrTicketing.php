<?php

namespace App\Models;

use CodeIgniter\Model;

class VendorModel extends Model
{
    protected $db;
    protected $session;
    protected $table = 'tbl_vendor_accreditation';
    protected $primaryKey = 'id';
    protected $allowedFields = ['transactionID','application','accountName','branch','accountNumber','contactPerson','contactNumber','tin','address',
    'businessAddress','emailAddress','employeeName','position','applicationDate','itemType','company','attachment','idUpload','holder','sequence','createdAt',
    'departmentName','tradeDate','EmployeeNo','requestorId'
    ];


    public function __construct()
    {
        $this->db = \Config\Database::connect('ffe');
        $this->session = \Config\Services::session();
        helper('utility');
    }


  
}
