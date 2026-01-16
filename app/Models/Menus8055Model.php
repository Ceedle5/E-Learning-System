<?php

namespace App\Models;

use CodeIgniter\Model;

class Menus8055Model extends Model
{
    protected $table = 'system_menus';
    protected $primaryKey = 'menu_id';
    protected $db;
	protected $session;
    protected $allowedFields = [
        'menu_id',
        'menu_name',
        'parent_id',
        'path',
        'icon',
        'module_id',
        'sort_order',
        'is_active'
    ];
	    
    public function __construct(){
		$this->db = \Config\Database::connect();
       // $this->session = \Config\Services::session();
		helper('utility');
		// parent::__construct(); 
    }
	
    public function list_system_menus()
    {
        return $this->findAll();
    }

    public function save_system_menus()
    {
        $data = [
            'menu_name' => $this->request->getPost('menu_name'),
            'parent_id' => $this->request->getPost('parent_id'),
            'path' => $this->request->getPost('path'),
            'icon' => $this->request->getPost('icon'),
            'module_id' => $this->request->getPost('module_id'),
            'sort_order' => $this->request->getPost('sort_order'),
            'is_active' => $this->request->getPost('is_active'),
        ];
    
        return $this->insert($data);
    }
    
    public function update_system_menus()
    {
        $menu_id = $this->request->getPost('menu_id');
    
        $data = [
            'menu_name' => $this->request->getPost('menu_name'),
            'parent_id' => $this->request->getPost('parent_id'),
            'path' => $this->request->getPost('path'),
            'icon' => $this->request->getPost('icon'),
            'module_id' => $this->request->getPost('module_id'),
            'sort_order' => $this->request->getPost('sort_order'),
            'is_active' => $this->request->getPost('is_active'),
        ];
    
        return $this->update($menu_id, $data);
    }
    
    public function delete_system_menus()
    {
        $menu_id = $this->request->getPost('menu_id');
        return $this->delete($menu_id);
    }
    

    public function buildTree($role, $parent_id = 0, $module = 0)
    {
        $str = "SELECT P.menu_id MenuID,P.menu_name,P.parent_id,P.path,P.icon, 
                null Children FROM system_menus P, system_menu_role_mapping M 
                WHERE P.parent_id = ? AND M.MenuID = P.menu_id AND P.is_active = 1 AND M.GroupID = ?
					AND M.is_active = 1 AND P.module_id = ?
                ORDER BY P.sort_order";


        $query = $this->get();

        $node = array();
        // $elements = $query->getResultArray($str,array($parent_id,$role));
            $elements = $this->db->query($str,array($parent_id,$role,$module))->getResultArray();
			
        foreach ($elements as $element) {
            if ($element['parent_id'] == $parent_id) {
                $children = $this->buildTree($role, $element['MenuID'],$module);
                if ($children) {
                    $element['Children'] = $children;
                }
                $node[] = $element;
            }
        }

        return $node;
    }
	
	public function nestedMenus(int $parent_id = 0, $role)
	{
		$str = "SELECT P.menu_id, P.menu_name, P.parent_id, ISNULL(M.is_active,0) AS is_active
				FROM system_menus P
				LEFT JOIN system_menu_role_mapping M ON M.MenuID = P.menu_id
					AND M.GroupID = ?
				WHERE P.is_active = 1
				ORDER BY P.sort_order";

		// Execute the query with role parameter
		$elements = $this->db->query($str, [$role])->getResultArray();

		$node = array();
		foreach ($elements as $element) {
			if ($element['parent_id'] == $parent_id) {
				
				$element['parent_id'] = intval($element['parent_id']);
				$element['is_active'] = intval($element['is_active']);
				$element['menu_id'] = intval($element['menu_id']);
				
				$children = $this->nestedMenus(intval($element['menu_id']), $role); // Corrected order of parameters
				if ($children) {
					$element['Children'] = $children;
				}
				$node[] = $element;
			}
		}

		return $node;
	}
	
	public function getMenuRole($role, $module)
	{
		$str = "SELECT P.menu_id AS MenuID, P.menu_name, P.parent_id, ISNULL(M.is_active, 0) AS is_active
				FROM system_menus P
				LEFT JOIN system_menu_role_mapping M ON M.MenuID = P.menu_id
				AND M.GroupID = ?
				WHERE P.is_active = 1";
		
		// Check if module is provided and append the condition
		if (!empty($module)) {
			$str .= " AND P.module_id = ?";
		}

		$str .= " ORDER BY P.sort_order";

		if (!empty($module)) {
			$elements = $this->db->query($str, [$role, $module])->getResultArray();
		} else {
			$elements = $this->db->query($str, [$role])->getResultArray();
		}

		$node = array();
		foreach ($elements as $element) {
			$element['parent_id'] = intval($element['parent_id']);
			$element['is_active'] = intval($element['is_active']);
			$element['MenuID'] = intval($element['MenuID']);
			
			$node[] = $element;
		}

		return $node;
	}
}
