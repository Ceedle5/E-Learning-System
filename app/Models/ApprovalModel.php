<?php

namespace App\Models;

use CodeIgniter\Model;

class ApprovalModel extends Model
{

    protected $DBGroup    = 'ffe';



    public function forapproval_list($employee_id)
    {
        $sql = "SELECT 
				foaa_id,
				foaa_number,
				b.employeeName as holder,
				C.employeeName assigned_by,
				a.assigned_date,
				a.ffe_id,
				e.label as ffe_type,
				d.acquisition_cost
				FROM dbo.tblfoaa_masterfile a 
				LEFT JOIN dbo.DRC_Employee b on a.holder = b.employeeNo
				LEFT JOIN dbo.DRC_Employee c on a.assigned_by = c.employeeNo
				LEFT JOIN dbo.tblffe_masterfile d on a.ffe_id = d.id
				LEFT JOIn dbo.tblffe_type e on ffe_type = e.id
                WHERE a.current_approver = ?
                AND a.request_status = 1";

        return $this->db->query($sql, [$employee_id])->getResult();
    }


    public function asset_for_acceptance($employee_id)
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

        return $this->db->query($sql, [$employee_id])->getResult();
    }



    // function myrrm_ctr($status, $emp_id)
    // {
    //     $sql = "SELECT  
    //         a.*

    //         FROM dbo.tblrrm_masterfile a 
    //         LEFT JOIN dbo.tblffe_masterfile b on a.ffe_id= b.id 
    //         LEFT JOIN dbo.tblffe_type c on b.ffe_type = c.id 
    //         LEFT JOIn dbo.tblffe_desc d on b.ffe_desc = d.id
    //         LEFT JOIN dbo.process_flow e on a.current_holder = e.id
    //         LEFT JOIN dbo.system_accounts f on a.request_by = f.employee_id
    //         LEFT JOIN dbo.system_accounts g on e.employee_id = g.employee_id 
    //         LEFT JOIN dbo.system_branch as sb
    //         ON sb.branch_code = a.branch
    //         INNER JOIN (SELECT A.id,C.employee_id AS employee_id 
    //                 FROM tblrrm_masterfile AS A
    //                 LEFT JOIN system_accounts AS B
    //                 ON A.request_by = B.employee_id
    //                 LEFT JOIN request_nextApprover_vw AS C
    //                 ON C.seq = A.current_holder
    //                 ) AS Y
    //                 on a.id = Y.id AND 
    //                 CASE WHEN current_holder = 2 THEN 
    //                     CASE 
    //                 WHEN b.ffe_type = 2 AND sb.branch_value = 'head office' THEN 900000984 
    //                 WHEN  sb.branch_value = 'head office' THEN 900000123 
    //                 ELSE 900000196 END 
    //         ELSE Y.employee_id END = '$emp_id'
    //         LEFT JOIN dbo.tblrrm_type i on a.type = i.id
    //          WHERE record_status = $status";
    //     return $this->cm->get_query($sql, [$emp_id, $status]);
    // }





    public function myrrm_ctr($status, $emp_id)
    {
        $sql = "SELECT  
                    a.*
                FROM dbo.tblrrm_masterfile a 
                LEFT JOIN dbo.tblffe_masterfile b ON a.ffe_id = b.id 
                LEFT JOIN dbo.tblffe_type c ON b.ffe_type = c.id 
                LEFT JOIN dbo.tblffe_desc d ON b.ffe_desc = d.id
                LEFT JOIN dbo.process_flow e ON a.current_holder = e.id
                LEFT JOIN dbo.system_accounts f ON a.request_by = f.employee_id
                LEFT JOIN dbo.system_accounts g ON e.employee_id = g.employee_id 
                LEFT JOIN dbo.system_branch sb ON sb.branch_code = a.branch
                INNER JOIN (
                    SELECT A.id, C.employee_id AS employee_id 
                    FROM tblrrm_masterfile A
                    LEFT JOIN system_accounts B ON A.request_by = B.employee_id
                    LEFT JOIN request_nextApprover_vw C ON C.seq = A.current_holder
                ) AS Y ON a.id = Y.id 
                   AND CASE 
                       WHEN a.current_holder = 2 THEN 
                           CASE 
                               WHEN b.ffe_type = 2 AND sb.branch_value = 'head office' THEN 900000984 
                               WHEN sb.branch_value = 'head office' THEN 900000123 
                               ELSE 900000196 
                           END 
                       ELSE Y.employee_id 
                   END = ?
                LEFT JOIN dbo.tblrrm_type i ON a.type = i.id
                WHERE a.record_status = ?";

        return $this->db->query($sql, [$emp_id, $status])->getResult();
    }


    public function myacquire_approval($emp_id)
    {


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

        $db = \Config\Database::connect('ffe'); // Adjust DB group if needed
        $query = $db->query($sql, [$emp_id]);
        return $query->getResult();
    }


    public function myacquire_ctr($status, $emp_id)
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

        $db = \Config\Database::connect('ffe'); // Adjust DB group if needed
        $query = $db->query($sql, [$status, $emp_id]);
        return $query->getResult();
    }


    public function transfer_asset_mail($foaa_id)
    {
        $sql = "SELECT 
                    a.foaa_number,
                    CONCAT(b.first, ' ', LEFT(b.middle, 1), '. ', b.last) AS holder,
                    b.zimbra AS holder_zimbra,
                    CONCAT(c.first, ' ', LEFT(c.middle, 1), '. ', c.last) AS assigned_by,
                    c.zimbra AS assigned_zimbra
                FROM dbo.tblfoaa_masterfile a
                LEFT JOIN dbo.system_accounts b ON a.holder = b.employee_id
                LEFT JOIN dbo.system_accounts c ON a.assigned_by = c.employee_id
                WHERE a.foaa_id = ?";

        return $this->db->query($sql, [$foaa_id])->getRow();
    }



    public function insert_approver($approver_obj)
    {
        $save = array(
            "foaa_id" => $approver_obj->getTransferID(),
            "approver_id" => $approver_obj->getApproverID(),
            "approved_date" => $approver_obj->getApprovedDate(),
            "approver_remarks" => $approver_obj->getNote()
        );
        return $this->db->table('tblfoaa_approver')->insert($save);
    }
}
