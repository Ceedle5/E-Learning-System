<?php

namespace App\Controllers;

use App\Controllers\BaseController; 

/**
 * Class MenuRole
 * 
 * This class manages menu roles, including functionalities to save menu role mappings,
 * retrieve dropdown values, and fetch menu roles.
 */
class MenuRole extends BaseController
{
    protected $SystemMenusModel;
    protected $session;
    protected $db;
    protected $helper;
    protected $table = 'system_menu_role_mapping';

    /**
     * Constructor to initialize database, session, and helper services.
     */
    public function __construct(){
        $this->db = \Config\Database::connect();
        $this->session = \Config\Services::session();
        helper('utility');
    }

    /**
     * Index function for displaying the main view if the user is logged in.
     * 
     * @return mixed Returns the view for menu role mapping or redirects to welcome page if not logged in.
     */
    public function index()
    {
        if(!$this->session->has('loggedIn')) {
            $this->session->destroy();
            return redirect()->to('welcome');
        } else {
            return view('menu_role_mapping_view');
        }
    }

    /**
     * Save function to insert or update a menu role record.
     * 
     * @return \CodeIgniter\HTTP\Response JSON response with the status of the operation.
     */
    public function save() {
        if (!$this->session->has('loggedIn')) {
            $this->session->destroy();    
            return redirect()->to(base_url('welcome'));
        } else {
            $uid = $this->session->get('UserID');
            $data = $this->request->getJSON(true);
            $data['created_by'] = $uid;
            $result = $this->insertOrUpdate($data);
            return $this->response->setJSON($result);
        }
    }
    
    /**
     * Insert or update a record in the SystemMenuGroupMapping table.
     * 
     * @param array $data Array containing the data to be inserted or updated.
     * @return array JSON response with the status and ID of the operation.
     */
    private function insertOrUpdate($data) {
        $builder = $this->db->table($this->table);
        
        $builder->select('id');
        $builder->where('menu_id', $data['menu_id']);
        $builder->where('role', $data['role']);
        
        $query = $builder->get();

        if ($query->getNumRows() > 0) {
            $record = $query->getRow();
            $id = $record->id;
            $builder->where('id', $id);
            $builder->update($data);
        } else {
            unset($data['id']);
            $builder->insert($data);
            $id = $this->db->insertID();
        }
        return ['status' => 'SUCCESS', 'message' => 'Successfully saved!', 'id' => $id];
    }
    
    /**
     * Retrieve a list of groups for a dropdown menu.
     * 
     * @return \CodeIgniter\HTTP\Response JSON response with group data or redirects if not logged in.
     */
    public function dropdown(){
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
     * Retrieve menu roles based on specified role and module.
     * 
     * @return \CodeIgniter\HTTP\Response JSON response with menu role data or redirects if not logged in.
     */
    // public function getMenus(){
    //     if (!$this->session->has('loggedIn')) {
    //         $this->session->destroy();    
    //         return redirect()->to(base_url('welcome'));
    //     } else {
    //         $role = $this->request->getPost('role');
    //         $data = $this->getMenuRole($role);
    //         return $this->response->setJSON($data);            
    //     }        
    // }


    public function getMenus()
{

        $role = $this->request->getPost('role');
        
        if (empty($role)) {
            return $this->response->setJSON(['status' => 'ERROR', 'message' => 'Role is required']);
        }

        $data = $this->getMenuRole($role);
        return $this->response->setJSON($data);            


    // fetch('/menu-role/getMenus', {
    //     method: 'POST',
    //     headers: { 'Content-Type': 'application/json' },
    //     body: JSON.stringify({ role: 'admin' })
    // })
    //     .then(response => response.json())
    //     .then(data => console.log(data))
    //     .catch(error => console.error(error));
    
}

	
	
	private function getMenuRole($role)
	{
		$str = "SELECT p.menu_id, p.menu_name, p.parent_id, ifnull(m.is_active, 0) as is_active
				FROM system_menus p
				LEFT JOIN system_menu_role_mapping m ON m.menu_id = p.menu_id AND m.role = ?
				WHERE p.is_active = 1
				ORDER BY p.sort_order";

		$elements = $this->db->query($str, [$role])->getResultArray();

		$node = [];
		foreach ($elements as $element) {
			$element['parent_id'] = intval($element['parent_id']);
			$element['is_active'] = intval($element['is_active']);
			$element['menu_id'] = intval($element['menu_id']);
			
			$node[] = $element;
		}

		return $node;	
	}	
}
?>
