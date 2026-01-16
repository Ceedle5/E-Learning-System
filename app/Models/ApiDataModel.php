<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\MessagingModel;
class ApiDataModel extends Model
{
	protected $db;
	protected $helper;
	protected $messagingModel;

    public function __construct(){
		$this->db = \Config\Database::connect();
		$this->messagingModel = new MessagingModel();
		helper('utility');
    }


	/**
     * Inserts a shared post record.
     *
     * @param string $sharer The agent code.
     * @param int $pid The page ID.
     * @return string JSON encoded string of operation result
     */
    public function insertSharedPost($sharer, $pid)
    {
        $data = [
            'AgentCode' => $sharer,
            'PageID' => $pid,
            'DateShared' => date("Y-m-d H:i:s")  // Use CodeIgniter's date helper if needed
        ];

        if ($this->insert($data)) {
            return [
                'message' => 'SUCCESS',
                'statusCode' => '2000'
            ];
        } else {
            return [
                'message' => 'FAILED TO INSERT',
                'statusCode' => '-1001'
            ];
        }
    }
	
	public function insertLeads($data, $sharer) {
		
		// Check if JSON decode was successful
		if (json_last_error() !== JSON_ERROR_NONE) {
			return [
				'message' => 'Invalid JSON data',
				'statusCode' => '400',
				'data' => []
			];
		}

		$result = [];
		$str = "CALL INSERT_LEADS_NL (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
					
			$param = [
				$data->{'firstName'},$data->{'middleName'},$data->{'lastName'},
						$data->{'mobileNo'},$data->{'facebook'},$data->{'houseNo'},$data->{'street'},
						$data->{'province'},$data->{'city'},$data->{'barangay'},$sharer,intval($data->{'adsId'}),
						floatval($data->{'latitude'}),floatval($data->{'longitude'}),$data->{'email'},
						$data->{'addressType'},$data->{'brand'},$data->{'model'},$data->{'preferredDateToBuy'},
						$data->{'preferredTime'},'AL',$data->{'branch'},1
			];

			$query = $this->db->query($str, $param);

			// Check if the query was successful
			if ($this->db->affectedRows() > 0) {
				 
				$result = ['message' => 'SUCCESS','statusCode' => '2000','data' => $query->getRow()];
			} else {
				$result = ['message' => 'ERROR','statusCode'=>'-1005'];	
			}
		
		return $result;
	}
	
	public function insertAgentSales($data, $sharer) {
		
		// Check if JSON decode was successful
		if (json_last_error() !== JSON_ERROR_NONE) {
			return [
				'message' => 'Invalid JSON data',
				'statusCode' => '400',
				'data' => []
			];
		}

		$result = [];
		$str = "CALL INSERT_AGENT_SALES(?,?,?,?,?,?,?,?,?,?)";
		
		$successCount = 0;
		$errorCount = 0;

		foreach ($data as $item) {
			$param = [
				$item->agentCode, 
				$item->branchName, 
				$item->customerName,
				$item->dateSold, 
				$item->invoiceNbr, 
				$item->modelName,
				$item->commissionAmount, 
				$item->datePaid,
				$item->leadCode,
				$item->companyCode,
			];

			$query = $this->db->query($str, $param);

			// Check if the query was successful
			if ($this->db->affectedRows() > 0) {
				$successCount++;
			} else {
				$errorCount++;
			}
		}

		// Check transaction status
		if ($this->db->transStatus() === FALSE) {
			$result = [
				'message' => 'Transaction failed',
				'statusCode' => '500',
				'data' => ['successful' => $successCount, 'error' => $errorCount]
			];
		} else {
			$result = [
				'message' => 'SUCCESS',
				'statusCode' => '2000',
				'data' => ['successful' => $successCount, 'error' => $errorCount]
			];
		}

		return $result;
	}

	public function listBanner()
    {
        // Build the query using Query Builder
        $builder = $this->db->table('banner');
        $builder->select('path, description, DATEDIFF(ValidUntil, CURDATE()) as remainingDays');
        $builder->where('CURDATE() <= ValidUntil');
        $builder->where('Promos', 'forObok');
        $builder->orderBy('Promos', 'ASC');

        $query = $builder->get();

        if ($query->getNumRows() === 0) {
            return [
                'message' => 'NO RECORD FOUND',
                'statusCode' => '-1005',
                'data' => []
            ];
        } else {
            return [
                'message' => 'SUCCESS',
                'statusCode' => '2000',
                'data' => $query->getResultArray() // Fetch data as an array
            ];
        }	
	}

	/**
     * Fetches all branches.
     *
     * @return string JSON encoded string of branch data
     */		
	public function listBranches()
    {
        $builder = $this->db->table('system_branches');
        $query = $builder->get(); // This retrieves all rows from 'system_branches'

        if ($query->getNumRows() === 0) {
            return [
                'message' => 'NO RECORD FOUND',
                'statusCode' => '-1005',
                'data' => []
            ];
        } else {
            return [
                'message' => 'SUCCESS',
                'statusCode' => '2000',
                'data' => $query->getResultArray() // Returns the result set as an associative array
            ];
        }
    }	

	/**
     * Fetches all provinces.
     *
     * @return string JSON encoded string of province data
     */	
    public function listProvinces()
    {
        $builder = $this->db->table('addr_province');
        $builder->select('StateID as id, StateDesc as name');
        $builder->orderBy('StateDesc', 'ASC');
        
        $query = $builder->get();

        if ($query->getNumRows() === 0) {
            return [
                'message' => 'NO RECORD FOUND',
                'statusCode' => '-1005',
                'data' => []
            ];
        } else {
            return [
                'message' => 'SUCCESS',
                'statusCode' => '2000',
                'data' => $query->getResultArray()
            ];
        }
    }

	/**
     * Fetches all cities.
     *
     * @return string JSON encoded string of city data
     */	
	public function listCities()
    {
        $builder = $this->db->table('addr_city');
        $builder->select('CityID as id, CityName as name, StateID as provinceId');
        $builder->where('CSB_CityID IS NOT NULL');
        $builder->orderBy('CityName', 'ASC');

        $query = $builder->get();

        if ($query->getNumRows() === 0) {
            return [
                'message' => 'NO RECORD FOUND',
                'statusCode' => '-1005',
                'data' => []
            ];
        } else {
            return [
                'message' => 'SUCCESS',
                'statusCode' => '2000',
                'data' => $query->getResultArray()
            ];
        }
    }
	
	/**
     * Fetches all barangays.
     *
     * @return string JSON encoded string of barangay data
     */
	public function listBarangays()
    {
        $builder = $this->db->table('addr_brgy');
        $builder->select('CityZipId as id, CASE WHEN SubMunicipality IS NOT NULL THEN CONCAT(zipcode, \' (\', SubMunicipality, \')\') ELSE zipcode END as name, city as cityId, zipDesc as provinceId');
        $builder->whereNotIn('CityZipId', [
            20133, 20134, 20135, 20136, 20137,
            20138, 20139, 20140, 20141, 20142,
            20143, 20144, 20145, 20146, 20147,
            20148, 20149, 20150, 20151, 20152
        ]);
        $builder->orderBy('zipcode');

        $query = $builder->get();

        if ($query->getNumRows() === 0) {
            return [
                'message' => 'NO RECORD FOUND',
                'statusCode' => '-1005',
                'data' => []
            ];
        } else {
            return [
                'message' => 'SUCCESS',
                'statusCode' => '2000',
                'data' => $query->getResultArray()
            ];
        }
    }

	/**
     * Fetches all leads based on inquiry date.
     *
     * @param string $startDate and endDate.
     * @return string JSON encoded string of leads data
     */
	public function listAllLeadsByDate($startDate,$endDate)
    {
        $str = "SELECT L.RecID id,L.leadCode,L.agentCode,CONCAT(O.FirstName,' ',O.MiddleName,' ',O.LastName)agentName,
					L.accountStatus,L.brand,L.model,L.inquiryDate
					,UPPER(L.FirstName)firstName,upper(L.MiddleName)middleName,upper(L.LastName)lastName
					,L.leadsAddress,L.barangay,L.city,L.province,L.dateSold,
					L.commission,L.isPaid,CASE Brand 
						WHEN 1 THEN 'HONDA'
						WHEN 2 THEN 'KAWASAKI'
						WHEN 3 THEN 'SUZUKI'
						WHEN 4 THEN 'YAMAHA'
						WHEN 6 THEN 'KTM'
						WHEN 8 THEN 'KYMCO'
						END brandName, M.modelName,CONCAT('63',RIGHT(L.MobileNumber,10))mobileNo
				FROM Leads L 
				LEFT JOIN agent O ON O.AgentCode = L.AgentCode 
				LEFT JOIN system_stock_models M on m.ModelID = L.model
				WHERE L.inquiryDate >= ? AND L.inquiryDate <= ?";
		
		$query = $this->db->query($str,array($startDate,$endDate));

        if ($query->getNumRows() === 0) {
            return [
                'message' => 'NO RECORD FOUND',
                'statusCode' => '-1005',
                'data' => []
            ];
        } else {
            return [
                'message' => 'SUCCESS',
                'statusCode' => '2000',
                'data' => $query->getResultArray()
            ];
        }
    }
	
	/**
     * Fetches all leads associated with a specific agent.
     *
     * @param string $sharer The agent's code.
     * @return string JSON encoded string of lead data
     */
	public function listAds($role)
    {
        $str = "SELECT recID,mimeType,path,message,datePosted,recCode,company,category,controller
					FROM (SELECT posts.*,l.bilang leads,right(RecCode,3)extFile,
									CASE WHEN posts.Category = 'ADS_FOR_DOR' THEN 'DorAds' ELSE 'inquiry' END Controller
								FROM posts
								LEFT JOIN (SELECT PageID,count(1)bilang FROM leads GROUP BY PageID)l
									ON posts.RecID = l.pageID
								ORDER BY DatePosted DESC LIMIT 100
					)J";
		
		$query = $this->db->query($str);

        if ($query->getNumRows() === 0) {
            return [
                'message' => 'NO RECORD FOUND',
                'statusCode' => '-1005',
                'data' => []
            ];
        } else {
            return [
                'message' => 'SUCCESS',
                'statusCode' => '2000',
                'data' => $query->getResultArray()
            ];
        }
    }
		
	/**
     * Fetches all leads associated with a specific agent.
     *
     * @param string $sharer The agent's code.
     * @return string JSON encoded string of lead data
     */
	public function listAgentLeads($sharer)
    {
        $builder = $this->db->table('leads L');
        $builder->select("L.RecID as id, L.leadCode, L.accountStatus, L.brand, L.model, 
						  DATE_FORMAT(L.InquiryDate,'%m/%d/%Y %h:%i %p') as inquiryDate,
                          UPPER(L.FirstName) as firstName, UPPER(L.MiddleName) as middleName, UPPER(L.LastName) as lastName, 
						  L.leadsAddress,L.dateSold,
                          L.commission, L.isPaid, 
                          CASE L.Brand 
                            WHEN 1 THEN 'HONDA'
                            WHEN 2 THEN 'KAWASAKI'
                            WHEN 3 THEN 'SUZUKI'
                            WHEN 4 THEN 'YAMAHA'
                            WHEN 6 THEN 'KTM'
                            WHEN 8 THEN 'KYMCO'
                            ELSE L.Brand
                          END as brandName, M.modelName, CONCAT('63', RIGHT(L.MobileNumber, 10)) as mobileNo");
        $builder->join('agent O', 'O.AgentCode = L.AgentCode', 'left');
        $builder->join('system_stock_models M', 'M.ModelID = L.model', 'left');
        $builder->where('L.AgentCode', $sharer);

        $query = $builder->get();

        if ($query->getNumRows() === 0) {
            return [
                'message' => 'NO RECORD FOUND',
                'statusCode' => '-1005',
                'data' => []
            ];
        } else {
            return [
                'message' => 'SUCCESS',
                'statusCode' => '2000',
                'data' => $query->getResultArray()
            ];
        }
    }
	
	/**
     * Fetches models.
     *
     * @return string JSON encoded string of model data
     */
    public function listModels()
    {
        $builder = $this->db->table('system_stock_models');
        $builder->select('BrandId as brand, ModelCode as code, ModelName as name');
        $builder->where('BrandId <=', 4);  // Using the where clause to filter the results

        $query = $builder->get();

        if ($query->getNumRows() === 0) {
            return [
                'message' => 'NO RECORD FOUND',
                'statusCode' => '-1005',
                'data' => []
            ];
        } else {
            return [
                'message' => 'SUCCESS',
                'statusCode' => '2000',
                'data' => $query->getResultArray()  // Fetch the results as an array
            ];
        }
    }	
	
	/**
     * Fetches statistics for leads related to a specific agent.
     *
     * @param string $sharer The agent's code.
     * @return string JSON encoded string of statistics
     */
    public function getStatistic($sharer)
    {
		$str = "SELECT IFNULL(FORMAT(COUNT(1),'###,###'),0) AS Leads, IFNULL(M.Sold,0) AS Sold, IFNULL(M.Commission,0) AS Commission
				FROM leads l
				CROSS JOIN (SELECT FORMAT(COUNT(1),'###,###') AS Sold, FORMAT(IFNULL(SUM(Commission),0),'###,###.##') AS Commission 
					FROM leads WHERE AccountStatus = 'Sold' AND AgentCode = ?) M
				WHERE l.AgentCode = ? GROUP BY IFNULL(M.Sold,0), IFNULL(M.Commission,0)";
		
		$query = $this->db->query($str,array($sharer,$sharer));

        if ($query->getNumRows() === 0) {
            return [
                'message' => 'NO RECORD FOUND',
                'statusCode' => '-1005',
                'data' => []
            ];
        } else {
            return [
                'message' => 'SUCCESS',
                'statusCode' => '2000',
                'data' => $query->getRowArray()  // Fetch the results as an array
            ];
        }
    }

	public function leaderboard()
    {
        $str = "SELECT 
				  a.agentCode, 
				  CONCAT(a.FirstName, ' ', a.middleName, ' ', a.LastName) AS agentName,
				  (SELECT COUNT(*) FROM leads l 
				   WHERE l.AgentCode = a.agentCode 
				   AND DATE_FORMAT(l.InquiryDate, '%Y-%m') = DATE_FORMAT(CURRENT_DATE(), '%Y-%m')) AS leads,
				  (SELECT COUNT(*) FROM leads l 
				   WHERE l.AgentCode = a.agentCode 
				   AND DATE_FORMAT(l.InquiryDate, '%Y-%m') = DATE_FORMAT(CURRENT_DATE(), '%Y-%m') 
				   AND l.AccountStatus = 'SOLD') AS sales
				FROM 
				  agent a
				ORDER BY sales, leads DESC
				LIMIT 10;";
		
		$query = $this->db->query($str);

        if ($query->getNumRows() === 0) {
            return [
                'message' => 'NO RECORD FOUND',
                'statusCode' => '-1005',
                'data' => []
            ];
        } else {
            return [
                'message' => 'SUCCESS',
                'statusCode' => '2000',
                'data' => $query->getRowArray()  // Fetch the results as an array
            ];
        }
    }	

}
