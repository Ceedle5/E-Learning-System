<?php

namespace App\Model\OAS;

use CodeIgniter\Model;
class FamilyInfoModel extends Model
{

	protected $db;
    protected $session;
	protected $helper;

    protected $table = 'customer_expenses_v2';
    protected $primaryKey = 'customerid';
    protected $allowedFields = [
        'customerid', 'noFamily', 'noChild', 'noChildFive', 'noChildSeven', 
        'noChildEight', 'KasamaAsawa', 'meronVehicle', 'makerid', 'makerdate'
    ];
	
    public function __construct(){
		$this->db = \Config\Database::connect();
        $this->session = \Config\Services::session();
		$this->session->start();
		helper('utility');
    }

    // Method to insert family information
    public function insertFamilyInfo($data)
    {
        
        $query = "INSERT INTO paccss_cflic_uat.dbo.customer_expenses_v2 
            (customerid, noFamily, noChild, noChildFive, noChildSeven, noChildEight, KasamaAsawa, meronVehicle, makerid, makerdate) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, getdate())";

        return $this->db->query($query, $data);
    }

    // Method to update family information
    public function updateFamilyInfo($data)
    {
        
        $query = "UPDATE paccss_cflic_uat.dbo.customer_expenses_v2 
                  SET noFamily = ?, noChild = ?, noChildFive = ?, noChildSeven = ?, noChildEight = ?, KasamaAsawa = ?, meronVehicle = ? 
                  WHERE customerid = ?";

        return $this->db->query($query, $data);
    }

    // Method to fetch family information by customer ID
    public function getFamilyInfo($customerId)
    {
        
        $query = $this->db->query("SELECT Customerid, noFamily, noChild, noChildFive, noChildSeven, noChildEight, KasamaAsawa, meronVehicle 
                             FROM paccss_cflic_uat.dbo.customer_expenses_v2 WHERE customerid = ?", [$customerId]);

        return $query->getRowArray();
    }

    // Update the CRF current stage
    public function updateCRFStage($customerId, $stage)
    {
        
        $query = "UPDATE paccss_cflic_uat.dbo.CRF SET CurrentStage = ? WHERE customerid_link = ?";
        return $this->db->query($query, [$stage, $customerId]);
    }
	
}
