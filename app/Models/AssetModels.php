<?php

namespace App\Models;

use CodeIgniter\Model;

class AssetModels extends Model
{
    protected $DBGroup = 'ffe';
    protected $table = 'assets';
    protected $primaryKey = 'acquire_no';
    protected $allowedFields = ['acquire_no', 'asset_name', 'description'];
    protected $ffe;



    // public function myasset_list($employee_id)
    // {
    //     $sql = "SELECT
    //                 a.id,
    //                 b.label AS ffe_type,
    //                 c.label AS ffe_desc,
    //                 d.label AS purpose,
    //                 e.branch_value AS location_branch,
    //                 f.label AS status,
    //                 a.acquisition_date,
    //                 a.accumulated_depreciation,
    //                 a.netbook_value,
    //                 a.useful_life,
    //                 DATEDIFF(MONTH, a.acquisition_date, GETDATE()) AS life,
    //                 a.salvage_value,
    //                 a.acquisition_cost,
    //                 g.label AS department,
    //                 h.label AS acquisition,
    //                 a.monthly_depreciation,
    //                 a.ffe_no,
    //                 CONCAT(sa.first, ' ', sa.middle, ' ', sa.last) AS holder  
    //             FROM dbo.tblffe_masterfile a
    //             INNER JOIN dbo.tblffe_type b ON a.ffe_type = b.id
    //             INNER JOIN dbo.tblffe_desc c ON a.ffe_desc = c.id
    //             INNER JOIN dbo.tblpurpose d ON a.purpose = d.id
    //             INNER JOIN dbo.system_branch e ON a.location_branch = e.branch_id
    //             INNER JOIN dbo.tblstatus f ON a.status = f.id
    //             INNER JOIN dbo.tbldepartments g ON a.department = g.id
    //             INNER JOIN dbo.tblacquisition h ON a.acquisition_type = h.id
    //             LEFT JOIN dbo.tblfoaa_masterfile i ON a.id = i.ffe_id AND i.request_status = 3
    //             LEFT JOIN dbo.system_accounts sa ON i.holder = sa.employee_id
    //             WHERE a.request_status = 1
    //               AND i.holder = ?";

    //     return $this->db->query($sql, [$employee_id])->getResult();
    // }

    public function ffeno_ctr($date)
    {
        return $this->db->table('tblffe_masterfile')
            ->selectCount('id', 'ctr')
            ->like('record_date', $date)
            ->get()
            ->getRow();
    }
    
    public function insertAsset_to_attachment($asset_id)
    {
        $save =  array("ffe_id" => $asset_id);
        return $this->db->table('tblffe_attachments')->insert($save);
    }


    public function save_asset(array $data)
    {
        // --- Helper sanitizers ---
        $cleanInt = fn($val) => (is_numeric($val) && is_finite($val)) ? (int)$val : null;
        $cleanFloat = fn($val) => (is_numeric($val) && is_finite($val)) ? (float)$val : null;
        $cleanDate = fn($val) => (strtotime($val)) ? date('Y-m-d', strtotime($val)) : null;

        // --- Sanitize data ---
        $save = [
            'ffe_type'                => $cleanInt($data['ffe_type'] ?? null),
            'ffe_desc'                => $data['ffe_desc'] ?? null,
            'purpose'                 => $cleanInt($data['purpose'] ?? null),
            'location_branch'         => $cleanInt($data['location_branch'] ?? null),
            'department'              => $cleanInt($data['department'] ?? null),
            'acquisition_type'        => $cleanInt($data['acquisition_type'] ?? null),
            'acquisition_cost'        => $cleanFloat($data['acquisition_cost'] ?? null),
            'acquisition_date'        => $cleanDate($data['acquisition_date'] ?? null),
            'status'                  => $cleanInt($data['status'] ?? 1),
            'request_status'          => $cleanInt($data['request_status'] ?? 1),
            'record_by'               => $cleanInt($data['record_by'] ?? null),
            'record_date'             => $cleanDate($data['record_date'] ?? date('Y-m-d')),
            'proof_ownership'         => $data['proof_ownership'] ?? null,
            'proof_ownershipno'       => $data['proof_ownershipno'] ?? null,
            'engine_number'           => $data['engine_number'] ?? null,
            'chassis_number'          => $data['chassis_number'] ?? null,
            'model'                   => $data['model'] ?? null,
            'color'                   => $data['color'] ?? null,
            'insurance_type'          => $cleanInt($data['insurance_type'] ?? null),
            'coverage_amount'         => $cleanFloat($data['coverage_amount'] ?? null),
            'serial_number'           => $data['serial_number'] ?? null,
            'note'                    => $data['note'] ?? null,
            'make'                    => $data['make'] ?? null,
            'year_model'              => $cleanInt($data['year_model'] ?? null),
            'qty'                     => $cleanInt($data['qty'] ?? 1),
            'ffe_no'                  => $data['ffe_no'] ?? null,
            'supplier'                => $data['supplier'] ?? null,
            'plate_no'                => $data['plate_no'] ?? null,
            'premium_amount'          => $cleanFloat($data['premium_amount'] ?? null),
            'policy_period_from'      => $cleanDate($data['policy_period_from'] ?? null),
            'policy_period_to'        => $cleanDate($data['policy_period_to'] ?? null),
            'category'                => $cleanInt($data['category'] ?? null),
            'start_date'              => $cleanDate($data['start_date'] ?? null),
            'target_completion_date'  => $cleanDate($data['target_completion_date'] ?? null),
            'budget'                  => $cleanFloat($data['budget'] ?? null),
            'item_specifications_json' => $data['item_specifications_json'] ?? null,
            'requested_by'            => $cleanInt($data['requested_by'] ?? null),
            'po_number'               => $data['po_number'] ?? null,
            'tra_number'              => $data['tra_number'] ?? null,
            'mac_address'             => $data['mac_address'] ?? null,
            'product_key'             => $data['product_key'] ?? null,
            'issued_date'             => $cleanDate($data['issued_date'] ?? null),
            'purchase_from'           => $data['purchase_from'] ?? null,
            'purchase_to'             => $data['purchase_to'] ?? null,
        ];

        // --- Determine insert or update ---
        $table = $this->db->table('tblffe_masterfile');
        $id = $cleanInt($data['id'] ?? null); // assume primary key = id

        if ($id) {
            // --- UPDATE existing record ---
            $table->where('id', $id)->update($save);
            return $id;
        } else {
            // --- INSERT new record ---
            $table->insert($save);
            return $this->db->insertID();
        }
    }


    public function myasset_list($employee_id)
    {
        $sql = "SELECT 
					a.id,
					b.label AS type,
					c.label AS purpose,
					d.label AS acquisition_type,
					a.record_date,
					f.label AS location_type,
					a.note,
					CONCAT(g.FName, ' ', LEFT(g.MName, 1), '. ', g.LName) AS Supplier,
					a.start_date,
					a.target_completion_date,
					CONCAT(h.FName, ' ', LEFT(h.MName, 1), '. ', h.LName) AS Requested_by,
					a.ffe_no,
					CONCAT(sa.FName, ' ', sa.MName, ' ', sa.LName) AS holder,
					a.purchase_from,
					a.purchase_to,
					a.tra_number,
					a.serial_number,
					j.label AS ffe_desc
				FROM tblffe_masterfile a
				LEFT JOIN tblffe_type b ON a.ffe_type = b.id
				INNER JOIN tblpurpose c ON a.purpose = c.id
				INNER JOIN tblacquisition d ON a.acquisition_type = d.id
				INNER JOIN tblffe_desc j ON a.ffe_desc = j.id
				LEFT JOIN tbllocation_type f ON a.location_type = f.id
				LEFT JOIN tbluser g ON CAST(a.supplier as nvarchar(20)) = g.EmployeeNo
                				LEFT JOIN tbluser h ON CAST(a.requested_by as nvarchar(20)) = h.EmployeeNo


				LEFT JOIN tblfoaa_masterfile i 
					   ON a.id = i.ffe_id 
					  AND i.request_status = 3
				LEFT JOIN tbluser sa ON CAST(i.holder as nvarchar(20))= sa.EmployeeNo
				WHERE a.request_status = 1
				  AND i.holder = ?";

        return $this->db->query($sql, [$employee_id])->getResult();
    }



    public function myassetList($employee_id, $draw, $start, $length, $search, $order, $columns)
    {
        $sql = "SELECT 
					a.id,
					b.label AS type,
					c.label AS purpose,
					d.label AS acquisition_type,
					a.record_date,
					f.label AS location_type,
					a.note,
					CONCAT(g.FName, ' ', LEFT(g.MName, 1), '. ', g.LName) AS Supplier,
					a.start_date,
					a.target_completion_date,
					CONCAT(h.FName, ' ', LEFT(h.MName, 1), '. ', h.LName) AS Requested_by,
					a.ffe_no,
					CONCAT(sa.FName, ' ', sa.MName, ' ', sa.LName) AS holder,
					a.purchase_from,
					a.purchase_to,
					a.tra_number,
					a.serial_number,
					j.label AS ffe_desc
				FROM tblffe_masterfile a
				LEFT JOIN tblffe_type b ON a.ffe_type = b.id
				INNER JOIN tblpurpose c ON a.purpose = c.id
				INNER JOIN tblacquisition d ON a.acquisition_type = d.id
				INNER JOIN tblffe_desc j ON a.ffe_desc = j.id
				LEFT JOIN tbllocation_type f ON a.location_type = f.id
				LEFT JOIN tbluser g ON CAST(a.supplier as nvarchar(20)) = g.EmployeeNo
				LEFT JOIN tbluser h ON  CAST(a.requested_by as nvarchar(20)) = h.EmployeeNo
				LEFT JOIN tblfoaa_masterfile i 
					   ON a.id = i.ffe_id 
					  AND i.request_status = 3
				LEFT JOIN tbluser sa ON  CAST(i.holder as nvarchar(20)) = sa.EmployeeNo
				WHERE a.request_status = 1
				  AND i.holder = ?";
        $params = [$employee_id];

        if (!empty($search)) {
            $sql .= " AND (
						a.ffe_no LIKE ? OR 
						a.serial_number LIKE ? OR 
						g.FName LIKE ? OR 
						g.LName LIKE ? OR 
						sa.FName LIKE ? OR 
						sa.LName LIKE ?
					)";
            $searchParam = "%$search%";
            $params = array_merge($params, [
                $searchParam,
                $searchParam,
                $searchParam,
                $searchParam,
                $searchParam,
                $searchParam
            ]);
        }

        // --- Ordering ---
        if (!empty($order) && isset($order[0]['column'])) {
            $orderColIndex = $order[0]['column'];
            $orderDir = strtolower($order[0]['dir']) === 'desc' ? 'DESC' : 'ASC';

            if (isset($columns[$orderColIndex]['data'])) {
                $colKey = $columns[$orderColIndex]['data'];

                if (isset($columnMap[$colKey])) {
                    $orderCol = $columnMap[$colKey];
                    $sql .= " ORDER BY " . $orderCol . " " . $orderDir;
                } else {
                    $sql .= " ORDER BY a.id DESC"; 
                }
            } else {
                $sql .= " ORDER BY a.id DESC"; 
            }
        } else {
            $sql .= " ORDER BY a.id DESC";
        }

        if ($length > 0) {
            $sql .= " OFFSET ? ROWS FETCH NEXT ? ROWS ONLY";
            $params[] = (int)$start;
            $params[] = (int)$length;
        }
        // Get filtered data
        // Get filtered data
        $query = $this->db->query($sql, $params);
        $data = $query->getResultArray();   // ✅ CI4 style

        // --- Get total records (without filtering) ---
        $totalSql = "SELECT COUNT(*) as cnt
						 FROM tblffe_masterfile a
						 LEFT JOIN tblfoaa_masterfile i 
								ON a.id = i.ffe_id 
							   AND i.request_status = 3
						 WHERE a.request_status = 1
						   AND i.holder = ?";
        $totalQuery = $this->db->query($totalSql, [$employee_id]);
        $totalRecords = $totalQuery->getRow()->cnt;   // ✅ CI4 style

        // --- Get filtered records count ---
        $filteredSql = "SELECT COUNT(*) as cnt
							FROM ($sql) as sub";
        $filteredQuery = $this->db->query($filteredSql, $params);
        $filteredRecords = $filteredQuery->getRow()->cnt;   // ✅ CI4 style

        // Return DataTable JSON format
        return [
            "draw" => intval($draw),
            "recordsTotal" => intval($totalRecords),
            "recordsFiltered" => intval($filteredRecords),
            "data" => $data
        ];
    }
    public function getFfeDetails()
    {

        $sql = "
            SELECT 
                SA.first AS FirstName,
                SA.last AS LastName,
                FT.label AS Type,
                TP.label AS Purpose,
                DS.label AS Description,
                json_item.qty,
                json_item.acquisition_cost,
                json_item.budget,
                FE.item_specifications_json -- Include the raw JSON column
            FROM tblffe_masterfile FE 
            INNER JOIN tblffe_type FT ON FE.ffe_type = FT.id
            INNER JOIN system_accounts SA ON FE.record_by = SA.user_id
            INNER JOIN tblpurpose TP ON TP.id = FE.purpose 
            OUTER APPLY OPENJSON(FE.item_specifications_json) 
            WITH (
                ffe_desc INT '$.ffe_desc', 
                qty INT '$.qty', 
                acquisition_cost DECIMAL(18, 2) '$.acquisition_cost',
                budget DECIMAL(18, 2) '$.budget'
            ) AS json_item 
            LEFT JOIN dbo.tblffe_desc DS ON json_item.ffe_desc = DS.id
        ";

        // Execute the query and return the results
        return $this->db->query($sql)->getResultArray();
    }

    public function foaaArchive(): array
    {
        return $this->db->table('tblfoaa_masterfile a')
            ->select([
                'a.foaa_id',
                'a.foaa_number',
                'a.assigned_date',
                'b.ffe_no',
                'c.label AS ffe_type',
                'd.label AS ffe_desc',
                "CONCAT(e.first, ' ', LEFT(e.middle, 1), '. ', e.last) AS holder",
                "CONCAT(f.first, ' ', LEFT(f.middle, 1), '. ', f.last) AS assigned_by",
                "CASE 
                    WHEN a.request_status = 1 THEN 'FOR APPROVAL'
                    WHEN a.request_status = 2 THEN 'FOR ACCEPTANCE'
                    WHEN a.request_status = 3 THEN 'TRANSFERRED'
                    WHEN a.request_status = 4 THEN 'DECLINED'
                    WHEN a.request_status = 5 THEN 'EXPIRED'
                    ELSE 'NO STATUS FOUND'
                END AS status"
            ])
            ->join('tblffe_masterfile b', 'a.ffe_id = b.id', 'left')
            ->join('tblffe_type c', 'b.ffe_type = c.id', 'left')
            ->join('tblffe_desc d', 'b.ffe_desc = d.id', 'left')
            ->join('system_accounts e', 'a.holder = e.employee_id', 'left')
            ->join('system_accounts f', 'a.assigned_by = f.employee_id', 'left')
            ->orderBy('a.assigned_date', 'DESC')
            ->get()
            ->getResultArray();
    }


    public function foaa_archive_details($foaa_id)
    {
        return $this->db->table('tblfoaa_masterfile a')
            ->select([
                'a.foaa_id',
                'a.foaa_number',
                'b.id AS ffe_id',
                'a.assigned_date',
                'b.ffe_no',
                'c.label AS ffe_type',
                'd.label AS ffe_desc',
                "CONCAT(e.first, ' ', LEFT(e.middle, 1), '. ', e.last) AS holder",
                "CONCAT(f.first, ' ', LEFT(f.middle, 1), '. ', f.last) AS assigned_by",
                "CASE 
                    WHEN a.request_status = 1 THEN 'FOR APPROVAL'
                    WHEN a.request_status = 2 THEN 'FOR ACCEPTANCE'
                    WHEN a.request_status = 3 THEN 'TRANSFERRED'
                    WHEN a.request_status = 4 THEN 'DECLINED'
                    WHEN a.request_status = 5 THEN 'EXPIRED'
                    ELSE 'NO STATUS FOUND' 
                 END AS status",
                "CASE 
                    WHEN a.expired_date = '1900-01-01' THEN NULL
                    ELSE a.expired_date 
                 END AS expired_date"
            ])
            ->join('tblffe_masterfile b', 'a.ffe_id = b.id', 'left')
            ->join('tblffe_type c', 'b.ffe_type = c.id', 'left')
            ->join('tblffe_desc d', 'b.ffe_desc = d.id', 'left')
            ->join('system_accounts e', 'a.holder = e.employee_id', 'left')
            ->join('system_accounts f', 'a.assigned_by = f.employee_id', 'left')
            ->where('a.foaa_id', $foaa_id)
            ->get()
            ->getResult();
    }





    // public function details($ffe_id)
    // {
    //     return $this->db->table('tblffe_masterfile a')
    //         ->select([
    //             'a.id',
    //             'b.label AS ffe_type',
    //             'c.label AS ffe_desc',
    //             'd.label AS purpose',
    //             'e.label AS location_type',
    //             'f.branch_value AS location_branch',
    //             'g.label AS department',
    //             'h.label AS acquisition_type',
    //             'a.acquisition_cost',
    //             'a.acquisition_date',
    //             'k.label AS status',
    //             'a.useful_life',
    //             'a.salvage_value',
    //             'a.monthly_depreciation',
    //             'a.asset_currentlife',
    //             'a.accumulated_depreciation',
    //             'a.netbook_value',
    //             'i.label AS proof_ownership',
    //             'a.proof_ownershipno',
    //             'a.engine_number',
    //             'a.chassis_number',
    //             'a.serial_number',
    //             'a.model',
    //             'a.color',
    //             'j.label AS insurance_type',
    //             'a.coverage_amount',
    //             'a.note',
    //             'a.make',
    //             'a.year_model',
    //             'a.id AS ffe_id',
    //             'a.location_address',
    //             'a.qty',
    //             'a.ffe_no',
    //             'a.ffe_type AS type_id',
    //             'a.ffe_desc AS desc_id',
    //             'a.purpose AS purpose_id',
    //             'f.address1 AS Address',
    //             'a.location_branch AS locbranch_id',
    //             'a.department AS department_id',
    //             'a.acquisition_type AS acquisitiontype_id',
    //             'a.proof_ownership AS proofownership_id',
    //             'a.insurance_type AS insurancetype_id',
    //             'a.status AS status_id',
    //             'a.plate_no',
    //             'a.premium_amount',
    //             'a.policy_period_from',
    //             'a.policy_period_to',
    //             'a.start_date',
    //             'a.target_completion_date',
    //             'a.item_specifications_json',
    //             "CONCAT('FE', a.code) AS code",
    //             'a.record_date',
    //             'l.foaa_number',
    //             'a.supplier',
    //             "CONCAT(m.first, ' ', LEFT(m.middle, 1), '. ', m.last) AS holder",
    //             "CONCAT(n.first, ' ', LEFT(n.middle, 1), '. ', n.last) AS Supplier",
    //             'o.branch_value AS location_branch',
    //             'a.po_number',
    //             'a.tra_number',
    //             'a.mac_address',
    //             'a.product_key',
    //             'a.issued_date',
    //             'a.purchase_from',
    //             'a.purchase_to'
    //         ])
    //         ->join('tblffe_type b', 'a.ffe_type = b.id', 'left')
    //         ->join('tblffe_desc c', 'a.ffe_desc = c.id', 'left')
    //         ->join('tblpurpose d', 'a.purpose = d.id', 'left')
    //         ->join('tbllocation_type e', 'a.location_type = e.id', 'left')
    //         ->join('system_branch f', 'a.location_type = f.branch_code', 'left')
    //         ->join('tbldepartments g', 'a.department = g.id', 'left')
    //         ->join('tblacquisition h', 'a.acquisition_type = h.id', 'left')
    //         ->join('tblproof_ownership i', 'a.proof_ownership = i.id', 'left')
    //         ->join('tblinsurance_type j', 'a.insurance_type = j.id', 'left')
    //         ->join('tblstatus k', 'a.status = k.id', 'left')
    //         ->join('system_branch o', 'a.location_branch = o.branch_id', 'left')
    //         ->join('tblfoaa_masterfile l', 'a.id = l.ffe_id AND l.request_status = 3', 'left')
    //         ->join('system_accounts m', 'l.holder = m.employee_id', 'left')
    //         ->join('system_accounts n', 'a.supplier = n.employee_id', 'left')
    //         ->where('a.id', $ffe_id)
    //         ->get()
    //         ->getRow(); // return as object
    // }



    public function details($ffe_id)
    {
        $sql = "
      SELECT
             a.id,
            b.label AS ffe_type,
			c.label AS ffe_desc,
            d.label AS purpose,
			 f.branch_desc AS location_branch,

			 g.departmentName AS department,
            h.label AS acquisition_type,
            a.acquisition_cost,
            a.acquisition_date,
			k.label AS status,
            a.useful_life,
            a.salvage_value,
            a.monthly_depreciation,
            a.asset_currentlife,
			a.accumulated_depreciation,
            a.netbook_value,
			i.label AS proof_ownership,
			a.proof_ownershipno,a.engine_number,
            a.chassis_number,a.serial_number,a.model,
            a.color,
			j.label AS insurance_type,
            a.coverage_amount,a.note,a.make,
            a.year_model,a.id AS ffe_id,
            a.location_address,
            a.qty,
            a.ffe_no,
            a.ffe_type AS type_id,
            a.ffe_desc AS desc_id,
			a.purpose AS purpose_id,
			f.branch_desc AS Address,
            a.location_branch AS locbranch_id,
            a.department AS department_id,
            a.acquisition_type AS acquisitiontype_id,
            a.proof_ownership AS proofownership_id,
            a.insurance_type AS insurancetype_id,
            a.status AS status_id,
            a.plate_no,a.premium_amount,
            a.policy_period_from,
            a.policy_period_to,
            a.start_date,
            a.target_completion_date,a.item_specifications_json,
			CONCAT('FE', a.code) AS code,a.record_date,
            l.foaa_number,a.supplier,
           CONCAT(m.FName, ' ', LEFT(m.MName, 1), '. ', m.LName) AS holder,
            CONCAT(n.FName, ' ', LEFT(n.MName, 1), '. ', n.LName) AS Supplier,
            o.branch_desc AS location_branch,
			a.po_number,
			a.tra_number,a.mac_address,
            a.product_key,a.issued_date,a.purchase_from,a.purchase_to

			FROM tblffe_masterfile a
			INNER JOIN tblffe_type b ON a.ffe_type = b.id
			INNER JOIN tblffe_desc c ON a.ffe_desc = c.id
			LEFT JOIN tblpurpose d ON a.purpose = d.id
			LEFT JOIN tblbranch f ON a.location_branch = f.branchid
			LEFT JOIN DRC_Employee g ON CAST(a.department as nvarchar(20)) = g.departmentName 
			LEFT JOIN tblacquisition h ON a.acquisition_type = h.id
			LEFT JOIN tblproof_ownership i ON a.proof_ownership = i.id
			LEFT JOIN tblinsurance_type j ON a.insurance_type = j.id
			LEFT JOIN tblstatus k ON a.status = k.id
			LEFT JOIN tblfoaa_masterfile l ON a.id = l.ffe_id AND l.request_status = 3
			LEFT JOIN tbluser m ON CAST(l.holder as nvarchar(20))= m.EmployeeNo
			INNER JOIN tbluser n ON CAST(a.supplier as nvarchar(20)) = n.EmployeeNo
			LEFT JOIN tblbranch o ON a.location_branch = o.branchid

				WHERE a.id = ?";
        $params = [$ffe_id];
        $query = $this->db->query($sql, $params);
        return $query->getRow();
    }



    public function users($ffe_id)
    {
        $sql = "select 
                            CONCAT(a.first, ' ', LEFT(a.middle, 1), '. ', a.last) AS Name,
                            a.employee_id,
                            b.label as position,
                            a.username,
                            a.contact_no
                            from dbo.system_accounts a
                            LEFT JOIN tbldepartments b  on a.department_id =b.id
                            LEFT JOIN tblposition_list c on a.position_id =c.pos_id
                            where a.employee_id = ? ";

        return $this->db->query($sql, [$ffe_id])->getRow();
    }





    public function attachment_datediff($ffe_id)
    {
        $sql = "SELECT COALESCE(DATEDIFF(d, front_view_date, GETDATE()), -1) AS date_ctr
                FROM dbo.tblffe_attachments 
                WHERE ffe_id = ?";

        return $this->db->query($sql, [$ffe_id])->getRow();
    }




    public function asset_transfer_history($asset_id)
    {
        $sql = "
            SELECT 
				a.foaa_number,
				a.foaa_id,
				b.EmployeeName AS holder,
				c.EmployeeName AS assigned_by,
				d.EmployeeName AS approved_by,
				a.assigned_date,
				a.current_approveddate,
				CASE 
					WHEN a.request_status = 1 THEN 'FOR APPROVAL'
					WHEN a.request_status = 2 THEN 'APPROVED'
					WHEN a.request_status = 3 THEN 'TRANSFERRED'
					WHEN a.request_status = 4 THEN 'DECLINED'
					WHEN a.request_status = 5 THEN 'EXPIRED' 
				END AS request_status,
				a.executed_date,
				a.expired_date
			FROM dbo.tblfoaa_masterfile a
			LEFT JOIN tbluser b ON cast(a.holder as nvarchar(20)) = b.EmployeeNo
			LEFT JOIN tbluser c ON cast(a.assigned_by as nvarchar(20)) = c.EmployeeNo
			LEFT JOIN tbluser d ON cast(a.current_approver as nvarchar(20)) = d.EmployeeNo
			WHERE a.ffe_id = ?
			ORDER BY a.foaa_id DESC
        ";

        return $this->db->query($sql, [$asset_id])->getResultArray();
    }


    public function asset_depreciation_moving($asset_id)
    {
        $sql = "SELECT * FROM dbo.tblffe_moving WHERE ffe_id = ? ORDER BY tdate DESC";
        return $this->db->query($sql, [$asset_id])->getResult();
    }



    public function image_details($id)
    {
        $sql = "SELECT  
            ffe_id,
            CASE WHEN upper_view IS NULL THEN 0 ELSE 1 END AS upper_view,
            upper_view_date,
            CASE WHEN front_view IS NULL THEN 0 ELSE 1 END AS front_view,
            front_view_date,
            CASE WHEN rear_view IS NULL THEN 0 ELSE 1 END AS rear_view,
            rear_view_date,
            CASE WHEN left_view IS NULL THEN 0 ELSE 1 END AS left_view,
            left_view_date,
            CASE WHEN right_view IS NULL THEN 0 ELSE 1 END AS right_view,
            right_view_date,
            CASE WHEN proof_insurance IS NULL THEN 0 ELSE 1 END AS proof_insurance,
            proof_insurance_date,
            CASE WHEN proof_acquisition IS NULL THEN 0 ELSE 1 END AS proof_acquisition,
            proof_acquisition_date,
            CASE WHEN proof_ownership IS NULL THEN 0 ELSE 1 END AS proof_ownership,
            proof_ownership_date
            FROM dbo.tblffe_attachments
            WHERE ffe_id = ?";
        return $this->db->query($sql, [$id])->getRow();
    }


    public function foaaApprovalHistory($foaa_id)
    {
        $sql = "SELECT 
				B.EmployeeName as approver_id,
				a.approved_date, a.approver_remarks
				FROM dbo.tblfoaa_approver a 
				LEFT JOIN tbluser b on CAST(a.approver_id as nvarchar(20)) = b.EmployeeNo
				WHERE a.foaa_id = $foaa_id";

        return $this->db->query($sql, [$foaa_id])->getResult();
    }



    function foaa_details($foaa_id)
    {
        $sql = "SELECT 
			b.EmployeeName AS holder,
			b.EmployeeNo employee_id,
			c.Pos_Desc pos_value,
			d.departmentName AS dep_value,
			a.foaa_number,
			g.label AS ffe_type,
			f.label AS ffe_desc,
			h.label AS proof_ownership,
			e.proof_ownershipno,
			e.engine_number,
			e.chassis_number,
			e.serial_number,
			e.start_date,
			e.target_completion_date,
			a.ffe_id,
			CASE 
				WHEN a.request_status = 1 THEN 'FOR APPROVAL'
				WHEN a.request_status = 2 THEN 'APPROVED'
				WHEN a.request_status = 3 THEN 'TRANSFERRED'
				WHEN a.request_status = 4 THEN 'DECLINED'
				WHEN a.request_status = 5 THEN 'EXPIRED'
			END AS request_status,
			a.is_transfer,
				(
			SELECT STRING_AGG(d2.label, ', ')
			FROM OPENJSON(e.item_specifications_json)
			WITH (item_name INT '$.item_name') AS json_item
			LEFT JOIN dbo.tblffe_desc d2 ON json_item.item_name = d2.id
			) AS Item,
			(
			SELECT STRING_AGG(d3.label, ', ')
			FROM OPENJSON(e.item_specifications_json)
			WITH (ffe_type INT '$.ffe_type') AS json_item
			LEFT JOIN dbo.tblffe_type d3 ON json_item.ffe_type = d3.id
			) AS Type
			FROM dbo.tblfoaa_masterfile a 
			LEFT JOIN tbluser b ON CAST(a.holder as nvarchar(20)) = b.EmployeeNo 
			LEFT JOIN tblposition c ON b.Position = c.Pos_ID
			LEFT JOIN DRC_Employee d ON CAST(b.EmployeeNo as nvarchar(20)) = D.employeeNo
			LEFT JOIN dbo.tblffe_masterfile e ON a.ffe_id = e.id
			LEFT JOIN dbo.tblffe_desc f ON e.ffe_desc = f.id
			LEFT JOIN dbo.tblffe_type g ON e.ffe_type = g.id
			LEFT JOIN dbo.tblproof_ownership h ON e.proof_ownership = h.id
			WHERE a.foaa_id = ?";


        return $this->db->query($sql, [$foaa_id])->getRow();
    }


    public function delet_asset_movingByDate($asset_id, $tdate)
    {
        $sql = "DELETE FROM dbo.tblffe_moving WHERE ffe_id = ? AND tdate = ?";
        return $this->db->query($sql, [$asset_id, $tdate]); // FIXED: Pass both parameters
    }


    public function asset_depreciation_details($asset_id, $tdate)
    {
        $sql = "SELECT  
                    salvage_value,
                    useful_life,
                    DATEDIFF(month, acquisition_date, ?) AS asset_asof_life
                FROM dbo.tblffe_masterfile
                WHERE id = ?";
        return $this->db->query($sql, [$tdate, $asset_id])->getRow(); // returns a single row as object
    }


    public function insert_asset_moving($asset_moving_obj)
    {

        $save = array(
            'ffe_id' => $asset_moving_obj->getAssetID(),
            'tdate' => $asset_moving_obj->getTdate(),
            'accumulated_depreciation' => $asset_moving_obj->getAccumulatedDepreciation(),
            'asset_currentlife' => $asset_moving_obj->getAssetCurrentLife(),
            'netbook_value' => $asset_moving_obj->getNetBookValue(),
            'salvage_value' => $asset_moving_obj->getSalvageValue(),
            'useful_life' => $asset_moving_obj->getUsefulLife(),
            'monthly_depreciation' => $asset_moving_obj->getMonthlyDepreciation(),
            'record_by' => $asset_moving_obj->getRecordBy(),
            'record_date' => $asset_moving_obj->getRecordDate()
        );



        return $this->db->table('tblffe_moving')->insert($save);
    }




    public function isExisting_document($asset_id)
    {
        $sql = "SELECT * FROM dbo.tblffe_attachments WHERE ffe_id = $asset_id";
        return $this->db->query($sql, [$asset_id])->getResult();
    }


    public function get_attachment_path($asset_id, $document_type)
    {
        $sql = "SELECT COALESCE($document_type, 'NO_IMAGE')as doc_type FROM dbo.tblffe_attachments WHERE  ffe_id = $asset_id";
        return $this->db->query($sql, [$asset_id])->getrow();
    }




    public function delete_image($asset_id, $document_type, $record_by, $record_date)
    {
        $update = [
            $document_type => null,
            $document_type . '_date' => null,
            $document_type . '_type' => null,
            'record_by' => $record_by,
            'record_date' => $record_date
        ];

        return $this->db->table('tblffe_attachments')
            ->where('ffe_id', $asset_id)
            ->update($update);
    }



    public function update_image($asset_id, $document_type, $document_name, $record_by, $record_date, $doc_file_type)
    {
        // Whitelist allowed document types (column names)
        $allowed_types = [
            'front_view',
            'rear_view',
            'left_view',
            'right_view',
            'upper_view',
            'proof_insurance',
            'proof_acquisition',
            'proof_ownership'
        ];


        // Validate input
        if (!in_array($document_type, $allowed_types)) {
            throw new \Exception("Invalid document type.");
        }

        // Build update array
        $updateData = [
            $document_type => $document_name,
            $document_type . '_date' => $record_date,
            $document_type . '_type' => $doc_file_type,
            'record_by' => $record_by,
            'record_date' => $record_date
        ];

        // Perform the update
        return $this->db->table('tblffe_attachments') // removed 'dbo.' prefix
            ->where('ffe_id', $asset_id)
            ->update($updateData);
    }


    public function insert_image($asset_id, $document_type, $document_name, $record_by, $record_date, $doc_file_type)
    {
        $allowed_types = ['ics', 'po', 'ris', 'dr', 'si', 'others'];

        if (!in_array($document_type, $allowed_types)) {
            throw new \InvalidArgumentException("Invalid document type: " . esc($document_type));
        }

        $document_col = $document_type;
        $date_col = $document_type . '_date';
        $type_col = $document_type . '_type';

        $save = [
            'ffe_id'        => $asset_id,
            $document_col   => $document_name,
            $date_col       => $record_date,
            $type_col       => $doc_file_type,
            'record_by'     => $record_by,
            'record_date'   => $record_date
        ];

        return $this->db->table('tblffe_attachments')->insert($save);
    }


    public function transfer_ctr($tdate)
    {
        $sql = "SELECT COUNT(*) + 1 AS ctr FROM dbo.tblfoaa_masterfile WHERE assigned_date = ?";
        $query = $this->db->query($sql, [$tdate]); // safer with query binding
        $result = $query->getRowArray(); // fetch one row as array
        return $result['ctr'] ?? 0; // return count or 0 if null
    }




    public function transferAasset($request_obj)
    {
        $save = array(
            "foaa_number" => $request_obj->getFOAANumber(),
            "ffe_id" => $request_obj->getAssetID(),
            "holder" => $request_obj->getHolder(),
            "assigned_by" => $request_obj->getAssignedBy(),
            "assigned_date" => $request_obj->getAssignedDate(),
            "current_approver" => $request_obj->getCurrentApprover(),
            "request_status" => $request_obj->getRequestStatus(),
            'is_transfer' => $request_obj->getTransferType(),
            'reason_id' => $request_obj->getReasonID(),
            'issued_by' => $request_obj->getIssuedBy(),
            "issued_date" => $request_obj->getIssuedDate(),
            "checked_by"  => $request_obj->getCheckedBy(),
            "date_issued" => $request_obj->getDateIssued()
        );
        return $this->db->table('tblfoaa_masterfile')->insert($save);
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


    public function search_employee_db($search = '')
    {
        $builder = $this->db->table('system_accounts');
        $builder->select("user_id, employee_id, CONCAT(first, ' ', last) AS wholeName");

        $builder->groupStart()
            ->like('employee_id', $search)
            ->orWhere("CONCAT(first, ' ', last) LIKE '%" . $this->db->escapeLikeString($search) . "%'", null, false)
            ->groupEnd();

        $query = $builder->get();
        return $query->getResultArray();
    }




    public function update_asset($asset_obj)
    {
        $where['id'] = $asset_obj->getAssetID();

        $update = [
            'ffe_type' => $asset_obj->getFFEType(),
            'ffe_desc' => $asset_obj->getFFEDesc(),
            'purpose' => $asset_obj->getPurposeID(),
            'location_branch' => $asset_obj->getLocationBranch(),
            'department' => $asset_obj->getDepartment(),
            'acquisition_type' => $asset_obj->getAcquisitionType(),
            'acquisition_cost' => $asset_obj->getAcquisitionCost(),
            'acquisition_date' => $asset_obj->getAcquisitionDate(),
            'status' => $asset_obj->getStatus(),
            'request_status' => $asset_obj->getRequestStatus(),
            'useful_life' => $asset_obj->getUsefulLife(),
            'salvage_value' => $asset_obj->getSalvageValue(),
            'monthly_depreciation' => $asset_obj->getMonthlyDepreciation(),
            'asset_currentlife' => $asset_obj->getAssetCurrentLife(),
            //'accumulated_depreciation' => $asset_obj->getAccumulatedDepreciation(),
            //'netbook_value' => $asset_obj->getNetBookValue(),
            'lastupdate_by' => $asset_obj->getLastUpdateBy(),
            'lastupdate_date' => $asset_obj->getLastUpdateDate(),
            'proof_ownership' => $asset_obj->getProofOwnership(),
            'proof_ownershipno' => $asset_obj->getProofOwnershipNo(),
            'engine_number' => $asset_obj->getEngineNumber(),
            'chassis_number' => $asset_obj->getChassisNumber(),
            'model' => $asset_obj->getModel(),
            'color' => $asset_obj->getColor(),
            'insurance_type' => $asset_obj->getInsuranceType(),
            'coverage_amount' => $asset_obj->getCoverageAmount(),
            'location_type' => $asset_obj->getLocationType(),
            'serial_number' => $asset_obj->getSerialNumber(),
            'note' => $asset_obj->getNote(),
            'make' => $asset_obj->getMake(),
            'year_model' => $asset_obj->getYearModel(),
            'location_address' => $asset_obj->getLocationAddress(),
            'qty' => $asset_obj->getQTY(),
            'supplier' => $asset_obj->getSupplier(),
            'plate_no' => $asset_obj->getPlateNo(),
            'premium_amount' => $asset_obj->getPremiumAmount(),
            'policy_period_from' => $asset_obj->getPolicyPeriodFrom(),
            'policy_period_to' => $asset_obj->getPolicyPeriodTo()
        ];

        // Use Query Builder with schema-qualified table name (only one dbo.)
        $builder = $this->db->table('tblffe_masterfile'); // `db` is CI's DB instance from $DBGroup

        return $builder->update($update, $where);
    }



    public function asset_previous_holder($ffe_id)
    {
        $sql = "SELECT foaa_id FROM dbo.tblfoaa_masterfile WHERE ffe_id = $ffe_id AND request_status= 3";
        return $this->db->query($sql, [$ffe_id])->getRow();
    }



    public function expire_previous_holder($transferAsset_obj)
    {
        $foaa_id = $transferAsset_obj->getFOAAID();

        $update = [
            'request_status'  => $transferAsset_obj->getRequestStatus(),
            'expired_date'    => $transferAsset_obj->getExpiredDate(),
            'lastupdate_by'   => $transferAsset_obj->getLastUpdateBy(),
            'lastupdate_date' => $transferAsset_obj->getLastUpdateDate()
        ];

        return $this->db->table('tblfoaa_masterfile')
            ->where('foaa_id', $foaa_id)
            ->update($update);
    }


    public function accept_transfer_request($transferAsset_obj)
    {
        $foaa_id = $transferAsset_obj->getFOAAID();

        $update = [
            'executed_by'    => $transferAsset_obj->getExecutedBy(),
            'executed_date'  => $transferAsset_obj->getExecutedDate(),
            'request_status' => $transferAsset_obj->getRequestStatus()
        ];

        // Assuming your connection is already to 'ffe' database
        return $this->db->table('tblfoaa_masterfile')
            ->where('foaa_id', $foaa_id)
            ->update($update);
    }


    public function foaa_approval_history($foaa_id)
    {
        return $this->db->table('tblfoaa_approver a')
            ->select("b.employeeName AS approver_name, a.approved_date, a.approver_remarks")
            ->join('DRC_Employee b', 'a.approver_id = b.employeeNo', 'left')
            ->where('a.foaa_id', $foaa_id)
            ->get()
            ->getResult();
    }



    public function foaa_reason($foaa_id)
    {
        $sql = "SELECT b.label as reason FROM dbo.tblfoaa_masterfile a 
            INNER JOIN dbo.tblreasons b on a.reason_id= b.id WHERE foaa_id= $foaa_id";
        return $this->db->query($sql, [$foaa_id])->getRow(); // if you want object
    }





    public function foaa_archive_approver($foaa_id)
    {
        $sql = "SELECT 
				CONCAT(b.FName, ' ', LEFT(b.MName, 1), '. ', b.LName )as approver_name,
				a.approved_date,
				a.approver_remarks,
				c.Pos_Desc as pos_value
				FROM dbo.tblfoaa_approver  a 
				INNER JOIN tbluser b on cast(a.approver_id as nvarchar(20)) = b.EmployeeNo
				INNER JOIN tblposition c ON b.Position = c.Pos_ID
				WHERE a.foaa_id= $foaa_id
				ORDER BY a.id DESC";
        return $this->db->query($sql, [$foaa_id])->getResult();
    }


    public function has_holder($asset_id)
    {
        $sql = "SELECT 
                    a.id,
                    CONCAT(c.first, ' ', c.middle, ' ', c.last) AS holder,
                    b.foaa_number,
                    b.assigned_date,
                    b.request_status
                FROM dbo.tblffe_masterfile a 
                LEFT JOIN dbo.tblfoaa_masterfile b ON a.id = b.ffe_id
                LEFT JOIN dbo.system_accounts c ON b.holder = c.employee_id
                WHERE a.id = ?
                  AND b.request_status IN (1, 2, 3)";

        return $this->db->query($sql, [$asset_id])->getResult();
    }




    public function change_transfer_status($transferAsset_obj)
    {
        $where = ['foaa_id' => $transferAsset_obj->getFOAAID()];

        $update = [
            'current_approver' => $transferAsset_obj->getCurrentApprover(),
            'current_approveddate' => $transferAsset_obj->getCurrentApprovedDate(),
            'request_status' => $transferAsset_obj->getRequestStatus()
        ];

        $db = \Config\Database::connect('ffe');

        return $db->table('tblfoaa_masterfile')
            ->where($where)
            ->update($update);
    }




    public function asset_for_acceptance($employee_id)
    {
        $sql = "SELECT 
					foaa_id,
					foaa_number,
					CONCAT(b.FName, ' ' , b.MName, ' ', b.LName)as holder,
					CONCAT(c.FName, ' ', c.MName, ' ', c.LName)as assigned_by,
					a.assigned_date,
					a.ffe_id,
					e.label as ffe_type,
					d.acquisition_cost,
					f.label as ffe_desc,

						(
							SELECT STRING_AGG(CONCAT(d2.label, ' (', t2.label, ')'), ', ')
							FROM OPENJSON(CAST(d.item_specifications_json AS NVARCHAR(MAX)))
								WITH (
									item_name INT '$.item_name',
									ffe_type INT '$.ffe_type'
								) AS json_item
							LEFT JOIN dbo.tblffe_desc d2 ON json_item.item_name = d2.id
							LEFT JOIN dbo.tblffe_type t2 ON json_item.ffe_type = t2.id
							WHERE ISJSON(CAST(d.item_specifications_json AS NVARCHAR(MAX))) = 1
						) AS Item
					FROM dbo.tblfoaa_masterfile a 
					LEFT JOIN tbluser b on CAST(a.holder as nvarchar(20)) = b.EmployeeNo
					LEFT JOIN tbluser c on CAST(a.assigned_by as nvarchar(20)) = c.EmployeeNo
					LEFT JOIN dbo.tblffe_masterfile d on a.ffe_id = d.id
					LEFT JOIn dbo.tblffe_type e on ffe_type = e.id
					LEFT JOIN tblffe_desc f on ffe_desc =  f.id
					WHERE a.request_status = 2
					AND a.holder = '$employee_id'";

        return $this->db->query($sql, [$employee_id])->getResult(); // if you want object
    }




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
        return $this->db->query($sql, [$status, $emp_id])->getResult();
    }




    public function update_asset_depreciation($asset_id, $accumulated_depreciation, $netbook_value, $monthly_depreciation, $asset_currentlife)
    {
        if (empty($asset_id)) {
            log_message('error', 'Missing asset_id in update_asset_depreciation');
            return false;
        }

        $updateData = [
            'accumulated_depreciation' => is_numeric($accumulated_depreciation) ? number_format((float)$accumulated_depreciation, 2, '.', '') : null,
            'netbook_value'            => is_numeric($netbook_value) ? number_format((float)$netbook_value, 2, '.', '') : null,
            'monthly_depreciation'     => is_numeric($monthly_depreciation) ? number_format((float)$monthly_depreciation, 2, '.', '') : null,
            'asset_currentlife'        => is_numeric($asset_currentlife) ? (int)$asset_currentlife : null,
        ];

        // Filter out null values
        $updateData = array_filter($updateData, function ($v) {
            return $v !== null;
        });

        if (empty($updateData)) {
            log_message('error', 'No valid fields to update for asset_id: ' . $asset_id);
            return false;
        }

        return $this->update($asset_id, $updateData);
    }
}
