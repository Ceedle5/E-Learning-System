<?php

namespace App\Models;

use CodeIgniter\Model;

class AcceptanceModel extends Model
{
    protected $DBGroup    = 'ffe';
    protected $table      = 'tblfoaa_masterfile';
    protected $primaryKey = 'foaa_id';
    protected $returnType = 'array';

    public function getAllJoined()
    {
        return $this->db
            ->table('tblfoaa_masterfile f')
            ->select([
                'f.foaa_number',
                'ft.label           AS type',            // <-- new join for type
                'f.assigned_date',
                'f.assigned_by',
                'mf.ffe_type',
                'mf.acquisition_cost',
                'f.holder',
            ])
            ->join('tblffe_masterfile mf', 'mf.id = f.ffe_id', 'left')
            ->join('tblffe_type ft',         'ft.id = mf.ffe_type',  'left')  //Lookup join
            ->orderBy('f.assigned_date', 'DESC')
            ->get()
            ->getResultArray();
    }   


    // public function countForApproval()
    // {
    //     return $this->db
    //         ->table('acquireall_list_vw')
    //         ->where('status', 'FOR APPROVAL') // ✅ valid column. tTgis is the column where see the pending approval
    //         ->countAllResults();
    // }



    public function getApprovals($employee_id)
    {
        $sql = "SELECT 
                    foaa_id,
                    foaa_number,
                    CONCAT(b.first, ' ' , b.middle, ' ', b.last) AS holder,
                    CONCAT(c.first, ' ', c.middle, ' ', c.last) AS assigned_by,
                    a.assigned_date,
                    a.ffe_id,
                    e.label AS ffe_type,
                    d.acquisition_cost
                FROM dbo.tblfoaa_masterfile a 
                LEFT JOIN dbo.system_accounts b ON a.holder = b.employee_id
                LEFT JOIN dbo.system_accounts c ON a.assigned_by = c.employee_id
                LEFT JOIN dbo.tblffe_masterfile d ON a.ffe_id = d.id
                LEFT JOIN dbo.tblffe_type e ON ffe_type = e.id
                WHERE current_approver = ?
                  AND a.request_status = 1";
    
        return $this->db->query($sql, [$employee_id])->getResult(); // returns array of rows
    }
    


    function countForAcceptance($employee_id){
        $sql = "SELECT 
                    foaa_id,
                    foaa_number,
                    CONCAT(b.first, ' ', b.middle, ' ', b.last) as holder,
                    CONCAT(c.first, ' ', c.middle, ' ', c.last) as assigned_by,
                    a.assigned_date,
                    a.ffe_id,
                    e.label as ffe_type,
                    d.acquisition_cost
                FROM dbo.tblfoaa_masterfile a 
                LEFT JOIN dbo.system_accounts b ON a.holder = b.employee_id
                LEFT JOIN dbo.system_accounts c ON a.assigned_by = c.employee_id
                LEFT JOIN dbo.tblffe_masterfile d ON a.ffe_id = d.id
                LEFT JOIN dbo.tblffe_type e ON ffe_type = e.id
                WHERE a.request_status = 2
                AND a.holder = ?";
    
        return $this->db->query($sql, [$employee_id])->getResult(); 
    }
    
    


    public function countForApproved()
    {
        return $this->db
            ->table('acquireall_list_vw')
            ->where('status', 'APPROVED')
            ->countAllResults();
    }
    

    
    
}
