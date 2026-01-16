<?php

namespace App\Models\OAS;

use CodeIgniter\Model;
use App\Models\MessagingModel;
class CustomerModel extends Model
{

	protected $db;
	protected $paccss;
    protected $session;
	protected $helper;
	
    protected $table = 'customer_basic_profile';
    protected $primaryKey = 'customerid';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['firstname', 'middlename', 'lastname', 'suffix', 'alias', 'cp_number', 'bday', 'marital_status', 'branch_id'];
	

    public function __construct(){
		$this->db = \Config\Database::connect();
		$this->paccss = \Config\Database::connect('paccss');
        $this->session = \Config\Services::session();
		helper('utility');
    }

    // Transaction function for insertion
    public function insertCustomer($data)
    {
       // $this->db->transBegin();

        try {
			
			$builder = $this->paccss->table('customer_basic_profile');
			$builder->set('makerdate', 'GETDATE()', false);
			$builder->set('jiq_start', 'GETDATE()', false);
			$builder->insert($data['basic_profile']);
			
            $customerId = $this->paccss->insertID();

			$builder = $this->paccss->table('crf');
			$data['crf']['customerid_link'] = $customerId;
			
			$builder->set('makerdate', 'GETDATE()', false);
			$builder->insert($data['crf']);


            $this->paccss->table('customer_age_province')->insert([
                'customerid' => $customerId,
                'age' => $data['age'],
            ]);

            $this->paccss->table('customer_place_origin')->insert([
                'customerid' => $customerId,
                'city' => $data['place']['city'],
                'province' => $data['place']['province'],
            ]);

            $this->paccss->table('customer_id_details')->insert([
                'customerid' => $customerId,
                'nationality' => $data['nationality'],
            ]);

            if (!empty($data['spouse'])) {
                $this->paccss->table('customer_spouse')->insert([
                    'customerid' => $customerId,
                    'lastname' => $data['spouse']['lastname'],
                    'cp_number' => $data['spouse']['cp_number'],
                ]);
            }

           // $this->db->transCommit();
            return $customerId;
        } catch (\Exception $e) {
           // $this->db->transRollback();
            return false;
        }
    }

    // Transaction function for updating
    public function updateCustomer($customerId, $data)
    {
        $this->paccss->transBegin();

        try {
            $this->paccss->table('customer_basic_profile')
                ->where('customerid', $customerId)
                ->update($data['basic_profile']);

            $this->paccss->table('customer_age_province')
                ->where('customerid', $customerId)
                ->update(['age' => $data['age']]);

            $this->paccss->table('customer_place_origin')
                ->where('customerid', $customerId)
                ->update([
                    'city' => $data['place']['city'],
                    'province' => $data['place']['province'],
                ]);

            $this->paccss->table('customer_id_details')
                ->where('customerid', $customerId)
                ->update(['nationality' => $data['nationality']]);

            if (!empty($data['spouse'])) {
                $this->paccss->table('customer_spouse')
                    ->where('customerid', $customerId)
                    ->update([
                        'lastname' => $data['spouse']['lastname'],
                        'cp_number' => $data['spouse']['cp_number'],
                    ]);
            }

            $this->paccss->transCommit();
            
			return $customerId;
			
        } catch (\Exception $e) {
            $this->paccss->transRollback();
            return false;
        }
    }

	public function getBasicInfo($customerID){
		
		$str = "SELECT top 1 cp.firstName,cp.middleName,cp.lastName,cp.Suffix,cp.cp_number mobileNo
					,cp.bday birthDate,cp.marital_status civilStatus,cp.gender,cp.branch_id branchId
					,ap.age,po.province place_of_birth_province ,po.city place_of_birth_city
					,sp.firstname spouse_first_name,sp.lastname spouse_lastname, sp.cp_number spouse_mobile_no
				FROM customer_basic_profile cp
				LEFT JOIN customer_age_province ap ON cp.customerid = ap.customerid
				LEFT JOIN customer_place_origin po ON CP.customerid = PO.customerid
				LEFT JOIN customer_spouse sp ON CP.customerid = sp.customerid
				WHERE cp.CustomerID = ?";
		
		$query = $paccss->query($str,[$customerID]);
		
		$result = $query->getRow();
		
		return $result;
	}
	
	public function getPersonalInfo($customerID){
		
		//FirstName,MiddleName,LastName,Suffix,Alias,MobileNbr,Gender,Bdate,age,
		// Province,City,Nationality,CivilStatus,SpouseName,SpouseMobNumber
		$str = "SELECT top 1 cp.FirstName,cp.MiddleName,cp.LastName,cp.Suffix,RIGHT(cp.cp_number,10) MobileNbr
					,RIGHT(cp.cp_number,10) mobileNo
					,cp.bday Bdate,cp.marital_status CivilStatus,cp.Gender,cp.branch_id branchId
					,ap.age,po.Province ,po.City
					,sp.lastname SpouseName, sp.cp_number SpouseMobNumber
					,cp.email emailAdd,cop.sec_cp mobileNoAlt,CID.Nationality,CID.id_type IdType,cid.id_no IdNo
					,creditHistory,household_size,
					(
						SELECT reference1_name Ref1Name,reference1_relation Ref1Relationship,ref1_cp Ref1Mobile,
						ref1_provins Ref1Province,ref1_city Ref1City,ref1_brgy Ref1Barangay,
						reference2_name Ref2Name,reference2_relation Ref2Relationship,ref2_cp Ref2Mobile,
						ref2_provins Ref2Province,ref2_city Ref2City,ref2_brgy Ref2Barangay,
						reference3_name Ref3Name,reference3_relation Ref3Relationship,ref3_cp Ref3Mobile,
						ref3_provins Ref3Province,ref3_city Ref3City,ref3_brgy Ref3Barangay
					FROM customer_other_details co WHERE co.customerid = cp.customerid
					FOR JSON PATH, WITHOUT_ARRAY_WRAPPER
					) AS character_references,
					(
						SELECT top 1 cpk.province AS present_province,cpk.city AS present_city,
							cpk.barangay AS present_barangay,cpk.street AS present_street,cpk.house_no AS present_house_no,
							cpk.landmark AS present_landmark,cpk.CurAddrLat AS present_latitude,cpk.CurAddrLng AS present_longitude,
							ch.h_owned_by present_residential_type, ch.len_add present_years_residence
						FROM customer_place_kasalukuyan cpk
						LEFT JOIN customer_house ch ON cpk.customerid = ch.customerid
						WHERE cpk.customerid = cp.customerid
						FOR JSON PATH, WITHOUT_ARRAY_WRAPPER
					)present_address,
					(
						SELECT top 1 cpo.province AS permanent_province,cpo.city AS permanent_city,cpo.barangay AS permanent_barangay,
							cpo.street AS permanent_street,cpo.house_no AS permanent_house_no,cpo.landmark AS permanent_landmark,
							cpo.latitude AS permanent_latitude,cpo.longitude AS permanent_longitude
						FROM customer_place_other cpo
						WHERE cpo.customerid = cp.customerid
						FOR JSON PATH, WITHOUT_ARRAY_WRAPPER
					)as permanent_address,
					
					( SELECT cast(ce.amount as decimal) amount, ce.expense expense_id  FROM customer_expenses ce WHERE ce.customerid = cp.customerid FOR JSON PATH)as expenses,
					(select X.ProfilePic,X.ProofId from CustomerProfilePicture X,
					(SELECT MAX(profileId)profileId,CustomerId FROM CustomerProfilePicture P GROUP BY CustomerId)J
						WHERE X.profileId = J.profileId AND X.CustomerId = J.CustomerId
							and x.CustomerId = cp.customerid 
						FOR JSON PATH, WITHOUT_ARRAY_WRAPPER
					) AS customer_media
				FROM customer_basic_profile cp
				LEFT JOIN customer_age_province ap ON cp.customerid = ap.customerid
				LEFT JOIN customer_place_origin po ON CP.customerid = PO.customerid
				LEFT JOIN customer_spouse sp ON CP.customerid = sp.customerid
				LEFT JOIN customer_other_cp cop ON cp.customerid = cop.customerid
				LEFT JOIN customer_id_details cid ON CP.customerid = CID.customerid
				WHERE cp.CustomerID = ?";
		
		$query = $this->paccss->query($str,[$customerID]);
		
		$result = $query->getRow();
		
		
		if (!empty($result->creditHistory) && isset($result->household_size)) {
			$result->creditHistory = json_decode($result->creditHistory, true) ?? [];
		} else {
			$result->creditHistory = [];
		}
		
		/*	
		if ($result !== null && isset($result->creditHistory)) {
			if ($result->creditHistory != null) {
				$result->creditHistory = json_decode($result->creditHistory, true);
			}
		} else {
			$result->creditHistory  = [];
		}
		
		$result->character_references = json_decode($result->character_references,true);
		$result->present_address = json_decode($result->present_address,true);
		$result->permanent_address = json_decode($result->permanent_address,true);
		$result->customer_media = json_decode($result->customer_media,true);
		$result->household_size = json_decode($result->household_size,true);
		$result->expenses = json_decode($result->expenses,true);
		*/
		$result->character_references = isset($result->character_references) ? json_decode($result->character_references, true) : [];
		$result->present_address = isset($result->present_address) ? json_decode($result->present_address, true) : [];
		$result->permanent_address = isset($result->permanent_address) ? json_decode($result->permanent_address, true) : [];
		$result->customer_media = isset($result->customer_media) ? json_decode($result->customer_media, true) : [];
		$result->household_size = isset($result->household_size) ? json_decode($result->household_size, true) : [];
		$result->expenses = isset($result->expenses) ? json_decode($result->expenses, true) : [];		
		
		return $result;
	}	

    public function insert_address_details($data)
    {
		
		$permanent = (
			$data['isSameAddress'] === true ||
			$data['isSameAddress'] === 1 ||
			$data['isSameAddress'] === 'true'
		) ? 1 : 2;
		
        // Set the 'perm' fields to 'pre' fields if the same address is checked
        if ($data['isSameAddress'] == "true") {
            $data['permProv'] = $data['provincePre'];
            $data['permCity'] = $data['cityPre'];
            $data['permBrgy'] = $data['barangayPre'];
            $data['permHouseNo'] = $data['house_noPre'];
            $data['permStreet'] = $data['streetPre'];
            $data['permLandmark'] = $data['landmarkPre'];
            $data['permLng'] = $data['CurAddrLang'];
            $data['permLat'] = $data['CurAddrLat'];
        }

        $this->db->transStart();

        // Queries to run
        $phoneQuery = "MERGE INTO customer_other_cp AS target
                        USING (VALUES (?, ?)) AS source(customerid, sec_cp)
                        ON target.customerid = source.customerid
                        WHEN MATCHED THEN
                            UPDATE SET sec_cp = source.sec_cp
                        WHEN NOT MATCHED THEN
                            INSERT (customerid, sec_cp) VALUES (source.customerid, source.sec_cp);";

        $basicProfileQuery = "UPDATE customer_basic_profile 
                              SET province = ?, city = ?, barangay = ?, street = ?, house_no = ?, landmark = ?, email = ?,
								CurAddrLat = ?, CurAddrLng = ?, kmatulog = ?
                              WHERE customerid = ?";

        $presentAddQuery = "MERGE INTO customer_place_kasalukuyan AS target
                            USING (VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)) AS source(customerid, province, city, barangay, street, house_no, landmark, CurAddrLat, CurAddrLng)
                            ON target.customerid = source.customerid
                            WHEN MATCHED THEN
                                UPDATE SET province = source.province, city = source.city, barangay = source.barangay, street = source.street, house_no = source.house_no, landmark = source.landmark, CurAddrLat = source.CurAddrLat, CurAddrLng = source.CurAddrLng
                            WHEN NOT MATCHED THEN
                                INSERT (customerid, province, city, barangay, street, house_no, landmark, CurAddrLat, CurAddrLng)
                                VALUES (source.customerid, source.province, source.city, source.barangay, source.street, source.house_no, source.landmark, source.CurAddrLat, source.CurAddrLng);";

        $permanentAddQuery = "MERGE INTO customer_place_other AS target
                              USING (VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)) AS source(customerid, province, city, barangay, street, house_no, landmark, latitude, longitude)
                              ON target.customerid = source.customerid
                              WHEN MATCHED THEN
                                  UPDATE SET province = source.province, city = source.city, barangay = source.barangay, street = source.street, house_no = source.house_no, landmark = source.landmark, latitude = source.latitude, longitude = source.longitude
                              WHEN NOT MATCHED THEN
                                  INSERT (customerid, province, city, barangay, street, house_no, landmark, latitude, longitude)
                                  VALUES (source.customerid, source.province, source.city, source.barangay, source.street, source.house_no, source.landmark, source.latitude, source.longitude);";

        $houseQuery = "MERGE INTO customer_house AS target
                       USING (VALUES (?, ?, ?)) AS source(customerid, h_owned_by, len_add)
                       ON target.customerid = source.customerid
                       WHEN MATCHED THEN
                           UPDATE SET h_owned_by = source.h_owned_by, len_add = source.len_add
                       WHEN NOT MATCHED THEN
                           INSERT (customerid, h_owned_by, len_add) VALUES (source.customerid, source.h_owned_by, source.len_add);";
						   
		if(!empty($data['sec_cp'])){
			$this->paccss->query($phoneQuery, [$data['customerid'], $data['sec_cp']]);			
		}
		
        $this->paccss->query($basicProfileQuery, [$data['provincePre'], $data['cityPre'], $data['barangayPre'], $data['streetPre'], $data['house_noPre'], $data['landmarkPre'], $data['emailAdd'],$data['CurAddrLat'], $data['CurAddrLang'], $permanent, $data['customerid']]);
		
        $this->paccss->query($presentAddQuery, [$data['customerid'], $data['provincePre'], $data['cityPre'], $data['barangayPre'], $data['streetPre'], $data['house_noPre'], $data['landmarkPre'], $data['CurAddrLat'], $data['CurAddrLang']]);
		
        $this->paccss->query($permanentAddQuery, [$data['customerid'], $data['permProv'], $data['permCity'], $data['permBrgy'], $data['permStreet'], $data['permHouseNo'], $data['permLandmark'], $data['permLat'], $data['permLng']]);
		
        $this->paccss->query($houseQuery, [$data['customerid'], $data['h_owned_byPre'], $data['len_add']]);

        $this->paccss->transComplete();

        if ($this->paccss->transStatus() === false) {
            return ['status' => 'ERROR', 'msg' => 'Error occurred while saving details.'];
        }

        return ['status' => 'SUCCESS', 'msg' => 'Successfully saved.', 'customerid' => $data['customerid']];
    }

	public function getAddressDetails($leadCode){
		
		$str = "SELECT top 1 cp.customerID,RIGHT(cp.cp_number,10) mobileNo,cp.email emailAdd,cop.sec_cp mobileNoAlt
					,creditHistory,household_size,
					(
						SELECT top 1 cpk.province AS present_province,cpk.city AS present_city,
							cpk.barangay AS present_barangay,cpk.street AS present_street,cpk.house_no AS present_house_no,
							cpk.landmark AS present_landmark,cpk.CurAddrLat AS present_latitude,cpk.CurAddrLng AS present_longitude,
							ch.h_owned_by present_residential_type, ch.len_add present_years_residence
						FROM customer_place_kasalukuyan cpk
						LEFT JOIN customer_house ch ON cpk.customerid = ch.customerid
						WHERE cpk.customerid = cp.customerid
						FOR JSON PATH, WITHOUT_ARRAY_WRAPPER
					)present_address,
					(
						SELECT top 1 cpo.province AS permanent_province,cpo.city AS permanent_city,cpo.barangay AS permanent_barangay,
							cpo.street AS permanent_street,cpo.house_no AS permanent_house_no,cpo.landmark AS permanent_landmark,
							cpo.latitude AS permanent_latitude,cpo.longitude AS permanent_longitude
						FROM customer_place_other cpo
						WHERE cpo.customerid = cp.customerid
						FOR JSON PATH, WITHOUT_ARRAY_WRAPPER
					)as permanent_address
				FROM customer_basic_profile cp
				INNER JOIN crf ON cp.customerid = crf.customerid_link
				LEFT JOIN customer_age_province ap ON cp.customerid = ap.customerid
				LEFT JOIN customer_place_origin po ON CP.customerid = PO.customerid
				LEFT JOIN customer_other_cp cop ON cp.customerid = cop.customerid
				WHERE crf.LeadId = ?;
			";
		
		$query = $this->paccss->query($str,[$leadCode]);
		
		$result = $query->getRow();
		$result->present_address = json_decode($result->present_address,true);
		$result->permanent_address = json_decode($result->permanent_address,true);	
		return $result;
	}


	public function insertUpdateCharacterReferences($data){
		
		$builder = $this->paccss->table('customer_other_details');
		$builder->select('customerid');
		$builder->where('customerid', $data['customerid']);
		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			
			$existingRecord = $query->getRow();
			$customerid = $existingRecord->customerid; 

			$builder->where('customerid', $data['customerid']);
			//$builder->set('DateUploaded', 'GETDATE()', false);
			$builder->update($data);
			
		}else{
			//$builder->set('DateUploaded', 'GETDATE()', false);
			$builder->insert($data);

		}		
		
		if ($this->paccss->affectedRows() > 0) {
			return ['status' => 'SUCCESS', 'msg' => 'Successfully saved.', 'customerid' => $data['customerid']];
		} else {
			$error = $this->paccss->error();
			return ['status' => 'ERROR', 'msg' => $error['message'], 'customerid' => $data['customerid']];

		}		
	}

	public function getCharacterReference($leadCode){
		
		$str = "SELECT top 1 cp.customerID,
				(
						SELECT reference1_name Ref1Name,reference1_relation Ref1Relationship,ref1_cp Ref1Mobile,
						ref1_provins Ref1Province,ref1_city Ref1City,ref1_brgy Ref1Barangay,
						reference2_name Ref2Name,reference2_relation Ref2Relationship,ref2_cp Ref2Mobile,
						ref2_provins Ref2Province,ref2_city Ref2City,ref2_brgy Ref2Barangay,
						reference3_name Ref3Name,reference3_relation Ref3Relationship,ref3_cp Ref3Mobile,
						ref3_provins Ref3Province,ref3_city Ref3City,ref3_brgy Ref3Barangay
					FROM customer_other_details co WHERE co.customerid = cp.customerid
					FOR JSON PATH, WITHOUT_ARRAY_WRAPPER
					) AS character_references
				FROM customer_basic_profile cp
				INNER JOIN crf ON cp.customerid = crf.customerid_link
				WHERE crf.LeadId = ?";
		
		$query = $this->paccss->query($str,[$leadCode]);
		
		$result = $query->getRow();
		$result->character_references = json_decode($result->character_references,true);
		
		return $result;
	}
	
	public function getFinancialInfo($leadCode){
		
		$str = "SELECT top 1 cp.customerID,(
					select top 1 cf.source_type as source_income,industry,mainsector as main_sector, cf.occupation, cf.company_name as employer_name
						,email_add as employer_email, pay_freq as income_frequency, netpay as monthly_net_income, yrs_biz_optn as business_year
						,province,city,barangay, strit as street, house as house_no, landmark, officeAddrLat as offAddLat, officeAddrLng as offAddLng
					from customer_financials cf
					where cf.customerid = cp.customerid
					FOR JSON PATH, WITHOUT_ARRAY_WRAPPER
					) AS financial_info
				FROM customer_basic_profile cp
				INNER JOIN crf ON cp.customerid = crf.customerid_link
				WHERE crf.LeadId = ?;";
		
		$query = $this->paccss->query($str,[$leadCode]);
		
		$result = $query->getRow();
		
		$result->financial_info = json_decode($result->financial_info,true);
		
		return $result;
	}


	public function saveFamilySize($customerID,$data){
				
		$builder = $this->paccss->table('customer_basic_profile');
		$builder->select('customerid');
		$builder->where('customerid', $customerID);
		
		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			 
			$builder->where('customerid', $customerID);
			$builder->update($data);
		}
		return ['status' => 'SUCCESS', 'msg' => 'Successfully saved!', 'customerid' => $customerID];
	}

	public function saveCreditHistory($customerID,$data){
				
		$builder = $this->paccss->table('customer_basic_profile');
		$builder->where('customerid', $customerID);
		
		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			
			$builder->where('customerid', $customerID);
			$builder->update($data);
			
		}
		return ['status' => 'SUCCESS', 'msg' => 'Successfully saved!', 'customerid' => $customerID];
	}
	
	
	public function saveCustomerDocuments($customerID, $data) {
		$builder = $this->paccss->table('customer_media_documents');

		$builder->select('Id');
		$builder->where('customerid', $customerID);
		$builder->where('DocumentType', $data['DocumentType']);
		
		// If it's a PRIMARY_ID or SECONDARY_ID, match by IdentityCardType as well
		if ($data['DocumentType'] == 'PRIMARY_ID' || $data['DocumentType'] == 'SECONDARY_ID') {
			$builder->where('IdentityCardType', $data['IdentityCardType']);
		}

		$query = $builder->get();

		// If the document already exists, perform an update
		if ($query->getNumRows() > 0) {
			$record = $query->getRow();
			$id = $record->Id;

			$builder->where('Id', $id);
			$builder->update($data);
								
		} else {
			$builder->insert($data);			
		}

		return ['status' => 'success','message' => 'Successfully saved!' , 'customerid' => $customerID];
	}
	
	public function saveCustomerIDDetails($customerID, $data) {
		//	//SELECT meron_id,id_type,id_no FROM customer_id_details
		$builder = $this->paccss->table('customer_id_details');

		$builder->select('customerid');
		$builder->where('customerid', $customerID);
		
		$query = $builder->get();

		// If the document already exists, perform an update
		if ($query->getNumRows() > 0) {
			$record = $query->getRow();
			$id = $record->customerid;
			
			unset($data['customerid']);

			$builder->where('customerid', $id);
			$builder->update($data);
								
		} else {
			$builder->insert($data);			
		}

		return ['status' => 'success','message' => 'Successfully saved!' , 'customerid' => $customerID];
	}	

	public function saveCustomerProfileChecker($customerID,$docType) {
		$builder = $this->paccss->table('CustomerProfilePicture_Checker');

		$builder->select('CustomerId');
		$builder->where('CustomerId', $customerID);
		
		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			$record = $query->getRow();
			$id = $record->CustomerId;

			$builder->where('CustomerId', $id);
			
			if($docType == 'ID'){
				
				$data = ['IsIDUploaded' => 1];
				
			}else if($docType == 'PICTURE') {
				$data = ['IsPictureUploaded' => 1];
			}
			$builder->update($data);
		} else {
			if($docType == 'ID'){
				$data = ['CustomerId' => $customerID, 'IsIDUploaded' => 1];
			}else if($docType == 'PICTURE') {
				$data = ['CustomerId' => $customerID, 'IsPictureUploaded' => 1];
			}

			$builder->insert($data);
		}

		return ['status' => 'SUCCESS', 'customerid' => $customerID];
	}
	
	public function saveCustomerProfile($customerID, $docType, $base64, $maker)
	{
		$builder = $this->paccss->table('CustomerProfilePicture');

		// Common data for both update and insert
		$data = [
			'UserId' => $maker,
		];

		// Add fields based on docType
		switch (strtoupper($docType)) {
			case 'ID':
				$data['ProofId'] = $base64;
				$data['IDStorage'] = 'DISK';
				break;

			case 'PICTURE':
				$data['ProfilePic'] = $base64;
				break;

			default:
				return ['status' => 'ERROR', 'message' => 'Invalid document type'];
		}

		// Check if the profile exists
		$existingProfile = $builder->select('profileId')
								   ->where('CustomerId', $customerID)
								   ->get()
								   ->getRow();

		if ($existingProfile) {
			// Update existing record
			$data['DateCreated'] = date('Y-m-d H:i:s'); // Current date-time for updates
			$builder->where('CustomerId', $customerID)
					->update($data);
		} else {
			// Insert new record
			$data['CustomerId'] = $customerID;
			$data['DateCreated'] = date('Y-m-d H:i:s'); // Current date-time for new inserts
			$builder->insert($data);
		}

		$this->saveCustomerProfileChecker($customerID,$docType);
		
		return ['status' => 'SUCCESS', 'customerId' => $customerID];
	}

	
	public function saveCrmStage($customerID,$data){
				
		$builder = $this->paccss->table('customer_crm_stages');
		$builder->select('RecID');
		$builder->where('CustomerID', $customerID);
		$builder->where('Action', 'CURRENT');
		
		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			
			$existingRecord = $query->getRow();
			$recID = $existingRecord->RecID;
			
			$builder->where('RecID', $recID);
			$builder->set('CreatedAt', 'GETDATE()', false);
			$builder->update($data);
			
		}else{
			$builder->set('CreatedAt', 'GETDATE()', false);
			$builder->insert($data);
		}
		return ['status' => 'SUCCESS', 'CustomerID' => $customerID];
	}	
	
	public function getCrmStage($mobile){
				
		$str = "SELECT CONCAT('onboarding/page',CASE WHEN Section >= 9 THEN 10 ELSE Section + 1 END)[page], 
					ccs.customerID, ccs.leadCode,ccs.mobile,ccs.agent,'CURRENT' [action], 
					CASE WHEN Section >= 9 THEN 10 ELSE Section + 1 END [section]
				FROM customer_crm_stages ccs
				INNER JOIN (
					SELECT MAX(RecID)RecID, Mobile FROM customer_crm_stages WHERE Action != 'CURRENT'
					GROUP BY Mobile
				)ls ON ccs.RecID = LS.RecID
				WHERE ccs.Mobile = ?";

		$query = $this->paccss->query($str, [$mobile]);

		if ($query) {
			$row = $query->getRow();

			return ['message' => 'success', 'data' => $row];
			
		} else {
			return ['message' => 'error'];
		}
	}
	
	public function countFinancialRecord($customerId)
	{
		$str = "SELECT COUNT(F.fin_id)recordCount
				FROM (
					select fin_id from customer_financials where customerid = ?
					union all
					select sfin_id from customer_spouse_financials where customerid = ?
				)F";


			$query = $this->paccss->query($str, [$customerId,$customerId]);

			// Check if the query returned any rows
			if ($query && $query->getNumRows() > 0) {
				$result = $query->getRow();
				return $result->recordCount ?? 0; // Return recordCount if available, otherwise 0
			}

			// No rows found
			return 0;
	}

	public function countProfilePic($customerId)
	{
		$str = "select count(1)recordCount from CustomerProfilePicture where customerid = ?";


			$query = $this->paccss->query($str, [$customerId]);

			// Check if the query returned any rows
			if ($query && $query->getNumRows() > 0) {
				$result = $query->getRow();
				return $result->recordCount ?? 0; // Return recordCount if available, otherwise 0
			}

			// No rows found
			return 0;
	}

	public function checkHouseholdSize($customerId)
	{
		$str = "select count(1)recordCount from customer_basic_profile where customerid = ? and household_size is not null";


			$query = $this->paccss->query($str, [$customerId]);

			// Check if the query returned any rows
			if ($query && $query->getNumRows() > 0) {
				$result = $query->getRow();
				return $result->recordCount ?? 0; // Return recordCount if available, otherwise 0
			}

			// No rows found
			return 0;
	}

	public function checkPresentAddress($customerId)
	{
		$str = "select count(1)recordCount from customer_place_kasalukuyan where customerid = ?";

		$query = $this->paccss->query($str, [$customerId]);

		// Check if the query returned any rows
		if ($query && $query->getNumRows() > 0) {
			$result = $query->getRow();
			return $result->recordCount ?? 0;
		}

		// No rows found
		return 0;
	}	

	public function checkPermanentAddress($customerId)
	{
		$str = "select count(1)recordCount from customer_place_other where customerid = ?";

		$query = $this->paccss->query($str, [$customerId]);

		// Check if the query returned any rows
		if ($query && $query->getNumRows() > 0) {
			$result = $query->getRow();
			return $result->recordCount ?? 0;
		}

		// No rows found
		return 0;
	}	

	public function checkCharacterReferences($customerId)
	{
		$str = "select count(1)recordCount from customer_other_details where customerid = ?";

		$query = $this->paccss->query($str, [$customerId]);

		// Check if the query returned any rows
		if ($query && $query->getNumRows() > 0) {
			$result = $query->getRow();
			return $result->recordCount ?? 0;
		}

		// No rows found
		return 0;
	}	
	
	public function checkCreditHistory($customerId)
	{
		$str = "select count(1)recordCount from customer_basic_profile where CreditHistory is null and customerid = ?";
	
		$query = $this->paccss->query($str, [$customerId]);

		// Check if the query returned any rows
		if ($query && $query->getNumRows() > 0) {
			$result = $query->getRow();
			return $result->recordCount ?? 0;
		}
		
		return 0;
	}
	
	public function getHouseholdProfile($leadCode){
		
		$str = "SELECT top 1 cp.customerID,creditHistory,household_size FROM customer_basic_profile cp
				INNER JOIN crf ON cp.customerid = crf.customerid_link
				WHERE crf.LeadId = ?;";
		
		$query = $this->paccss->query($str,[$leadCode]);
		
		$result = $query->getRow();

		$result->creditHistory = json_decode($result->creditHistory,true);
		$result->household_size = json_decode($result->household_size,true);

		return $result;
	}

	public function getCustomerMedia($leadCode){
		
		$str = "SELECT top 1 cp.customerID,
				(select X.ProfilePic,X.ProofId from CustomerProfilePicture X,
					(SELECT MAX(profileId)profileId,CustomerId FROM CustomerProfilePicture P GROUP BY CustomerId)J
						WHERE X.profileId = J.profileId AND X.CustomerId = J.CustomerId
							and x.CustomerId = cp.customerid 
						FOR JSON PATH, WITHOUT_ARRAY_WRAPPER
				) AS customer_media
				FROM customer_basic_profile cp
				INNER JOIN crf ON cp.customerid = crf.customerid_link
				WHERE crf.LeadId = ?;";
		
		$query = $this->paccss->query($str,[$leadCode]);
		
		$result = $query->getRow();

		$result->customer_media = json_decode($result->customer_media,true);

		return $result;
	}

	public function getCustomerProfile($leadCode){
		
		$str = "SELECT top 1 cp.customerID,
				(select X.ProfilePic,X.ProofId from CustomerProfilePicture X,
					(SELECT MAX(profileId)profileId,CustomerId FROM CustomerProfilePicture P GROUP BY CustomerId)J
						WHERE X.profileId = J.profileId AND X.CustomerId = J.CustomerId
							and x.CustomerId = cp.customerid 
						FOR JSON PATH, WITHOUT_ARRAY_WRAPPER
				) AS customer_media
				FROM customer_basic_profile cp
				INNER JOIN crf ON cp.customerid = crf.customerid_link
				WHERE crf.LeadId = ?;";
		
		$query = $this->paccss->query($str,[$leadCode]);
		
		$result = $query->getRow();
		
		return $result;
	}		
}
