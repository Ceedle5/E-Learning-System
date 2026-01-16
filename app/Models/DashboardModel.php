<?php

namespace App\Models;

use CodeIgniter\Model;

class DashboardModel extends Model

{
    protected $DBGroup = 'ffe'; // or 'ffe' depending on your asset source
    protected $table = 'assets';    // change if different



    function typeNBV_HO($type_id)
    {
        $sql = "SELECT COUNT(ID) as ctr, SUM(netbook_value) as nbv FROM dbo.tblffe_masterfile 
				WHERE request_status = 1
				AND ffe_type =$type_id 
				AND location_type = 1";
        return $this->db->query($sql, [$type_id])->getRow();
    }

    function typeNBV_Branch($type_id)
    {
        $sql = "SELECT COUNT(ID) as ctr, SUM(netbook_value) as nbv FROM dbo.tblffe_masterfile 
				WHERE request_status = 1
				AND ffe_type =$type_id 
				AND location_type = 2";
        return $this->db->query($sql, [$type_id])->getRow();
    }

    function typeNBV_Warehouse($type_id)
    {
        $sql = "SELECT COUNT(ID) as ctr, SUM(netbook_value) as nbv FROM dbo.tblffe_masterfile 
				WHERE request_status = 1
				AND ffe_type =$type_id 
				AND location_type = 3";
        return $this->db->query($sql, [$type_id])->getRow();
    }



    function location_branch_list()
    {
        $sql = "SELECT branch_id AS id, branch_value AS label FROM dbo.system_branch ORDER BY branch_value ASC";
        return $this->db->query($sql)->getResult();
    }

    function ffetype_list()
    {
        $sql = "SELECT * FROM dbo.tblffe_type ORDER BY label ASC";
        return $this->db->query($sql)->getResult();
    }


    function branch_NBV($type_id, $location_branch)
    {
        $sql = "SELECT COUNT(ID) as ctr, SUM(netbook_value) as nbv FROM dbo.tblffe_masterfile 
				WHERE request_status = 1
				AND ffe_type =$type_id 
				AND location_branch = $location_branch";
        return $this->db->query($sql, [$type_id, $location_branch])->getRow();
    }


    
	public function foaa_ctr($status, $emp = 0, $approver = 0)
{
    $sql = "SELECT * FROM dbo.tblfoaa_masterfile WHERE request_status = ?";
    $params = [$status];

    if ($emp != 0) {
        $sql .= " AND holder = ?";
        $params[] = $emp;
    }

    if ($approver != 0) {
        $sql .= " AND current_approver = ?";
        $params[] = $approver;
    }

    return $this->db->query($sql, $params)->getResult(); // returns array of objects
}


    function foaa_transferred_ctr($status, $tdate)
    {
        $sql = "SELECT * FROM dbo.tblfoaa_masterfile WHERE request_status =  $status and executed_date >= '$tdate'";
        return $this->db->query($sql, [$status, $tdate])->getRow();
    }


    function foaa_declined_ctr($status, $tdate)
    {
        $sql = "SELECT * FROM dbo.tblfoaa_masterfile WHERE request_status =  $status and assigned_date >= '$tdate'";
        return $this->db->query($sql, [$status, $tdate])->getRow();
    }


    function foaa_expired_ctr($status, $tdate)
    {
        $sql = "SELECT * FROM dbo.tblfoaa_masterfile WHERE request_status =  $status and expired_date >= '$tdate'";
        return $this->db->query($sql, [$status, $tdate])->getRow();
    }


    function acquire_ctr($status, $emp_id = 0)
    {
        if ($status == 2) {
            $sql = "
            SELECT a.*
            FROM dbo.tblacquire_masterfile a
            LEFT JOIN dbo.tblffe_type b ON a.type = b.id
            LEFT JOIN dbo.tblffe_desc c ON a.description = c.id
            LEFT JOIN dbo.tblacquire_purchase_type d ON a.purchase_type = d.id
            LEFT JOIN dbo.tblpurpose e ON a.purpose = e.id
            LEFT JOIN dbo.process_flow f ON a.current_holder = f.id
            LEFT JOIN dbo.system_accounts g ON a.holder = g.employee_id
            LEFT JOIN dbo.system_accounts h ON f.employee_id = h.employee_id
            LEFT JOIN dbo.system_branch AS sb ON sb.branch_code = a.branch
            INNER JOIN (
                SELECT A.id, C.employee_id AS employee_id
                FROM tblacquire_masterfile AS A
                LEFT JOIN system_accounts AS B ON A.holder = B.employee_id
                LEFT JOIN request_nextApprover_vw AS C ON C.seq = A.current_holder
            ) AS Y ON a.id = Y.id
            AND CASE
                WHEN current_holder = 2 THEN 
                    CASE 
                        WHEN a.type = 2 AND sb.branch_value = 'head office' THEN 900000984 
                        WHEN sb.branch_value = 'head office' THEN 900000123 
                        ELSE 900000196 
                    END
                ELSE Y.employee_id
            END = $emp_id
            WHERE record_status = 2
        ";
        } else {
            $sql = "SELECT * FROM dbo.tblacquire_masterfile WHERE record_status = $status";
        }

        return $this->db->query($sql)->getResult();
    }


    function rrm_ctr($status, $employee_id = 0)
    {
        if ($status = 2) {
            $sql = "SELECT  
				a.*
				
				FROM dbo.tblrrm_masterfile a 
				LEFT JOIN dbo.tblffe_masterfile b on a.ffe_id= b.id 
				LEFT JOIN dbo.tblffe_type c on b.ffe_type = c.id 
				LEFT JOIn dbo.tblffe_desc d on b.ffe_desc = d.id
				LEFT JOIN dbo.process_flow e on a.current_holder = e.id
				LEFT JOIN dbo.system_accounts f on a.request_by = f.employee_id
				LEFT JOIN dbo.system_accounts g on e.employee_id = g.employee_id 
				LEFT JOIN dbo.system_branch as sb
				ON sb.branch_code = a.branch
				INNER JOIN (SELECT A.id,C.employee_id AS employee_id 
						FROM tblrrm_masterfile AS A
						LEFT JOIN system_accounts AS B
						ON A.request_by = B.employee_id
						LEFT JOIN request_nextApprover_vw AS C
						ON C.seq = A.current_holder
						) AS Y
                        on a.id = Y.id AND 
                        CASE WHEN current_holder = 2 THEN 
							CASE 
						WHEN b.ffe_type = 2 AND sb.branch_value = 'head office' THEN 900000984 
						WHEN  sb.branch_value = 'head office' THEN 900000123 
						ELSE 900000196 END 
                ELSE Y.employee_id END = '$employee_id'
				LEFT JOIN dbo.tblrrm_type i on a.type = i.id
				
				WHERE a.record_status = 2";
        } else {
            $sql = "SELECT * FROM dbo.tblrrm_masterfile WHERE record_status = $status";
        }

        return $this->db->query($sql)->getResult();
    }


    function myacquire_ctr($status, $emp_id)
    {
        if ($status == 2) {
            $sql = "SELECT a.*
			FROM dbo.tblacquire_masterfile a
                LEFT JOIN dbo.tblffe_type b on a.type = b.id
                LEFT JOIN dbo.tblffe_desc c on a.description = c.id
                LEFT JOIN dbo.tblacquire_purchase_type d on a.purchase_type = d.id
                LEFT JOIN dbo.tblpurpose e on a.purpose = e.id
                LEFT JOIN dbo.process_flow f on a.current_holder = f.id
                LEFT JOIN dbo.system_accounts g on a.holder = g.employee_id
                LEFT JOIN dbo.system_accounts h on f.employee_id = h.employee_id
                LEFT JOIN dbo.system_branch as sb
				    ON sb.branch_code = a.branch
                INNER JOIN (SELECT A.id,C.employee_id AS employee_id 
						FROM tblacquire_masterfile AS A
						LEFT JOIN system_accounts AS B
						ON A.holder = B.employee_id
						LEFT JOIN request_nextApprover_vw AS C
						ON C.seq = A.current_holder
						) AS Y
                        on a.id = Y.id AND 
                        CASE WHEN current_holder = 2 THEN 
							CASE 
						WHEN a.type = 2 AND sb.branch_value = 'head office' THEN 900000984 
						WHEN sb.branch_value = 'head office' THEN 900000123 
						ELSE 900000196 END 
                ELSE Y.employee_id END = '$emp_id'
                WHERE record_status = 2";
        } else {
            $sql = "SELECT * FROM dbo.tblacquire_masterfile WHERE record_status = $status AND holder = '$emp_id'";
        }

        return $this->db->query($sql)->getResult();
    }


    function myacquire_approval($emp_id)
    {
        // $sql = "SELECT a.* FROM dbo.tblacquire_masterfile a
        // 		INNER JOIN dbo.tblacquire_current_approver b on a.id = b.acquire_id AND b.approver_id = '$emp_id'
        // 		WHERE record_status= 2";

        $sql = "SELECT a.*
			FROM dbo.tblacquire_masterfile a
                LEFT JOIN dbo.tblffe_type b on a.type = b.id
                LEFT JOIN dbo.tblffe_desc c on a.description = c.id
                LEFT JOIN dbo.tblacquire_purchase_type d on a.purchase_type = d.id
                LEFT JOIN dbo.tblpurpose e on a.purpose = e.id
                LEFT JOIN dbo.process_flow f on a.current_holder = f.id
                LEFT JOIN dbo.system_accounts g on a.holder = g.employee_id
                LEFT JOIN dbo.system_accounts h on f.employee_id = h.employee_id
                LEFT JOIN dbo.system_branch as sb
				    ON sb.branch_code = a.branch
                INNER JOIN (SELECT A.id,C.employee_id AS employee_id 
						FROM tblacquire_masterfile AS A
						LEFT JOIN system_accounts AS B
						ON A.holder = B.employee_id
						LEFT JOIN request_nextApprover_vw AS C
						ON C.seq = A.current_holder
						) AS Y
                        on a.id = Y.id AND 
                        CASE WHEN current_holder = 2 THEN 
							CASE 
						WHEN a.type = 2 AND sb.branch_value = 'head office' THEN 900000984 
						WHEN sb.branch_value = 'head office' THEN 900000123 
						ELSE 900000196 END 
                ELSE Y.employee_id END = '$emp_id'
                WHERE record_status = 2";

        return $this->db->query($sql)->getResult();
    }

    function myrrm_ctr($status, $emp_id)
    {
        $sql = "SELECT  
				a.*
				
				FROM dbo.tblrrm_masterfile a 
				LEFT JOIN dbo.tblffe_masterfile b on a.ffe_id= b.id 
				LEFT JOIN dbo.tblffe_type c on b.ffe_type = c.id 
				LEFT JOIn dbo.tblffe_desc d on b.ffe_desc = d.id
				LEFT JOIN dbo.process_flow e on a.current_holder = e.id
				LEFT JOIN dbo.system_accounts f on a.request_by = f.employee_id
				LEFT JOIN dbo.system_accounts g on e.employee_id = g.employee_id 
				LEFT JOIN dbo.system_branch as sb
				ON sb.branch_code = a.branch
				INNER JOIN (SELECT A.id,C.employee_id AS employee_id 
						FROM tblrrm_masterfile AS A
						LEFT JOIN system_accounts AS B
						ON A.request_by = B.employee_id
						LEFT JOIN request_nextApprover_vw AS C
						ON C.seq = A.current_holder
						) AS Y
                        on a.id = Y.id AND 
                        CASE WHEN current_holder = 2 THEN 
							CASE 
						WHEN b.ffe_type = 2 AND sb.branch_value = 'head office' THEN 900000984 
						WHEN  sb.branch_value = 'head office' THEN 900000123 
						ELSE 900000196 END 
                ELSE Y.employee_id END = '$emp_id'
				LEFT JOIN dbo.tblrrm_type i on a.type = i.id
				 WHERE record_status = $status";
        return $this->cm->get_query($sql, 0);
    }


    function myrrm_approval($emp_id)
    {
        $sql = "SELECT a.* FROM dbo.tblrrm_masterfile a
				INNER JOIN dbo.tblrrm_current_approver b on a.id = b.rrm_id AND b.approver_id = '$emp_id'
				WHERE record_status= 2";

        return $this->cm->get_query($sql, 0);
    }



    function acquire_declined($tdate)
    {
        $sql = "SELECT * FROM dbo.tblacquire_masterfile WHERE record_status = 8 AND notify_date >= '$tdate'";
        return $this->cm->get_query($sql, 0);
    }

    function rrm_declined($tdate)
    {
        $sql = "SELECT * FROM dbo.tblrrm_masterfile WHERE record_status = 6 AND notify_date >= '$tdate'";
        return $this->cm->get_query($sql, 0);
    }



    function dashboard_assetByloc_ctr($loc_type)
    {
        $sql = "SELECT 
				c.branch_value AS label,
				count(a.id) as count,
				sum(a.netbook_value) as netbook_value,
				max(c.branch_id) as location_branch_id
				FROM dbo.tblffe_masterfile a 
				LEFT JOIN dbo.tbllocation_type b on a.location_type = b.id 
				LEFT JOIN dbo.system_branch c on a.location_branch =c.branch_id
				WHERE location_type = $loc_type
				GROUP BY c.branch_value
				ORDER BY c.branch_value ASC";
        return $this->cm->get_query($sql, 2);
    }

  public function dashboard_assetByBranch_ctr($loc_type)
    {
        /*$sql = "SELECT 
				c.label,
				count(a.id) as count,
				sum(a.netbook_value) as netbook_value,
				max(c.id) as location_branch_id
				FROM dbo.tblffe_masterfile a 
				LEFT JOIN dbo.tbllocation_type b on a.location_type = b.id 
				LEFT JOIN dbo.tbllocation c on a.location_branch =c.id
				WHERE location_type = $loc_type
				GROUP BY c.label
				ORDER BY c.label ASC";*/
        $sql = "SELECT 
					c.branch_value AS label,
					count(a.id) as count,
					sum(a.netbook_value) as netbook_value,
					max(c.branch_id) as location_branch_id
					FROM dbo.tblffe_masterfile a 
					LEFT JOIN dbo.tbllocation_type b on a.location_type = b.id 
					LEFT JOIN dbo.system_branch c on a.location_branch =c.branch_id
				WHERE location_type =  $loc_type
				GROUP BY c.branch_value
				ORDER BY c.branch_value ASC";

        return $this->cm->get_query($sql, 2);
    }


    
}
