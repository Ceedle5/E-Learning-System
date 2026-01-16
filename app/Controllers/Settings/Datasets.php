<?php

namespace App\Controllers\Settings;

use App\Controllers\BaseController;

class Datasets extends BaseController
{
    protected $session;
    protected $db;
	protected $table = 'generic_values';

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
		Get list of values that will be used for dropdown	
	*/
	public function dropdown() {
		if (!$this->session->has('loggedIn')) {
			 $this->session->destroy();
			 return redirect()->to(base_url('welcome'));
		} else {
			 $data = $this->request->getJSON(true);
			 $builder = $this->db->table($this->table);
			   //Column           2     1    4
			 $builder->select('code as id, name');
			  //column           5                5
			 $builder->where('category', $data['category']);
              //Column            8
			 $builder->where('is_active', 1);
               //Column          4        
			 $builder->orderBy('name', 'ASC');
			 $result = $builder->get()->getResultArray();

			 return $this->response->setJSON($result);
		}
  }
  
  // Helper function to sanitize color names
  private function sanitizeColorName($name) {
		// Convert to lowercase
		$name = strtolower($name);
		// Replace spaces and special characters with underscores
		$name = preg_replace('/[\/ ]/', '_', $name); // Replace "/" and spaces with "_"
		$name = preg_replace('/[^a-z0-9_]/', '', $name); // Remove other special characters
		return $name;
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
		$builder->where('name', $data['name']);
		$builder->where('category', $data['category']); // Here 'category' refers to DatasetKey code

		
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
		$draw = $this->request->getPost('draw');
		$start = $this->request->getPost('start');
		$length = $this->request->getPost('length');
		$search = $this->request->getPost('search')['value'];
		$order = $this->request->getPost('order');
		$columns = $this->request->getPost('columns');
		$category = $this->request->getPost('category');

		$builder = $this->db->table($this->table);
		if(!empty($category)){
			$builder->where('category',$category);
		}
		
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

	// 	public function listDatatables()
// {
//     if (!$this->session->has('loggedIn')) {
//         $this->session->destroy();
//         return redirect()->to(base_url('welcome'));
//     } else {

//         $draw = $this->request->getPost('draw');
//         $start = $this->request->getPost('start');
//         $length = $this->request->getPost('length');
//         $search = $this->request->getPost('search')['value'];
//         $order = $this->request->getPost('order');
//         $columns = $this->request->getPost('columns');

//         // Build the query to select from stock_items_color table
//         $builder = $this->db->table('stock_items_color sic');
//         $builder->select('sic.product_code, sic.code, sic.image_path');
        
//         // Join with stock_items table if needed (for example, to filter by category)
//         $builder->join('stock_items si', 'si.code = sic.product_code', 'left');
        
//         // Optionally filter by category (based on your data, this could be different)
//         $builder->where('si.category', 'VARIANT_OF LAMBRETTA');
        
//         // Check the generated SQL query for debugging
//         $queryStr = $builder->getCompiledSelect();
//         log_message('debug', 'SQL Query: ' . $queryStr);  // Log query for debugging

//         // Get total records before filtering
//         $totalBuilder = clone $builder;
//         $totalRecords = $totalBuilder->countAllResults(false);

//         // Search filter (if provided)
//         if (!empty($search)) {
//             $builder->groupStart()
//                 ->like('sic.product_code', $search)
//                 ->orLike('sic.code', $search)
//                 ->orLike('sic.image_path', $search)
//                 ->groupEnd();
//         }

//         // Order by (sorting)
//         if (!empty($order)) {
//             foreach ($order as $o) {
//                 $columnIndex = $o['column'];
//                 $columnName = $columns[$columnIndex]['data'];
//                 $direction = $o['dir'];
//                 $builder->orderBy($columnName, $direction);
//             }
//         }

//         // Get total filtered records after applying search and filters
//         $filteredBuilder = clone $builder;
//         $filteredRecords = $filteredBuilder->countAllResults(false);

//         // Pagination (limit and offset)
//         if ($length != -1) {
//             $builder->limit($length, $start);
//         }

//         // Execute the query
//         $query = $builder->get();
//         $result = $query->getResult();

//         // Log the result for debugging
//         log_message('debug', 'Query Result: ' . print_r($result, true));  // Log result for debugging

//         // Prepare response for DataTables
//         $response = [
//             'draw' => intval($draw),
//             'recordsTotal' => $totalRecords, // Total records before filtering
//             'recordsFiltered' => $filteredRecords, // Total records after filtering
//             'data' => $result
//         ];

//         // Return the result as JSON
//         return $this->response->setJSON($response);
//     }
// }
		
}    