<?php

namespace App\Models;

use CodeIgniter\Model;

class ListModel extends Model
{
    protected $DBGroup = 'ffe'; // Use your SQL Server DB group name
    protected $table = 'tblffe_masterfile';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id',
        'ffe_no',
        'ffe_type',
        'ffe_desc',
        'location_branch',
        'acquisition_cost',
        'netbook_value',
        'asset_currentlife',
        'ffe_type'
    ];



    public function getFfeDataByEmployee($employee_id)
    {
        $sql = "
            SELECT
                a.id,
                b.label AS ffe_type,
                c.label AS ffe_desc,
                d.label AS purpose,
                e.branch_value AS location_branch,
                f.label AS status,
                a.acquisition_date,
                a.accumulated_depreciation,
                a.netbook_value,
                a.useful_life,
                DATEDIFF(MONTH, a.acquisition_date, GETDATE()) AS life,
                a.salvage_value,
                a.acquisition_cost,
                g.label AS department,
                h.label AS acquisition,
                a.monthly_depreciation,
                a.ffe_no
            FROM dbo.tblffe_masterfile a
            INNER JOIN dbo.tblffe_type b ON a.ffe_type = b.id
            INNER JOIN dbo.tblffe_desc c ON a.ffe_desc = c.id
            INNER JOIN dbo.tblpurpose d ON a.purpose = d.id
            INNER JOIN dbo.system_branch e ON a.location_branch = e.branch_id
            INNER JOIN dbo.tblstatus f ON a.status = f.id
            INNER JOIN dbo.tbldepartments g ON a.department = g.id
            INNER JOIN dbo.tblacquisition h ON a.acquisition_type = h.id
            LEFT JOIN dbo.tblfoaa_masterfile i ON a.id = i.ffe_id AND i.request_status = 3
            WHERE a.request_status = 1
              AND i.holder = ?
        ";

        return $this->db->query($sql, [$employee_id])->getResult();
    }




    public function myasset_list($employee_id)
	{
		$sql = "SELECT
				a.id,
				b.label as ffe_type,
				c.label as ffe_desc,
				d.label as purpose,
				e.branch_value as location_branch,
				f.label as status,
				a.acquisition_date,
				a.accumulated_depreciation,
				a.netbook_value,
				a.useful_life,
				DATEDIFF(month, a.acquisition_date, getdate())as life,
				a.salvage_value,
				a.acquisition_cost,
				g.label as department,
				h.label as acquisition,
       			a.monthly_depreciation,
       			a.ffe_no
			FROM dbo.tblffe_masterfile a
			 INNER JOIN dbo.tblffe_type b on a.ffe_type = b.id
			 INNER JOIN dbo.tblffe_desc c on a.ffe_desc = c.id
			 INNER JOIN dbo.tblpurpose d on a.purpose = d.id
			 INNER JOIN dbo.system_branch e on a.location_branch = e.branch_id
			 INNER JOIN dbo.tblstatus f on a.status= f.id
			 INNER JOIN dbo.tbldepartments g on a.department = g.id
			 INNER JOIN dbo.tblacquisition h on a.acquisition_type  = h.id
			 LEFT JOIN dbo.tblfoaa_masterfile i on a.id = i.ffe_id and i.request_status = 3 
			 WHERE a.request_status = 1
			 and i.holder = '$employee_id'";
        return $this->db->query($sql, [$employee_id])->getResult();
	}


    // function asset_for_acceptance($employee_id){
    // 	$sql = "
    //     SELECT 
    // 			foaa_id,
    // 			foaa_number,
    // 			CONCAT(b.first, ' ' , b.middle, ' ', b.last)as holder,
    // 			CONCAT(c.first, ' ', c.middle, ' ', c.last)as assigned_by,
    // 			a.assigned_date,
    // 			a.ffe_id,
    // 			e.label as ffe_type,
    // 			d.acquisition_cost
    // 			FROM dbo.tblfoaa_masterfile a 
    // 			LEFT JOIN dbo.system_accounts b on a.holder = b.employee_id
    // 			LEFT JOIN dbo.system_accounts c on a.assigned_by = c.employee_id
    // 			LEFT JOIN dbo.tblffe_masterfile d on a.ffe_id = d.id
    // 			LEFT JOIn dbo.tblffe_type e on ffe_type = e.id
    // 			WHERE a.request_status = 2
    // 			AND a.holder = '$employee_id'
    //             ";

    //       return $this->db->query($sql, [$employee_id])->getResult();

    // }



    // public function asset_for_acceptance($employee_id)
    // {
    //     $sql = "
    //         SELECT 
    //             a.foaa_number, 
    //             a.assigned_date, 
    //             a.ffe_id,  -- ✅ Add this line
    //             CONCAT(c.first, ' ', c.middle, ' ', c.last) AS assigned_by, 
    //             e.label AS ffe_type, 
    //             d.acquisition_cost
    //         FROM dbo.tblfoaa_masterfile a
    //         LEFT JOIN dbo.system_accounts b ON a.holder = b.employee_id
    //         LEFT JOIN dbo.system_accounts c ON a.assigned_by = c.employee_id
    //         LEFT JOIN dbo.tblffe_masterfile d ON a.ffe_id = d.id
    //         LEFT JOIN dbo.tblffe_type e ON d.ffe_type = e.id
    //         WHERE a.request_status = 2 AND a.holder = ?
    //     ";

    //     return $this->db->query($sql, [$employee_id])->getResult(); // returns stdClass (object)
    // }



    function asset_for_acceptance($employee_id)
    {
        $sql = "SELECT 
				foaa_id,
				foaa_number,
				CONCAT(b.first, ' ' , b.middle, ' ', b.last)as holder,
				CONCAT(c.first, ' ', c.middle, ' ', c.last)as assigned_by,
				a.assigned_date,
				a.ffe_id,
				e.label as ffe_type,
				d.acquisition_cost
				FROM dbo.tblfoaa_masterfile a 
				LEFT JOIN dbo.system_accounts b on a.holder = b.employee_id
				LEFT JOIN dbo.system_accounts c on a.assigned_by = c.employee_id
				LEFT JOIN dbo.tblffe_masterfile d on a.ffe_id = d.id
				LEFT JOIn dbo.tblffe_type e on ffe_type = e.id
				WHERE a.request_status = 2
				AND a.holder = '$employee_id'";

        return $this->db->query($sql, [$employee_id])->getResult(); // returns stdClass (object)
    }



    public function getTypeCounts()
    {
        return $this->select('ffe_type, COUNT(*) as total')
                    ->groupBy('ffe_type')
                    ->findAll();
    }

}
