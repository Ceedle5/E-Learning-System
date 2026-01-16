<?php

namespace App\Models\OAS;

use CodeIgniter\Model;
use App\Services\Financial;
class UnitModel extends Model
{

	protected $db;
    protected $paccss;
	protected $helper;
	protected $financial;
	
    public function __construct(){
		$this->db = \Config\Database::connect();
		$this->paccss = \Config\Database::connect('paccss');
		$this->financial = new Financial();
		helper('utility');
    }

// Method to get brand based on unit type
    public function getBrand()
    {
        $query = "SELECT brandid id, brand_desc name FROM tblbrand WHERE flag = 'Y' AND brandid NOT IN (6,8,5,7) ORDER BY brand_desc;";


        $result = $this->paccss->query($query);
        return $result->getResultArray();
    }

    // Method to get models based on brand and unit type
    public function getModels($brand, $branch)
    {
            $query = "SELECT 
							TS.stockid AS id,
							TS.stockcode AS code,
							CASE 
								WHEN CHARINDEX(' - ', TS.stockname) > 0 THEN TS.stockname 
								ELSE CONCAT(TS.stockname, ' - ', TS.stockcode) 
							END AS name,
							CASE 
								WHEN SP.markUp = 0 THEN SP.cash_selling_price 
								ELSE FLOOR(SP.cash_selling_price * (1 + (SP.markUp / 100))) 
							END AS bip,
							PM.bank_rate
						FROM tblstocks TS
						INNER JOIN (
							SELECT MAX(price_id) AS price_id, branchid, modelid 
							FROM stock_price 
							GROUP BY branchid, modelid
						) J ON TS.stockid = J.modelid
						INNER JOIN stock_price SP ON SP.price_id = J.price_id
						INNER JOIN (
							SELECT MAX(matrix_id) AS matrix_id, branchid, modelid 
							FROM price_matrix 
							GROUP BY branchid, modelid
						) P ON SP.branchid = P.branchid AND SP.modelid = P.modelid
						INNER JOIN price_matrix PM 
							ON PM.matrix_id = P.matrix_id AND SP.branchid = PM.branchid AND SP.modelid = PM.modelid
						WHERE TS.flag = 'Y'
						  AND TS.stockname NOT LIKE '%REPOSS%'
						  AND TS.brand = ? 
						  AND SP.branchid = ?;
						";

        $result = $this->paccss->query($query, [$brand, $branch]);
        return $result->getResultArray();
    }
	
    public function getBranches($user)
    {
        $query = "SELECT obr.branchid id, obr.branch_code code, obr.branch_desc name,isnull(obr.low_risk_promo,0)low_risk_promo
					FROM tblbranch obr, BAMS_PROD.dbo.tblbranch mbr
					WHERE obr.flag = 'Y' AND LEN(obr.branch_code) = 5
					AND obr.branch_code NOT LIKE '%H001'
					and mbr.Oas_BranchId = obr.branchid
					and mbr.branchid in (
						select u.Branch from BAMS_PROD.dbo.tbluser u 
							where u.UserID = ?
						union all
						select bm.BranchId from BAMS_PROD.dbo.UserBranchMapping bm 
							where bm.IsActive = 1 and bm.UserId = ?
					)
					ORDER BY obr.branch_desc;";


        $result = $this->paccss->query($query,[$user,$user]);
        return $result->getResultArray();
    }
	
    public function getRebate()
    {
        $query = "SELECT rebateid id, rebatedesc name from rebates where rebateid <= 11";
		
        $result = $this->paccss->query($query);
        return $result->getResultArray();
    }	

    public function getPriorityLender($store)
    {
        $query = "select top 1 fb.company_id companyId,dm.bank_id branchCode 
				from tbllender_choices lc,
					financing_dealer_mapping dm, financing_branch fb
					where fb.bank_code = dm.bank_id
						and lc.f_lender = fb.company_id
						and lc.dealerid = dm.delaer_id
						and dm.flag = 'A'
						and dm.delaer_id = ?;";


        $result = $this->paccss->query($query,[$store]);
        return $result->getRow();
    }
	
    public function getTerms()
    {
        $query = "SELECT termid id, term name FROM term WHERE status = 'Y' ORDER BY term";

        $result = $this->paccss->query($query);
        return $result->getResultArray();
    }	
	
    public function getColors($model)
    {
        $query = "SELECT DISTINCT TRIM(O.SubitemID) AS id, ISNULL(C.colorDesc,O.SubitemID)name 
					FROM tblstocks S
					INNER JOIN BAMS_PROD.DBO.OutstandingInventory_Main O ON S.stockcode = O.InventoryID COLLATE SQL_Latin1_General_CP1_CI_AS
					LEFT JOIN tblcolor C ON O.SubitemID = C.colorCode COLLATE SQL_Latin1_General_CP1_CI_AS
					WHERE S.flag = 'Y'
						AND S.stockid = ?";

        $result = $this->paccss->query($query,[$model]);
        return $result->getResultArray();
    }
		
	public function saveUnitLoanDetails($data){
				
		$builder = $this->paccss->table('closed_sale');
		/*
		$builder->select('cs_id');
		$builder->where('loanAccountID', $data['loanAccountID']);

		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			
			$existingRecord = $query->getRow();
			$id = $existingRecord->cs_id;
						
			$builder->where('cs_id', $id);
			$builder->set('csale_date', 'GETDATE()', false);
			$builder->update($data);
			
			$result = $id;
			
		}else{
		*/	
			$builder->set('csale_date', 'GETDATE()', false);
			$builder->insert($data);
			
			$id = $this->paccss->insertID();
			
			$this->setLoanAccountId();
			$this->setForEndorsement($data['customer_id'],$id,$data['makerid']);
			$this->callNDIProcedure($data['customer_id']);
			
			
			$oasNbr = $this->getLoanAccountID($id);
			$keyid = sha1(md5($oasNbr));
			
			$result = $id;
		//}
	
		if ($result) {
			return ['status' => 'success', 'message' =>'Successfully saved!', 'data' => ['loanId' => $oasNbr, 'keyId' => $keyid]];
		} else {
			return ['status' => 'error', 'message' => 'No record found.'];
		}	
	}

	public function getLoanAccountID($id){
		
		$builder = $this->paccss->table('closed_sale');
		$builder->select('loanAccountID');
		$builder->where('cs_id', $id);
		
		$query = $builder->get();
		
		if ($query->getNumRows() > 0) {
			
			$row = $query->getRow();
			$oasNbr = $row->loanAccountID;
			
			return $oasNbr;
		}else{
			return '';
		}
		
	}
	public function setLoanAccountId()
	{
		$query = "UPDATE closed_sale SET loanAccountID = DBO.CHK_DIGIT(CAST(CONCAT('8', RIGHT(RTRIM('000000000' + ISNULL(CAST(cs_id AS NVARCHAR(9)), '')), 9)) AS NVARCHAR(12))),
	ntd_number = DBO.CHK_DIGIT(CAST(CONCAT('1', RIGHT(RTRIM('000000000' + ISNULL(CAST(cs_id AS NVARCHAR(9)), '')), 9)) AS NVARCHAR(12)))
WHERE LoanAccountId IS NULL;";

		$this->paccss->query($query);
	}

	public function callNDIProcedure($customerId)
	{
		$query = $this->paccss->query("EXEC GetNDIProcedure_CS ?", [$customerId]);
		$row = $query->getRow();
		
		if($row != null){
			$str = "select source_type,occupation,fin_id,'P' provider,province,city,wProof,netpay 
						from customer_financials where customerid = ?
					  union all
					  select source_type,occupation,sfin_id,'S' provider,province,city,wProof,netpay from customer_spouse_financials where customerid = ?";
			$sql = $this->paccss->query($str, [$customerId,$customerId]);
			
			$row2 = $sql->getResultArray();
			
			$totalNetPay = 0;
			$ndi = 0;
			$counter = 0;
			
			/*
			foreach($row2 as $item){
				$counter += 1;
				if ($item['wProof'] == 'Y') {
					$totalNetPay += $item['netpay'];
				} else {
					$sqlQuery = $this->paccss->query("EXEC GenerateFormula ?, ?, ?, ?, ?, ?, ?", [
						$item['province'],$item['city'],$item['source_type'],$item['occupation'],
						$customerId,$item['provider'],$item['fin_id']
					]);

					$row3 = $sqlQuery->getRow();
					$totalNetPay += $row3->netPAY;
				}				
			}
		
			// Calculate totalNetPay and ndi
			if ($counter > 0) {
				$totalNetPay = $totalNetPay;
			} else {
			*/	
				$totalNetPay = $row->NetPay;
			//}

			$ndi = floatval($totalNetPay) - floatval($row->ExpenseRef);
			/*
			$dpsp = (floatval($downpayment) / floatval($bip)) * 100;
			if ($dpsp < 15) {
				$maar = 1;
				$maa = floatval($ndi) * 1;
			} else {
				$maa = floatval($ndi);
			}
			*/
			
			// Update NDI in customer_ndi table
			$this->paccss->query("UPDATE customer_ndi SET ndi_amount = ? WHERE customerid = ?", [$ndi, $customerId]);

			return $ndi;		
		}
	}
		
	public function setForEndorsement($customerId,$csId,$maker){
				
		$builder = $this->paccss->table('tbldecision_for_verify');
		$builder->select('id');
		$builder->where('customerid', $customerId);
		$builder->where('cs_id', $csId);

		$query = $builder->get();
		
		$data = ['customerid' => $customerId, 'cs_id' => $csId, 'decision' => 1, 'maker' => $maker];
		
		if ($query->getNumRows() > 0) {
			
			$existingRecord = $query->getRow();
			$id = $existingRecord->id;
						
			//$builder->where('customer_id', $data['customer_id']);
			//$builder->set('makerdate', 'GETDATE()', false);
			//$builder->update($data);
			
			$result = $id;
			
		}else{
			
			$builder->set('makerdate', 'GETDATE()', false);
			$builder->insert($data);			
			$id = $this->paccss->insertID();	
			$result = $id;
		}
	
		if ($result) {
			return ['status' => 'SUCCESS', 'data' => $result];
		} else {
			return ['status' => 'ERROR', 'msg' => 'No record found.'];
		}	
	}	
	
	public function checkLowRiskBranch($store){
		$str =  "SELECT top 1 lr.bank_rate,lr.standard_rebate
				FROM tblbranch br, stock_price_low_risk lr
				WHERE br.branch_code = lr.branch_code AND br.branchid = ?";
		
		$query = $this->paccss->query($str, [$store]);
		
		return $query->getRow();
	}	
	
	public function getMonthlyAmo($json){
		
		//$json = json_decode($this->request->getPost('data'));
		
		$loanAmount = floatval($json->bip) - floatval($json->downpayment);
		$monthlyAmo = ceil(((floatval($loanAmount) * 
			(1 + (intval($json->termInMonths) * floatval($json->rate)/12/100)))/intval($json->termInMonths)));
		
		$newEMI = 0;
		$newRate = $json->rate;
		$rebate = $json->rebate;
		
		$lowRisk = $this->checkLowRiskBranch($json->store);
		
		if($lowRisk != null){
			
			if($json->qualified == 'Y' && intval($json->termInMonths) == 36){
				
				$newEMI = ceil(((floatval($loanAmount) * 
				(1 + (intval($json->termInMonths) * $lowRisk->bank_rate / 12 /100)))/intval($json->termInMonths)));
				
				if($loanAmount >= 60000){
					$rebate = $lowRisk->standard_rebate;
				}else{
					$rebate = 4;
				}
					
				$newRate = $lowRisk->bank_rate;
			}			
		}
		
		$array = array();
		array_push($array,-$loanAmount);
		
		$builder = $this->paccss->table('rebate_scheme');
		$builder->select('term_from,term_to,rebate_amt');
		$builder->where('rebateid',$json->rebate);
		$builder->where('term', $json->term);
		
		$query = $builder->get();
		
		// Low Risk
		if($lowRisk != null && $json->qualified == 'Y' && intval($json->termInMonths) == 36){
			
			if($loanAmount >= 60000){
				for ($i= 1 ; $i <= 36; $i++) {
					array_push($array,($newEMI - 500));
				}
			}else{
				for ($i= 1 ; $i <= 36; $i++) {
					array_push($array,($newEMI - 200));
				}
			}
			
		}
		// Regular
		elseif ($query->getNumRows() > 0) {			
			$row = $query->getRow();
			for ($i= intval($row->term_from) ; $i <= intval($row->term_to); $i++) {
				array_push($array,($monthlyAmo - floatval($row->rebate_amt)));
			}		
		}else{
		
			for ($i= 1 ; $i <= intval($json->termInMonths); $i++) {
				array_push($array,$monthlyAmo);
			}
		}
		
		$eir = round(($this->financial->IRR($array)) * 12 * 100,2);
		
		$data = ['status' => 'success', 'data' => ['monthlyAmo' => $monthlyAmo, 
					'eir' => $eir, 'loanAmount' => $loanAmount,'newMonthlyAmo' => $newEMI,'rebate' => $rebate, 'rate' =>$newRate]];
		
		return $data;
	}
	
}
