<?php

namespace App\Models;

use CodeIgniter\Model;

class TagModel extends Model
{
    protected $DBGroup = 'ffe';
    protected $table = 'assets';
    protected $db;

    protected $allowedFields = [
        'ffe_type', 'ffe_desc', 'purpose', 'location_branch', 'department', 'acquisition_type',
        'acquisition_cost', 'acquisition_date', 'status', 'useful_life', 'salvage_value',
        'monthly_depreciation', 'asset_currentlife', 'accumulated_depreciation', 'netbook_value',
        'record_by', 'record_date', 'proof_ownership', 'proof_ownershipno', 'engine_number',
        'chassis_number', 'model', 'color', 'insurance_type', 'coverage_amount', 'location_type',
        'serial_number', 'note', 'make', 'year_model', 'location_address', 'qty', 'ffe_no',
        'supplier', 'plate_no', 'premium_amount', 'policy_period_from', 'policy_period_to',
        'category', 'start_date', 'target_completion_date', 'budget', 'item_specifications_json',
        'requested_by', 'po_number', 'tra_number', 'mac_address', 'product_key', 'issued_date',
        'purchase_from', 'purchase_to'
    ];
    

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect('ffe');
    }



    public function details($code)
    {
        $sql = "
            SELECT 
                a.id,
                a.acquire_no,
                a.item_specifications_json, -- ✅ must include this!

                a.record_stamp,
                a.verify_stamp,
                f.branch_value,
                b.label AS ffe_type,
                c.label AS ffe_desc,
                d.label AS purchase_type,
                e.label AS purpose,
                a.budget,
                CAST(a.justification AS NVARCHAR(MAX)) AS justification,
                CONCAT(g.first, ' ', g.middle, ' ', g.last) AS holder,
                a.record_status,
                a.code,
                a.current_holder,
                a.branch AS branch_id,
                a.president_approval,
                CAST(CASE WHEN a.formTo IS NULL THEN '' ELSE a.formTo END AS NVARCHAR(MAX)) AS formTo,
                CAST(CASE WHEN a.formAddress IS NULL THEN '' ELSE a.formAddress END AS NVARCHAR(MAX)) AS formAddress,
                CASE WHEN f.Address1 IS NULL THEN '' ELSE f.Address1 END AS Address_1,

                json_item.item_name,
                desc_tbl.label AS item_label,
                json_item.quantity,
                json_item.unity_cost,
                json_item.total_cost

            FROM dbo.tblacquire_masterfile a
            OUTER APPLY OPENJSON(a.item_specifications_json)
            WITH (
                item_name INT '$.item_name',
                quantity INT '$.quantity',
                unity_cost DECIMAL(18,2) '$.unity_cost',
                total_cost DECIMAL(18,2) '$.total_cost'
            ) AS json_item
            LEFT JOIN dbo.tblffe_desc desc_tbl ON json_item.item_name = desc_tbl.id
            LEFT JOIN dbo.tblffe_type b ON a.type = b.id
            LEFT JOIN dbo.tblffe_desc c ON a.description = c.id
            LEFT JOIN dbo.tblacquire_purchase_type d ON a.purchase_type = d.id
            LEFT JOIN dbo.tblpurpose e ON a.purpose = e.id
            LEFT JOIN dbo.system_branch f ON a.branch = f.core_branchid
            LEFT JOIN dbo.system_accounts g ON a.holder = g.employee_id
            WHERE a.code = ?";

        return $this->db->query($sql, [$code])->getRow();
    }



    // public function details($code)
    // {
    //     $sql = "
    //         SELECT 
    //             a.id,
    //             a.acquire_no,
    //             a.item_specifications_json, -- ✅ must include this!

    //             a.record_stamp,
    //             a.verify_stamp,
    //             f.branch_value,
    //             b.label AS ffe_type,
    //             c.label AS ffe_desc,
    //             d.label AS purchase_type,
    //             e.label AS purpose,
    //             a.budget,
    //             CAST(a.justification AS NVARCHAR(MAX)) AS justification,
    //             CONCAT(g.first, ' ', g.middle, ' ', g.last) AS holder,
    //             a.record_status,
    //             a.code,
    //             a.current_holder,
    //             a.branch AS branch_id,
    //             a.president_approval,
    //             CAST(CASE WHEN a.formTo IS NULL THEN '' ELSE a.formTo END AS NVARCHAR(MAX)) AS formTo,
    //             CAST(CASE WHEN a.formAddress IS NULL THEN '' ELSE a.formAddress END AS NVARCHAR(MAX)) AS formAddress,
    //             CASE WHEN f.Address1 IS NULL THEN '' ELSE f.Address1 END AS Address_1,

    //             json_item.item_name,
    //             desc_tbl.label AS item_label,
    //             json_item.quantity,
    //             json_item.unity_cost,
    //             json_item.total_cost

    //         FROM dbo.tblacquire_masterfile a
    //         OUTER APPLY OPENJSON(a.item_specifications_json)
    //         WITH (
    //             item_name INT '$.item_name',
    //             quantity INT '$.quantity',
    //             unity_cost DECIMAL(18,2) '$.unity_cost',
    //             total_cost DECIMAL(18,2) '$.total_cost'
    //         ) AS json_item
    //         LEFT JOIN dbo.tblffe_desc desc_tbl ON json_item.item_name = desc_tbl.id
    //         LEFT JOIN dbo.tblffe_type b ON a.type = b.id
    //         LEFT JOIN dbo.tblffe_desc c ON a.description = c.id
    //         LEFT JOIN dbo.tblacquire_purchase_type d ON a.purchase_type = d.id
    //         LEFT JOIN dbo.tblpurpose e ON a.purpose = e.id
    //         LEFT JOIN dbo.system_branch f ON a.branch = f.core_branchid
    //         LEFT JOIN dbo.system_accounts g ON a.holder = g.employee_id
    //         WHERE a.code = ? AND json_item.item_name = ?
    //     ";

    //     return $this->db->query($sql, [$code])->getRow();
    // }


    public function update_item_specifications($acquire_id, $json)
    {
        return $this->db->table('tblacquire_masterfile')
            ->set('item_specifications_json', $json)
            ->where('id', $acquire_id)
            ->update();
    }


    public function get_by_code($code)
    {
        return $this->db->table('tblacquire_masterfile')
            ->where('code', $code)
            ->get()
            ->getRow();
    }


    public function ffetype_list()
    {
        $sql = "SELECT id,label as name,active,order_list,label FROM tblffe_type WHERE active = 'yes' ORDER BY label ASC";
        return $this->db->query($sql)->getResult(); // Use $this->db, not $this->DBGroup
    }


    public function ffepurpose_list()
    {
        $sql = "SELECT id,label as name,label FROM tblpurpose WHERE active = 'YES' ORDER BY label ASC";
        return $this->db->query($sql)->getResult();
    }

    public function ffeacquisition_list()
    {
        $sql = "SELECT id ,label as name FROM tblacquisition WHERE active = 'yes' ORDER BY label ASC";
        return $this->db->query($sql)->getResult();
    }


    public function ffedepartment_list()
    {
        return $this->db->table('DRC_Department')
				->select('deptid as id, deptName as name')
				->distinct()
				->orderBy('deptName','ASC')
				->get()
				->getResult();
    }

    public function ffelocationtype_list()
    {
        $sql = "SELECT * FROM dbo.tbllocation_type WHERE active = 'yes' ORDER BY label ASC";
        return $this->db->query($sql)->getResult();
    }
	
    public function ffestatus_list()
    {
        $sql = "SELECT id,label as name FROM dbo.tblstatus WHERE active = 'yes' ORDER BY label ASC";
        return $this->db->query($sql)->getResult();
    }
	
    public function ffeinsurance_list()
    {
        $sql = "SELECT id,label as name FROM tblinsurance_type WHERE active = 'YES' ORDER BY  label ASC";
        return $this->db->query($sql)->getResult();
    }
	
    public function ffeownership_list()
    {
        $sql = "SELECT id,label as name FROM tblproof_ownership WHERE active = 'yes' ORDER BY label ASC";
        return $this->db->query($sql)->getResult();
    }


	public function getBranch()
	{
		return $this->db->table('tblbranch')
				->distinct()
				->select('branchid as id, branch_desc as name')
				->where('flag','Y')
				->orderBy('branch_desc','ASC')
				->get()
				->getResult();
	}
    
    public function ffedesc_list($type_id)
    {
        // $sql = "SELECT * FROM dbo.tblffe_desc WHERE type_id= ? and  active= 'YES' ORDER BY label ASC";
        // return $this->db->query($sql, [$type_id])->getResult();
		return $this->db->table('tblffe_desc')
		->select('*')
		->where('type_id',$type_id)
		->where('active','YES')
		->orderBy('label','ASC')
		->get()
		->getResult();
    }





    // public function ffelocationby_type($type_id)
    // {
    //     $sql = "SELECT * FROM dbo.tblffe_desc WHERE type_id= '$type_id' and  active= 'YES' ORDER BY label ASC";
    //     return $this->db->query($sql)->getResult();
    // }


    function ffelocationby_type($loc_type)
    {

        $sql = "SELECT branch_id AS id, branch_value AS label FROM dbo.system_branch WHERE loc_type = $loc_type AND status = 'yes' ORDER BY branch_value ASC";
        return $this->db->query($sql)->getResult();
    }


    public function ffeno_ctr($record_date)
    {
        $sql = "SELECT count(id)+1 as ctr FROM dbo.tblffe_masterfile WHERE record_date = '$record_date'";
        return $this->db->query($sql)->getRow();
    }


    public function save_asset($asset_obj)
    {
        // Helper function to sanitize numeric values
        $cleanInt = function ($val) {
            return (is_numeric($val) && is_finite($val)) ? (int)$val : null;
        };

        $cleanFloat = function ($val) {
            return (is_numeric($val) && is_finite($val)) ? (float)$val : null;
        };

        $cleanDate = function ($val) {
            return (strtotime($val)) ? date('Y-m-d', strtotime($val)) : null;
        };

        $save = [
            'ffe_type' => $cleanInt($asset_obj->getFFEType()),
            'ffe_desc' => $cleanInt($asset_obj->getFFEDesc()),
            'purpose' => $cleanInt($asset_obj->getPurposeID()),
            'location_branch' => $cleanInt($asset_obj->getLocationBranch()),
            'department' => $cleanInt($asset_obj->getDepartment()),
            'acquisition_type' => $cleanInt($asset_obj->getAcquisitionType()),
            'acquisition_cost' => $cleanFloat($asset_obj->getAcquisitionCost()),
            'acquisition_date' => $cleanDate($asset_obj->getAcquisitionDate()),
            'status' => $cleanInt($asset_obj->getStatus()),
            'request_status' => $cleanInt($asset_obj->getRequestStatus()),
            'useful_life' => $cleanInt($asset_obj->getUsefulLife()),
            'salvage_value' => $cleanFloat($asset_obj->getSalvageValue()),
            'monthly_depreciation' => $cleanFloat($asset_obj->getMonthlyDepreciation()),
            'asset_currentlife' => $cleanInt($asset_obj->getAssetCurrentLife()),
            'accumulated_depreciation' => $cleanFloat($asset_obj->getAccumulatedDepreciation()),
            'netbook_value' => $cleanFloat($asset_obj->getNetBookValue()),
            'record_by' => $cleanInt($asset_obj->getRecordBy()),
            'record_date' => $cleanDate($asset_obj->getRecordDate()),
            'proof_ownership' => $asset_obj->getProofOwnership(),
            'proof_ownershipno' => $asset_obj->getProofOwnershipNo(),
            'engine_number' => $asset_obj->getEngineNumber(),
            'chassis_number' => $asset_obj->getChassisNumber(),
            'model' => $asset_obj->getModel(),
            'color' => $asset_obj->getColor(),
            'insurance_type' => $cleanInt($asset_obj->getInsuranceType()),
            'coverage_amount' => $cleanFloat($asset_obj->getCoverageAmount()),
            'location_type' => $cleanInt($asset_obj->getLocationType()),
            'serial_number' => $asset_obj->getSerialNumber(),
            'note' => $asset_obj->getNote(),
            'make' => $asset_obj->getMake(),
            'year_model' => $cleanInt($asset_obj->getYearModel()),
            'location_address' => $asset_obj->getLocationAddress(),
            'qty' => $cleanInt($asset_obj->getQTY()),
            'ffe_no' => $asset_obj->getFFENo(),
            'supplier' => $asset_obj->getSupplier(),
            'plate_no' => $asset_obj->getPlateNo(),
            'premium_amount' => $cleanFloat($asset_obj->getPremiumAmount()),
            'policy_period_from' => $cleanDate($asset_obj->getPolicyPeriodFrom()),
            'policy_period_to' => $cleanDate($asset_obj->getPolicyPeriodTo()),
            'category' => $cleanInt($asset_obj->getCategory()),

            'start_date'              => $cleanDate($asset_obj->getStartDate()),
            'target_completion_date' => $cleanDate($asset_obj->getTargetCompletionDate()),
            'budget'                  => $cleanFloat($asset_obj->getBudget()),
            'item_specifications_json' => $asset_obj->getItemSpecificationsJson(),
            'requested_by' => $cleanInt($asset_obj->getRequestedBy()),

            'po_number' => $asset_obj->getPoNumber(),
            'tra_number'     => $asset_obj->getTraNumber(),
            'mac_address'    => $asset_obj->getMacAddress(),
            'product_key'    => $asset_obj->getProductKey(),
            'serial_number'  => $asset_obj->getSerialNumber(),
            'issued_date'    => $asset_obj->getIssuedDate(),
            'purchase_from'  => $asset_obj->getPurchaseFrom(),
            'purchase_to'    => $asset_obj->getPurchaseTo(),

        ];

        $this->db->table('tblffe_masterfile')->insert($save);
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

        return $this->db->query($sql)->getResultArray();
    }


    // public function save_asset($asset_obj)
    // {
    //     // Helper function to sanitize numeric values
    //     $cleanInt = function ($val) {
    //         return (is_numeric($val) && is_finite($val)) ? (int)$val : null;
    //     };

    //     $cleanFloat = function ($val) {
    //         return (is_numeric($val) && is_finite($val)) ? (float)$val : null;
    //     };

    //     $cleanDate = function ($val) {
    //         return (strtotime($val)) ? date('Y-m-d', strtotime($val)) : null;
    //     };

    //     $save = [
    //         'ffe_type' => $cleanInt($asset_obj->getFFEType()),
    //         'ffe_desc' => $cleanInt($asset_obj->getFFEDesc()),
    //         'purpose' => $cleanInt($asset_obj->getPurposeID()),
    //         'location_branch' => $cleanInt($asset_obj->getLocationBranch()),
    //         'department' => $cleanInt($asset_obj->getDepartment()),
    //         'acquisition_type' => $cleanInt($asset_obj->getAcquisitionType()),
    //         'acquisition_cost' => $cleanFloat($asset_obj->getAcquisitionCost()),
    //         'acquisition_date' => $cleanDate($asset_obj->getAcquisitionDate()),
    //         'status' => $cleanInt($asset_obj->getStatus()),
    //         'request_status' => $cleanInt($asset_obj->getRequestStatus()),
    //         'useful_life' => $cleanInt($asset_obj->getUsefulLife()),
    //         'salvage_value' => $cleanFloat($asset_obj->getSalvageValue()),
    //         'monthly_depreciation' => $cleanFloat($asset_obj->getMonthlyDepreciation()),
    //         'asset_currentlife' => $cleanInt($asset_obj->getAssetCurrentLife()),
    //         'accumulated_depreciation' => $cleanFloat($asset_obj->getAccumulatedDepreciation()),
    //         'netbook_value' => $cleanFloat($asset_obj->getNetBookValue()),
    //         'record_by' => $cleanInt($asset_obj->getRecordBy()),
    //         'record_date' => $cleanDate($asset_obj->getRecordDate()),
    //         'proof_ownership' => $asset_obj->getProofOwnership(),
    //         'proof_ownershipno' => $asset_obj->getProofOwnershipNo(),
    //         'engine_number' => $asset_obj->getEngineNumber(),
    //         'chassis_number' => $asset_obj->getChassisNumber(),
    //         'model' => $asset_obj->getModel(),
    //         'color' => $asset_obj->getColor(),
    //         'insurance_type' => $cleanInt($asset_obj->getInsuranceType()),
    //         'coverage_amount' => $cleanFloat($asset_obj->getCoverageAmount()),
    //         'location_type' => $cleanInt($asset_obj->getLocationType()),
    //         'serial_number' => $asset_obj->getSerialNumber(),
    //         'note' => $asset_obj->getNote(),
    //         'make' => $asset_obj->getMake(),
    //         'year_model' => $cleanInt($asset_obj->getYearModel()),
    //         'location_address' => $asset_obj->getLocationAddress(),
    //         'qty' => $cleanInt($asset_obj->getQTY()),
    //         'ffe_no' => $asset_obj->getFFENo(),
    //         'supplier' => $asset_obj->getSupplier(),
    //         'plate_no' => $asset_obj->getPlateNo(),
    //         'premium_amount' => $cleanFloat($asset_obj->getPremiumAmount()),
    //         'policy_period_from' => $cleanDate($asset_obj->getPolicyPeriodFrom()),
    //         'policy_period_to' => $cleanDate($asset_obj->getPolicyPeriodTo()),
    //         'source_document_no'      => $asset_obj->getSourceDocumentNo(),
    //         'project_title'           => $asset_obj->getProjectTitle(),
    //         'start_date'              => $cleanDate($asset_obj->getStartDate()),
    //         'target_completion_date'  => $cleanDate($asset_obj->getTargetCompletionDate()),
    //         'location'                => $asset_obj->getLocation(),
    //         'address'                 => $asset_obj->getAddress(),
    //         'objectives'              => $asset_obj->getObjectives(),
    //         'team_members'            => $asset_obj->getTeamMembers(), // stored as JSON string
    //         'tools_used'              => $asset_obj->getToolsUsed(),
    //         'budget'                  => $cleanFloat($asset_obj->getBudget()),
    //         'document_type'           => $cleanInt($asset_obj->getDocumentType()),

    //     ];

    //     return $this->db->table('tblffe_masterfile')->insert($save);
    // }



    public function insertAsset_to_attachment($asset_id)
    {
        $save =  array("ffe_id" => $asset_id);
        return $this->db->table('tblffe_attachments')->insert($save);
    }

    public function isCode_exist($code)
    {
        $sql = "SELECT * FROM.dbo.tblrrm_masterfile WHERE code='$code'";
        return $this->db->query($sql)->getRow();
    }


    public function addAsset_code($asset_id, $code)
    {
        $where["id"] = $asset_id;
        $update = array(
            'code' => $code
        );
        return $this->db->table('dbo.tblrrm_masterfile', $update, $where);
    }

    public function active_asset_list()
    {
        $sql = "SELECT * FROM dbo.tblffe_masterfile WHERE request_status = 1 and useful_life not in (0)";
        return $this->db->query($sql)->getResult();
    }


    public function ffedesc_conso()
    {
        $sql = "SELECT * FROM dbo.tblffe_desc WHERE   active= 'yes' ORDER BY label ASC";
        return $this->db->query($sql)->getResult();
    }

    public function ffelocationby_branch_conso()
    {
        $sql = "SELECT 
				branch_id AS id,
				CASE WHEN loc_type = 2 THEN CONCAT('BRANCH-', branch_value)
				WHEN loc_type = 3 THEN CONCAT('WAREHOUSE-', branch_value)
				ELSE branch_value END as label
				FROM dbo.system_branch WHERE status = 'YES' ORDER BY label ASC";
        return $this->db->query($sql)->getResult();
    }

    // public function getffe_list()
    // {
    //     $sql  = "SELECT 
    // 			a.id,
    // 			ffe_no,
    // 			b.label as ffe_type,
    // 			c.label as ffe_desc,
    // 			d.label as location_type,
    // 			acquisition_cost,
    // 			CONCAT(f.first, ' ',LEFT(f.middle, 1),' ',f.last)as current_holder,
    // 			a.netbook_value,
    // 			g.branch_value as location_branch,
    // 			a.acquisition_date
    // 			FROM dbo.tblffe_masterfile a 
    // 			LEFT JOIN dbo.tblffe_type b on a.ffe_type = b.id 
    // 			LEFT JOIN dbo.tblffe_desc c on  a.ffe_desc = c.id
    // 			LEFT JOIN dbo.tbllocation_type d on a.location_type = d.id
    // 			LEFT JOIN dbo.tblfoaa_masterfile e on a.id = e.ffe_id AND e.request_status =3
    // 			LEFT JOIN dbo.system_accounts f on e.holder = f.employee_id
    // 			LEFT JOIN dbo.system_branch g on a.location_branch = g.branch_id
    // 			WHERE a.request_status = 1
    // 			ORDER BY a.record_date DESC";
    //     return $this->db->query($sql)->getResult();
    // }




    // public function getffe_list()
    // {
    //                 $sql  = "
    //         select 
    //         a.id,
    //         a.ffe_no,
    //         b.label AS ffe_type,
    //         c.label AS  Purpose,
    //         d.label AS Acquisition_type,
    //         ds.label AS Item_Name,
    //             json_item.quantity AS Quantity,
    //             json_item.unity_cost AS UnityCost,
    //             json_item.total_cost AS TotalCost,
    //             CONCAT(g.first, ' ', g.middle, ' ', g.last) AS Requested_by,
    //             a.record_date,
    //         e.branch_value As location_type,
    //         a.note,
    //         CONCAT(f.first, ' ', f.middle, ' ', f.last) AS Supplier,
    //         a.start_date,
    //         a.target_completion_date
    //         FROM dbo.tblffe_masterfile a
    //         LEFT JOIN tblffe_type b ON a.ffe_type = b.id
    //         LEFT JOIN tblpurpose c ON a.purpose = c.id
    //         LEFT JOIN tblacquisition d ON  a.acquisition_type =d.id
    //         OUTER APPLY OPENJSON(a.item_specifications_json) 
    //         WITH (
    //             item_name INT '$.item_name', 
    //             quantity INT '$.quantity', 
    //             unity_cost DECIMAL(18,2) '$.unity_cost',
    //             total_cost DECIMAL(18,2) '$.total_cost'
    //         ) AS json_item
    //         LEFT JOIN dbo.tblffe_desc ds ON json_item.item_name = ds.id
    //         LEFT JOIN dbo.system_accounts g ON a.record_by = g.employee_id
    //         LEFT JOIN dbo.system_branch e ON  a.location_type = e.branch_code
    //         LEFT JOIN dbo.system_accounts f ON a.supplier = f.employee_id
    //          WHERE a.request_status = 1
    //          ORDER BY a.record_date DESC";
    //     return $this->db->query($sql)->getResult();
    // }



    public function getffe_list()
    {
        $sql  = "
			select
			a.id,
			a.ffe_desc,
			a.acquisition_cost,
			acquisition_date,
			netbook_value,
			a.ffe_no,
			b.label as ffe_type,
			c.label as purpose,
			d.label as aquisition_type,
			CONCAT(e.FName, ' ', e.MName, ' ', e.LName) AS Record_by,
			a.note,
			a.start_date,
			j.branch_desc as location_branch,
			m.label as ffe_desc,
			a.target_completion_date,
			CONCAT(g.FName, ' ', g.MName, ' ', g.LName) AS Supplier,
			CONCAT(h.FName, ' ', h.MName, ' ', h.LName) AS Requested_by,
			CONCAT(i.FName, ' ',LEFT(i.MName, 1),' ',i.LName)as current_holder
			from tblffe_masterfile a
			LEFT JOIN tblffe_type b on a.ffe_type  = b.id
			LEFT JOIN tblpurpose m on a.purpose = m.id
			LEFT JOIN tblffe_desc c on  a.ffe_desc = m.id
			LEFT JOIN  tblbranch j on a.location_branch = j.branchid
			LEFT JOIN tblacquisition d on a.acquisition_type =  d.id 
			LEFT JOIN tbluser  e ON CAST(a.requested_by as nvarchar(20)) = e.EmployeeNo
			LEFT JOIN tbluser g 
				ON CAST(a.supplier AS NVARCHAR(20))  = g.EmployeeNo 
			LEFT JOIN tbluser h 
				ON CAST(a.requested_by AS NVARCHAR(20))  = h.EmployeeNo 
			LEFT JOIN tblfoaa_masterfile k on a.id = k.ffe_id AND k.request_status =3
			LEFT JOIN tbluser i 
				ON CAST(k.holder AS NVARCHAR(20))  = i.EmployeeNo 
				WHERE a.request_status = 1
			ORDER BY a.ffe_no DESC";
        return $this->db->query($sql)->getResult();
    }







    public function getffe_byType($type_id)
    {
        $sql = "SELECT 
                    a.id,
                    a.ffe_no,
                    b.label AS ffe_type,
                    c.label AS ffe_desc,
                    d.label AS location_type,
                    a.acquisition_cost,
                    CONCAT(f.first, ' ', LEFT(f.middle, 1), '. ', f.last) AS current_holder,
                    a.netbook_value,
                    g.branch_value AS location_branch,
                    a.acquisition_date
                FROM dbo.tblffe_masterfile a
                LEFT JOIN dbo.tblffe_type b ON a.ffe_type = b.id
                LEFT JOIN dbo.tblffe_desc c ON a.ffe_desc = c.id
                LEFT JOIN dbo.tbllocation_type d ON a.location_type = d.id
                LEFT JOIN dbo.tblfoaa_masterfile e ON a.id = e.ffe_id AND e.request_status = 3
                LEFT JOIN dbo.system_accounts f ON e.holder = f.employee_id
                LEFT JOIN dbo.system_branch g ON a.location_branch = g.branch_id
                WHERE a.request_status = 1
                AND a.ffe_type = ?
                ORDER BY a.record_date DESC";

        return $this->db->query($sql, [$type_id])->getResult();
    }






    public function getffe_byDesc($description_id)
    {
        $sql = "SELECT 
                    a.id,
                    a.ffe_no,
                    b.label AS ffe_type,
                    c.label AS ffe_desc,
                    d.label AS location_type,
                    a.acquisition_cost,
                    CONCAT(f.first, ' ', LEFT(f.middle, 1), '. ', f.last) AS current_holder,
                    a.netbook_value,
                    g.branch_value AS location_branch,
                    a.acquisition_date
                FROM dbo.tblffe_masterfile a
                LEFT JOIN dbo.tblffe_type b ON a.ffe_type = b.id
                LEFT JOIN dbo.tblffe_desc c ON a.ffe_desc = c.id
                LEFT JOIN dbo.tbllocation_type d ON a.location_type = d.id
                LEFT JOIN dbo.tblfoaa_masterfile e ON a.id = e.ffe_id AND e.request_status = 3
                LEFT JOIN dbo.system_accounts f ON e.holder = f.employee_id
                LEFT JOIN dbo.system_branch g ON a.location_branch = g.branch_id
                WHERE a.request_status = 1
                AND a.ffe_desc = ?
                ORDER BY a.record_date DESC";

        return $this->db->query($sql, [$description_id])->getResult();
    }




    public function getffe_byLocType($location_type)
    {
        $sql = "SELECT 
                    a.id,
                    a.ffe_no,
                    b.label AS ffe_type,
                    c.label AS ffe_desc,
                    d.label AS location_type,
                    a.acquisition_cost,
                    CONCAT(f.first, ' ', LEFT(f.middle, 1), '. ', f.last) AS current_holder,
                    a.netbook_value,
                    g.branch_value AS location_branch,
                    a.acquisition_date
                FROM dbo.tblffe_masterfile a 
                LEFT JOIN dbo.tblffe_type b ON a.ffe_type = b.id 
                LEFT JOIN dbo.tblffe_desc c ON a.ffe_desc = c.id
                LEFT JOIN dbo.tbllocation_type d ON a.location_type = d.id
                LEFT JOIN dbo.tblfoaa_masterfile e ON a.id = e.ffe_id AND e.request_status = 3
                LEFT JOIN dbo.system_accounts f ON e.holder = f.employee_id
                LEFT JOIN dbo.system_branch g ON a.location_branch = g.branch_id
                WHERE a.request_status = 1
                AND a.location_type = ?
                ORDER BY a.record_date DESC";

        return $this->db->query($sql, [$location_type])->getResult();
    }




    public function getffe_byLocBranch($location_branch)
    {
        $sql = "SELECT 
                    a.id,
                    a.ffe_no,
                    b.label AS ffe_type,
                    c.label AS ffe_desc,
                    d.label AS location_type,
                    a.acquisition_cost,
                    CONCAT(f.first, ' ', LEFT(f.middle, 1), '. ', f.last) AS current_holder,
                    a.netbook_value,
                    g.branch_value AS location_branch,
                    a.acquisition_date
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




    public function getffe_byHolder($holder)
    {
        $sql = "SELECT 
                    a.id,
                    a.ffe_no,
                    b.label AS ffe_type,
                    c.label AS ffe_desc,
                    d.label AS location_type,
                    a.acquisition_cost,
                    CONCAT(f.first, ' ', LEFT(f.middle, 1), '. ', f.last) AS current_holder,
                    a.netbook_value,
                    g.branch_value AS location_branch,
                    a.acquisition_date
                FROM dbo.tblffe_masterfile a 
                LEFT JOIN dbo.tblffe_type b ON a.ffe_type = b.id 
                LEFT JOIN dbo.tblffe_desc c ON a.ffe_desc = c.id
                LEFT JOIN dbo.tbllocation_type d ON a.location_type = d.id
                LEFT JOIN dbo.tblfoaa_masterfile e ON a.id = e.ffe_id AND e.request_status = 3
                LEFT JOIN dbo.system_accounts f ON e.holder = f.employee_id
                LEFT JOIN dbo.system_branch g ON a.location_branch = g.branch_id
                WHERE a.request_status = 1
                AND e.holder = ?
                ORDER BY a.record_date DESC";

        $query = $this->db->query($sql, [$holder]);

        return $query->getResult() ?? [];
    }



    public function FFE_no_code_list()
    {
        $sql = "SELECT TOP 1000 * FROM dbo.tblrrm_masterfile WHERE code IS NULL";
        return $this->db->query($sql)->getResult();
    }



}
