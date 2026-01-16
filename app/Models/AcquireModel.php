<?php

namespace App\Models;

use CodeIgniter\Model;

class AcquireModel extends Model
{
    protected $DBGroup    = 'ffe';              // use your ffe connection
    protected $table      = 'tblrrm_masterfile';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['label', 'active'];


    public function myacquire_list($employee_id)
    {
        $sql = "
            
 SELECT 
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
                CASE WHEN current_holder = 2 THEN 
							CASE 
						WHEN a.type = 2 AND sb.Branch = 'head office' THEN 'IT Operations Specialist' 
						WHEN sb.Branch = 'head office' THEN 'HR Head'  
						ELSE 'Branch Support and Services Head' END 
                ELSE UPPER(f.label) END as holder_label,
                a.record_status,
                CASE WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
                WHEN a.record_status = 2 THEN 'FOR APPROVAL'
                WHEN a.record_status = 3 THEN 'APPROVED'
                WHEN a.record_status = 4 THEN 'UPLOAD APPROVED CRPF'
                WHEN a.record_status = 5 THEN 'UPLOAD FUND DISBURSEMENT'
                WHEN a.record_status = 6 THEN 'UPLOAD SETTLED DOCUMENT'
                WHEN a.record_status = 7 THEN 'COMPLETED'
                WHEN a.record_status = 8 THEN 'DECLINED/CANCELLED'
                ELSE 'NO STATUS FOUND' END as status

                FROM dbo.tblacquire_masterfile a
                LEFT JOIN dbo.tblffe_type b on a.type = b.id
                LEFT JOIN dbo.tblffe_desc c on a.description = c.id
                LEFT JOIN dbo.tblacquire_purchase_type d on a.purchase_type = d.id
                LEFT JOIN dbo.tblpurpose e on a.purpose = e.id
                LEFT JOIN dbo.process_flow f on a.current_holder = f.id
                LEFT JOIN dbo.tbluser sb ON sb.Branch = a.branch
                WHERE record_by = '$employee_id' AND record_status in (7,8)
                ";
        return $this->db->query($sql, [$employee_id])->getResult();
    }



    public function del_additional_doc($id)
    {
        $sql = "DELETE FROM dbo.tblacquire_attachment WHERE id = $id";
        return $this->db->query($sql, [$id])->getRow();
    }

    // public function request_list($employee_id)
    // {
    //     $sql = "
    //             SELECT 
    //                     a.id,
    //                     acquire_no,
    //                     b.label as ffe_type,
    //                     c.label as ffe_desc,
    //                     a.quantity,
    //                     UPPER(d.label) as purchase_type,
    //                     e.label as purpose,
    //                     a.justification,
    //                     a.current_holder,
    //                     a.code,
    //                     a.budget,
    //                     CASE WHEN current_holder = 2 THEN 
    //                                 CASE 
    //                             WHEN a.type = 2 AND sb.branch_value = 'head office' THEN 'IT Operations Specialist' 
    //                             WHEN sb.branch_value = 'head office' THEN 'HR Head'  
    //                             ELSE 'Branch Support and Services Head' END 
    //                     ELSE UPPER(f.label) END as holder_label,
    //                     a.record_status,
    //                     CASE WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
    //                     WHEN a.record_status = 2 THEN 'FOR APPROVAL'
    //                     WHEN a.record_status = 3 THEN 'APPROVED'
    //                     WHEN a.record_status = 4 THEN 'UPLOAD APPROVED CRPF'
    //                     WHEN a.record_status = 5 THEN 'UPLOAD FUND DISBURSEMENT'
    //                     WHEN a.record_status = 6 THEN 'UPLOAD SETTLED DOCUMENT'
    //                     ELSE 'NO STATUS FOUND' END as status,
    //                     a.president_approval

    //                     FROM dbo.tblacquire_masterfile a
    //                     LEFT JOIN dbo.tblffe_type b on a.type = b.id
    //                     LEFT JOIN dbo.tblffe_desc c on a.description = c.id
    //                     LEFT JOIN dbo.tblacquisition d on a.purchase_type = d.id
    //                     LEFT JOIN dbo.tblpurpose e on a.purpose = e.id
    //                     LEFT JOIN dbo.process_flow f on a.current_holder = f.id
    //                     LEFT JOIN dbo.system_branch as sb
    //                         ON sb.branch_code = a.branch
    //                     WHERE record_by = '$employee_id' AND record_status in (1,2,3,4,5,6)
    //                     ";
    //     return $this->db->query($sql, [$employee_id])->getResult();
    // }




    // public function request_list($employee_id)
    // {
    //     $sql = "

    //         select 
    //         a.id,
    //         a.acquire_no,
    //         b.label AS Type,
    //         ds.label AS Item_Name,
    //             json_item.quantity AS Quantity,
    //             json_item.unity_cost AS UnityCost,
    //             json_item.total_cost AS TotalCost,
    //             CONCAT(g.first, ' ', g.middle, ' ', g.last) AS SUPPLIER,
    //             a.start_date,
    //             a.target_completion_date,
    //             d.branch_value AS Branch,
    //             c.label AS Purpose,
    //             a.justification,
    //             CONCAT(e.first, ' ', e.middle, ' ', e.last) AS Requested_by,
    //             f.label AS Purchase_type,
    //             a.record_status,
    //             CASE 
    //                 WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
    //                 WHEN a.record_status = 2 THEN 'FOR APPROVAL'
    //                 WHEN a.record_status = 3 THEN 'APPROVED'
    //                 WHEN a.record_status = 4 THEN 'UPLOAD APPROVED CRPF'
    //                 WHEN a.record_status = 5 THEN 'UPLOAD FUND DISBURSEMENT'
    //                 WHEN a.record_status = 6 THEN 'UPLOAD SETTLED DOCUMENT'
    //                 WHEN a.record_status = 7 THEN 'COMPLETED'
    //                 WHEN a.record_status = 8 THEN 'DECLINED'
    //                 ELSE 'NO STATUS FOUND' 
    //             END AS status,
    //         a.code
    //         from dbo.tblacquire_masterfile a
    //         LEFT JOIN dbo.tblffe_type b ON a.type = b.id
    //         OUTER APPLY OPENJSON(a.item_specifications_json) 
    //         WITH (
    //             item_name INT '$.item_name', 
    //             quantity INT '$.quantity', 
    //             unity_cost DECIMAL(18,2) '$.unity_cost',
    //             total_cost DECIMAL(18,2) '$.total_cost'
    //         ) AS json_item
    //         LEFT JOIN dbo.tblffe_desc ds ON json_item.item_name = ds.id
    //         LEFT JOIN dbo.system_accounts g ON a.holder = g.employee_id
    //         LEFT JOIN dbo.system_branch d ON a.branch = d.branch_code
    //         LEFT JOIN dbo.tblpurpose c ON a.purpose = c.id
    //         LEFT JOIN dbo.system_accounts e ON a.record_by = e.employee_id
    //         LEFT JOIN dbo.tblacquisition f ON a.purchase_type = f.id
    //         LEFT JOIN dbo.tblffe_desc dc ON json_item.item_name = dc.id
    //         WHERE a.record_by = ? AND a.record_status IN (1,2,3,4,5,6)

    //     ";

    //     return $this->db->query($sql, [$employee_id])->getResult();
    // }

    // public function request_list($employee_id)
    // {
    //     $sql = "
    //     SELECT 
    //         a.id,
    //         a.acquire_no,
    //         b.label AS Type,
    //         ds.label AS Item_Name,
    //         json_item.item_name AS item_name_id,
    //         json_item.quantity AS Quantity,
    //         json_item.unity_cost AS UnityCost,
    //         json_item.total_cost AS TotalCost,
    //         CONCAT(g.first, ' ', g.middle, ' ', g.last) AS SUPPLIER,
    //         a.start_date,
    //         a.target_completion_date,
    //         d.branch_value AS Branch,
    //         c.label AS Purpose,
    //         a.justification,
    //         CONCAT(e.first, ' ', e.middle, ' ', e.last) AS Requested_by,
    //         f.label AS Purchase_type,
    //         -- JSON status
    //         ISNULL(json_item.status, 0) AS item_status,
    //         CASE 
    //             WHEN json_item.status = 1 THEN 'FOR VERIFICATION'
    //             WHEN json_item.status = 2 THEN 'FOR APPROVAL'
    //             WHEN json_item.status = 3 THEN 'APPROVED'
    //             WHEN json_item.status = 4 THEN 'UPLOAD APPROVED CRPF'
    //             WHEN json_item.status = 5 THEN 'UPLOAD FUND DISBURSEMENT'
    //             WHEN json_item.status = 6 THEN 'UPLOAD SETTLED DOCUMENT'
    //             WHEN json_item.status = 7 THEN 'COMPLETED'
    //             WHEN json_item.status = 8 THEN 'DECLINED'
    //             ELSE 'NO STATUS FOUND' 
    //         END AS status,
    //         a.code
    //     FROM dbo.tblacquire_masterfile a
    //     LEFT JOIN dbo.tblffe_type b ON a.type = b.id
    //     OUTER APPLY OPENJSON(a.item_specifications_json) 
    //     WITH (
    //         item_name INT '$.item_name', 
    //         quantity INT '$.quantity', 
    //         unity_cost DECIMAL(18,2) '$.unity_cost',
    //         total_cost DECIMAL(18,2) '$.total_cost',
    //         status INT '$.status'
    //     ) AS json_item
    //     LEFT JOIN dbo.tblffe_desc ds ON json_item.item_name = ds.id
    //     LEFT JOIN dbo.system_accounts g ON a.holder = g.employee_id
    //     LEFT JOIN dbo.system_branch d ON a.branch = d.branch_code
    //     LEFT JOIN dbo.tblpurpose c ON a.purpose = c.id
    //     LEFT JOIN dbo.system_accounts e ON a.record_by = e.employee_id
    //     LEFT JOIN dbo.tblacquisition f ON a.purchase_type = f.id
    //     WHERE a.record_by = ? AND ISNULL(json_item.status, 0) IN (1,2,3,4,5,6)
    //     ";

    //     return $this->db->query($sql, [$employee_id])->getResult();
    // }




    public function request_list($employee_id)
    {
        $sql = "
        	SELECT 
                a.id,
                acquire_no,
                b.label as ffe_type,
                c.label as ffe_desc,
                a.quantity,
                UPPER(d.label) as purchase_type,
                e.label as purpose,
                a.justification,
                a.current_holder,
                g.employeeName AS Record_by,
                a.code,
                a.budget,
                CASE WHEN current_holder = 2 THEN 
							CASE 
						WHEN a.type = 2 AND sb.branch_value = 'head office' THEN 'IT Operations Specialist' 
						WHEN sb.branch_value = 'head office' THEN 'HR Head'  
						ELSE 'Branch Support and Services Head' END 
                ELSE UPPER(f.label) END as holder_label,
                a.record_status,
                CASE WHEN a.record_status = 1 THEN 'FOR VERIFICATION'
                WHEN a.record_status = 2 THEN 'FOR APPROVAL'
                WHEN a.record_status = 3 THEN 'APPROVED'
                WHEN a.record_status = 4 THEN 'UPLOAD APPROVED CRPF'
                WHEN a.record_status = 5 THEN 'UPLOAD FUND DISBURSEMENT'
                WHEN a.record_status = 6 THEN 'UPLOAD SETTLED DOCUMENT'
                ELSE 'NO STATUS FOUND' END as status,
                a.president_approval

                FROM .dbo.tblacquire_masterfile a
                LEFT JOIN .dbo.tblffe_type b on a.type = b.id
                LEFT JOIN .dbo.tblffe_desc c on a.description = c.id
                LEFT JOIN .dbo.tblacquire_purchase_type d on a.purchase_type = d.id
                LEFT JOIN .dbo.tblpurpose e on a.purpose = e.id
                LEFT JOIN .dbo.process_flow f on a.current_holder = f.id
                LEFT JOIN .dbo.DRC_Employee g on a.record_by = g.employeeNo
                LEFT JOIN .dbo.system_branch as sb
				    ON sb.branch_code = a.branch
                WHERE record_by = ? AND record_status in (1,2,3,4,5,6)";

        return $this->db->query($sql, [$employee_id])->getResult();
    }



    public function requestVerified($acquire_id, $current_holder, $decision_stamp, $decision_by, $decision_remarks)
    {
        $data = [
            'acquire_id'        => $acquire_id,
            'flow_id'           => $current_holder,
            'decision_status'   => 'COMPLETED',
            'decision_stamp'    => $decision_stamp,
            'decision_by'       => $decision_by,
            'decision_remarks'  => $decision_remarks,
        ];

        return $this->db->table('tblacquire_approver_signatories')->insert($data);
    }



    public function approval_list($employee_id)
    {
        $sql = "			
 select 
        a.id,
        a.acquire_no,
        b.label AS ffe_type,
            CONCAT(g.first, ' ', g.middle, ' ', g.last) AS SUPPLIER,
            a.start_date,
            a.target_completion_date,
            d.branch_value AS Branch,
            c.label AS purpose,
            a.justification,
            CONCAT(e.first, ' ', e.middle, ' ', e.last) AS requested_by,
            f.label AS Purchase_type,
            a.quantity,
            a.budget,
			a.item_specifications_json,

			 CASE WHEN a.current_holder = 2 THEN 
                    CASE 
                        WHEN a.type = 2 AND sb.branch_value = 'head office' THEN 'IT Operations Specialist' 
                        WHEN sb.branch_value = 'head office' THEN 'HR Head'  
                        ELSE 'Branch Support and Services Head' 
                    END
                ELSE UPPER(f.label) 
                END as holder_label,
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
            END AS status,
        a.code
        from dbo.tblacquire_masterfile a
        LEFT JOIN dbo.tblffe_type b ON a.type = b.id
        LEFT JOIN dbo.system_accounts g ON a.holder = g.employee_id
        LEFT JOIN dbo.system_branch d ON a.branch = d.branch_code
        LEFT JOIN dbo.tblpurpose c ON a.purpose = c.id
        LEFT JOIN dbo.system_accounts e ON a.record_by = e.employee_id
        LEFT JOIN dbo.tblacquisition f ON a.purchase_type = f.id
		LEFT JOIN dbo.system_branch sb ON sb.branch_code = a.branch
      INNER JOIN (
                SELECT A.id, C.employee_id AS employee_id 
                FROM tblacquire_masterfile AS A
                LEFT JOIN system_accounts AS B ON A.holder = B.employee_id
                LEFT JOIN request_nextApprover_vw AS C ON C.seq = A.current_holder
            ) AS Y ON a.id = Y.id AND 
                (
                    CASE 
                        WHEN a.current_holder = 2 THEN 
                            CASE 
                                WHEN a.type = 2 AND sb.branch_value = 'head office' THEN 900000984
                                WHEN sb.branch_value = 'head office' THEN 900000123
                                ELSE 900000196
                            END
                        ELSE Y.employee_id 
                    END
                ) = ?
            WHERE a.record_status = 2
";

        return $this->db->query($sql, [$employee_id])->getResult();
    }



    public function details($code)
    {
        $sql = "
      			  SELECT 
            a.id,
            a.code,
            a.acquire_no,
            a.record_stamp,
            a.verify_stamp,
            f.branch_value,
            b.label AS ffe_type,
            c.label AS ffe_desc,
            d.label AS purchase_type,
            e.label AS purpose,
            a.quantity,
            a.budget,
            CAST(a.justification AS NVARCHAR(MAX)) AS justification,
            g.EmployeeName AS holder,
            a.record_status,
            a.code,
            a.current_holder,
            a.branch AS branch_id,
            a.president_approval,
            CAST(CASE WHEN a.formTo IS NULL THEN '' ELSE a.formTo END AS NVARCHAR(MAX)) AS formTo,
            CAST(CASE WHEN a.formAddress IS NULL THEN '' ELSE a.formAddress END AS NVARCHAR(MAX)) AS formAddress,
            CASE WHEN f.Address1 IS NULL THEN '' ELSE f.Address1 END AS Address_1,

            (
                SELECT STRING_AGG(d2.label, ', ')
                FROM OPENJSON(a.item_specifications_json)
                WITH (item_name INT '$.item_name') AS json_item
                LEFT JOIN dbo.tblffe_desc d2 ON json_item.item_name = d2.id
            ) AS Item

        FROM dbo.tblacquire_masterfile a
        LEFT JOIN dbo.tblffe_type b ON a.type = b.id
        LEFT JOIN dbo.tblffe_desc c ON a.description = c.id
        LEFT JOIN dbo.tblacquire_purchase_type d ON a.purchase_type = d.id
        LEFT JOIN dbo.tblpurpose e ON a.purpose = e.id
        LEFT JOIN dbo.system_branch f ON a.branch = f.core_branchid
        LEFT JOIN dbo.tbluser g ON CAST(a.holder as nvarchar(20)) = g.EmployeeNo
        WHERE a.code = ?
    ";

        return $this->db->query($sql, [$code])->getRow();
    }

    


    public function additional_doc_exists($acquire_id)
    {
        $sql = "SELECT * FROM dbo.tblacquire_attachment WHERE  acquire_id = $acquire_id AND type = 'oth_sup_doc'";
        return $this->db->query($sql, [$acquire_id])->getRow();
    }





    public function document_list($code)
    {
        $sql = "SELECT 
                a.id,
                CASE WHEN a.type = 'sup_doc' THEN 'Supporting Document'
                WHEN a.type = 'oth_sup_doc' THEN 'Additional Supporting Document'
                WHEN a.type = 'crpf_doc' THEN 'CRPF Document'
                WHEN a.type = 'fund_doc' THEN 'Fund Disbursed Document'
                WHEN a.type ='settled_doc' THEN 'Settled Document' 
                ELSE 'No Document Found' END as doc_name,
                a.file_name

                FROM dbo.tblacquire_attachment  a 
                INNER JOIN dbo.tblacquire_masterfile b on a.acquire_id = b.id
                WHERE b.code = '$code'";

        return $this->db->query($sql, [$code])->getResult();  // ← return an array of objects
    }


    public function decision_list($code)
    {
        $sql = "SELECT  
                CASE WHEN a.flow_id = 2 THEN 
							CASE 
						WHEN b.type = 2 AND sb.branch_value = 'head office' THEN 'IT Operations Specialist' 
						WHEN sb.branch_value = 'head office' THEN 'HR Head'  
						ELSE 'Branch Support and Services Head' END 
                ELSE UPPER(c.label) END as stage,
                CONCAT(d.first, ' ', d.middle, ' ', d.last)as decision_by,
                a.decision_status,
                a.decision_remarks,
                a.decision_stamp

                FROM dbo.tblacquire_approver_signatories a 
                INNER JOIN dbo.tblacquire_masterfile b on a.acquire_id = b.id
                INNER JOIN dbo.process_flow c on a.flow_id = c.id
                INNER JOIN dbo.system_accounts d on a.decision_by = d.employee_id
		LEFT JOIN dbo.system_branch as sb
				ON sb.branch_code = b.branch
                WHERE b.code ='$code'
                ORDER BY a.map_id ASC";
        return $this->db->query($sql, [$code])->getResult();  // ← return an array of objects
    }


    public function purchaseDone_list()
    {
        $sql = "SELECT * FROM dbo.tblacquire_purchase_type WHERE isActive = 'Y'";
        return $this->db->query($sql)->getResult();
    }

    public function insert_acquire($acquire_obj)
    {
        $data = [
            'acquire_no' => $acquire_obj->getAcquireNo(),
            'branch' => $acquire_obj->getBranch(),
            'type' => $acquire_obj->getType(),
            'description' => $acquire_obj->getDescription(),
            'quantity' => $acquire_obj->getQuantity(),
            'holder' => $acquire_obj->getHolder(),
            'purchase_type' => $acquire_obj->getPurchaseType(),
            'purpose' => $acquire_obj->getPurpose(),
            'budget' => $acquire_obj->getBudget(),
            'justification' => $acquire_obj->getJustification(),
            'record_stamp' => $acquire_obj->getRecordStamp(),
            'record_by' => $acquire_obj->getRecordBy(),
            'record_status' => $acquire_obj->getRecordStatus(),
            'current_holder' => $acquire_obj->getCurrentHolder(),
            'formTo' => $acquire_obj->getFormTo(),
            'formAddress' => $acquire_obj->getFormAddress(),
            'category' => $acquire_obj->getCategory(),
            'start_date' => $acquire_obj->getStart_date(),
            'target_completion_date' => $acquire_obj->getTarget_completion_date(),
            'acquisition_type' => $acquire_obj->getAcquisition_type(),
            'record_date' => $acquire_obj->getRecord_date(),
            'location_type' => $acquire_obj->getLocation_type(),
            'item_specifications_json' => $acquire_obj->getItemSpecificationsJson(),
            'requested_by' => $acquire_obj->getRequested_by(),
            'po_number' => $acquire_obj->getPoNumber(),
            'tra_number' => $acquire_obj->getTraNumber(),
            'mac_address' => $acquire_obj->getMacAddress(),
            'product_key' => $acquire_obj->getProductKey(),
            'serial_number' => $acquire_obj->getSerialNumber(),
            'issued_date' => $acquire_obj->getIssuedDate(),
            'purchase_from' => $acquire_obj->getPurchaseFrom(),
            'purchase_to' => $acquire_obj->getPurchaseTo(),
        ];

        $this->db->table('tblacquire_masterfile')->insert($data);
        return $this->db->insertID();
    }



    public function insert_item_specification($data)
    {
        if (
            !isset($data['ffe_desc'], $data['quantity'], $data['acquisition_cost'], $data['budget']) ||
            $data['ffe_desc'] === 'undefined' || $data['quantity'] === 'undefined'
        ) {
            log_message('error', 'Attempted to insert invalid specification: ' . json_encode($data));
            return false;
        }

        return $this->ffeDb->table('tblffe_specifications')->insert($data);
    }

    public function save_full_json_spec($asset_id, $json)
    {
        $this->db->table('tblffe_json_log')->insert([
            'asset_id' => $asset_id,
            'raw_json' => $json,
            'recorded_at' => date('Y-m-d H:i:s')
        ]);
    }




    public function newRequestApprover_db($id = 0)
    {
        $sql = "SELECT * FROM 
    (
        SELECT 
            MAX(A.id) AS id, 
            MAX(holder) AS holder, 
            MAX(record_status) AS record_status, 
            MAX(current_holder) AS current_holder, 
            MAX(department_id) AS department_id, 
            MAX(president_approval) as president_approval,
            MIN(seq) AS seq
        FROM tblacquire_masterfile AS A
        LEFT JOIN system_accounts AS B ON A.holder = B.employee_id
        CROSS JOIN request_nextApprover_vw AS C
        WHERE seq != 1 
          AND holder != C.employee_id 
          AND (unit_code = 0 OR unit_code = department_id)
        GROUP BY A.id
    ) AS table_row
    LEFT JOIN request_nextApprover_vw as A ON A.seq = table_row.seq
    WHERE ((A.seq = 2 AND department_id = unit_code) OR A.seq != 2) 
      AND table_row.id = ?";

        return $this->db->query($sql, [$id])->getRow();
    }


    public function change_request_status($acquire_id, $record_status, $current_holder, $verify_stamp, $notify_date)
    {
        $update = [
            'record_status' => $record_status,
            'current_holder' => $current_holder,
            'verify_stamp' => $verify_stamp,
            'notify_date' => $notify_date
        ];

        return $this->db->table('tblacquire_masterfile')
            ->update($update, ['id' => $acquire_id]);
    }



    public function deleteAttachments($acquireId)
    {
        return $this->db
            ->table('tblacquire_attachment')
            ->where('acquire_id', $acquireId)
            ->delete();
    }


    public function deleteApproverSignatories($acquireId)
    {
        return $this->db
            ->table('tblacquire_approver_signatories')
            ->where('acquire_id', $acquireId)
            ->delete();
    }


    public function deleteAcquireRequest($acquireId)
    {
        return $this->db
            ->table('tblacquire_masterfile')
            ->where('id', $acquireId)
            ->delete();
    }

    public function settledDocExists($acquireId, $type)
    {
        try {
            return $this->db
                ->table('tblacquire_attachment')
                ->where('acquire_id', $acquireId)
                ->where('type', $type)
                ->get()
                ->getResult();
        } catch (\Exception $e) {
            log_message('error', 'Error fetching settled document: ' . $e->getMessage());
            return [];
        }
    }



    public function update_acquire(array $condition, array $dataValue)
    {
        return $this->db->table('tblacquire_masterfile')
            ->where($condition)
            ->update($dataValue);
    }








    public function insert_acquire_current_approver($acquire_id, $approver_id)
    {
        $ffeDb = \Config\Database::connect('ffe'); // Connect to ffe database

        $save = [
            'acquire_id' => $acquire_id,
            'approver_id' => $approver_id
        ];

        return $ffeDb->table('tblacquire_current_approver')->insert($save);
    }


    public function make_president_approval($acquire_id)
    {
        $update = ['president_approval' => 'Y'];
        return $this->db->table('tblacquire_masterfile')
            ->update($update, ['id' => $acquire_id]);
    }


    public function not_president_approval($acquire_id)
    {
        $update = ['president_approval' => 'N'];
        return $this->db->table('tblacquire_masterfile')
            ->update($update, ['id' => $acquire_id]);
    }


    public function isCode_exist($code)
    {
        $sql = "SELECT * FROM dbo.tblacquire_masterfile WHERE code = '$code'";
        return $this->db->query($sql, [$code])->getRow();
    }


    public function addAcquire_code($acquire_id, $code)
    {
        $update = ['code' => $code];
        return $this->db->table('tblacquire_masterfile')
            ->where('id', $acquire_id)
            ->update($update);
    }



    public function insert_attachment($acquire_id, $file_name, $type, $date_stamp)
    {
        $data = [
            'acquire_id' => $acquire_id,
            'file_name'  => $file_name,
            'type'       => $type,
            'date_stamp' => $date_stamp,
        ];

        return $this->db->table('tblacquire_attachment')->insert($data);
    }

    public function getAcquireDetails(string $code)
    {
        $builder = $this->db->table('tblacquire_masterfile');
        $builder->where('code', $code);
        $query = $builder->get();

        return $query->getRow(); // or getResult() if expecting multiple
    }






    public function change_settled_status($acquire_id, $record_status, $notify_date)
    {
        $update = [
            'record_status' => $record_status,
            'notify_date'   => $notify_date
        ];

        return $this->db
            ->table('tblacquire_masterfile')
            ->where('id', $acquire_id)
            ->update($update);
    }

    public function acquireNo_ctr($tdate)
    {
        $sql = "
            SELECT  
                MAX(CONCAT(YEAR(GETDATE()), '-', FORMAT(
                    CASE 
                        WHEN CAST(SUBSTRING(acquire_no, CHARINDEX('-', acquire_no) + 1, LEN(acquire_no)) AS INT) + 1 > ISNULL(currentpo_no, 0)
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
                WHERE SUBSTRING(acquire_no, 0, CHARINDEX('-', acquire_no)) = YEAR(GETDATE()) 
                    AND acquire_no IS NOT NULL
    
                UNION ALL
    
                SELECT rrm_number AS acquire_no, currentpo_no
                FROM tblrrm_masterfile
                LEFT JOIN tblacquire_currentPO
                    ON CAST(SUBSTRING(rrm_number, 0, CHARINDEX('-', rrm_number)) AS INT) = currentpo_year
                WHERE SUBSTRING(rrm_number, 0, CHARINDEX('-', rrm_number)) = YEAR(GETDATE()) 
                    AND rrm_number IS NOT NULL
            ) AS A
        ";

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



    public function get_attachment($attachment_id)
    {
        $sql = "SELECT file_name, acquire_id FROM dbo.tblacquire_attachment WHERE id =$attachment_id";
        return $this->db->query($sql, [$attachment_id])->getRow();
    }

    public function processflow_president()
    {
        $sql = "SELECT label FROM dbo.process_flow ORDER BY seq ASC";
        return $this->db->query($sql)->getResult();
    }


    public function processflow_nopresident()
    {
        $sql = "SELECT 
                label
                FROM dbo.process_flow 
                WHERE seq < 5
                ORDER BY seq ASC";
        return $this->db->query($sql)->getResult();
    }


    public function nextRequestApprover_db($id = 0)
    {
        $session = session(); // CI4 way to access session
        $user_id = $session->get('server_user');

        $sql = "
            SELECT * FROM (
                SELECT 
                    MAX(A.id) AS id, 
                    MAX(holder) AS holder, 
                    MAX(record_status) AS record_status, 
                    MAX(current_holder) AS current_holder, 
                    MAX(department_id) AS department_id,
                    MIN(seq) AS seq, 
                    MAX(president_approval) AS president_approval
                FROM tblacquire_masterfile AS A
                LEFT JOIN system_accounts AS B ON A.holder = B.employee_id
                CROSS JOIN request_nextApprover_vw AS C
                WHERE 
                    seq > current_holder 
                    AND holder != C.employee_id  
                    AND (
                        (label = 'President' AND president_approval = 'Y') 
                        OR label != 'President'
                    )
                GROUP BY A.id
            ) AS table_row
            LEFT JOIN request_nextApprover_vw AS A ON A.seq = table_row.seq
            WHERE 
                (
                    (A.seq = 2 AND department_id = unit_code) 
                    OR A.seq != 2
                ) 
                AND table_row.id = ?
        ";

        return $this->db->query($sql, [$id])->getRow();
    }



    public function insert_approver_decision($acquire_id, $current_holder, $decision_stamp, $decision_by, $decision, $decision_remarks)
    {
        $data = [
            'acquire_id'        => $acquire_id,
            'flow_id'           => $current_holder,
            'decision_status'   => $decision,
            'decision_stamp'    => $decision_stamp,
            'decision_by'       => $decision_by,
            'decision_remarks'  => $decision_remarks
        ];

        // Insert into the table using CI4's Query Builder
        return $this->db->table('tblacquire_approver_signatories')->insert($data);
    }

    public function del_acquire_current_approver($acquire_id)
    {
        $sql = "DELETE FROM dbo.tblacquire_current_approver WHERE acquire_id = ?";
        $this->db->query($sql, [$acquire_id]);
        return $this->db->affectedRows(); // returns number of rows deleted
    }
}
