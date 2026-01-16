<?php 
namespace App\Models;

use CodeIgniter\Model;

class SystemMenusModel extends Model
{
    protected $table = 'system_menus';
    protected $primaryKey = 'menu_id';
    protected $db;
    protected $ffe;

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
        $this->ffe = \Config\Database::connect('ffe');

        $this->session = \Config\Services::session();
        $this->session->start();
        helper('utility');
        // parent::__construct(); 
    }
    
    public function listMenus()
    {
        return $this->findAll();
    }

    public function insertMenus()
    {
        $data = [
            'menu_name' => $_POST['MenuName'],
            'parent_id' => $_POST['ParentID'],
            'path' => $_POST['Path'],
            'icon' => $_POST['Icon'],
            'module_id' => $_POST['ModuleID'],
            'sort_order' => $_POST['SortOrder'],
            'is_active' => $_POST['IsActive'],
        ];

        return $this->insert($data);
    }

    public function updateMenus()
    {
        $menuID = $_POST['MenuID'];

        $data = [
            'menu_name' => $_POST['MenuName'],
            'parent_id' => $_POST['ParentID'],
            'path' => $_POST['Path'],
            'icon' => $_POST['Icon'],
            'module_id' => $_POST['ModuleID'],
            'sort_order' => $_POST['SortOrder'],
            'is_active' => $_POST['IsActive'],
        ];

        return $this->update($menuID, $data);
    }

    public function deleteSystemMenus()
    {
        $menuID = $this->request->getPost('MenuID');

        return $this->delete($menuID);
    }

    public function buildTree($role, $parentId = 0)
    {
        $str = "SELECT sm.menu_id, sm.menu_name, sm.parent_id, sm.path, sm.icon, NULL AS children
                FROM system_menus sm
                JOIN system_menu_role_mapping rm ON rm.menu_id = sm.menu_id
                WHERE sm.is_active = 1 AND rm.is_active = 1 AND rm.role = ?
                AND sm.parent_id = ?
                ORDER BY sm.sort_order";

        $elements = $this->ffe->query($str, [$role, $parentId])->getResultArray();

        $node = [];
        foreach ($elements as $element) {
            if ($element['parent_id'] == $parentId) {
                $children = $this->buildTree($role, $element['menu_id']);
                if ($children) {
                    $element['children'] = $children;
                }
                $node[] = $element;
            }
        }

        return $node;
    }

    public function nestedMenus(int $parentID = 0, $role)
    {
        $str = "SELECT P.menu_id, P.menu_name, P.parent_id, IFNULL(M.is_active, 0) AS is_active
                FROM system_menus P
                LEFT JOIN system_menu_role_mapping M ON M.menu_id = P.menu_id
                AND M.role = ?
                WHERE P.is_active = 1
                ORDER BY P.sort_order";

        $elements = $this->db->query($str, [$role])->getResultArray();

        $node = [];
        foreach ($elements as $element) {
            if ($element['parent_id'] == $parentID) {
                $element['parent_id'] = intval($element['parent_id']);
                $element['is_active'] = intval($element['is_active']);
                $element['menu_id'] = intval($element['menu_id']);
                
                $children = $this->nestedMenus(intval($element['menu_id']), $role);
                if ($children) {
                    $element['children'] = $children;
                }
                $node[] = $element;
            }
        }

        return $node;
    }

    public function getRoles()
    {
        $str = "SELECT id, code, name FROM motoflow.system_roles WHERE is_active = 1 ORDER BY name";
        $result = $this->db->query($str)->getResultArray();
        return $result;
    }

    public function getMenuRole($role)
    {
        $str = "SELECT P.menu_id, P.menu_name, P.parent_id, IFNULL(M.is_active, 0) AS is_active
                FROM system_menus P
                LEFT JOIN system_menu_role_mapping M ON M.menu_id = P.menu_id
                AND M.role = ?
                WHERE P.is_active = 1
                ORDER BY P.sort_order";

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

    public function saveMenuRole()
    {
        $result = [];

        $uid = $this->session->has('UserID');
        $str = "CALL INSERT_MENU_GROUP(?, ?, ?)";

        $role = trim($_POST['role']);
        $menuId = intval($_POST['menuId']);
        $isActive = (intval($_POST['isActive']) > 0) ? 0 : 1;

        $param = [$role, $menuId, $isActive];
        
        if (!empty($uid)) {
            $query = $this->db->query($str, $param);

            if ($query) {
                $result = ['message' => 'success'];
            } else {
                $result = ['message' => 'error'];
            }
        } else {
            $result = ['message' => 'invalid'];
        }
        
        return $result;
    }
}
?>
