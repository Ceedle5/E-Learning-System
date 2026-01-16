<?php

namespace App\Models;

use CodeIgniter\Model;

class AssetModel extends Model
{
    protected $DBGroup = 'ffe';

    protected $table = 'acquireall_list_vw';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id',
        'request_by',
        'acquire_no',
        'ffe_type',
        'ffe_desc',
        'quantity',
        'purchase_type',
        'purpose',
        'justification',
        'current_holder',
        'code',
        'budget',
        'holder_label',
        'record_status',
        'status',
        'president_approval',
        'purpose_id',
        'purchase_id'
    ];

    public function getAssetsWithFallback()
    {
        return $this->db->query("
            SELECT 
                acquire_no,
                ffe_type,
                ffe_desc,
                purchase_type,
                purpose,
                budget,
                status,
                current_holder
            FROM acquireall_list_vw
        ")->getResultArray();
    }


    // public function myasset_list(int $ffe_id)
    // {
    //     return $this->db->table('tblffe_masterfile a')
    //         ->select([
    //             'a.id',
    //             'a.po_number',
    //             'a.tra_number',
    //             'a.mac_address',
    //             'a.product_key',
    //             'a.issued_date',
    //             'a.acquisition_cost',
    //             'a.location_address',
    //             'a.purchase_from',
    //             'a.purchase_to',
    //             'b.label AS ffe_type',
    //             'c.label AS purpose',
    //             'd.label AS acquisition_type',
    //             'a.record_date',
    //             'f.label AS location_type',
    //             'a.note',
    //             "CONCAT(g.FName, ' ', LEFT(g.MName, 1), '. ', g.LNAME) AS Supplier",
    //             'a.start_date',
    //             'a.target_completion_date',
    //             "CONCAT(h.FName, ' ', LEFT(h.MName, 1), '. ', h.LNAME) AS Requested_by",
    //             'a.ffe_no',
    //             "CONCAT(sa.FName, ' ', sa.MName, ' ', sa.LNAME) AS holder",
    //             'a.purchase_from',
    //             'a.purchase_to',
    //             'a.tra_number',
    //             'a.serial_number',
    //             'j.branch_value as branch',
    //             'k.label as department',
    //             'a.model',
    //             'a.acquisition_date',
    //             'l.branch_value AS location_branch',
    //             'm.label AS ffe_desc'

    //         ])
    //         ->join('tblffe_type b', 'a.ffe_type = b.id', 'left')
    //         ->join('tblpurpose c', 'a.purpose = c.id', 'inner')
    //         ->join('tblacquisition d', 'a.acquisition_type = d.id', 'inner')
    //         ->join('tbllocation_type f', 'a.location_type = f.id', 'left')
    //         ->join('tbluser g', 'a.supplier = CAST(g.EmployeeNo AS NVARCHAR(20))', 'left')
    //         ->join('tbluser h', 'a.requested_by = CAST(h.EmployeeNo AS NVARCHAR(20))', 'left')
    //         ->join('system_branch j', 'a.location_branch = j.branch_id', 'left')
    //         ->join('tbldepartments k', 'a.department = k.id', 'left')
    //         ->join('system_branch l', 'a.location_branch = l.branch_id', 'left')
    //         ->join('tblffe_desc m', 'a.ffe_desc = m.id', 'left')
    //         ->join('tblfoaa_masterfile i', 'a.id = i.ffe_id AND i.request_status = 3', 'left')
    //         // ->join('system_accounts sa', 'i.holder = sa.employee_id', 'left')
    //         ->join('tbluser sa', 'i.holder = CAST(sa.EmployeeNo AS NVARCHAR(20))', 'left')

    //         ->where('a.request_status', 1)
    //         ->where('a.id', $ffe_id)
    //         ->get()
    //         ->getRow();
    // }



    public function myasset_list(int $ffe_id)
    {
        // return $this->db->table('tblffe_masterfile a')
            // ->select([
                // 'a.id',
                // 'a.po_number',
                // 'a.tra_number',
                // 'a.mac_address',
                // 'a.product_key',
                // 'a.issued_date',
                // 'a.acquisition_cost',
                // 'a.location_address',
                // 'a.purchase_from',
                // 'a.purchase_to',
                // 'b.label AS ffe_type',
                // 'c.label AS purpose',
                // 'd.label AS acquisition_type',
                // 'a.record_date',
                // 'f.label AS location_type',
                // 'a.note',
                // "CONCAT(g.first, ' ', LEFT(g.middle, 1), '. ', g.last) AS Supplier",
                // 'a.start_date',
                // 'a.target_completion_date',
                // "CONCAT(h.first, ' ', LEFT(h.middle, 1), '. ', h.last) AS Requested_by",
                // 'a.ffe_no',
                // "CONCAT(sa.first, ' ', sa.middle, ' ', sa.last) AS holder",
                // 'a.purchase_from',
                // 'a.purchase_to',
                // 'a.tra_number',
                // 'a.serial_number',
                // 'j.branch_value as branch',
                // 'k.label as department',
                // 'a.model',
                // 'a.acquisition_date',
                // 'l.branch_value AS location_branch',
                // 'm.label AS ffe_desc'

            // ])
            // ->join('tblffe_type b', 'a.ffe_type = b.id', 'left')
            // ->join('tblpurpose c', 'a.purpose = c.id', 'inner')
            // ->join('tblacquisition d', 'a.acquisition_type = d.id', 'inner')
            // ->join('tbllocation_type f', 'a.location_type = f.id', 'left')
            // ->join('system_accounts g', 'a.supplier = g.employee_id', 'left')
            // ->join('system_accounts h', 'a.requested_by = h.employee_id', 'left')
            // ->join('system_branch j', 'a.location_branch = j.branch_id', 'left')
            // ->join('tbldepartments k', 'a.department = k.id', 'left')
            // ->join('system_branch l', 'a.location_branch = l.branch_id', 'left')
            // ->join('tblffe_desc m', 'a.ffe_desc = m.id', 'left')
            // ->join('tblfoaa_masterfile i', 'a.id = i.ffe_id AND i.request_status = 3', 'left')
            // ->join('system_accounts sa', 'i.holder = sa.employee_id', 'left')
            // ->where('a.request_status', 1)
            // ->where('a.id', $ffe_id)
            // ->get()
            // ->getRow();
			
			$sql = "SELECT a.id,a.po_number,a.tra_number,a.mac_address,a.product_key,a.issued_date,a.acquisition_cost,a.location_address,a.purchase_from,a.purchase_to,b.label AS ffe_type,c.label AS purpose,d.label AS acquisition_type,
					a.record_date,f.label AS location_type,a.note,g.EmployeeName AS Supplier,a.start_date,a.target_completion_date,CONCAT(h.FName, ' ', LEFT(h.MName, 1), '. ', h.LName) AS Requested_by,a.ffe_no,sa.EmployeeName AS holder,a.purchase_from,a.purchase_to,
							a.tra_number,a.serial_number,j.branch_value AS branch,k.label AS department,a.model,a.acquisition_date,l.branch_value AS location_branch,m.label AS ffe_desc
						FROM tblffe_masterfile a
						LEFT JOIN tblffe_type b 
							ON a.ffe_type = b.id
						INNER JOIN tblpurpose c 
							ON a.purpose = c.id
						INNER JOIN tblacquisition d 
							ON a.acquisition_type = d.id
						LEFT JOIN tbllocation_type f 
							ON a.location_type = f.id
						LEFT JOIN tbluser g 
							ON CAST (a.supplier AS NVARCHAR(20))
							= g.EmployeeNo 
						LEFT JOIN tbluser h 
							ON CAST (a.requested_by AS NVARCHAR(20)) = h.EmployeeNo 
						LEFT JOIN system_branch j 
							ON a.location_branch = j.branch_id
						LEFT JOIN tbldepartments k 
							ON a.department = k.id
						LEFT JOIN system_branch l 
							ON a.location_branch = l.branch_id
						LEFT JOIN tblffe_desc m 
							ON a.ffe_desc = m.id
						LEFT JOIN tblfoaa_masterfile i 
							ON a.id = i.ffe_id 
						AND i.request_status = 3
						LEFT JOIN tbluser sa 
							ON CAST (i.holder AS NVARCHAR(20)) = sa.EmployeeNo
						WHERE a.request_status = 1 AND a.id = ?";
			$params = [$ffe_id];
			$query = $this->db->query($sql,$params);
			
			return $query->getRow();
    }




    public function myasset_list_multi(array $ffe_ids)
    {
        return $this->db->table('tblffe_masterfile a')
            ->select([
                'a.id',
                'a.po_number',
                'a.tra_number',
                'a.mac_address',
                'a.product_key',
                'a.issued_date',
                'a.acquisition_cost',
                'a.location_address',
                'a.purchase_from',
                'a.purchase_to',
                'b.label AS ffe_type',
                'c.label AS purpose',
                'd.label AS acquisition_type',
                'a.record_date',
                'f.label AS location_type',
                'a.note',
                "CONCAT(g.first, ' ', LEFT(g.middle, 1), '. ', g.last) AS Supplier",
                'a.start_date',
                'a.target_completion_date',
                "CONCAT(h.first, ' ', LEFT(h.middle, 1), '. ', h.last) AS Requested_by",
                'a.ffe_no',
                "CONCAT(sa.first, ' ', sa.middle, ' ', sa.last) AS holder",
                'a.purchase_from',
                'a.purchase_to',
                'a.tra_number',
                'a.serial_number',
                'j.branch_value as branch',
                'k.label as department',
                'a.model',
                'a.acquisition_date',
                'l.branch_value AS location_branch',
                'm.label AS ffe_desc'

            ])
            ->join('tblffe_type b', 'a.ffe_type = b.id', 'left')
            ->join('tblpurpose c', 'a.purpose = c.id', 'inner')
            ->join('tblacquisition d', 'a.acquisition_type = d.id', 'inner')
            ->join('tbllocation_type f', 'a.location_type = f.id', 'left')
            ->join('system_accounts g', 'a.supplier = g.employee_id', 'left')
            ->join('system_accounts h', 'a.requested_by = h.employee_id', 'left')
            ->join('system_branch j', 'a.location_branch = j.branch_id', 'left')
            ->join('tbldepartments k', 'a.department = k.id', 'left')
            ->join('system_branch l', 'a.location_branch = l.branch_id', 'left')
            ->join('tblffe_desc m', 'a.ffe_desc = m.id', 'left')
            ->join('tblfoaa_masterfile i', 'a.id = i.ffe_id AND i.request_status = 3', 'left')
            ->join('system_accounts sa', 'i.holder = sa.employee_id', 'left')
            ->whereIn('a.id', $ffe_ids)
            ->get()
            ->getResult();
    }

    public function myAsset($employee_id)
    {
        return $this->db->table('tblffe_masterfile a')
            ->join('tblfoaa_masterfile i', 'a.id = i.ffe_id', 'inner')
            ->where('i.request_status', 3)         // approved
            ->where('i.holder', $employee_id)      // filter by logged-in employee
            ->countAllResults();
    }
    


    public function details($ffe_id)
    {
        $sql = "SELECT
                a.id,
                b.label as ffe_type,
                c.label as ffe_desc,
                d.label as purpose,
                e.label as location_type,
                f.branch_value as location_branch,
                g.label as department,
                h.label as acquisition_type,
                acquisition_cost,
                acquisition_date,
                k.label as status,
                useful_life,
                salvage_value,
                monthly_depreciation,
                asset_currentlife,
                accumulated_depreciation,
                netbook_value,
                i.label as proof_ownership,
                proof_ownershipno,
                engine_number,
                chassis_number,
                serial_number,
                model,
                color,
                j.label as insurance_type,
                coverage_amount,
                a.note,
                a.make,
                a.year_model,
                a.id as ffe_id,
                a.location_address,
                a.qty,
                a.supplier,
                a.ffe_no,
                a.ffe_type as type_id,
                a.ffe_desc as desc_id,
                a.purpose as purpose_id,
                a.location_type as loctype_id,
                a.location_branch as locbranch_id,
                a.department as department_id,
                a.acquisition_type as acquisitiontype_id,
                a.proof_ownership as proofownership_id,
                a.insurance_type as insurancetype_id,
                a.status as status_id,
                DATEDIFF(month, a.acquisition_date, getdate()) as currentlife_checker,
                l.foaa_number,
                CONCAT(m.first, ' ', left(m.middle, 1), '. ', m.last) as holder,
                a.plate_no,
                a.premium_amount,
                a.policy_period_from,
                a.policy_period_to,
                a.record_date,
                a.po_number,
                a.tra_number,
                a.issued_date,
                CONCAT(p.first, ' ', LEFT(p.middle, 1), '. ', p.last) as holder,
                concat('FE', a.code) as code
            FROM dbo.tblffe_masterfile a
            LEFT JOIN dbo.tblffe_type b on a.ffe_type = b.id
            LEFT JOIN dbo.tblffe_desc c on a.ffe_desc = c.id
            LEFT JOIN dbo.tblpurpose d on a.purpose = d.id
            LEFT JOIN dbo.tbllocation_type e on a.location_type = e.id
            LEFT JOIN dbo.system_branch f on a.location_branch = f.branch_id
            LEFT JOIN dbo.tbldepartments g on a.department = g.id
            LEFT JOIN dbo.tblacquisition h on a.acquisition_type = h.id
            LEFT JOIN dbo.tblproof_ownership i on a.proof_ownership = i.id
            LEFT JOIN dbo.tblinsurance_type j on a.insurance_type = j.id
            LEFT JOIN dbo.tblstatus k on a.status = k.id
            LEFT JOIN dbo.system_accounts p ON a.record_by =p.employee_id
            LEFT JOIN dbo.tblfoaa_masterfile l on a.id = l.ffe_id and l.request_status = 3
            LEFT JOIN dbo.system_accounts m on l.holder = m.employee_id
            WHERE a.id = ?";

        return $this->db->query($sql, [$ffe_id])->getRow();
        // For my qr code

    }


    public function forapproval_list($employee_id)
    {
        $sql = "SELECT 
                foaa_id,
                foaa_number,
                CONCAT(b.first, ' ', b.middle, ' ', b.last) AS holder,
                CONCAT(c.first, ' ', c.middle, ' ', c.last) AS assigned_by,
                a.assigned_date,
                a.ffe_id,
                e.label AS ffe_type,
                d.acquisition_cost
            FROM dbo.tblfoaa_masterfile a
            LEFT JOIN dbo.system_accounts b ON a.holder = b.employee_id
            LEFT JOIN dbo.system_accounts c ON a.assigned_by = c.employee_id
            LEFT JOIN dbo.tblffe_masterfile d ON a.ffe_id = d.id
            LEFT JOIN dbo.tblffe_type e ON d.ffe_type = e.id
            WHERE a.current_approver = ?
            AND a.request_status = 1";

        return $this->db->query($sql, [$employee_id])->getResult(); // should return array of objects
    }
}
