<?php

namespace App\Models\OAS;

use GuzzleHttp\Client;
use CodeIgniter\Model;

class LeadsModel extends Model
{

	protected $db;
	protected $paccss;
    protected $session;
	protected $helper;
    protected $table = 'DigitalMarketingLeads'; 
    protected $primaryKey = 'RecId';
    protected $allowedFields = [];
	
    public function __construct(){
		$this->db = \Config\Database::connect();
		$this->paccss = \Config\Database::connect('paccss');
        $this->session = \Config\Services::session();
		helper('utility');
    }

	public function verify($data)
	{
		try {
			
			$LowRiskPromo = $this->session->LowRiskPromo;
			
			// Validate that required data exists
			if (empty($data['id']) || empty($data['verification_code'])) {
				return ['status' => 'error', 'message' => 'ID and Verification Code are required.'];
			}

			$id = $data['id'];
			$verificationCode = $data['verification_code'];

			$builder = $this->paccss->table('LeadsVerification');
			$builder->select('verification_code,mobile_number,risk_rating_code');
			$builder->where('id', $id);
			$query = $builder->get();

			if ($query->getNumRows() > 0) {
				$record = $query->getRow();
				$code = $record->verification_code;
				$mobileCheck = '0'.substr($record->mobile_number,-10);
				$risk_rating_code = $record->risk_rating_code;

				if ($code === $verificationCode) {
					
					$result = $this->checkRiskRating($mobileCheck);
					$lowrisk = '';
					if(!empty($result['isLowRisk']) && $result != null){
						$lowrisk = $result['isLowRisk'];
					}
					
					// Update the record to mark it as verified
					$updateData = ['is_verified' => 1, 'low_risk' => $lowrisk];
					$builder->where('id', $id);
					$builder->update($updateData);

					return ['status' => 'success', 
						'message' => 'Verification successful!', 
							'qualified' => $lowrisk, 
							'riskRatingCode' => $risk_rating_code,
							'lowRiskPromo' => $LowRiskPromo ?? 'N'
						];
				} else {
					return ['status' => 'error', 'message' => 'Invalid Verification Code!'];
				}
			} else {
				return ['status' => 'error', 'message' => 'Record not found for verification.'];
			}
		} catch (\Exception $e) {
			// Catch any unexpected errors
			return ['status' => 'error', 'message' => 'An error occurred: ' . $e->getMessage()];
		}
	}
	
	public function getLeadSourceDropdown() {
		$builder = $this->paccss->table('MarketingSource');
		$builder->select('UPPER(code) AS id, UPPER(name) AS name');
		$builder->where('ActiveFlag', 1);
		$builder->whereIn('name', ['obok', 'walkin', 'dudaw', 'EMCLOAN','ADAMCO','NEW PORT', 'XPEDITE','SHOPEE EXPRESS','RGC Staff Referral']);
		$builder->orderBy('name', 'ASC');
		
		$result = $builder->get()->getResultArray();
		
		return $result;
	}

	public function getSourceDetailDropdown($data){

		$builder = $this->paccss->table('MarketingSourceDetail');
		$builder->select(' code id,name');
		$builder->where('IsActive',1);
		$builder->where('Classification',$data['leadSource']);
		$builder->orderBy('name', 'ASC');
		$result = $builder->get()->getResultArray();
		
		return $result;
		
	}
	
	private function generateLandbasedLeadCode($id, $otpId) {
		
		$code = null;
		
		// Update the LandbasedMarketingLeads table with the generated LeadCode
		$updateLeadCodeQuery = "
			UPDATE LandbasedMarketingLeads
			SET LeadCode = dbo.CODEGEN(
				CASE 
					WHEN MarketingSource = 'Walkin' THEN 'WI'
					WHEN MarketingSource = 'DUDAW' THEN 'DD'
					WHEN MarketingSource = 'EMCLOAN' THEN 'EM'
					WHEN MarketingSource = 'ADAMCO' THEN 'AD'
					WHEN MarketingSource = 'NEW PORT' THEN 'NP'
					WHEN MarketingSource = 'EMPLOYEE-REFERRAL' THEN 'ER'
					ELSE 'OB'
				END,
				CONCAT('2', RIGHT(CONCAT(REPLICATE('0', 7), ?), 7))
			)
			WHERE RecId = ?;
		";

		$query = $this->db->query($updateLeadCodeQuery, [$id, $id]);

		// Check if the update query was successful
		if ($query) {
			// Fetch the updated LeadCode
			$fetchLeadCodeQuery = "SELECT LeadCode FROM LandbasedMarketingLeads WHERE RecId = ?";
			$leadQ = $this->db->query($fetchLeadCodeQuery, [$id]);

			// Check if the LeadCode was retrieved
			if ($leadQ->getNumRows() > 0) {
				$record = $leadQ->getRow();
				$code = $record->LeadCode;

				// Update the LeadsVerification table with the retrieved LeadCode
				$updateVerificationQuery = "UPDATE LeadsVerification SET lead_code = ? WHERE id = ?";
				$this->paccss->query($updateVerificationQuery, [$code, $otpId]);
			}
		}
		
		return $code;
	}	

	private function generateDigitalLeadCode($id, $otpId) {
		
		$code = null;
		
		$updateLeadCodeQuery = "
			UPDATE DigitalMarketingLeads
			SET LeadCode = dbo.CODEGEN('DM',CONCAT('2', RIGHT(CONCAT(REPLICATE('0', 7), ?), 7))) WHERE RecId = ?;
		";

		$query = $this->db->query($updateLeadCodeQuery, [$id, $id]);

		// Check if the update query was successful
		if ($query) {
			// Fetch the updated LeadCode
			$fetchLeadCodeQuery = "SELECT LeadCode FROM DigitalMarketingLeads WHERE RecId = ?";
			$leadQ = $this->db->query($fetchLeadCodeQuery, [$id]);

			// Check if the LeadCode was retrieved
			if ($leadQ->getNumRows() > 0) {
				$record = $leadQ->getRow();
				$code = $record->LeadCode;

				// Update the LeadsVerification table with the retrieved LeadCode
				$updateVerificationQuery = "UPDATE LeadsVerification SET lead_code = ? WHERE id = ?";
				$this->paccss->query($updateVerificationQuery, [$code, $otpId]);
			}
		}
		
		return $code;
	}
	
	private function setVerificationCode($id){
		
		$str =  "UPDATE LeadsVerification SET risk_rating_code = DBO.CODEGEN('VC',RIGHT(CONCAT(REPLICATE('0',7),id),7)) WHERE id = ?;";
		
		$query = $this->paccss->query($str, [$id]);
	}

	public function checkMobileExistence($mobile, $firstName, $lastName){
		$str = "SELECT COUNT(1) as recordCount
				FROM 
				(
					SELECT firstname, lastname, RIGHT(CP.cp_number, 10) as mobile_no
					FROM customer_basic_profile CP WHERE RIGHT(CP.cp_number, 10) = ?
					UNION ALL 
					SELECT first_name, last_name, RIGHT(LV.mobile_number, 10) 
					FROM LeadsVerification LV WHERE RIGHT(LV.mobile_number, 10) = ?
				) L
				WHERE L.firstname != ? AND L.lastname != ?";


			$query = $this->paccss->query($str, [$mobile, $mobile, $firstName, $lastName]);

			// Check if the query returned any rows
			if ($query && $query->getNumRows() > 0) {
				$result = $query->getRow();
				return $result->recordCount ?? 0; // Return recordCount if available, otherwise 0
			}

			// No rows found
			return 0;
	}
	
	public function cffcBaseUrl(){		
		return 'https://paccss.countryfunders.com/lowRiskTelco';
	}
	
	public function checkRiskRating($mobileNumber){
		$client = new Client([
            'timeout'  => 0,
            'verify'   => false,
        ]);
		
		$url = $this->cffcBaseUrl().'?mobileNo='.$mobileNumber;
		
		$response = $client->request('GET', $url);

		$result = json_decode($response->getBody(), true);
				
		return $result;
	}
	
	public function getBranchCode($id){
		$str =  "select branch_code as code from tblbranch where branchid = ?";
		
		$query = $this->paccss->query($str, [$id]);
		
		return $query->getRow()->code;
		
	}	

	public function insertOrUpdateLandbasedLeads($data,$otpId) {
		
		$code = '';
		
		$builder = $this->db->table('LandbasedMarketingLeads');
		$builder->select('RecId,LeadCode');
		
		$builder->where('MobileNbr', $data['MobileNbr']);
		$builder->where('LastName', $data['LastName']);
		$builder->where('FirstName', $data['FirstName']);
		$builder->where('MarketingSource', $data['MarketingSource']);
		//$builder->where('MakerId', $data['MakerId']);		
	
		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			$record = $query->getRow();
			$id = $record->RecId;
			$code = $record->LeadCode;
						
		} else {
			$builder->insert($data);
			$builder->set('MakerDate', 'GETDATE()', false);
			$id = $this->db->insertID();
			
			$code = $this->generateLandbasedLeadCode($id,$otpId);
		}
		
		$keyId = sha1(md5($code));
		
		return ['status' => 'success', 'message' => 'Successfully saved! Your Lead code is '. $code, 
			'code' => $code, 'keyId' => $keyId];
	}

	public function insertOrUpdateDigitalLeads($data,$otpId) {
		
		$code = '';
		
		$builder = $this->db->table('DigitalMarketingLeads');
		$builder->select('RecId,LeadCode');
		
		$builder->where('MobileNbr', $data['MobileNbr']);
		$builder->where('LastName', $data['LastName']);
		$builder->where('FirstName', $data['FirstName']);
		$builder->where('LeadSource', $data['LeadSource']);		
	
		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			$record = $query->getRow();
			$id = $record->RecId;
			$code = $record->LeadCode;
						
		} else {

			$builder->set('DateCreated', 'GETDATE()', false);
			$builder->set('UriKey', 'lower(newid())', false);			
			$builder->insert($data);
			$id = $this->db->insertID();
			
			$code = $this->generateDigitalLeadCode($id,$otpId);
		}
		
		$uriKey = $this->getDigitalLeadsKey($id);
		$keyId = sha1(md5($code));
		
		return ['status' => 'success', 'message' => 'Successfully saved! Your Lead code is '. $code, 
			'code' => $code, 'keyId' => $keyId,'uriKey' => $uriKey];
	}
	
	private function getDigitalLeadsKey($id){
		$str = "SELECT UriKey FROM DigitalmarketingLeads WHERE recId = ?";
		
		$query = $this->db->query($str, [$id]);
		$result = $query->getRow();
		return $result->UriKey;
		
	}
	

	public function insertOrUpdateVerification($data){
		$builder = $this->paccss->table('LeadsVerification');
		$builder->select('id');

		if (!empty($data['id'])) {
			$builder->where('id', $data['id']);
		} else {
			$builder->where('mobile_number', $data['mobile_number']);
			$builder->where('last_name', $data['last_name']);
			$builder->where('first_name', $data['first_name']);
		}

		try {
			$query = $builder->get();

			if ($query === false) {
				// Log the query for debugging
				log_message('error', 'Query failed: ' . $this->paccss->getLastQuery());
				return ['status' => 'ERROR', 'message' => 'Database query failed. Please try again.'];
			}

			if ($query->getNumRows() > 0) {
				$record = $query->getRow();

				if (!empty($record) && !empty($record->id)) {
					$id = $record->id;

					if (!empty($data['id'])) {
						unset($data['id']);
					}

					$builder->where('id', $id);
					$builder->update($data);
				}
			} else {
				$builder->insert($data);
				$id = $this->paccss->insertID();
				if ($id > 0) {
					$this->setVerificationCode($id);
				}
			}

			return ['status' => 'SUCCESS', 'message' => 'Successfully saved!', 'id' => $id ?? null];
		} catch (\Exception $e) {
			return ['status' => 'ERROR', 'message' => 'An unexpected error occurred. Please try again.'];
		}
	}	

public function getLeadsDetail($leadCode)
    {
        $str = "EXEC GET_LEADS_INFO ?";
        
        $query = $this->db->query($str, [$leadCode]);
        return $query->getRow();
    }
	

}
