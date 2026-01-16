<?php

namespace App\Controllers\Settings;

use App\Controllers\BaseController;

class Branches extends BaseController
{
    protected $session;
    protected $db;
	protected $table = 'system_company_branches';

    public function __construct(){
        $this->db = \Config\Database::connect();
        $this->session = \Config\Services::session();
        $this->session->start();
    }

    public function index(){
        if(!$this->session->has('loggedIn')){
            $this->session->destroy();
            return redirect()->to(base_url('welcome'));
        }else{
            return view('settings/branches_view');
        }
    }

	public function save(){
		if (!$this->session->has('loggedIn')) {
           
		   $this->session->destroy();	
		   return redirect()->to(base_url('welcome'));
		   
        }else{
			$uid = $this->session->UserID;
			$data = $this->request->getJSON(true);
			$data['created_by'] = $uid;
			$result = $this->insertOrUpdate($data);
			return $this->response->setJSON($result);
		}
	}

	private function insertOrUpdate($data) {
		$builder = $this->db->table($this->table);
		$builder->select('id');
		$builder->where('code', $data['code']);
		
		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			$record = $query->getRow();
			$id = $record->id;
			
			$builder->where('id', $id);
			$builder->update($data);
		} else {
			$builder->insert($data);
			$id = $this->db->insertID();
		}
		return ['status' => 'SUCCESS', 'message' => 'Successfully saved!', 'id' => $id];
	}


	public function dropdown(){
		if (!$this->session->has('loggedIn')) {
           
		   $this->session->destroy();	
		   return redirect()->to(base_url('welcome'));
		   
        }else{
			$builder = $this->db->table($this->table);
			$builder->select('code,name');
			$builder->where('is_active',1);
			$builder->orderBy('name', 'ASC');
			$data = $builder->get()->getResultArray();
			
			return $this->response->setJSON($data);

		}			
	}
	
	public function dropdownByCompany(){
		if (!$this->session->has('loggedIn')) {
           
		   $this->session->destroy();	
		   return redirect()->to(base_url('welcome'));
		   
        }else{
			$data = $this->request->getJSON(true);
			$builder = $this->db->table($this->table);
			$builder->select('code,name');
			$builder->where('company_id',$data['company']);
			$builder->where('is_active',1);
			$builder->orderBy('name', 'ASC');
			$data = $builder->get()->getResultArray();
			
			return $this->response->setJSON($data);

		}			
	}	
	
	public function getDetail(){
		if (!$this->session->has('loggedIn')) {
           
		   $this->session->destroy();	
		   return redirect()->to(base_url('welcome'));
		   
        }else{
			$data = $this->request->getJSON(true);
			$builder = $this->db->table($this->table);
			$builder->where('id',$data['id']);
			$builder->orderBy('name', 'ASC');
			$data = $builder->get()->getResultArray();
			
			return $this->response->setJSON($data);
		}			
	}
	
	public function listAll(){
		
		if (!$this->session->has('loggedIn')) {
           
		   $this->session->destroy();	
		   return redirect()->to(base_url('welcome'));
		   
        }else{
		
			$builder = $this->db->table($this->table);
			$data = $builder->orderBy('name', 'ASC');
			$data = $builder->get()->getResultArray();
			
			return $this->response->setJSON($data);

		}			
	}
  
  
	public function listData()
    {
		$draw = $this->request->getPost('draw');
		$start = $this->request->getPost('start');
		$length = $this->request->getPost('length');
		$search = $this->request->getPost('search')['value'];
		$order = $this->request->getPost('order');
		$columns = $this->request->getPost('columns');
		$code = $this->request->getPost('code');

		$builder = $this->db->table('system_company_branches b');
		$builder->select('b.id,b.company_id,c.name as company_name,b.code,b.name,b.address,
			b.province,ap.name as province_name,b.city, ac.name as city_name,b.latitude,b.longitude');
		$builder->join('system_companies c', 'b.company_id = c.id', 'left');
		$builder->join('address_province ap', 'b.province = ap.code', 'left');
		$builder->join('address_city ac', 'b.city = ac.code', 'left');
		$builder->where('b.is_active', 1);
		
		if(!empty($code)){
			$builder->where('b.code', $code);
		}
		
		
		
		// Get total records before filtering
		$totalBuilder = clone $builder;
		$totalRecords = $totalBuilder->countAllResults(false);
		
		// Search filter (if provided)
		if (!empty($search)) {
			$builder->groupStart()
				->like('code', $search)
				->orLike('name', $search)
				->orLike('address', $search)
				->groupEnd();
		}
							
		// Order by (sorting)
		if (!empty($order)) {
			foreach ($order as $o) {
				$columnIndex = $o['column'];
				$columnName = $columns[$columnIndex]['data'];
				$direction = $o['dir'];
				$builder->orderBy($columnName, $direction);
			}
		}
		
		// Get total filtered records after applying search and filters
		$filteredBuilder = clone $builder;
		$filteredRecords = $filteredBuilder->countAllResults(false);
		
		// Pagination (limit and offset)
		if ($length != -1) {
			$builder->limit($length, $start);
		}

		$query = $builder->get();
		$result = $query->getResult();

		// To handle the response for DataTables, you would typically return the result like this:
		$response = [
			'draw' => intval($draw),
			'recordsTotal' => $totalRecords, // Total records before filtering
			'recordsFiltered' => $filteredRecords, // Total records after filtering
			'data' => $result
		];

		// Return the result as JSON
		return $this->response->setJSON($response);
    }
	
}    