<?php

namespace App\Models;

use CodeIgniter\Model;

class RRMmodel extends Model
{
    protected $DBGroup = 'ffe';
    protected $ffeDb;
    private const SUPER_APPROVER = '900000790';

    protected $table = 'rrmAll_list_vw';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id',
        'rrm_number',
        'type',
        'classification',
        'ffe_no',
        'ffe_name',
        'basis',
        'amount',
        'status',
        'current_holder'
    ];


    // public function myrrm_list($employee_id)
    // {
    //     $sql = "
    //    SELECT 
    //         a.id,
    //         a.rrm_number,
    //         e.label as type,
    //         a.classification,
    //         a.basis,
    //         a.amount,
    //         a.current_holder,
    //         UPPER(f.label)as holder_label,
    //         b.id as ffe_id,
    //         CONCAT(c.label, ' - ', d.label)as ffe_name,
    //         a.record_status,
    //         CASE WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
    //         WHEN a.record_status = 2 THEN 'FOR APPROVAL'
    //         WHEN a.record_status = 3 THEN 'APPROVED'
    //         WHEN a.record_status = 4 THEN 'UPLOAD AR SETTLEMENT'
    //         WHEN a.record_status = 5 THEN 'COMPLETED'
    //         WHEN a.record_status = 6 THEN 'DECLINED'
    //         ELSE 'NO STATUS FOUND' END as status,
    //         a.code,
    //         b.ffe_no,
    //         f.ratio,
    //         ISNULL(g.department_id ,'') as unit_code,
    //         CONCAT(h.first, ' ', h.middle, ' ', h.last)as current_approver,
    // 		  (
    //     SELECT STRING_AGG(json_item.item_name, ', ')
    //     FROM OPENJSON(a.ffe_json)
    //     WITH (
    //         item_name NVARCHAR(255) '$.item_name'
    //     ) AS json_item
    // ) AS Item,

    // -- ✅ Cost column (NEW)
    // (
    //     SELECT SUM(TRY_CAST(json_cost.cost AS FLOAT))
    //     FROM OPENJSON(a.ffe_json)
    //     WITH (
    //         cost NVARCHAR(255) '$.cost'
    //     ) AS json_cost
    // ) AS Total_Cost
    //     FROM dbo.tblrrm_masterfile a 
    // 	OUTER APPLY OPENJSON(a.ffe_json) 
    // WITH (
    //     ffe_id INT '$.ffe_id'
    // ) AS json_item
    //     LEFT JOIN dbo.tblffe_masterfile b ON a.ffe_id = b.id 
    //     LEFT JOIN dbo.tblffe_type c on b.ffe_type = c.id 
    //     LEFT JOIN dbo.tblffe_desc d on b.ffe_desc = d.id
    //     LEFT JOIN dbo.tblrrm_type e on a.type = e.id
    //     LEFT JOIN dbo.process_flow f on a.current_holder = f.id
    //     LEFT JOIN dbo.system_accounts g on a.request_by = g.employee_id
    //     LEFT JOIN dbo.system_accounts h on f.employee_id = h.employee_id
    //     WHERE  a.record_status in (5,6) 
    //     AND a.request_by = ?
    //     ";

    //     return $this->db->query($sql, [$employee_id])->getResult();
    // }


    // public function myrrm_list($employee_id)
    // {
    //     $sql = "

    //     SELECT 
    //         a.id,
    //         a.rrm_number,
    //         e.label AS type,
    //         a.classification,
    //         a.basis,
    //         a.amount,
    //         a.current_holder,
    //         UPPER(f.label) AS holder_label,
    //         jsonData.ffe_id,
    //         jsonData.item_name,
    //         jsonData.cost,
    //         a.record_status,
    //         CASE 
    //             WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
    //             WHEN a.record_status = 2 THEN 'FOR APPROVAL'
    //             WHEN a.record_status = 3 THEN 'APPROVED'
    //             WHEN a.record_status = 4 THEN 'UPLOAD AR SETTLEMENT'
    //             WHEN a.record_status = 5 THEN 'COMPLETED'
    //             WHEN a.record_status = 6 THEN 'DECLINED'
    //             ELSE 'NO STATUS FOUND'
    //         END AS status,
    //         a.code,
    //         b.ffe_no,
    //         f.ratio,
    //         ISNULL(g.department_id, '') AS unit_code,
    //         CONCAT(h.first, ' ', h.middle, ' ', h.last) AS current_approver
    //     FROM dbo.tblrrm_masterfile a
    //     OUTER APPLY OPENJSON(CAST(a.ffe_json AS NVARCHAR(MAX)))
    //         WITH (
    //             ffe_id INT,
    //             ffe_type NVARCHAR(100),
    //             item_name NVARCHAR(255),
    //             quantity INT,
    //             unity_cost FLOAT,
    //             cost FLOAT
    //         ) AS jsonData
    //     LEFT JOIN dbo.tblffe_masterfile b ON jsonData.ffe_id = b.id
    //     LEFT JOIN dbo.tblffe_type c ON b.ffe_type = c.id
    //     LEFT JOIN dbo.tblffe_desc d ON b.ffe_desc = d.id
    //     LEFT JOIN dbo.tblrrm_type e ON a.type = e.id
    //     LEFT JOIN dbo.process_flow f ON a.current_holder = f.id
    //     LEFT JOIN dbo.system_accounts g ON a.request_by = g.employee_id
    //     LEFT JOIN dbo.system_accounts h ON f.employee_id = h.employee_id
    //     WHERE a.record_status IN (5, 6)
    //             AND a.request_by = ?
    //     ";

    //     return $this->db->query($sql, [$employee_id])->getResult();
    // }



    public function myrrm_list($employee_id)
    {
        $sql = "SELECT 
					a.id,
					a.rrm_number,
					e.label AS type,
					a.classification,
					a.basis,
					a.amount,
					a.current_holder,
					UPPER(f.label) AS holder_label,
					jsonData.ffe_id,
					jsonData.item_name,
					jsonData.cost,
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
					ISNULL(g.departmentId, '') AS unit_code,
					CONCAT(h.FName, ' ', h.MName, ' ', h.LName) AS current_approver
				FROM dbo.tblrrm_masterfile a
				OUTER APPLY OPENJSON(CAST(a.ffe_json AS NVARCHAR(MAX)))
					WITH (
						ffe_id INT,
						ffe_type NVARCHAR(100),
						item_name NVARCHAR(255),
						quantity INT,
						unity_cost FLOAT,
						cost FLOAT
					) AS jsonData
				LEFT JOIN dbo.tblffe_masterfile b ON jsonData.ffe_id = b.id
				LEFT JOIN dbo.tblffe_type c ON b.ffe_type = c.id
				LEFT JOIN dbo.tblffe_desc d ON b.ffe_desc = d.id
				LEFT JOIN dbo.tblrrm_type e ON a.type = e.id
				LEFT JOIN dbo.process_flow f ON a.current_holder = f.id
				LEFT JOIN DRC_Employee g ON cast(a.request_by as nvarchar(20)) = g.employeeNo
				LEFT JOIN tbluser h ON f.employee_id = h.EmployeeNo
				WHERE a.record_status IN (5, 6)
                AND a.request_by = ?
        ";

        return $this->db->query($sql, [$employee_id])->getResult();
    }







    public function request_list($employee_id)
    {
        $sql = "SELECT 
				a.id,
				a.rrm_number,
				e.label as type,
				a.classification,
				a.basis,
				a.amount,
				a.current_holder,
				CASE WHEN current_holder = 2 THEN 
							CASE 
						WHEN b.ffe_type = 2 AND sb.branch_value = 'head office' THEN 'IT Operations Specialist' 
						WHEN sb.branch_value = 'head office' THEN 'HR Head'  
						ELSE 'Branch Support and Services Head' END 
                ELSE UPPER(f.label) END as holder_label,
				b.id as ffe_id,
				CONCAT(c.label, ' - ', d.label)as ffe_name,
				a.record_status,
				CASE WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
				WHEN a.record_status = 2 THEN 'FOR APPROVAL'
				WHEN a.record_status = 3 THEN 'APPROVED'
				WHEN a.record_status = 4 THEN 'UPLOAD AR SETTLEMENT'
				ELSE 'NO STATUS FOUND' END as status,
				a.code,
				b.ffe_no
				FROM dbo.tblrrm_masterfile a 
				LEFT JOIN dbo.tblffe_masterfile b ON a.ffe_id = b.id 
				LEFT JOIN dbo.tblffe_type c on b.ffe_type = c.id 
				LEFT JOIN dbo.tblffe_desc d on b.ffe_desc = d.id
				LEFT JOIN dbo.tblrrm_type e on a.type = e.id
				LEFT JOIN dbo.process_flow f on a.current_holder = f.id
				LEFT JOIN dbo.system_branch as sb
				    ON sb.branch_code = a.branch
				WHERE  a.request_by = '$employee_id' AND  a.record_status in (1,2,3,4)";
        return $this->db->query($sql, [$employee_id])->getResult();
    }



    // public function approval_list($employee_id)
    // {
    //     $sql = "SELECT  
    // 			a.id,
    // 			a.rrm_number,
    // 			i.label as type,
    // 			CONCAT(c.label, ' - ', d.label)as asset_name,
    // 			b.ffe_no,
    // 			a.basis,
    // 			a.amount,
    // 			a.classification,
    // 			CONCAT(f.first, ' ', f.middle, ' ', f.last)as request_by,
    // 			CONCAT(g.first, ' ', g.middle, ' ', g.last)as current_approver,
    // 			CASE WHEN current_holder = 2 THEN 
    // 						CASE 
    // 					WHEN b.ffe_type = 2 AND sb.branch_value = 'head office' THEN 'IT Operations Specialist' 
    // 					WHEN sb.branch_value = 'head office' THEN 'HR Head'  
    // 					ELSE 'Branch Support and Services Head' END 
    //             ELSE UPPER(e.label) END as holder_label,
    // 			a.code,
    // 			a.record_status,
    // 			ISNULL(f.department_id ,'')   as unit_code,
    // 			e.ratio,
    // 			a.current_holder,
    // 			CASE WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
    // 			WHEN  a.record_status = 2 THEN 'FOR APPROVAL'
    // 			WHEN a.record_status = 3 THEN 'APPROVED'
    // 			WHEN a.record_status = 4 THEN 'FOR UPLOAD SETTLED DOCUMENT'
    // 			WHEN a.record_status = 5 THEN 'COMPLETED'
    // 			WHEN a.record_status = 6 THEN 'DECLINED'
    // 			ELSE 'NO STATUS FOUND' END AS status

    // 			FROM dbo.tblrrm_masterfile a 
    // 			LEFT JOIN dbo.tblffe_masterfile b on a.ffe_id= b.id 
    // 			LEFT JOIN dbo.tblffe_type c on b.ffe_type = c.id 
    // 			LEFT JOIn dbo.tblffe_desc d on b.ffe_desc = d.id
    // 			LEFT JOIN dbo.process_flow e on a.current_holder = e.id
    // 			LEFT JOIN dbo.system_accounts f on a.request_by = f.employee_id
    // 			LEFT JOIN dbo.system_accounts g on e.employee_id = g.employee_id 
    // 			LEFT JOIN dbo.system_branch as sb
    // 			ON sb.branch_code = a.branch
    // 			INNER JOIN (SELECT A.id,C.employee_id AS employee_id 
    // 					FROM tblrrm_masterfile AS A
    // 					LEFT JOIN system_accounts AS B
    // 					ON A.request_by = B.employee_id
    // 					LEFT JOIN request_nextApprover_vw AS C
    // 					ON C.seq = A.current_holder
    // 					) AS Y
    //                     on a.id = Y.id AND 
    //                     CASE WHEN current_holder = 2 THEN 
    // 						CASE 
    // 					WHEN b.ffe_type = 2 AND sb.branch_value = 'head office' THEN 900000984 
    // 					WHEN  sb.branch_value = 'head office' THEN 900000123 
    // 					ELSE 900000196 END 
    //             ELSE Y.employee_id END = '$employee_id'
    // 			LEFT JOIN dbo.tblrrm_type i on a.type = i.id

    // 			WHERE a.record_status = 2";
    //     return $this->db->query($sql, [$employee_id])->getResult();
    // }




    // public function approval_list($employee_id)
    // {
    //     $sql = "
    //             SELECT  
    //             a.id,
    //             a.rrm_number,
    //             i.label AS type,
    //             CONCAT(c.label, ' - ', d.label) AS asset_name,
    //             b.ffe_no,
    //             a.basis,
    //             a.total_cost,
    //             a.classification,
    //             CONCAT(f.first, ' ', f.middle, ' ', f.last) AS request_by,
    //             CONCAT(g.first, ' ', g.middle, ' ', g.last) AS current_approver,
    //             CASE 
    //                 WHEN current_holder = 2 THEN 
    //                     CASE 
    //                         WHEN b.ffe_type = 2 AND sb.branch_value = 'head office' THEN 'IT Operations Specialist' 
    //                         WHEN sb.branch_value = 'head office' THEN 'HR Head'  
    //                         ELSE 'Branch Support and Services Head' 
    //                     END 
    //                 ELSE UPPER(e.label) 
    //             END AS holder_label,
    //             a.code,
    //             a.record_status,
    //             ISNULL(f.department_id, '') AS unit_code,
    //             e.ratio,
    //             a.current_holder,
    //                     ds.ffe_no AS ffe_num,
    //             CASE 
    //                 WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
    //                 WHEN a.record_status = 2 THEN 'FOR APPROVAL'
    //                 WHEN a.record_status = 3 THEN 'APPROVED'
    //                 WHEN a.record_status = 4 THEN 'FOR UPLOAD SETTLED DOCUMENT'
    //                 WHEN a.record_status = 5 THEN 'COMPLETED'
    //                 WHEN a.record_status = 6 THEN 'DECLINED'
    //                 ELSE 'NO STATUS FOUND' 
    //             END AS status,
    //             (
    //                 SELECT STRING_AGG(json_item.item_name, ', ')
    //                 FROM OPENJSON(a.ffe_json)
    //                 WITH (
    //                     item_name NVARCHAR(255) '$.item_name'
    //                 ) AS json_item
    //             ) AS Item,
    //                         (
    //                 SELECT SUM(TRY_CAST(json_cost.cost AS FLOAT))
    //                 FROM OPENJSON(a.ffe_json)
    //                 WITH (
    //                     cost NVARCHAR(255) '$.cost'
    //                 ) AS json_cost
    //             ) AS Total_Cost
    //         FROM dbo.tblrrm_masterfile a 
    //         LEFT JOIN dbo.tblffe_masterfile b ON a.ffe_id = b.id 
    //         LEFT JOIN dbo.tblffe_type c ON b.ffe_type = c.id 
    //         LEFT JOIN dbo.tblffe_desc d ON b.ffe_desc = d.id
    //         LEFT JOIN dbo.process_flow e ON a.current_holder = e.id
    //         LEFT JOIN dbo.system_accounts f ON a.request_by = f.employee_id
    //         LEFT JOIN dbo.system_accounts g ON e.employee_id = g.employee_id 
    //         LEFT JOIN dbo.system_branch sb ON sb.branch_code = a.branch
    //         OUTER APPLY OPENJSON(a.ffe_json) 
    //             WITH (
    //                 ffe_id INT '$.ffe_id'
    //             ) AS json_item
    //             LEFT JOIN dbo.tblffe_masterfile ds ON json_item.ffe_id = ds.id

    //         INNER JOIN (
    //             SELECT A.id, C.employee_id AS employee_id 
    //             FROM tblrrm_masterfile AS A
    //             LEFT JOIN system_accounts AS B ON A.request_by = B.employee_id
    //             LEFT JOIN request_nextApprover_vw AS C ON C.seq = A.current_holder
    //         ) AS Y ON a.id = Y.id AND (
    //             CASE 
    //                 WHEN current_holder = 2 THEN 
    //                     CASE 
    //                         WHEN b.ffe_type = 2 AND sb.branch_value = 'head office' THEN 900000984
    //                         WHEN sb.branch_value = 'head office' THEN 900000196 
    //                         ELSE 900000196 
    //                     END 
    //                 ELSE Y.employee_id 
    //             END = ? OR ? = 900000790 
    //         )
    //         LEFT JOIN dbo.tblrrm_type i ON a.type = i.id
    //         WHERE a.record_status = 2";
    //     return $this->db->query($sql, [$employee_id, $employee_id])->getResult();
    // }


    // public function approval_list($employee_id)
    // {
    //     $sql = "

    //         SELECT  
    //             a.id,
    //             a.rrm_number,
    //             i.label AS type,
    //             CONCAT(c.label, ' - ', d.label) AS asset_name,
    //             a.basis,
    //             a.total_cost,
    //             a.classification,
    //             CONCAT(f.first, ' ', f.middle, ' ', f.last) AS request_by,
    //             CONCAT(g.first, ' ', g.middle, ' ', g.last) AS current_approver,
    //             CASE 
    //                 WHEN a.current_holder = 2 THEN 
    //                     CASE 
    //                         WHEN b.ffe_type = 2 AND sb.branch_value = 'head office' THEN 'IT Operations Specialist' 
    //                         WHEN sb.branch_value = 'head office' THEN 'HR Head'  
    //                         ELSE 'Branch Support and Services Head' 
    //                     END 
    //                 ELSE UPPER(e.label) 
    //             END AS holder_label,
    //             a.code,
    //             a.record_status,
    //             ISNULL(f.department_id, '') AS unit_code,
    //             e.ratio,
    //             a.current_holder,
    //                 -- Item list
    //             (
    //                 SELECT STRING_AGG(json_item.item_name, ', ')
    //                 FROM OPENJSON(a.ffe_json)
    //                 WITH (item_name NVARCHAR(255) '$.item_name') AS json_item
    //             ) AS Item,

    //             -- Cost sum
    //             (
    //                 SELECT SUM(TRY_CAST(json_cost.cost AS FLOAT))
    //                 FROM OPENJSON(a.ffe_json)
    //                 WITH (cost NVARCHAR(255) '$.cost') AS json_cost
    //             ) AS Total_Cost,
    //             CASE 
    //                 WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
    //                 WHEN a.record_status = 2 THEN 'FOR APPROVAL'
    //                 WHEN a.record_status = 3 THEN 'APPROVED'
    //                 WHEN a.record_status = 4 THEN 'FOR UPLOAD SETTLED DOCUMENT'
    //                 WHEN a.record_status = 5 THEN 'COMPLETED'
    //                 WHEN a.record_status = 6 THEN 'DECLINED'
    //                 ELSE 'NO STATUS FOUND' 
    //             END AS status
    //         FROM dbo.tblrrm_masterfile a 
    //         LEFT JOIN dbo.tblffe_masterfile b ON a.ffe_id = b.id 
    //         LEFT JOIN dbo.tblffe_type c ON b.ffe_type = c.id 
    //         LEFT JOIN dbo.tblffe_desc d ON b.ffe_desc = d.id
    //         LEFT JOIN dbo.process_flow e ON a.current_holder = e.id
    //         LEFT JOIN dbo.system_accounts f ON a.request_by = f.employee_id
    //         LEFT JOIN dbo.system_accounts g ON e.employee_id = g.employee_id 
    //         LEFT JOIN dbo.system_branch sb ON sb.branch_code = a.branch

    //         INNER JOIN (
    //             SELECT A.id, C.employee_id AS employee_id 
    //             FROM tblrrm_masterfile AS A
    //             LEFT JOIN system_accounts AS B ON A.request_by = B.employee_id
    //             LEFT JOIN request_nextApprover_vw AS C ON C.seq = A.current_holder
    //         ) AS Y ON a.id = Y.id AND (
    //             CASE 
    //                 WHEN a.current_holder = 2 THEN 
    //                     CASE 
    //                         WHEN b.ffe_type = 2 AND sb.branch_value = 'head office' THEN 900000984
    //                         WHEN sb.branch_value = 'head office' THEN 900000123 
    //                         ELSE 900000344 
    //                     END 
    //                 ELSE Y.employee_id 
    //             END = ? OR ? = 900000790 
    //         )

    //         LEFT JOIN dbo.tblrrm_type i ON a.type = i.id

    //         WHERE a.record_status = 2;";
    //     return $this->db->query($sql, [$employee_id, $employee_id])->getResult();
    // }

    // public function approval_list($employee_id)
    // {
    //     $sql = "

    //         SELECT  
    //             a.id,
    //             a.rrm_number,
    //             i.label AS type,
    //             CONCAT(c.label, ' - ', d.label) AS asset_name,
    //             a.basis,
    //             a.total_cost,
    //             a.classification,
    //             CONCAT(f.first, ' ', f.middle, ' ', f.last) AS request_by,
    //             CONCAT(g.first, ' ', g.middle, ' ', g.last) AS current_approver,
    //             e.label as holder_label,
    //             a.code,
    //             a.record_status,
    //             ISNULL(f.department_id, '') AS unit_code,
    //             e.ratio,
    //             a.current_holder,
    //                 -- Item list
    //             (
    //                 SELECT STRING_AGG(json_item.item_name, ', ')
    //                 FROM OPENJSON(a.ffe_json)
    //                 WITH (item_name NVARCHAR(255) '$.item_name') AS json_item
    //             ) AS Item,

    //             -- Cost sum
    //             (
    //                 SELECT SUM(TRY_CAST(json_cost.cost AS FLOAT))
    //                 FROM OPENJSON(a.ffe_json)
    //                 WITH (cost NVARCHAR(255) '$.cost') AS json_cost
    //             ) AS Total_Cost,
    //             CASE 
    //                 WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
    //                 WHEN a.record_status = 2 THEN 'FOR APPROVAL'
    //                 WHEN a.record_status = 3 THEN 'APPROVED'
    //                 WHEN a.record_status = 4 THEN 'FOR UPLOAD SETTLED DOCUMENT'
    //                 WHEN a.record_status = 5 THEN 'COMPLETED'
    //                 WHEN a.record_status = 6 THEN 'DECLINED'
    //                 ELSE 'NO STATUS FOUND' 
    //             END AS status
    //         FROM dbo.tblrrm_masterfile a 
    //         LEFT JOIN dbo.tblffe_masterfile b ON a.ffe_id = b.id 
    //         LEFT JOIN dbo.tblffe_type c ON b.ffe_type = c.id 
    //         LEFT JOIN dbo.tblffe_desc d ON b.ffe_desc = d.id
    //         LEFT JOIN dbo.process_flow e ON a.current_holder = e.id
    //         LEFT JOIN dbo.system_accounts f ON a.request_by = f.employee_id
    //         LEFT JOIN dbo.system_accounts g ON e.employee_id = g.employee_id 
    //         LEFT JOIN dbo.system_branch sb ON sb.branch_code = a.branch

    //         INNER JOIN (
    //             SELECT A.id, C.employee_id AS employee_id 
    //             FROM tblrrm_masterfile AS A
    //             LEFT JOIN system_accounts AS B ON A.request_by = B.employee_id
    //             LEFT JOIN request_nextApprover_vw AS C ON C.seq = A.current_holder
    //         ) AS Y ON a.id = Y.id AND (
    //             CASE 
    //                 WHEN a.current_holder = 2 THEN 
    //                     CASE 
    //                         WHEN b.ffe_type = 2 AND sb.branch_value = 'head office' THEN 900000984
    //                         WHEN sb.branch_value = 'head office' THEN 900000123 
    //                         ELSE 900000344 
    //                     END 
    //                 ELSE Y.employee_id 
    //             END = ? OR ? = 900000790 
    //         )

    //         LEFT JOIN dbo.tblrrm_type i ON a.type = i.id

    //         WHERE a.record_status = 2  
    //          AND e.employee_id = ?;";
    //     return $this->db->query($sql, [$employee_id, $employee_id, $employee_id])->getResult();
    // }



    public function approval_list($employee_id)
    {
        $sql = "
        SELECT  
            a.id,
            a.rrm_number,
            i.label AS type,
            CONCAT(c.label, ' - ', d.label) AS asset_name,
            a.basis,
            a.total_cost,
            a.classification,
             f.employeeName AS request_by,
            g.employeeName AS current_approver,
            e.label as holder_label,
            a.code,
            a.record_stamp,
            a.record_status,
            ISNULL(f.departmentId, '') AS unit_code,
            e.ratio,
            a.current_holder,
            -- Item list
            (
                SELECT STRING_AGG(json_item.item_name, ', ')
                FROM OPENJSON(a.ffe_json)
                WITH (item_name NVARCHAR(255) '$.item_name') AS json_item
            ) AS Item,

            -- Cost sum
            (
                SELECT SUM(TRY_CAST(json_cost.cost AS FLOAT))
                FROM OPENJSON(a.ffe_json)
                WITH (cost NVARCHAR(255) '$.cost') AS json_cost
            ) AS Total_Cost,
            CASE 
                WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
                WHEN a.record_status = 2 THEN 'FOR APPROVAL'
                WHEN a.record_status = 3 THEN 'APPROVED'
                WHEN a.record_status = 4 THEN 'FOR UPLOAD SETTLED DOCUMENT'
                WHEN a.record_status = 5 THEN 'COMPLETED'
                WHEN a.record_status = 6 THEN 'DECLINED'
                ELSE 'NO STATUS FOUND' 
            END AS status
        FROM dbo.tblrrm_masterfile a 
        LEFT JOIN dbo.tblffe_masterfile b ON a.ffe_id = b.id 
        LEFT JOIN dbo.tblffe_type c ON b.ffe_type = c.id 
        LEFT JOIN dbo.tblffe_desc d ON b.ffe_desc = d.id
        LEFT JOIN dbo.process_flow e ON a.current_holder = e.id
         LEFT JOIN dbo.DRC_Employee f ON a.request_by = f.employeeNo
        LEFT JOIN dbo.DRC_Employee g ON e.employee_id = g.employeeNo 
        LEFT JOIN dbo.tblbranch sb ON sb.branch_code = a.branch

        INNER JOIN (
            SELECT A.id, C.employee_id
            FROM tblrrm_masterfile AS A
            LEFT JOIN system_accounts AS B ON A.request_by = B.employee_id
            LEFT JOIN request_nextApprover_vw AS C ON C.seq = A.current_holder
        ) AS Y ON a.id = Y.id AND Y.employee_id = ?

        LEFT JOIN dbo.tblrrm_type i ON a.type = i.id

        WHERE a.record_status = 2  
        AND e.employee_id = ?;
    ";

        return $this->db->query($sql, [$employee_id, $employee_id])->getResult();
    }




    public function countForApproved()
    {
        return $this->db
            ->table('rrmall_list_vw')
            ->where('status', 'APPROVED') // ✅ valid column. tTgis is the column where see the pending approval
            ->countAllResults();
    }


    public function countForDecline()
    {
        return $this->db
            ->table('rrmall_list_vw')
            ->whereNotIn('status', ['FOR APPROVAL', 'APPROVED']) // this is your "else"
            ->countAllResults();
    }


    public function get_users_info($user_id)
    {
        // $sql = "SELECT concat(first,' ',middle,' ',last) as full_name, 
        // employee_id,
        // pos_value as position_title,
        // A.*
        // FROM dbo.system_accounts A
        // LEFT JOIN dbo.tblposition_list B ON A.position_id=B.pos_id
        // WHERE user_id=" . $user_id;
        // return $this->db->query($sql, [$user_id])->getRow();
        $sql = "SELECT concat(u.FName,' ',u.MName,' ',U.LName) as full_name, u.employeeNo as employee_id, p.Pos_Desc as position_title,U.FName as first,U.LName as last,u.Position as position_id,D.departmentId as department_id
			FROM tbluser u
			INNER JOIN DRC_Employee D ON U.EmployeeNo = D.employeeNo 
			LEFT JOIN tblposition P ON U.Position = P.Pos_ID 
			where UserID = ? AND D.employmentStatus != 'RESIGNED'";
        $params = [$user_id];

        return $this->db->query($sql, $params)->getRow();
    }

    public function archiveByAssetID($ffe_id)
    {
        $sql = "SELECT 
				a.code,
				a.rrm_number,
				a.total_cost,
				a.amount,
				json_item.ffe_id,
				json_item.ffe_type,
				json_item.cost,
				CASE 
					WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
					WHEN a.record_status = 2 THEN 'FOR APPROVAL'
					WHEN a.record_status = 3 THEN 'APPROVED'
					WHEN a.record_status = 4 THEN 'UPLOAD AR SETTLEMENT'
					WHEN a.record_status = 5 THEN 'COMPLETED'
					WHEN a.record_status = 6 THEN 'DECLINED'
					ELSE 'NO STATUS FOUND' 
				END AS status,
				a.record_stamp,
				CONCAT(b.FName, ' ', LEFT(b.MName, 1), '. ', b.LName) AS request_by,
				a.classification
				FROM dbo.tblrrm_masterfile a
				LEFT JOIN tbluser b ON CAST(a.request_by as NVARCHAR(20))= b.EmployeeNo
				OUTER APPLY OPENJSON(a.ffe_json)
				WITH (
				ffe_id NVARCHAR(20) '$.ffe_id',
				ffe_type NVARCHAR(100) '$.ffe_type',
				cost  FLOAT  '$.cost'
				) AS json_item
				WHERE json_item.ffe_id = ?
				ORDER BY a.id ASC
            ";

        return $this->db->query($sql, [$ffe_id])->getResult(); // returns array of stdClass
    }


    public function rrm_form($ffe_id)
    {
        $sql = "SELECT 
                a.code,
                a.rrm_number,
                a.total_cost,
                json_item.ffe_id,
                json_item.ffe_type,
                json_item.cost,
                CASE 
                    WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
                    WHEN a.record_status = 2 THEN 'FOR APPROVAL'
                    WHEN a.record_status = 3 THEN 'APPROVED'
                    WHEN a.record_status = 4 THEN 'UPLOAD AR SETTLEMENT'
                    WHEN a.record_status = 5 THEN 'COMPLETED'
                    WHEN a.record_status = 6 THEN 'DECLINED'
                    ELSE 'NO STATUS FOUND' 
                END AS status,
                a.record_stamp,
                b.employeeName as  request_by,
                a.classification
            FROM dbo.tblrrm_masterfile a
            LEFT JOIN dbo.DRC_Employee b ON a.request_by = b.employeeNo
            OUTER APPLY OPENJSON(a.ffe_json)
            WITH (
                ffe_id NVARCHAR(20) '$.ffe_id',
                ffe_type NVARCHAR(100) '$.ffe_type',
                cost  FLOAT  '$.cost'
            ) AS json_item
            WHERE json_item.ffe_id = ?
            ORDER BY a.id ASC";

        $result = $this->db->query($sql, [$ffe_id])->getResult();

        if (empty($result)) {
            log_message('error', "No result found for FFE ID: $ffe_id");
        }

        return $result;
    }

    //    IT HAS THE JSON ffe_id BELOW
    public function details($code)
    {
        $sql = "
			SELECT 
                ISNULL(b.branch_value, '') AS branch_value,
                a.id,
                a.rrm_number,
                a.record_stamp,
                a.verify_stamp,
                c.employeeName AS holder,
                a.record_status AS record_status, 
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
                END AS status_label,
                a.code,
                a.branch AS branch_id,
                a.amount,
                a.total_cost,
                a.basis,
                d.label AS [type],
                e.ffe_no AS asset,
                CONCAT(f.label, ' - ', g.label) AS asset_name,
                g.label AS asset_desc,
                a.classification,
                a.current_holder,
                e.acquisition_cost,
                a.ffe_id AS asset_id,
                ds.ffe_no AS asset_num,
                ISNULL(a.formTo, '') AS formTo,
                ISNULL(a.formAddress, '') AS formAddress,
                ISNULL(b.Address1, '') AS Address_1,
                	    json_item.quantity,
                        json_item.cost,

                		 (
        SELECT STRING_AGG(json_item.item_name, ', ')
        FROM OPENJSON(a.ffe_json)
        WITH (
            item_name NVARCHAR(255) '$.item_name'
        ) AS json_item
    ) AS Item,
             a.total_cost,
            i.address1 as address

            FROM dbo.tblrrm_masterfile a
            LEFT JOIN dbo.system_branch b ON a.branch = b.core_branchid
            LEFT JOIN dbo.DRC_Employee c ON a.request_by = c.employeeNo
            LEFT JOIN dbo.tblrrm_type d ON a.type = d.id
            LEFT JOIN dbo.tblffe_masterfile e ON a.ffe_id = e.id
            LEFT JOIN dbo.tblffe_type f ON e.ffe_type = f.id
            OUTER APPLY OPENJSON(a.ffe_json) 
						WITH (
							ffe_id INT '$.ffe_id',
	                        quantity INT '$.quantity',
							cost FLOAT '$.cost'
						) AS json_item
            LEFT JOIN dbo.system_branch i on a.address = i.branch_code
            LEFT JOIN dbo.tblffe_masterfile ds ON json_item.ffe_id = ds.id
            LEFT JOIN dbo.tblffe_desc g ON e.ffe_desc = g.id
            LEFT JOIN dbo.tblstatus s ON a.record_status = s.id 
            WHERE a.code = ? ";

        return $this->db->query($sql, [$code])->getRow();
    }

    


    public function rrmRequestList($employee_id, $draw, $start, $length, $search, $order, $columns)
    {
        $builder = $this->db->table('tblrrm_masterfile a')
            ->select("
                a.id,
                a.rrm_number,
                e.label AS type,
                a.classification,
                a.basis,
                a.amount,
                a.current_holder,
                k.label AS holder_label,
                CONCAT(c.label, ' - ', d.label) AS ffe_name,
                a.record_status,
                CASE 
                    WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
                    WHEN a.record_status = 2 THEN 'FOR APPROVAL'
                    WHEN a.record_status = 3 THEN 'APPROVED'
                    WHEN a.record_status = 4 THEN 'UPLOAD AR SETTLEMENT'
                    ELSE 'NO STATUS FOUND' 
                END AS status,
                a.code,
                b.ffe_no, 
					CONCAT(g.FName, ' ', G.LName) AS whole_name,
                (
                    SELECT STRING_AGG(json_item.item_name, ', ')
                    FROM OPENJSON(a.ffe_json)
                    WITH (item_name NVARCHAR(255) '$.item_name') AS json_item
                ) AS Item,
                (
                    SELECT SUM(TRY_CAST(json_cost.cost AS FLOAT))
                    FROM OPENJSON(a.ffe_json)
                    WITH (cost NVARCHAR(255) '$.cost') AS json_cost
                ) AS Total_Cost
            ")
            ->join('tblffe_masterfile b', 'a.ffe_id = b.id', 'left')
            ->join('tblffe_type c', 'b.ffe_type = c.id', 'left')
            ->join('tblffe_desc d', 'b.ffe_desc = d.id', 'left')
            ->join('tblrrm_type e', 'a.type = e.id', 'left')
            ->join('process_flow f', 'a.current_holder = f.id', 'left')
            ->join('process_flow k', 'a.current_holder = k.id', 'left')
            ->join('tbluser g', 'g.EmployeeNo = CAST(a.request_by AS NVARCHAR(20))', 'left')
            ->join('system_branch sb', 'sb.branch_code = a.branch', 'left')
            ->whereIn('a.record_status', [1, 2, 3, 4]);

        // 🔍 Search
        if (!empty($search)) {
            $builder->groupStart()
                ->like('a.rrm_number', $search)
                ->orLike('a.basis', $search)
                ->orLike('g.first', $search)
                ->orLike('g.middle', $search)
                ->orLike('g.last', $search)
                ->groupEnd();
        }

        // 📌 Ordering (default newest first)
        $builder->orderBy('a.record_stamp', 'DESC');

        // 🔹 Total records
        $totalRecords = $this->db->table('tblrrm_masterfile')
            ->whereIn('record_status', [1, 2, 3, 4])
            ->countAllResults();

        // 🔹 Filtered records
        $filteredRecords = clone $builder;
        $filteredCount = $filteredRecords->countAllResults(false);

        // 🔹 Pagination
        if ($length > 0) {
            $builder->limit($length, $start);
        }

        $data = $builder->get()->getResultArray();

        return [
            "draw"            => intval($draw),
            "recordsTotal"    => intval($totalRecords),
            "recordsFiltered" => intval($filteredCount),
            "data"            => $data
        ];
    }





    public function document_list($code)
    {
        $sql = "SELECT 
				a.id,
				CASE WHEN a.type = 'sup_doc' THEN 'Supporting Document'
				WHEN a.type = 'oth_sup_doc' THEN 'Additional Supporting Document'
				WHEN a.type = 'settled_doc' THEN 'Settled Document'
				ELSE 'No Document Found' END  as doc_name,
				a.file_name
				FROM dbo.tblrrm_attachment a 
				INNER JOIN dbo.tblrrm_masterfile b on a.rrm_id =b.id
				WHERE  b.code='$code'";
        return $this->db->query($sql, [$code])->getResultArray();
    }


    // public function decision_list($code)
    // {
    //     $sql = "SELECT 
    //         CASE 
    //             WHEN flow_id = 2 THEN 
    //                 CASE 
    //                     WHEN e.ffe_type = 2 AND sb.branch_value = 'head office' THEN 'IT Operations Specialist' 
    //                     WHEN sb.branch_value = 'head office' THEN 'HR Head'  
    //                     ELSE 'Branch Support and Services Head' 
    //                 END 
    //             ELSE UPPER(c.label) 
    //         END as stage,
    //         CONCAT(d.first, ' ', d.middle, ' ', d.last) as decision_by,
    //         a.decision_status,
    //         a.decision_remarks,
    //         a.decision_stamp
    //     FROM dbo.tblrrm_approver_signatories a 
    //     INNER JOIN dbo.tblrrm_masterfile b on a.rrm_id = b.id
    //     LEFT JOIN dbo.tblffe_masterfile e on b.ffe_id = e.id 
    //     INNER JOIN dbo.process_flow c on a.flow_id = c.id 
    //     INNER JOIN dbo.system_accounts d on a.decision_by = d.employee_id
    //     LEFT JOIN dbo.system_branch sb ON sb.branch_code = b.branch
    //     WHERE b.code = ?
    //     ORDER BY a.map_id ASC";

    //     return $this->db->query($sql, [$code])->getResult(); // ✅ returns objects
    // }


    public function decision_list($code)
    {
        $sql = "	SELECT 
            CASE 
                WHEN flow_id = 2 THEN 
                    CASE 
                        WHEN e.ffe_type = 2 AND sb.branch_value = 'head office' THEN 'IT Operations Specialist' 
                        WHEN sb.branch_value = 'head office' THEN 'HR Head'  
                        ELSE 'Branch Support and Services Head' 
                    END 
                ELSE UPPER(c.label) 
            END as stage,
            D.EmployeeName as decision_by,
            a.decision_status,
            a.decision_remarks,
            a.decision_stamp
        FROM dbo.tblrrm_approver_signatories a 
        INNER JOIN dbo.tblrrm_masterfile b on a.rrm_id = b.id
        LEFT JOIN dbo.tblffe_masterfile e on b.ffe_id = e.id 
        INNER JOIN dbo.process_flow c on a.flow_id = c.id 
        INNER JOIN tbluser d on CAST(a.decision_by as nvarchar(20)) = d.EmployeeNo
        LEFT JOIN dbo.system_branch sb ON sb.branch_code = b.branch
        WHERE b.code = ?
        ORDER BY a.map_id ASC
";

        return $this->db->query($sql, [$code])->getResult(); // ✅ returns objects
    }



    public function allBranch_list()
    {
        $sql = "SELECT C.core_branchid, C.branch_value, C.address1
                FROM dbo.branch_map B
                RIGHT JOIN dbo.system_branch C ON B.branch_id = C.core_branchid
                ORDER BY C.branch_value ASC";
        return $this->db->query($sql)->getResult();
    }

    public function allBranch()
    {
        $sql = "SELECT C.branch_code as id, C.branch_value as name, C.address1
                FROM dbo.branch_map B
                RIGHT JOIN dbo.system_branch C ON B.branch_id = C.core_branchid
                ORDER BY C.branch_value ASC";
        return $this->db->query($sql)->getResult();
    }




    public function doctype_list()
    {
        $sql = "SELECT id, label as name from tblrrm_doctype where active='yes' ORDER BY label ASC
";
        return $this->db->query($sql)->getResult();
    }




    public function Address()
    {
        $sql = "SELECT branch_id as id, address1 as name, branch_value FROM system_branch WHERE status='yes' ORDER BY branch_value ASC";

        return $this->db->query($sql)->getResult();
    }





    public function request_doctype_list($code)
    {
        $sql = "SELECT 
				b.label
				FROM dbo.tblrrm_documentlist  a 
				INNER JOIN dbo.tblrrm_doctype b on a.doc_typeid = b.id
				INNER JOIN dbo.tblrrm_masterfile c on a.rrm_id = c.id
				WHERE c.code= '$code'";

        return $this->db->query($sql)->getResult();
    }
    public function form_header()
    {
        $sql = "SELECT CONCAT(ISNULL(address_upper, ''), ' ', ISNULL(address_lower, '')) AS form_address FROM dbo.tblsystem_info";
        return $this->db->query($sql)->getRow();
    }


    public function user_zimbra($employee_id)
    {
        $sql = "SELECT CONCAT(first,' ', left(middle, 1),'. ',last)as name, zimbra FROM dbo.system_accounts WHERE employee_id = '$employee_id'";
        return $this->db->query($sql, [$employee_id])->getRow();
    }

    public function reason_list()
    {
        $sql = "SELECT * FROM dbo.tblreasons WHERE active = 'YES'";
        return $this->db->query($sql)->getResult();
    }


    public function request_type_list()
    {
        $sql = "SELECT id,label as name,active FROM tblrrm_type WHERE active = 'yes' ORDER BY label ASC";
        return $this->db->query($sql)->getResult(); // Use $this->db, not $this->DBGroup
    }


    // public function myAsset_list($employee_id)
    // {
    //     $sql = "SELECT
    // 				a.id,
    // 				a.ffe_no
    // 			FROM dbo.tblffe_masterfile a
    // 			LEFT JOIN dbo.tblfoaa_masterfile i on a.id = i.ffe_id and i.request_status = 3 
    // 			WHERE a.request_status = 1
    // 			and i.holder = '$employee_id'
    // 			AND NOT EXISTS (SELECT * FROM dbo.tblrrm_masterfile j WHERE a.id  = j.ffe_id AND j.record_status in (1,2,3,4))";
    //     return $this->db->query($sql, [$employee_id])->getResult();
    // }





    //     public function myAsset_list($employee_id)
    //     {
    //         $sql = "	SELECT
    // 					a.id,
    // 					a.ffe_no,
    // 					ds.label AS Item_Name,
    //                     json_item.item_name AS item_id,
    // 				    b.label AS FFE_Type,
    //                 	c.label as ffe_type,
    // 					d.label as ffe_desc
    // 				FROM dbo.tblffe_masterfile a
    // 				OUTER APPLY OPENJSON(a.item_specifications_json) 
    // 				WITH (
    // 					item_name INT '$.item_name',
    // 					ffe_type INT '$.ffe_type'
    // 				) AS json_item
    // 				LEFT JOIN dbo.tblffe_desc ds ON json_item.item_name = ds.id
    // 				LEFT JOIN dbo.tblffe_type b ON json_item.ffe_type = b.id
    //                 				LEFT JOIN dbo.tblffe_type  c ON a.ffe_type = c.id
    // 				LEFT JOIN dbo.tblffe_desc d ON a.ffe_desc = d.id
    // 				LEFT JOIN dbo.tblfoaa_masterfile i on a.id = i.ffe_id and i.request_status = 3 
    // 				WHERE a.request_status = 1
    // 				and i.holder = '$employee_id'
    // 				AND NOT EXISTS (SELECT * FROM dbo.tblrrm_masterfile j WHERE a.id  = j.ffe_id AND j.record_status in (1,2,3,4))
    // ";
    //         return $this->db->query($sql, [$employee_id])->getResult();
    //     }


    public function myAsset_list($employee_id)
    {
        $sql = "SELECT
                a.id,
                a.ffe_no,
                ds.label AS Item_Name,
                json_item.item_name AS item_id,
                b.label AS FFE_Type,
                c.label as ffe_type,
                d.label as ffe_desc
            FROM dbo.tblffe_masterfile a
            OUTER APPLY OPENJSON(a.item_specifications_json) 
            WITH (
                item_name INT '$.item_name',
                ffe_type INT '$.ffe_type'
            ) AS json_item
            LEFT JOIN dbo.tblffe_desc ds ON json_item.item_name = ds.id
            LEFT JOIN dbo.tblffe_type b ON json_item.ffe_type = b.id
            LEFT JOIN dbo.tblffe_type c ON a.ffe_type = c.id
            LEFT JOIN dbo.tblffe_desc d ON a.ffe_desc = d.id
            LEFT JOIN dbo.tblfoaa_masterfile i ON a.id = i.ffe_id AND i.request_status = 3 
            WHERE a.request_status = 1
            AND i.holder = '$employee_id'";

        return $this->db->query($sql, [$employee_id])->getResult();
    }







    // function getFFEInfo($ffe_id)
    // {
    //     $sql = "SELECT 
    //                     a.id as ffe_id,
    //                     a.acquisition_cost,
    //                     a.ffe_type,
    //                     a.ffe_desc,
    //                     b.label as ffe_type_label,
    //                     c.label as ffe_desc_label

    //                     FROM dbo.tblffe_masterfile a  
    //                     INNER JOIN dbo.tblffe_type b on a.ffe_type = b.id 
    //                     INNER JOIN dbo.tblffe_desc c on a.ffe_desc = c.id
    //                     WHERE a.id = $ffe_id";
    //     return $this->db->query($sql, [$ffe_id])->getRow();
    // }


    // function getFFEInfo($ffe_id)
    // {
    //     $sql = "SELECT 
    //                     a.id as ffe_id,
    //                     a.ffe_type,
    //                     a.ffe_desc,
    //                     ds.label AS Item_Name,
    // 				     b.label AS FFE_Type

    //                     FROM dbo.tblffe_masterfile a  
    // 					OUTER APPLY OPENJSON(a.item_specifications_json) 
    // 					WITH (
    // 						item_name INT '$.item_name',
    // 						ffe_type INT '$.ffe_type'
    // 					) AS json_item
    //                    INNER JOIN dbo.tblffe_desc ds ON json_item.item_name = ds.id
    // 					INNER JOIN dbo.tblffe_type b ON json_item.ffe_type = b.id
    //                     WHERE a.id = $ffe_id";
    //     return $this->db->query($sql, [$ffe_id])->getRow();
    // }


    public function getFFEInfo($ffe_id, $item_name)
    {
        $sql = "SELECT 
                a.id as ffe_id,
                ds.label AS Item_Name,
                b.label AS FFE_Type
            FROM dbo.tblffe_masterfile a  
            OUTER APPLY OPENJSON(a.item_specifications_json) 
            WITH (
                item_name INT '$.item_name',
                ffe_type INT '$.ffe_type'
            ) AS json_item
            INNER JOIN dbo.tblffe_desc ds ON json_item.item_name = ds.id
            INNER JOIN dbo.tblffe_type b ON json_item.ffe_type = b.id
            WHERE a.id = ? AND json_item.item_name = ?";
        return $this->db->query($sql, [$ffe_id, $item_name])->getRow();
    }


    public function ffepurpose_list()
    {
        $sql = "SELECT id,label as name,active FROM tblpurpose WHERE active = 'yes' ORDER BY label ASC
";
        return $this->db->query($sql)->getResult();
    }


    public function rrm_date_ctr($tdate)
    {
        $sql = "
            SELECT  
                MAX(CONCAT(YEAR(GETDATE()),'-', FORMAT(
                    CASE 
                        WHEN CAST(SUBSTRING(acquire_no, CHARINDEX('-', acquire_no) + 1, LEN(acquire_no)) AS INT) + 1 > 
                             ISNULL(currentpo_no, 0)
                        THEN CAST(SUBSTRING(acquire_no, CHARINDEX('-', acquire_no) + 1, LEN(acquire_no)) AS INT) + 1
                        ELSE ISNULL(currentpo_no, 0)
                    END
                , '0000'))) AS ctr,
                COUNT(*) AS po_exist
            FROM (
                SELECT acquire_no, currentpo_no
                FROM tblacquire_masterfile
                LEFT JOIN tblacquire_currentPO
                    ON CAST(SUBSTRING(acquire_no, 0, CHARINDEX('-', acquire_no)) AS INT) = currentpo_year 
                WHERE SUBSTRING(acquire_no, 0, CHARINDEX('-', acquire_no)) = YEAR(GETDATE()) AND acquire_no IS NOT NULL
    
                UNION ALL
    
                SELECT rrm_number AS acquire_no, currentpo_no
                FROM tblrrm_masterfile
                LEFT JOIN tblacquire_currentPO
                    ON CAST(SUBSTRING(rrm_number, 0, CHARINDEX('-', rrm_number)) AS INT) = currentpo_year 
                WHERE SUBSTRING(rrm_number, 0, CHARINDEX('-', rrm_number)) = YEAR(GETDATE()) AND rrm_number IS NOT NULL
            ) AS A
        ";

        // Run the query and get the result as an object
        $query = $this->db->query($sql);
        $result = $query->getRow();

        if ($result->po_exist == 0) {
            $sql = "
                SELECT MAX(po_no) AS ctr
                FROM (
                    SELECT YEAR(GETDATE()) AS po_year, CONCAT(YEAR(GETDATE()), '-0001') AS po_no
                    UNION ALL
                    SELECT currentpo_year, CONCAT(currentpo_year, '-', FORMAT(currentpo_no, '0000'))
                    FROM tblacquire_currentPO
                ) AS A
                WHERE po_year = YEAR(GETDATE())
            ";

            $query = $this->db->query($sql);
            $result = $query->getRow();
        }

        return $result;
    }


    public function insert_rrm(RRM_obj $rrm_obj)
    {
        $data = [
            'rrm_number'     => $rrm_obj->getRRMNumber(),
            'type'           => $rrm_obj->getType(),
            'classification' => $rrm_obj->getClassification(),
            'basis'          => $rrm_obj->getBasis(),
            'amount'         => $rrm_obj->getAmount(),
            'request_by'     => $rrm_obj->getRequestBy(),
            'record_stamp'   => $rrm_obj->getRecordStamp(),
            'ffe_id'         => $rrm_obj->getAssetID(),
            'record_status'  => $rrm_obj->getRecordStatus(),
            'current_holder' => $rrm_obj->getCurrentHolder(),
            'branch'         => $rrm_obj->getBranch(),
            'formTo'         => $rrm_obj->getFormTo(),
            'formAddress'    => $rrm_obj->getFormAddress(),
            'ffe_json'       => $rrm_obj->getFFEJson(),
            'purpose'        => $rrm_obj->getPurpose(),
            'address'        => $rrm_obj->getAddress(),
            'total_cost'     => $rrm_obj->getCost(),
            // 'document_type'  => $rrm_obj->getDoctype(),

        ];

        return $this->db->table('tblrrm_masterfile')->insert($data);
    }


    public function insert_rrm_item($rrm_id, $ffe_id, $ffe_type, $item_name)
    {
        return $this->db->table('tblrrm_items')->insert([
            'rrm_id'    => $rrm_id,
            'ffe_id'    => $ffe_id,
            'ffe_type'  => $ffe_type,
            'item_name' => $item_name,
        ]);
    }



    // public function RRMnewRequestApprover_db($id = 0)
    // {
    //     $session = \Config\Services::session();
    //     $user_id = $session->get('server_user');

    //     $sql = "SELECT table_row.id, holder, record_status,current_holder, department_id, table_row.seq, label, ratio, employee_id, status, unit_code FROM 
    //     (SELECT MAX(A.id) AS id, MAX(request_by) AS holder, MAX(record_status) AS record_status, MAX(current_holder) AS current_holder, MAX(department_id) AS department_id, 
    //     MIN(seq) AS seq
    //     FROM tblrrm_masterfile AS A
    //     LEFT JOIN system_accounts AS B
    //     ON A.request_by = B.employee_id
    //    CROSS JOIN request_nextApprover_vw AS C
    //    WHERE seq != 1 AND request_by!= C.employee_id  AND (unit_code=0 OR unit_code = department_id)
    //    GROUP BY A.id) AS table_row
    //    LEFT JOIN request_nextApprover_vw as A
    //    ON A.seq = table_row.seq
    //    WHERE ((A.seq=2 AND  department_id = unit_code) OR A.seq!=2)  AND table_row.id = ?";
    //     return $this->db->query($sql, [$id])->getRow();
    // }

    //    public function RRMnewRequestApprover_db($id = 0)
    // {
    //     $session = \Config\Services::session();
    //     $user_id = $session->get('UserID');

    //     $sql = "SELECT table_row.id, holder, record_status,current_holder, department_id, table_row.seq, label, ratio, employee_id, status, unit_code FROM 
    //     (SELECT MAX(A.id) AS id, MAX(request_by) AS holder, MAX(record_status) AS record_status, MAX(current_holder) AS current_holder, MAX(departmentId) AS department_id, 
    //     MIN(seq) AS seq
    //     FROM tblrrm_masterfile AS A
    //     LEFT JOIN DRC_Employee AS B
    //     ON A.request_by = B.EmployeeNo
    //    CROSS JOIN request_nextApprover_vw AS C
    //    WHERE seq != 1 AND request_by!= C.employee_id  AND (unit_code=0 OR unit_code = departmentId)
    //    GROUP BY A.id) AS table_row
    //    LEFT JOIN request_nextApprover_vw as A
    //    ON A.seq = table_row.seq
    //    WHERE (A.seq=2 OR A.seq!=2)  AND table_row.id= ?";
    //     return $this->db->query($sql, [$id])->getRow();
    // }


    // public function RRMnewRequestApprover_db($id = 0)
    // {
    //     $session = \Config\Services::session();
    //     $user_id = $session->get('UserID');

    //     $sql = "SELECT table_row.id, holder, record_status,current_holder, department_id, table_row.seq, label, ratio, employee_id, status, unit_code FROM 
    //     (SELECT MAX(A.id) AS id, MAX(request_by) AS holder, MAX(record_status) AS record_status, MAX(current_holder) AS current_holder, MAX(departmentId) AS department_id, 
    //     MIN(seq) AS seq
    //     FROM tblrrm_masterfile AS A
    //     LEFT JOIN DRC_Employee AS B
    //     ON A.request_by = B.EmployeeNo
    //    CROSS JOIN request_nextApprover_vw AS C
    //    WHERE seq != 1 AND request_by!= C.employee_id  AND (unit_code=0 OR unit_code = departmentId)
    //    GROUP BY A.id) AS table_row
    //    LEFT JOIN request_nextApprover_vw as A
    //    ON A.seq = table_row.seq
    //    WHERE (A.seq=2 OR A.seq!=2)  AND table_row.id= ?";
    //     return $this->db->query($sql, [$id])->getRow();
    // }
    public function RRMnewRequestApprover_db($id = 0, $currentSeq = 1)
    {
        // Always get the next approver in sequence
        $sql = "SELECT TOP 1 id, label, ratio, employee_id, status, seq, unit_code
                FROM request_nextApprover_vw
                WHERE seq > ?
                  AND status = 'ACTIVE'
                ORDER BY seq ASC";

        $nextApprover = $this->db->query($sql, [$currentSeq])->getRow();

        return $nextApprover;
    }



    // public function RRMnextRequestApprover_db($id = 0)
    // {
    //     // We intentionally join system_accounts to ensure the mapped approver has position = 'HR'
    //     // or is the SUPER_APPROVER. If not, this returns no row (NULL) and the request will be
    //     // finalized as approved by determineApprovalFlow().
    //     $sql = "
    //         SELECT A.* 
    //         FROM (
    //             SELECT MAX(A.id) AS id,
    //                    MAX(request_by) AS holder,
    //                    MAX(record_status) AS record_status,
    //                    MAX(current_holder) AS current_holder,
    //                    MAX(department_id) AS department_id,
    //                    MIN(seq) AS seq
    //             FROM tblrrm_masterfile AS A
    //             LEFT JOIN system_accounts AS B ON A.request_by = B.employee_id
    //             CROSS JOIN request_nextApprover_vw AS C
    //             WHERE seq > current_holder
    //               AND request_by != C.employee_id
    //               AND label != 'President'
    //             GROUP BY A.id
    //         ) AS table_row
    //         LEFT JOIN request_nextApprover_vw AS A ON A.seq = table_row.seq
    //         LEFT JOIN dbo.system_accounts AS sa ON sa.employee_id = A.employee_id
    //         WHERE ((A.seq = 2 AND table_row.department_id = table_row.unit_code) OR A.seq != 2)
    //           AND table_row.id = ?
    //           AND (sa.position = 'HR' OR A.employee_id = ?)
    //     ";

    //     // bind id and SUPER_APPROVER (to allow special override)
    //     $row = $this->db->query($sql, [$id, self::SUPER_APPROVER])->getRow();

    //     return $row ?: null;
    // }



    public function change_request_status($rrm_id, $record_status, $current_holder, $verify_stamp, $notify_date)
    {
        $update = [
            'record_status' => $record_status,
            'current_holder' => $current_holder,
            'verify_stamp' => $verify_stamp,
            'notify_date' => $notify_date
        ];

        return $this->db->table('tblrrm_masterfile')
            ->where('id', $rrm_id)
            ->update($update);
    }



    public function isCode_exist($code)
    {
        $sql = "SELECT COUNT(*) AS total FROM tblrrm_masterfile WHERE code = ?";
        $result = $this->db->query($sql, [$code])->getRow();

        return $result ? $result->total : 0;
    }


    public function addRRM_code($rrm_id, $code)
    {
        $where = ['id' => $rrm_id];
        $update = ['code' => $code];

        return $this->db->table('tblrrm_masterfile')
            ->where($where)
            ->update($update);
    }


    public function insert_attachment($rrm_id, $file_name, $type, $date_stamp)
    {
        $save = array(
            'rrm_id' => $rrm_id,
            'file_name' => $file_name,
            'type' => $type,
            'date_stamp' => $date_stamp
        );
        return $this->db->table('tblrrm_attachment')->insert($save);
    }



    public function insert_document_type($rrm_id, $doc_typeid)
    {
        $save = array(
            'rrm_id' => $rrm_id,
            'doc_typeid' => $doc_typeid
        );
        return $this->db->table('tblrrm_documentlist')->insert($save);
    }


    public function del_rrm_current_approver($rrm_id)
    {
        $sql = "DELETE FROM dbo.tblrrm_current_approver WHERE rrm_id = ?";
        return $this->db->query($sql, [$rrm_id]);
    }

    public function insert_rrm_current_approver($rrm_id, $approver_id)
    {
        $save =  array('rrm_id' => $rrm_id, 'approver_id' => $approver_id);

        return $this->db->table('tblrrm_current_approver')->insert($save);
    }

    function additional_doc_exists($rrm_id)
    {
        $sql = "SELECT * FROM tblrrm_attachment WHERE  rrm_id = $rrm_id AND type = 'oth_sup_doc'";
        return $this->db->query($sql, [$rrm_id])->getResult();
    }




    public function agriall_employee($emp_id)
    {
        // $sql = "SELECT CONCAT(FName,' ',MName,' ',LName) as employee_name, employeeNo as employee_id, employeeNo as id, CONCAT(FName,' ',MName,' ',LName) as label FROM tbluser ORDER BY FName ASC";
        // return $this->db->query($sql, [$emp_id])->getResult();
        // return $this->db->table('DRC_Employee')
        // ->select('employeeName as employee_name, employeeNo as employee_id,employeeNo as id, employeeName as label')
        // ->where('employmentStatus !=','RESIGNED')
        // ->orderBy('employeeName','ASC');

        $sql = "SELECT employeeName as employee_name, employeeNo as employee_id,
				employeeNo as id, employeeName as label 
				FROM DRC_Employee
				WHERE employmentStatus != 'RESIGNED'
				ORDER BY employeeName asc";
        return $this->db->query($sql)->getResult();
    }



    public function checkedBy()
    {
        $sql = "SELECT user_id as id, CONCAT(first,' ',middle,' ',last) as name FROM dbo.system_accounts ORDER BY first ASC
";
        return $this->db->query($sql)->getResult();
    }




    public function assetRRMHist_approved($ffe_id, $code)
    {
        $sql = "SELECT 
                    a.code,
                    a.rrm_number,
                    CASE WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
                         WHEN a.record_status = 2 THEN 'FOR APPROVAL'
                         WHEN a.record_status = 3 THEN 'APPROVED'
                         WHEN a.record_status = 4 THEN 'UPLOAD AR SETTLEMENT'
                         WHEN a.record_status = 5 THEN 'COMPLETED'
                         WHEN a.record_status = 6 THEN 'DECLINED'
                         ELSE 'NO STATUS FOUND' END as status,
                    a.record_stamp,
                    CONCAT(b.FName, ' ', LEFT(b.MName, 1), '. ', b.LName) as request_by,
                    c.label as type,
                    a.classification,
                    a.amount,
                    a.id
                FROM dbo.tblrrm_masterfile a 
                LEFT JOIN tbluser b on CAST(a.request_by as nvarchar(20)) = b.EmployeeNo
                LEFT JOIN dbo.tblrrm_type c on a.type = c.id
                WHERE ffe_id = ?
                AND a.code NOT LIKE ?
                AND record_status NOT IN (6)
                ORDER BY a.id ASC";

        // Bind parameters in the correct order
        return $this->db->query($sql, [$ffe_id, $code])->getRow();
    }


    public function assetRRMHist_declined($ffe_id, $code)
    {
        $sql = "SELECT 
                    a.code,
                    a.rrm_number,
                    CASE WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
                         WHEN a.record_status = 2 THEN 'FOR APPROVAL'
                         WHEN a.record_status = 3 THEN 'APPROVED'
                         WHEN a.record_status = 4 THEN 'UPLOAD AR SETTLEMENT'
                         WHEN a.record_status = 5 THEN 'COMPLETED'
                         WHEN a.record_status = 6 THEN 'DECLINED'
                         ELSE 'NO STATUS FOUND' END as status,
                    a.record_stamp,
                    CONCAT(b.FName, ' ', LEFT(b.MName, 1), '. ', b.LName) as request_by,
                    c.label as type,
                    a.classification,
                    a.amount,
                    a.id
                FROM dbo.tblrrm_masterfile a
                 LEFT JOIN tbluser b on CAST(a.request_by as nvarchar(20)) = b.EmployeeNo
                LEFT JOIN dbo.tblrrm_type c on a.type = c.id
                WHERE ffe_id = ?
                AND a.code NOT LIKE ?
                AND record_status = 6
                ORDER BY a.id ASC";

        return $this->db->query($sql, [$ffe_id, $code])->getRow();
    }

    public function ffeType_list()
    {
        $sql = "SELECT id,label FROM dbo.tblffe_type ORDER BY order_list ASC";
        return $this->db->query($sql)->getResult();
    }


    public function get_attachment($attachment_id)
    {
        $sql = "SELECT file_name, rrm_id FROM dbo.tblrrm_attachment WHERE id =$attachment_id";
        return $this->db->query($sql, [$attachment_id])->getRow();
    }


    // public function RRMnextRequestApprover_db($id = 0)
    // {

    //     $session = \Config\Services::session();  // get session service
    //     $user_id = $session->get('server_user'); // get value from session
    //     $sql = "SELECT * FROM 
    //     (SELECT MAX(A.id) AS id, MAX(request_by) AS holder, MAX(record_status) AS record_status, MAX(current_holder) AS current_holder, MAX(department_id) AS department_id,
    //     MIN(seq) AS seq
    //     FROM tblrrm_masterfile AS A
    //     LEFT JOIN system_accounts AS B
    //     ON A.request_by = B.employee_id 
    //    CROSS JOIN request_nextApprover_vw AS C
    //    WHERE seq > current_holder AND request_by!= C.employee_id  AND  label != 'President'
    //    GROUP BY A.id) AS table_row
    //    LEFT JOIN request_nextApprover_vw as A
    //    ON A.seq = table_row.seq
    //    WHERE ((A.seq=2 AND  department_id = unit_code) OR A.seq!=2) AND table_row.id = ?";
    //     return $this->db->query($sql, [$id])->getRow();
    // }

    // public function RRMnextRequestApprover_db($id = 0)
    // {
    //     $sql = "
    //         SELECT 
    //             mf.id,
    //             mf.request_by AS holder,
    //             mf.record_status,
    //             mf.current_holder,
    //             sa.department_id,
    //             na.seq,
    //             na.label AS position,
    //             na.ratio,
    //             na.employee_id,
    //             na.status,
    //             na.unit_code
    //         FROM tblrrm_masterfile AS mf
    //         LEFT JOIN system_accounts AS sa 
    //             ON mf.request_by = sa.employee_id
    //         LEFT JOIN request_nextApprover_vw AS na
    //             ON na.seq = mf.current_holder 
    //            AND (na.unit_code = 0 OR na.unit_code = sa.department_id) 
    //         WHERE mf.id = ?;
    //     ";

    //     return $this->db->query($sql, [$id])->getRow();
    // }


    // public function RRMnextRequestApprover_db($id = 0)
    // {
    //     $sql = "
    //         SELECT 
    //             mf.id,
    //             mf.request_by AS holder,
    //             mf.record_status,
    //             mf.current_holder,
    //             sa.department_id,
    //             na.seq,
    //             na.label AS position,
    //             na.ratio,
    //             na.employee_id,
    //             na.status,
    //             na.unit_code
    //         FROM tblrrm_masterfile AS mf
    //         LEFT JOIN system_accounts AS sa 
    //             ON mf.request_by = sa.employee_id
    //         LEFT JOIN request_nextApprover_vw AS na
    //             ON na.seq = mf.current_holder
    //            AND (na.unit_code = 0 OR na.unit_code = sa.department_id) 
    //         WHERE mf.id = ?;
    //     ";

    //     return $this->db->query($sql, [$id])->getRow();
    // }

    public function RRMnextRequestApprover_db($id = 0)
    {
        $sql = "
            SELECT mf.id,
            mf.request_by
            AS holder,
            mf.record_status,
            mf.current_holder,
            sa.departmentId as department_id,
            na.seq, 
            na.label AS position,
            na.ratio,na.employee_id, 
            na.status,
            na.unit_code
            FROM tblrrm_masterfile AS mf
			LEFT JOIN DRC_Employee sa 
				ON CAST(mf.request_by as nvarchar(20)) = sa.employeeNo
			LEFT JOIN request_nextApprover_vw  na ON na.seq = mf.current_holder WHERE mf.id = ?
        ";

        return $this->db->query($sql, [$id])->getRow();
    }


    public function getNextApprover($seq, $id)
    {
        $sql = "
            SELECT na.seq, na.employee_id
            FROM tblrrm_masterfile AS mf
            LEFT JOIN request_nextApprover_vw na ON na.seq = ?
            WHERE mf.id = ?
        ";
        return $this->db->query($sql, [$seq, $id])->getRow();
    }


    public function insert_approver_decision($rrm_id, $current_holder, $decision_stamp, $decision_by, $decision, $decision_remarks)
    {
        $save = array(
            'rrm_id' => $rrm_id,
            'flow_id' => $current_holder,
            'decision_status' => $decision,
            'decision_stamp' => $decision_stamp,
            'decision_by' => $decision_by,
            'decision_remarks' => $decision_remarks
        );

        return $this->db->table('tblrrm_approver_signatories')->insert($save);
    }


    public function getData(array $where = [], string $table = '', string $orderby = '')
    {
        if (empty($table)) {
            return [];
        }

        $builder = $this->db->table($table);

        if (!empty($where)) {
            $builder->where($where);
        }

        if (!empty($orderby)) {
            $builder->orderBy($orderby);
        }

        $query = $builder->get();

        return $query->getResultArray();
    }


    public function request_verified($rrm_id, $current_holder, $decision_stamp, $decision_by, $decision_remarks)
    {
        $save = array(
            'rrm_id' => $rrm_id,
            'flow_id' => $current_holder,
            'decision_status' => 'COMPLETED',
            'decision_stamp' => $decision_stamp,
            'decision_by' => $decision_by,
            'decision_remarks' => $decision_remarks
        );

        return $this->db->table('tblrrm_approver_signatories')->insert($save);
    }

    public function insert_trail($description, $date_stamp)
    {
        $trail = array(
            'description' => strtoupper($description),
            'record_date' => $date_stamp,
        );
        return $this->db->table('audit_trail', $trail)->insert($trail);
    }


    public function del_additional_doc($id)
    {
        $sql = "DELETE FROM dbo.tblrrm_attachment WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }



    public function getZimbra_byUnit($flow_id, $unit_code)
    {
        $sql = "SELECT B.zimbra, CONCAT(B.first, ' ', B.middle, ' ', B.last) AS full_name, A.employee_id
                FROM dbo.process_signatories A 
                JOIN dbo.system_accounts B ON A.employee_id = B.employee_id
                WHERE A.flow_id = ? AND A.unit_code = ?";

        return $this->db->query($sql, [$flow_id, $unit_code])->getResult();
    }




    function form_decision_list($code)
    {
        $sql = "SELECT 
				CASE WHEN flow_id = 2 THEN 
							CASE 
						WHEN e.ffe_type = 2 AND sb.branch_value = 'head office' THEN 'IT OPS' 
						WHEN sb.branch_value = 'head office' THEN 'HR Head'  
						ELSE 'Branch Support and Services Head' END 
                ELSE UPPER(c.label) END as stage,
				CONCAT(d.first, ' ', d.middle, ' ', d.last) as decision_by,
				a.decision_status,
				a.decision_remarks,
				a.decision_stamp
				FROM dbo.tblrrm_approver_signatories a 
				INNER JOIN dbo.tblrrm_masterfile b on a.rrm_id = b.id
				INNER JOIN dbo.process_flow c on a.flow_id = c.id 
				INNER JOIN dbo.system_accounts d on a.decision_by = d.employee_id
				LEFT JOIN dbo.tblffe_masterfile e on b.ffe_id= e.id 
				LEFT JOIN dbo.system_branch as sb
				ON sb.branch_code = b.branch
				WHERE b.code = '$code'
				ORDER BY a.map_id DESC";
        return $this->db->query($sql, [$code])->getResult();
    }

    // function change_print_status($rrm_id, $notify_date){
    // 	$where['id'] = $rrm_id;

    // 	$update = array('record_status' => 4,
    // 					'notify_date' => $notify_date);
    // 	return $this->cm->get_update('dbo.tblrrm_masterfile', $update, $where);

    // }


    public function change_print_status($rrm_id, $notify_date)
    {
        return $this->db
            ->table('tblrrm_masterfile')
            ->where('id', $rrm_id)
            ->update([
                'record_status' => 4,
                'notify_date'   => $notify_date
            ]);
    }



    public function settled_doc_exists($rrm_id, $type)
    {
        $sql = "SELECT * FROM dbo.tblrrm_attachment WHERE  rrm_id = $rrm_id AND type = '$type'";
        return $this->db->query($sql, [$rrm_id, $type])->getResult(); // returns array of objects
    }



    public function change_settled_status($rrm_id, $record_status, $notify_date)
    {
        $update = [
            'record_status' => $record_status,
            'notify_date'    => $notify_date
        ];

        return $this->db->table('tblrrm_masterfile') // For SQL Server; remove 'dbo.' if not needed
            ->where('id', $rrm_id)
            ->update($update);
    }


    public function getProcessflowUser($id)
    {
        return $this->db
            ->table('process_flow')
            ->select('id, employee_id')
            ->where('id', $id)
            ->get()
            ->getRow();
    }
}
