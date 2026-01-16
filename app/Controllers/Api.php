<?php

namespace App\Controllers;

//use App\Controllers\BaseController;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\UsersModel;
use App\Models\SecurityModel;
use App\Models\AgentModel;
use App\Models\AgentSalesModel;
use App\Models\ApiDataModel;

class Api extends ResourceController
{
    protected $session;
    protected $usersModel;
    protected $db;
    public function __construct(){
        helper(['url', 'text']);
        $this->security = new SecurityModel();
		$this->agentModel = new AgentModel();
		$this->agentSalesModel = new AgentSalesModel();
		$this->src = new ApiDataModel();
    }

    public function index()
    {
        return $this->respond(['message' => 'WELCOME TO AGENT API'], 200);
    }

    public function processRequest()
    {
        $input = $this->request->getJSON();
		
		$appKey = !empty($input->appKey)? $input->appKey: "";
        
        if (!$appKey || $appKey != $this->security->getAppKey()) {
            return $this->failUnauthorized('INVALID APPKEY');
        }

        if ($this->request->getMethod() != 'post') {
            return $this->fail('Only POST requests are allowed', 405);
        }

        if (empty($input->action)) {
            return $this->fail('ACTION IS MANDATORY', 417);
        }

        $clientId = $this->security->getClientIdHeader();
        
        if ($this->security->getJti() != $clientId) {
            return $this->failUnauthorized('INVALID CLIENT_ID');
        }

        switch ($input->action) {
            case 'AUTHENTICATION':
                $uname = $input->username ?? '';
                $pass = $input->password ?? '';
                return $this->respond($this->security->appAuth($uname, $pass));
            case 'VERIFY_CLIENT_ID':
				$token = $this->security->getBearerToken();
				$isValid = $this->security->verifyToken($token);
				return $this->respond($isValid);
                //return $this->respond($this->data->getAllAds('EMPLOYEE'));
            default:
                $token = $this->security->getBearerToken();
                if (!$token) {
                    return $this->failUnauthorized('AUTHENTICATION REQUIRED');
                }
                
                $isValid = $this->security->verifyToken($token);
                $isSignatureValid = $this->security->verifySigner($token);

                if (!$isValid || !$isSignatureValid) {
                    return $this->failUnauthorized('INVALID TOKEN');
                }
				switch($input->action){
					
					case 'INSERT_LEADS':
						$sharer = $this->security->getAgentCode($token);
						return $this->respond($this->src->insertLeads($input->{"data"},$sharer));	
						
					case 'INSERT_AGENT_SALES':
						$sharer = $this->security->getAgentCode($token);
						return $this->respond($this->src->insertAgentSales($input->{"data"},$sharer));		
						
					case 'INSERT_SHARED_ADS':
						if(!empty($input["adsID"])){
							$sharer = $this->$security->getAgentCode($token);
							return $this->respondCreated($this->src->insertSharedPost($sharer, $input["adsID"]));
						} else {
							return $this->fail('EMPTY FIELDS', 417);
						}

					case 'GET_ADS':
						$role = $this->security->getRole($token);
						return $this->respond($this->src->listAds($role));
						
					case 'GET_STATISTICS':
						$code = $this->security->getAgentCode($token);
						return $this->respond($this->src->getStatistic($code));
						
					case 'GET_LEADERBOARD':
						$code = $this->security->getAgentCode($token);
						return $this->respond($this->src->leaderboard());					
					
					case 'GET_MY_AGENTS':	
						$sharer = $this->security->getAgentCode($token);
						return $this->respond($src->listOBOK($sharer));
					
					case 'GET_MY_LEADS':	
						$sharer = $this->security->getAgentCode($token);	
						return $this->respond($this->src->listAgentLeads($sharer));
						
					case 'GET_LEADS':	
						if(!empty($input->{"data"}->startDate) && !empty($input->{"data"}->endDate)){
							return $this->respond($this->src->listAllLeadsByDate($input->{"data"}->startDate, $input->{"data"}->endDate));
						} else {
							return $this->fail('EMPTY FIELDS', 417);
						}	

					case 'GET_STOCKS':
						return $this->respond($this->src->listModels());

					case 'GET_PROVINCES':	
						return $this->respond($this->src->listProvinces());

					case 'GET_CITIES':
						return $this->respond($this->src->listCities());

					case 'GET_BARANGAY':	
						return $this->respond($this->src->listBarangays());		

					case 'GET_BRANCHES':	
						return $this->respond($src->listBranches());	

					case 'GET_BANNERS':		
						return $this->respond($this->src->listBanner());				

					default:
						return $this->fail('INVALID ACTION', 401);
				}
				
        }
    }
    

}
