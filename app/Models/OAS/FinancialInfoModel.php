<?php

namespace App\Models\OAS;

use CodeIgniter\Model;

class FinancialInfoModel extends Model
{

	protected $db;
	protected $paccss;
	protected $session;
	protected $helper;

	public function __construct()
	{
		$this->db = \Config\Database::connect();
		$this->paccss = \Config\Database::connect('paccss');
		$this->session = \Config\Services::session();
		helper('utility');
	}

	public function getIndustryDropdown()
	{
		$query = $this->paccss->query("SELECT ind_id id, industrydesc name FROM tblindustry WHERE flag = 'Y' ORDER BY industrydesc ASC");
		return $query->getResultArray();
	}

	public function getMainSectorDropdown($industry)
	{
		$query = $this->paccss->query("SELECT DISTINCT(main_sector_msts.msid) id, main_sector_msts.mainsectorDesc name
            FROM tblmainsector main_sector_msts
            INNER JOIN tblindustry_occupation_mapping ind_sector_msts
            ON ind_sector_msts.mainsectorid = main_sector_msts.msid
            WHERE main_sector_msts.flag = 'Y' AND ind_sector_msts.industryid = ?
            ORDER BY main_sector_msts.mainsectorDesc ASC", [$industry]);

		return $query->getResultArray();
	}

	public function getOccupationDropdown($industry, $mainSector)
	{
		$query = $this->paccss->query("SELECT DISTINCT occupation_msts.occupation_id id, occupation_msts.occupation_desc name
            FROM tbloccupation occupation_msts
            INNER JOIN tblindustry_occupation_mapping ind_ms_occ_msts
            ON ind_ms_occ_msts.occupationid = occupation_msts.occupation_id
            WHERE occupation_msts.flag = 'Y' AND ind_ms_occ_msts.industryid = ? AND ind_ms_occ_msts.mainsectorid = ?
            ORDER BY occupation_msts.occupation_desc ASC", [$industry, $mainSector]);

		return $query->getResultArray();
	}

	public function getFinancialQuestions($sourceType, $occupation)
	{
		$query = $this->paccss->query("SELECT
							fpt.field_name,fpt.field_label,itt.input_type,sft.category,sft.sql_script,
							sft.sql_param,sft.output_display,sft.data_type,fpt.sort_order,fpt.is_mandatory
						FROM
							tbl_field_param fpt
							INNER JOIN tbl_standard_fields sft ON sft.field_name = fpt.field_name
							INNER JOIN tbl_input_type itt ON itt.inp_id = sft.input_type
						WHERE
							fpt.source_type = ? AND
							fpt.occupation = ? AND
							fpt.flag = 'Y' AND
							sft.flag = 'Y' AND
							fpt.field_name NOT IN ('netpay', 'net_income')
						ORDER BY
							fpt.sort_order ASC", [$sourceType, $occupation]);

		return $query->getResultArray();
	}

	public function saveFinancialInfo($provider, $data, $finDetails, $maker)
	{
		$result = null;

		switch ($provider) {
			case 'P':
				// Handle customer financials
				$builder = $this->paccss->table('customer_financials');
				$builder->select('fin_id');
				$builder->where('customerid', $data['customerid']);
				$builder->where('occupation', $data['occupation']);
				$query = $builder->get();

				if ($query->getNumRows() > 0) {
					// Existing record - update
					$existingRecord = $query->getRow();
					$fin_id = $existingRecord->fin_id;

					$builder->where('customerid', $data['customerid']);
					$builder->where('occupation', $data['occupation']);
					$builder->update($data);

					$this->saveFinancialDetails(
						$finDetails,
						$fin_id,
						$provider,
						$data['customerid'],
						$data['source_type'],
						$data['occupation'],
						$maker
					);

					$result = $fin_id;
				} else {
					// New record - insert
					$builder->insert($data);
					$fin_id = $this->paccss->insertID();

					$this->saveFinancialDetails(
						$finDetails,
						$fin_id,
						$provider,
						$data['customerid'],
						$data['source_type'],
						$data['occupation'],
						$maker
					);

					$result = $fin_id;
				}
				break;

			case 'S':
				// Handle spouse financials
				$builder = $this->paccss->table('customer_spouse');
				$builder->select('spouseid');
				$builder->where('customerid', $data['customerid']);
				$query = $builder->get();

				if ($query->getNumRows() > 0) {
					$spouseRecord = $query->getRow();
					$spouseid = $spouseRecord->spouseid;

					$spouseData = array_merge(['spouseid' => $spouseid], $data);

					$builder = $this->paccss->table('customer_spouse_financials');
					$builder->select('sfin_id');
					$builder->where('customerid', $data['customerid']);
					$builder->where('occupation', $data['occupation']);
					$query = $builder->get();

					if ($query->getNumRows() > 0) {
						// Existing record - update
						$existingRecord = $query->getRow();
						$fin_id = $existingRecord->sfin_id;

						$builder->where('customerid', $data['customerid']);
						$builder->where('occupation', $data['occupation']);
						$builder->update($spouseData);

						$this->saveFinancialDetails(
							$finDetails,
							$fin_id,
							$provider,
							$data['customerid'],
							$data['source_type'],
							$data['occupation'],
							$maker
						);

						$result = $fin_id;
					} else {
						// New record - insert
						$builder->insert($spouseData);
						$fin_id = $this->paccss->insertID();

						$this->saveFinancialDetails(
							$finDetails,
							$fin_id,
							$provider,
							$data['customerid'],
							$data['source_type'],
							$data['occupation'],
							$maker
						);

						$result = $fin_id;
					}
				}
				break;
		}

		if ($result) {
			return ['status' => 'SUCCESS', 'msg' => 'Successfully saved!', 'data' => $result];
		} else {
			return ['status' => 'ERROR', 'msg' => 'No record found.'];
		}
	}


	public function saveFinancialDetails($data, $finId, $provider, $customerid, $sourceType, $occupation, $maker)
	{
		$builder = $this->paccss->table('customer_other_information');

		foreach ($data as $item) {
			$finData = [
				'princ_or_spouse' => $provider,
				'customer_id' => $customerid,
				'field_name' => $item->field_name,
				'field_value' => $item->field_value,
				'maker_id' => $maker,
				'source_type' => $sourceType,
				'occupation' => $occupation,
				'flag' => 'Y'
			];

			if ($provider == 'S') {
				$finData['sfin_id'] = $finId;
			} else {
				$finData['fin_id'] = $finId;
			}

			$builder->where('customer_id', $customerid);
			$builder->where('field_name', $item->field_name);
			$builder->where('fin_id', $finId);

			$query = $builder->get();

			if ($query->getNumRows() > 0) {
				// Update existing record
				$builder->where('customer_id', $customerid);
				$builder->where('field_name', $item->field_name);
				$builder->where('fin_id', $finId);
				$builder->set('makerdate', 'GETDATE()', false);
				$builder->update($finData);
			} else {
				// Insert new record
				$builder->set('makerdate', 'GETDATE()', false);
				$builder->insert($finData);
			}
		}
	}

	public function getLoanRequirements($customerID)
	{
		$query = $this->paccss->query("SELECT CF.fin_id finID,CF.customerID,'P' provider,t.inc_type_desc incomeSource,
						o.occupation_desc occupationName,
					(
						select soi.code,soi.name 
						from system_proof_of_income soi 
						where 
						CASE WHEN cf.source_type IN (1,6) THEN 'SE' 
							WHEN cf.source_type IN (2,3) THEN 'E' 
							WHEN cf.source_type = 4 THEN 'P'
							WHEN cf.source_type = 5 THEN 'R'
						END = soi.Category and soi.IsActive = 1
						FOR JSON PATH
					)proofOfIncome
				FROM customer_financials cf, tbloccupation o, tblincome_type t 
				where cf.occupation = o.occupation_id
				and cf.source_type = t.inc_type_id
				AND CF.customerid = ?

				UNION ALL

				SELECT CF.sfin_id finID,CF.customerID,'S' provider,t.inc_type_desc incomeSource,o.occupation_desc occupationName,
					(
						select soi.code,soi.name 
						from system_proof_of_income soi 
						where 
						CASE WHEN cf.source_type IN (1,6) THEN 'SE' 
							WHEN cf.source_type IN (2,3) THEN 'E' 
							WHEN cf.source_type = 4 THEN 'P'
							WHEN cf.source_type = 5 THEN 'R'
						END = soi.Category and soi.IsActive = 1
						FOR JSON PATH
					)proofOfIncome
				FROM customer_spouse_financials cf, tbloccupation o , tblincome_type t 
				where cf.occupation = o.occupation_id
				and cf.source_type = t.inc_type_id
				AND CF.customerid = ?", [$customerID, $customerID]);

		return $query->getResultArray();
	}

	public function loadFinancialDetails($customerId, $financialId, $provider)
	{
		$queryStr = "";
		$queryParams = [$customerId, $financialId];

		switch ($provider) {
			case 'P':
				$queryStr = "SELECT fin_id AS financial_id, source_type, industry, mainsector, occupation, company_name, email_add, pay_freq, netpay, yrs_biz_optn, region, province, city, barangay, strit, house, OfficeAddrLat, OfficeAddrLng, landmark FROM customer_financials WHERE customerid = ? AND fin_id = ?";
				break;
			case 'S':
				$queryStr = "SELECT sfin_id AS financial_id, source_type, industry, mainsector, occupation, company_name, email_add, pay_freq, netpay, yrs_biz_optn, region, province, city, barangay, strit, house, OfficeAddrLat, OfficeAddrLng, landmark FROM customer_spouse_financials WHERE customerid = ? AND sfin_id = ?";
				break;
		}

		if ($queryStr !== "") {
			$query = $this->paccss->query($queryStr, $queryParams);
			$result = $query->getRowArray();

			if ($result) {
				return ['status' => true, 'msg' => 'success', 'data' => $result];
			} else {
				return ['status' => false, 'msg' => 'No record found.'];
			}
		}

		return ['status' => false, 'msg' => 'Invalid provider type.'];
	}

	public function loadFinancialLists($customerId, $leadCode)
	{
		$this->paccss->query("UPDATE CRF SET CurrentStage = 'forms/Page5' WHERE customerid_link = ?", [$customerId]);

		$query = $this->paccss->query("SELECT financial_trns.fin_id AS financial_id, 'P' AS income_provider, financial_trns.occupation, occupation_msts.occupation_desc
            FROM customer_financials financial_trns
            INNER JOIN tbloccupation occupation_msts
            ON occupation_msts.occupation_id = financial_trns.occupation
            WHERE financial_trns.customerid = ?
            UNION ALL
            SELECT financial_trns.sfin_id AS financial_id, 'S' AS income_provider, financial_trns.occupation, occupation_msts.occupation_desc
            FROM customer_spouse_financials financial_trns
            INNER JOIN tbloccupation occupation_msts
            ON occupation_msts.occupation_id = financial_trns.occupation
            WHERE financial_trns.customerid = ?", [$customerId, $customerId]);

		$result = $query->getResultArray();

		if ($result) {
			$htmlRes = '';
			foreach ($result as $row) {
				$providerDesc = $row['income_provider'] == 'P' ? '(Principal Borrower)' : '(Spouse)';
				$htmlRes .= "<div class='font-bold'><i class='fa fa-search cursor-pointer' onclick=\"load_financial_dtls('{$row['financial_id']}', '{$row['income_provider']}');\"></i>&nbsp;&nbsp;<i class='fa fa-trash cursor-pointer' onclick=\"deleteLivelihoodProof('{$row['financial_id']}', '{$row['income_provider']}');\" title='Remove Financial Detail'></i>&nbsp;&nbsp;{$row['occupation_desc']} {$providerDesc}</div>";
			}
			return ['status' => true, 'msg' => 'success', 'html' => $htmlRes];
		}

		return ['status' => false, 'msg' => 'No Record Found.'];
	}

	public function deleteFinancialDetails($customerId, $financialId, $provider)
	{
		$this->paccss->transStart();

		switch ($provider) {
			case 'P':
				$this->paccss->query("DELETE FROM customer_financials WHERE customerid = ? AND fin_id = ?", [$customerId, $financialId]);
				break;
			case 'S':
				$this->paccss->query("DELETE FROM customer_spouse_financials WHERE customerid = ? AND sfin_id = ?", [$customerId, $financialId]);
				break;
			default:
				return ['status' => false, 'msg' => 'Invalid provider.'];
		}

		$this->paccss->query("DELETE FROM customer_other_information WHERE customer_id = ? AND (fin_id = ? OR sfin_id = ?)", [$customerId, $financialId, $financialId]);

		$this->paccss->transComplete();

		if ($this->paccss->transStatus() === false) {
			return ['status' => false, 'msg' => 'Error occurred on request.'];
		}

		return ['status' => true, 'msg' => 'Financial details deleted successfully.'];
	}

	public function getFinancialQuery($provider)
	{
		switch ($provider) {
			case 'P':
				return "SELECT TOP 1 source_type, occupation, customerid FROM customer_financials WHERE fin_id = ?";
			case 'S':
				return "SELECT TOP 1 source_type, occupation, customerid FROM customer_spouse_financials WHERE sfin_id = ?";
			default:
				return '';
		}
	}

	public function getFinancialDetailsByCustomerId($customerId, $provider = 'P')
	{
		$queryStr = $this->getFinancialQuery($provider);

		if ($queryStr) {
			$query = $this->paccss->query($queryStr, [$customerId]);

			if ($query->getNumRows() > 0) {
				$financialDetails = $query->getRowArray();
				return [
					'status' => true,
					'msg' => 'success',
					'fin_id' => $financialDetails['fin_id'],
					'source_type' => $financialDetails['source_type'],
					'occupation' => $financialDetails['occupation']
				];
			} else {
				return ['status' => false, 'msg' => 'No financial record found.'];
			}
		}

		return ['status' => false, 'msg' => 'Error occurred on request. Try again.'];
	}

	public function otherInfoExists($customerId, $provider, $fieldName)
	{
		$queryStr = "SELECT oth_id FROM customer_other_information 
                     WHERE customer_id = ? AND princ_or_spouse = ? AND field_name = ?";
		$query = $this->paccss->query($queryStr, [$customerId, $provider, $fieldName]);

		return $query->getNumRows() > 0;
	}

	public function workReferenceExists($customerId)
	{
		$queryStr = "SELECT id FROM workReferenceTrns WHERE customer_id = ?";
		$query = $this->paccss->query($queryStr, [$customerId]);

		return $query->getNumRows() > 0;
	}

	public function hasPrincipalBorrower($customerId)
	{
		$queryStr = "SELECT fin_id FROM customer_financials WHERE customerid = ?";
		$query = $this->paccss->query($queryStr, [$customerId]);

		return $query->getNumRows() > 0;
	}

	public function getInquirySourceType($leadCode)
	{
		$query = $this->paccss->query(
			"SELECT TOP 1 LeadCode, IncomeSource 
             FROM paccss_portal_cflic_uat.dbo.InquiryForm WHERE LeadCode = ?",
			[$leadCode]
		);

		if ($query->getNumRows() > 0) {
			$record = $query->getRowArray();
			return $record['IncomeSource'];
		}

		return '';
	}

	private function questionsQuery()
	{
		return "SELECT fpt.field_name, fpt.field_label, itt.input_type, sft.category, sft.sql_script, 
                sft.sql_param, sft.output_display, sft.data_type, fpt.sort_order, fpt.is_mandatory
                FROM field_param_tbl fpt
                INNER JOIN standard_fields_tbl sft ON sft.field_name = fpt.field_name
                INNER JOIN input_type_tbl itt ON itt.inp_id = sft.input_type
                WHERE fpt.source_type = ? AND fpt.occupation = ? AND fpt.flag = 'Y' 
                AND sft.flag = 'Y' AND fpt.field_name NOT IN ('netpay', 'net_income')
                ORDER BY fpt.sort_order ASC";
	}

	public function getQuestionsDetails($sourceType, $occupation)
	{
		$queryStr = $this->questionsQuery();
		$query = $this->paccss->query($queryStr, [$sourceType, $occupation]);

		$resultArray = [];

		if ($query->getNumRows() > 0) {
			foreach ($query->getResultArray() as $row) {
				$resultArray[$row['field_name']] = ['is_mandatory' => $row['is_mandatory']];
			}
		}

		return $resultArray;
	}

	// Load customer financial details
	public function getFinancialDetailByCustomerId($customerId, $provider = 'P')
	{


		if ($provider === 'P') {
			$query = "SELECT TOP 1 fin_id AS fin_id, source_type, occupation, customerid 
                      FROM customer_financials WHERE customerid = ?";
		} else {
			$query = "SELECT TOP 1 sfin_id AS fin_id, source_type, occupation, customerid 
                      FROM customer_spouse_financials WHERE customerid = ?";
		}

		$result = $this->paccss->query($query, [$customerId]);
		return $result->getRowArray();
	}

	public function saveProofOfIncome($data)
	{
		$builder = $this->paccss->table('customer_financials_proof');

		$builder->select('finid');
		$builder->where('customerid', $data['customerid']);
		$builder->where('finid', $data['finid']);
		$builder->where('ProofType', $data['ProofType']);

		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			$record = $query->getRow();
			$finid = $record->finid;

			$builder->where('customerid', $data['customerid']);
			$builder->where('finid', $data['finid']);
			$builder->where('ProofType', $data['ProofType']);
			$builder->set('makerdate', 'GETDATE()', false);

			unset($data['finid']);
			unset($data['customerid']);
			unset($data['ProofType']);

			$builder->update($data);
		} else {
			$builder->set('makerdate', 'GETDATE()', false);
			$builder->insert($data);
		}

		return ['status' => 'SUCCESS'];
	}

	public function saveExpense($data)
	{
		// Ensure the table name is specified
		$builder = $this->paccss->table('customer_expenses');

		// Check if the record already exists
		$builder->select('exp_id');
		$builder->where('customerid', $data['customerid']);
		$builder->where('expense', $data['expense']);

		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			// Record exists, update it
			$record = $query->getRow();
			$exp_id = $record->exp_id;

			$builder->where('exp_id', $exp_id);
			$builder->set('makerdate', 'GETDATE()', false);
			$builder->update([
				'amount' => $data['amount'],
				'maker'  => $data['maker']
			]);
		} else {
			$builder->set('makerdate', 'GETDATE()', false);
			$builder->insert($data);
		}

		return [
			'status'  => 'success',
			'message' => 'Successfully saved!',
			'expense' => $data['expense']
		];
	}


	///************ */ This is the updated *******///

	public function getIncomeSources($customerId, $start, $length, $search)
	{
		// Force integers (VERY IMPORTANT for OFFSET/FETCH)
		$start  = intval($start);
		$length = intval($length);

		$baseSQL = "
        SELECT *
        FROM (
            SELECT 
                cf.fin_id AS id,
                'Principal' AS provider,
                it.inc_type_desc AS incomeSource,
                o.occupation_desc AS occupation,
                cf.job_description AS mainSector,
                '' AS industry,
                '' AS employerName,
                '' AS emailAddress
            FROM customer_financials cf
            LEFT JOIN tblincome_type it ON cf.source_type = it.inc_type_id
            LEFT JOIN tbloccupation o ON cf.occupation = o.occupation_id
            WHERE cf.customerid = :customerId:

            UNION ALL

            SELECT 
                cf.sfin_id AS id,
                'Spouse' AS provider,
                it.inc_type_desc AS incomeSource,
                o.occupation_desc AS occupation,
                cf.job_description AS mainSector,
                '' AS industry,
                '' AS employerName,
                '' AS emailAddress
            FROM customer_spouse_financials cf
            LEFT JOIN tblincome_type it ON cf.source_type = it.inc_type_id
            LEFT JOIN tbloccupation o ON cf.occupation = o.occupation_id
            WHERE cf.customerid = :customerId:
        ) AS t
    ";

		// Search filter
		$whereSQL = "";
		if ($search != "") {
			$whereSQL = " WHERE 
            t.provider LIKE :search:
            OR t.incomeSource LIKE :search:
            OR t.occupation LIKE :search:
        ";
		}

		// Count filtered rows
		$countQuery = "SELECT COUNT(*) AS total FROM ($baseSQL $whereSQL) AS x";

		$totalFiltered = $this->paccss->query($countQuery, [
			'customerId' => $customerId,
			'search'     => "%$search%"
		])->getRow()->total;

		// Main data query with OFFSET/FETCH (must be INTEGER, not parameter)
		$dataQuery = $baseSQL . $whereSQL . " 
        ORDER BY provider
        OFFSET $start ROWS FETCH NEXT $length ROWS ONLY
    ";

		$data = $this->paccss->query($dataQuery, [
			'customerId' => $customerId,
			'search'     => "%$search%"
		])->getResultArray();

		return [
			'data'          => $data,
			'totalFiltered' => $totalFiltered
		];
	}


	public function getTotalRecords()
	{
		$customerId = 2;

		$sql = "
            SELECT COUNT(*) AS total FROM (
                SELECT fin_id FROM customer_financials WHERE customerid = :customerId:
                UNION ALL
                SELECT sfin_id FROM customer_spouse_financials WHERE customerid = :customerId:
            ) AS x
        ";

		return $this->paccss->query($sql, ['customerId' => $customerId])
			->getRow()->total;
	}



	public function getIncomeDetailsByCustomerId($customerId, $provider)
	{
		if ($provider === 'Principal') {
			$sql = "
            SELECT 
                cf.fin_id AS id, 'Principal' AS provider, cf.customerid, cf.source_type, cf.industry, cf.mainsector, cf.subsector,
                cf.occupation, cf.company_name, cf.email_add, cf.pay_freq, cf.netpay, cf.gross_pay, cf.months_w_comp, cf.province,
                cf.city, cf.barangay, cf.house, cf.strit, cf.landmark, cf.OfficeAddrLat, cf.OfficeAddrLng, cf.OfficeAddressDistance,
                cf.ResourcePerson, cf.job_description, cf.place_work, cf.ofis_phone, cf.company_ind, cf.biz_nature, cf.emp_type,
                cf.contrak_xpiry, cf.o_benefit, cf.pmt_mode, cf.yrs_biz_optn, cf.employi_count, cf.sideline, cf.wProof, cf.CompanyFloor,
                cf.PersonalPersonel, cf.WorkDepartment, cf.TenureOfWork, cf.WhySixMonthOfWork, cf.WhySixMonthOfWorkOthers, cf.TenureOfPreviousWork
            FROM customer_financials cf
            WHERE cf.customerid = :customerId:
        ";
		} else {
			$sql = "
            SELECT cf.sfin_id AS id,'Spouse' AS provider, cf.customerid, cf.spouseid, cf.source_type, cf.industry, cf.mainsector,
                cf.subsector, cf.occupation, cf.company_name, NULL AS email_add, cf.pay_freq, cf.netpay, cf.gross_pay, cf.months_w_comp,
                cf.province, cf.city, cf.barangay, cf.house, cf.strit, cf.landmark, cf.OfficeAddrLat, cf.OfficeAddrLng, cf.OfficeAddressDistance,
                cf.ResourcePerson, cf.job_description, cf.place_work, cf.ofis_phone, cf.company_ind, cf.biz_nature, cf.emp_type,
                cf.contrak_xpiry, cf.o_benefit, cf.pmt_mode, cf.yrs_biz_optn, cf.employi_count, cf.sideline, cf.wProof,
                cf.CompanyFloor, cf.PersonalPersonel, cf.WorkDepartment, cf.TenureOfWork, cf.WhySixMonthOfWork,
                cf.WhySixMonthOfWorkOthers, cf.TenureOfPreviousWork
            FROM customer_spouse_financials cf
            WHERE cf.customerid = :customerId:
        ";
		}
		return $this->paccss->query($sql, ['customerId' => $customerId])->getRowArray();
	}


	public function getFinancialRecords($customerID)
	{
		$builder = $this->paccss->table('customer_financials cf');
		$builder->select('cf.fin_id, cf.customerid, cf.company_name, cf.email_add, 
                     cf.source_type, cf.industry, cf.mainsector, cf.occupation,
                     cf.pay_freq, cf.netpay, cf.yrs_biz_optn, cf.province, cf.city, 
                     cf.barangay, cf.house, cf.strit, cf.landmark, 
                     cf.officeAddrLat, cf.officeAddrLng, cf.resourcePerson,
                     st.description as source_name,
                     ind.description as industry_name,
                     ms.description as sector_name,
                     occ.description as occupation_name');
		$builder->join('source_types st', 'st.id = cf.source_type', 'left');
		$builder->join('industries ind', 'ind.id = cf.industry', 'left');
		$builder->join('main_sectors ms', 'ms.id = cf.mainsector', 'left');
		$builder->join('occupations occ', 'occ.id = cf.occupation', 'left');
		$builder->where('cf.customerid', $customerID);
		$principalRecords = $builder->get()->getResultArray();

		foreach ($principalRecords as &$record) {
			$record['provider'] = 'P';
		}

		$builder = $this->paccss->table('customer_spouse_financials csf');
		$builder->select('csf.sfin_id as fin_id, csf.customerid, csf.company_name, 
                     csf.source_type, csf.industry, csf.mainsector, csf.occupation,
                     csf.pay_freq, csf.netpay, csf.yrs_biz_optn, csf.province, csf.city,
                     csf.barangay, csf.house, csf.strit, csf.landmark,
                     csf.officeAddrLat, csf.officeAddrLng, csf.resourcePerson,
                     st.description as source_name,
                     ind.description as industry_name,
                     ms.description as sector_name,
                     occ.description as occupation_name');
		$builder->join('source_types st', 'st.id = csf.source_type', 'left');
		$builder->join('industries ind', 'ind.id = csf.industry', 'left');
		$builder->join('main_sectors ms', 'ms.id = csf.mainsector', 'left');
		$builder->join('occupations occ', 'occ.id = csf.occupation', 'left');
		$builder->where('csf.customerid', $customerID);
		$spouseRecords = $builder->get()->getResultArray();

		foreach ($spouseRecords as &$record) {
			$record['provider'] = 'S';
		}

		$allRecords = array_merge($principalRecords, $spouseRecords);

		return ['status' => 'SUCCESS', 'data' => $allRecords];
	}
}
