<?php

namespace App\Controllers;

use App\Controllers\BaseController;


class menus_8055 extends BaseController

{
	
	protected $session;
    protected $ffeDb;
	protected $db;
	protected $table = 'system_menus';

	/**
	 * Constructor to initialize database and session services.
	 */
	public function __construct(){
		$this->ffeDb = \Config\Database::connect('ffe');
        $this->session = \Config\Services::session();
		$this->db = \Config\Database::connect();

	}

	/**
	 * Index function for displaying the main view if the user is logged in.
	 * 
	 * @return mixed Returns the view for menu or redirects to the welcome page if not logged in.
	 */
	public function index(){
		 if(!$this->session->has('loggedIn')){
			  $this->session->destroy();
			  return redirect()->to(base_url('welcome'));
		 } else {
			  return view('menu8055_view');
		 }
	}

	
	public function save() {
		$data = $this->request->getJSON(true);
		log_message('debug', 'Incoming Data: ' . json_encode($data)); 
  
		if (!isset($data['menu_id'])) {
			 return $this->response->setJSON(['status' => 'ERROR', 'message' => 'Menu ID is missing!']);
		}
  
		$menu_id = $data['menu_id'];  
		$result = $this->insertOrUpdate($data);
  
		return $this->response->setJSON($result);
  }
  
  
	
	/**
	 * Dropdown function to get a list of menus based on the module, used in dropdown selection.
	 * 
	 * @return \CodeIgniter\HTTP\Response JSON response with menu data or redirects if not logged in.
	 */
	public function dropdown(){
		 if (!$this->session->has('loggedIn')) {
			  $this->session->destroy();    
			  return redirect()->to(base_url('welcome'));
		 } else {
			  $str = "SELECT 0 id, 'Root' name
						 UNION ALL
						 SELECT menu_id id, menu_name name FROM system_menus 
						 WHERE is_active = 1";
						 
			  $query = $this->ffeDb->query($str);
			  $result = $query->getResultArray();
			  return $this->response->setJSON($result);
		 }
	}


	public function roledropdown(){
        if (!$this->session->has('loggedIn')) {
            $this->session->destroy();    
            return redirect()->to(base_url('welcome'));
        } else {
            $builder = $this->db->table('system_roles');
            $builder->select('id,UPPER(name) name');
            $builder->where('is_active', 1);
            $builder->orderBy('name', 'ASC');
            $data = $builder->get()->getResultArray();
            return $this->response->setJSON($data);
        }            
    }
	
	/**
	 * icon dropdown function to get a list of icons, used for dropdown selection.
	 * 
	 * @return \CodeIgniter\HTTP\Response JSON response with icon data or redirects if not logged in.
	 */
	public function iconDropdown(){
		 if (!$this->session->has('loggedIn')) {
			  $this->session->destroy();    
			  return redirect()->to(base_url('welcome'));
		 } else {
			  $builder = $this->db->table('system_icons');
			  $builder->select('icon id, icon name');
			  $builder->orderBy('icon', 'ASC');
			  $data = $builder->get()->getResultArray();
			  return $this->response->setJSON($data);
		 }            
	}
	
	/**
	 * Get detailed information about a specific menu record using record ID or code.
	 * 
	 * @return \CodeIgniter\HTTP\Response JSON response with record details or redirects if not logged in.
	 */
	public function getDetail(){
		 if (!$this->session->has('loggedIn')) {
			  $this->session->destroy();    
			  return redirect()->to(base_url('welcome'));
		 } else {
			  $data = $this->request->getJSON(true);
			  $builder = $this->db->table($this->table);
			  $builder->where('menu_id', $data['id']);
			  $builder->orderBy('menu_name', 'ASC');
			  $data = $builder->get()->getRow();
			  return $this->response->setJSON($data);
		 }
	}

	/**
	 * Private function to insert or update a record. Called by save() function.
	 * 
	 * @param array $data Array containing the data to be inserted or updated.
	 * @return array JSON response with the status and ID of the operation.
	 */
	private function insertOrUpdate($data) {
		 $builder = $this->ffeDb->table($this->table);
		 $builder->select('menu_id');
		 $builder->where('menu_id', $data['menu_id']);
		 
		 $query = $builder->get();

		 if ($query->getNumRows() > 0) {
			  $record = $query->getRow();
			  $id = $record->menu_id;
			  $builder->where('menu_id', $id);
			  unset($data['menu_id']);
			  $builder->update($data);
		 } else {
			  unset($data['menu_id']);
			  $builder->insert($data);
			  $id = $this->ffeDb->insertID();
		 }
		 return ['status' => 'SUCCESS', 'message' => 'Successfully saved!', 'id' => $id];
	}
	
	/**
	 * List all menus based on the specified module.
	 * 
	 * @return \CodeIgniter\HTTP\Response JSON response with menu data or redirects if not logged in.
	 */
	public function listMenu(){
		 if (!$this->session->has('loggedIn')) {
			  $this->session->destroy();    
			  return redirect()->to(base_url('welcome'));
		 } else {
			  $module = $this->request->getPost('module');
			  $str = "SELECT P.menu_id, P.menu_name, P.parent_id, P.is_active, P.module_id, P.sort_order, P.icon
			  FROM system_menus P
			  WHERE P.module_id = 1
			  ORDER BY P.sort_order";
			  $elements = $this->db->query($str, [$module])->getResultArray();
			  $node = array();
			  foreach ($elements as $element) {
					$element['parent_id'] = intval($element['parent_id']);
					$element['is_active'] = intval($element['is_active']);
					$element['menu_id'] = intval($element['menu_id']);
					$node[] = $element;
			  }
			  return $this->response->setJSON($node);
		 }
	}    

	/**
	 * List data using DataTables library for easier viewing.
	 * 
	 * @return \CodeIgniter\HTTP\Response JSON response formatted for DataTables or redirects if not logged in.
	 */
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

			  $builder = $this->db->table($this->table);
			  
			  // Get total records before filtering
			  $totalBuilder = clone $builder;
			  $totalRecords = $totalBuilder->countAllResults(false);
			  
			  // Apply search filter if provided
			  if (!empty($search)) {
					$builder->groupStart()
							  ->orLike('menu_name', $search)
							  ->groupEnd();
			  }
										 
			  // Apply sorting if specified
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

			  // Format response for DataTables
			  $response = [
					'draw' => intval($draw),
					'recordsTotal' => $totalRecords,
					'recordsFiltered' => $filteredRecords,
					'data' => $result
			  ];

			  // Return the result as JSON
			  return $this->response->setJSON($response);
		 }
	}
	}
	

?>
