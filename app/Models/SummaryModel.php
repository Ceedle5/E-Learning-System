<?php

namespace App\Models;

use CodeIgniter\Model;

class SummaryModel extends Model
{
    protected $DBGroup = 'ffe';
    protected $table = 'tblrrm_masterfile'; // Required to avoid DB error

    public function getDeclinedRrmList($tdate)
    {
        $db = \Config\Database::connect('ffe'); // explicitly connect to 'ffe'

        $builder = $db->query("
            SELECT 
                a.id,
                a.rrm_number,
                e.label AS type,
                a.classification,
                a.basis,
                a.amount,
                a.current_holder,
                UPPER(f.label) AS holder_label,
                b.id AS ffe_id,
                CONCAT(c.label, ' - ', d.label) AS ffe_name,
                a.record_status,
                CASE 
                    WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
                    WHEN a.record_status = 2 THEN 'FOR APPROVAL'
                    WHEN a.record_status = 3 THEN 'APPROVED'
                    WHEN a.record_status = 4 THEN 'UPLOAD AR SETTLEMENT'
                    WHEN a.record_status = 5 THEN 'COMPLETED'
                    WHEN a.record_status = 6 THEN 'DECLINED'
                    ELSE 'NO STATUS FOUND' 
                END AS status,
                a.code,
                b.ffe_no,
                f.ratio,
                ISNULL(g.department_id, '') AS unit_code,
                CONCAT(h.first, ' ', h.middle, ' ', h.last) AS current_approver,
                CONCAT(g.first, ' ', LEFT(g.middle, 1), ' ', g.last) AS request_by
            FROM dbo.tblrrm_masterfile a
            LEFT JOIN dbo.tblffe_masterfile b ON a.ffe_id = b.id
            LEFT JOIN dbo.tblffe_type c ON b.ffe_type = c.id
            LEFT JOIN dbo.tblffe_desc d ON b.ffe_desc = d.id
            LEFT JOIN dbo.tblrrm_type e ON a.type = e.id
            LEFT JOIN dbo.process_flow f ON a.current_holder = f.id
            LEFT JOIN dbo.system_accounts g ON a.request_by = g.employee_id
            LEFT JOIN dbo.system_accounts h ON f.employee_id = h.employee_id
            WHERE a.notify_date >= ?
              AND a.record_status = 6
        ", [$tdate]);

        return $builder->getResult();
    }



    public function rrm_list_byStatus($status_id)
    {

        $sql = "
            SELECT 
                a.id,
                a.rrm_number,
                e.label AS type,
                a.classification,
                a.basis,
                a.amount,
                a.current_holder,
                UPPER(f.label) AS holder_label,
                b.id AS ffe_id,
                CONCAT(c.label, ' - ', d.label) AS ffe_name,
                a.record_status,
                CASE 
                    WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
                    WHEN a.record_status = 2 THEN 'FOR APPROVAL'
                    WHEN a.record_status = 3 THEN 'APPROVED'
                    WHEN a.record_status = 4 THEN 'UPLOAD AR SETTLEMENT'
                    WHEN a.record_status = 5 THEN 'COMPLETED'
                    WHEN a.record_status = 6 THEN 'DECLINED'
                    ELSE 'NO STATUS FOUND' 
                END AS status,
                a.code,
                b.ffe_no,
                f.ratio,
                ISNULL(g.department_id, '') AS unit_code,
                CONCAT(h.first, ' ', h.middle, ' ', h.last) AS current_approver,
                CONCAT(g.first, ' ', LEFT(g.middle, 1), ' ', g.last) AS request_by
            FROM dbo.tblrrm_masterfile a 
            LEFT JOIN dbo.tblffe_masterfile b ON a.ffe_id = b.id 
            LEFT JOIN dbo.tblffe_type c ON b.ffe_type = c.id 
            LEFT JOIN dbo.tblffe_desc d ON b.ffe_desc = d.id
            LEFT JOIN dbo.tblrrm_type e ON a.type = e.id
            LEFT JOIN dbo.process_flow f ON a.current_holder = f.id
            LEFT JOIN dbo.system_accounts g ON a.request_by = g.employee_id
            LEFT JOIN dbo.system_accounts h ON f.employee_id = h.employee_id
            WHERE a.record_status = ?
        ";


        return $this->db->query($sql, [$status_id])->getResult();
    }



    public function acquire_list_declined($tdate)
    {
        $sql = "SELECT 
                a.id,
                acquire_no,
                b.label as ffe_type,
                c.label as ffe_desc,
                a.quantity,
                UPPER(d.label) as purchase_type,
                e.label as purpose,
                a.justification,
                a.current_holder,
                a.code,
                a.budget,
                UPPER(f.label) as holder_label,
                a.record_status,
                CASE WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
                WHEN a.record_status = 2 THEN 'FOR APPROVAL'
                WHEN a.record_status = 3 THEN 'APPROVED'
                WHEN a.record_status = 4 THEN 'UPLOAD APPROVED CRPF'
                WHEN a.record_status = 5 THEN 'UPLOAD FUND DISBURSEMENT'
                WHEN a.record_status = 6 THEN 'UPLOAD SETTLED DOCUMENT'
                WHEN a.record_status = 7 then 'COMPLETED'
                WHEN a.record_status = 8 THEN 'DECLINED'
                ELSE 'NO STATUS FOUND' END as status,
                ISNULL(g.department_id ,'') as unit_code,
				f.ratio,
				CONCAT(h.first, ' ', h.middle, ' ', h.last)as current_approver,
				a.president_approval,
				CONCAT(g.first, ' ', LEFT(g.middle	, 1), ' ', g.last)as request_by	

                FROM tblacquire_masterfile a
                LEFT JOIN tblffe_type b on a.type = b.id
                LEFT JOIN tblffe_desc c on a.description = c.id
                LEFT JOIN tblacquire_purchase_type d on a.purchase_type = d.id
                LEFT JOIN tblpurpose e on a.purpose = e.id
                LEFT JOIN process_flow f on a.current_holder = f.id
                LEFT JOIN system_accounts g on a.holder = g.employee_id
				LEFT JOIN system_accounts h on f.employee_id = h.employee_id
                WHERE notify_date >= '$tdate'
                AND a.record_status = 8";

        return $this->db->query($sql, [$tdate])->getRow();
    }


    public function acquire_list_byStatus($status_id)
    {
        $sql = "SELECT 
                    a.id,
                    acquire_no,
                    b.label as ffe_type,
                    c.label as ffe_desc,
                    a.quantity,
                    UPPER(d.label) as purchase_type,
                    e.label as purpose,
                    a.justification,
                    a.current_holder,
                    a.code,
                    a.budget,
                    UPPER(f.label) as holder_label,
                    a.record_status,
                    CASE 
                        WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
                        WHEN a.record_status = 2 THEN 'FOR APPROVAL'
                        WHEN a.record_status = 3 THEN 'APPROVED'
                        WHEN a.record_status = 4 THEN 'UPLOAD APPROVED CRPF'
                        WHEN a.record_status = 5 THEN 'UPLOAD FUND DISBURSEMENT'
                        WHEN a.record_status = 6 THEN 'UPLOAD SETTLED DOCUMENT'
                        WHEN a.record_status = 7 THEN 'COMPLETED'
                        WHEN a.record_status = 8 THEN 'DECLINED'
                        ELSE 'NO STATUS FOUND' 
                    END as status,
                    ISNULL(g.department_id, '') as unit_code,
                    f.ratio,
                    CONCAT(h.first, ' ', h.middle, ' ', h.last) as current_approver,
                    a.president_approval,
                    CONCAT(g.first, ' ', LEFT(g.middle, 1), ' ', g.last) as request_by
                FROM dbo.tblacquire_masterfile a
                LEFT JOIN dbo.tblffe_type b ON a.type = b.id
                LEFT JOIN dbo.tblffe_desc c ON a.description = c.id
                LEFT JOIN dbo.tblacquire_purchase_type d ON a.purchase_type = d.id
                LEFT JOIN dbo.tblpurpose e ON a.purpose = e.id
                LEFT JOIN dbo.process_flow f ON a.current_holder = f.id
                LEFT JOIN dbo.system_accounts g ON a.holder = g.employee_id
                LEFT JOIN dbo.system_accounts h ON f.employee_id = h.employee_id
                WHERE a.record_status = ?";
    
        return $this->db->query($sql, [$status_id])->getResult();
    }
    


    public function ffeby_loc_type($location_type){
		$sql  = "SELECT 
					a.id,
					ffe_no,
					b.label as ffe_type,
					c.label as ffe_desc,
					d.label as location_type,
					acquisition_cost,
					CONCAT(f.first, ' ',LEFT(f.middle, 1),' ',f.last)as current_holder,
					a.netbook_value,
					g.branch_value as location_branch
					FROM dbo.tblffe_masterfile a 
					LEFT JOIN dbo.tblffe_type b on a.ffe_type = b.id 
					LEFT JOIN dbo.tblffe_desc c on  a.ffe_desc = c.id
					LEFT JOIN dbo.tbllocation_type d on a.location_type = d.id
					LEFT JOIN dbo.tblfoaa_masterfile e on a.id = e.ffe_id AND e.request_status =3
					LEFT JOIN dbo.system_accounts f on e.holder = f.employee_id
					LEFT JOIN dbo.system_branch g on a.location_branch = g.branch_id
				WHERE a.request_status = 1
				AND a.location_type = $location_type
				ORDER BY a.record_date DESC";
        return $this->db->query($sql, [$location_type])->getResult();
	}



    public function ffeby_loc_branch($location_branch)
    {
        $sql  = "SELECT 
                    a.id,
                    ffe_no,
                    b.label as ffe_type,
                    c.label as ffe_desc,
                    d.label as location_type,
                    acquisition_cost,
                    CONCAT(f.first, ' ', LEFT(f.middle, 1), ' ', f.last) as current_holder,
                    a.netbook_value,
                    g.branch_value as location_branch
                FROM dbo.tblffe_masterfile a 
                LEFT JOIN dbo.tblffe_type b ON a.ffe_type = b.id 
                LEFT JOIN dbo.tblffe_desc c ON a.ffe_desc = c.id
                LEFT JOIN dbo.tbllocation_type d ON a.location_type = d.id
                LEFT JOIN dbo.tblfoaa_masterfile e ON a.id = e.ffe_id AND e.request_status = 3
                LEFT JOIN dbo.system_accounts f ON e.holder = f.employee_id
                LEFT JOIN dbo.system_branch g ON a.location_branch = g.branch_id
                WHERE a.request_status = 1
                  AND a.location_branch = ?
                ORDER BY a.record_date DESC";
    
        return $this->db->query($sql, [$location_branch])->getResult();
    }
    
    
    
	public function asset_total_type($ffe_type){
		$sql = "SELECT 
				a.id,
				ffe_no,
				b.label as ffe_type,
				c.label as ffe_desc,
				d.label as location_type,
				acquisition_cost,
				CONCAT(f.first, ' ',LEFT(f.middle, 1),' ',f.last)as current_holder,
				a.netbook_value,
				g.branch_value as location_branch
				FROM dbo.tblffe_masterfile a 
				LEFT JOIN dbo.tblffe_type b on a.ffe_type = b.id 
				LEFT JOIN dbo.tblffe_desc c on  a.ffe_desc = c.id
				LEFT JOIN dbo.tbllocation_type d on a.location_type = d.id
				LEFT JOIN dbo.tblfoaa_masterfile e on a.id = e.ffe_id AND e.request_status =3
				LEFT JOIN dbo.system_accounts f on e.holder = f.employee_id
				LEFT JOIN dbo.system_branch g on a.location_branch = g.branch_id
				WHERE a.request_status = 1
				AND a.ffe_type = $ffe_type
				ORDER BY a.record_date DESC";
        return $this->db->query($sql, [$ffe_type])->getResult();
	}



	function asset_filter($ffe_type, $location_type){
		$sql = "SELECT 
				a.id,
				ffe_no,
				b.label as ffe_type,
				c.label as ffe_desc,
				d.label as location_type,
				acquisition_cost,
				CONCAT(f.first, ' ',LEFT(f.middle, 1),' ',f.last)as current_holder,
				a.netbook_value,
				g.branch_value as location_branch
				FROM dbo.tblffe_masterfile a 
				LEFT JOIN dbo.tblffe_type b on a.ffe_type = b.id 
				LEFT JOIN dbo.tblffe_desc c on  a.ffe_desc = c.id
				LEFT JOIN dbo.tbllocation_type d on a.location_type = d.id
				LEFT JOIN dbo.tblfoaa_masterfile e on a.id = e.ffe_id AND e.request_status =3
				LEFT JOIN dbo.system_accounts f on e.holder = f.employee_id
				LEFT JOIN dbo.system_branch g on a.location_branch = g.branch_id
				WHERE a.request_status = 1
				AND a.ffe_type = $ffe_type
				AND a.location_type = $location_type
				ORDER BY a.record_date DESC";
        return $this->db->query($sql, [$ffe_type, $location_type])->getResult();
	}


}
