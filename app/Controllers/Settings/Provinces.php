<?php

namespace App\Controllers\Settings;

use App\Controllers\BaseController;

class Provinces extends BaseController
{
    protected $session;
    protected $db;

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
            return view('settings/company_view');
        }
    }

	public function save(){

		$uid = $this->session->UserID;
		$data = $this->request->getPost('data'); 

		if (is_string($data)) {
			$data = json_decode($data, true);
		}

		$data['created_by'] = $uid;
		
		$result = $this->insertOrUpdate($data);
		return $this->response->setJSON($result);

	}
 
	private function insertOrUpdate($data) {
		$builder = $this->db->table('address_province');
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
			$builder = $this->db->table('address_province');
			$builder->select('code,name,region');
			$builder->orderBy('name', 'ASC');
			$data = $builder->get()->getResultArray();
			
			return $this->response->setJSON($data);

		}			
	}
 
	public function getCountry(){
		$builder = $this->db->table('address_country');
		$builder->select('code,name');
		$builder->orderBy('name', 'ASC');
		$data = $builder->get()->getResultArray();
		
		return $this->response->setJSON($data);		
	} 
  
	public function listDatatables()
    {
        if (!$this->session->has('loggedIn')) {
            $this->session->destroy();
            return redirect()->to(base_url('welcome'));
        } else {

            $draw = $this->request->getPost('draw');
            $start = $this->request->getPost('start');
            $length = $this->request->getPost('length');
            $search = $this->request->getPost('search')['value'];
            $order = $this->request->getPost('order');
            $columns = $this->request->getPost('columns');

			$builder = $this->db->table('address_province');
			
			// Get total records before filtering
			$totalBuilder = clone $builder;
			$totalRecords = $totalBuilder->countAllResults(false);
			
            // Search filter (if provided)
			if (!empty($search)) {
				$builder->groupStart()
					->like('code', $search)
					->orLike('name', $search)
					->orLike('region', $search)
					->orLike('island', $search)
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
	
}    