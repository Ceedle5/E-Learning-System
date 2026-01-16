<?php

namespace App\Controllers\Settings;

use App\Controllers\BaseController;

class DatasetKeys extends BaseController
{
    protected $session;
    protected $db;
	protected $table = 'generic_keys';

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
            return view('settings/dataset_view');
        }
    }

	/**
		Insert ot update record	
	*/
	public function save() {
		if (!$this->session->has('loggedIn')) {
           
		   $this->session->destroy();	
		   return redirect()->to(base_url('welcome'));
		   
        }else{
			$uid = $this->session->get('UserID');

			$data = $this->request->getJSON(true);
			$data['created_by'] = $uid;
			$result = $this->insertOrUpdate($data);

			return $this->response->setJSON($result);
		}
	}
	
	/**
		Get list of Suppliers that will be used for dropdown	
	*/
 	public function dropdown(){
		if (!$this->session->has('loggedIn')) {
           
		   $this->session->destroy();	
		   return redirect()->to(base_url('welcome'));
		   
        }else{
			$builder = $this->db->table($this->table);
			$builder->select('code as id,name');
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
			$data = $builder->get()->getRow();
			
			return $this->response->setJSON($data);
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
  
	public function listData()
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
				$category = $this->request->getPost('category');  // Get the category filter

			$builder = $this->db->table($this->table);


			

			
			// Get total records before filtering
			$totalBuilder = clone $builder;
			$totalRecords = $totalBuilder->countAllResults(false);
			
            // Search filter (if provided)
			if (!empty($search)) {
				$builder->groupStart()
					->like('code', $search)
					->orLike('name', $search)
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