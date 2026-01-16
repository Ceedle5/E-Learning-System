<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\MessagingModel;
class SystemModuleModel extends Model
{

	protected $db;
		protected $ffe;

    protected $session;
	protected $helper;

    public function __construct(){
		$this->db = \Config\Database::connect();
				$this->ffe = \Config\Database::connect('ffe');

        $this->session = \Config\Services::session();
		$this->session->start();
		helper('utility');
    }

	public function getModules() {
        return $this->ffe->table('SystemModules')->orderBy('ModuleName', 'ASC')->get()->getResultArray();
    }
	
	public function getUserModules($role) {
		$default = $this->session->Module;

		// Fetch the user modules
		$result = $this->ffe->table('SystemMenus SM')
			->distinct()
			->select("M.RecId as id, M.ModuleName as name, CASE WHEN M.RecId = '$default' THEN 1 ELSE 0 END as isDefault")
			->join('SystemMenuGroupMapping GM', 'GM.MenuID = SM.RecID')
			->join('SystemModules M', 'SM.ModuleID = M.RecID')
			->where('GM.IsActive', 1)
			->where('SM.IsActive', 1)
			->where('GM.GroupID', $role)
			->orderBy('M.ModuleName', 'ASC')
			->get()
			->getResultArray();

		// If no default is set (i.e., $default is 0), set the first row as default
		//if ($default == 0 && !empty($result)) {
		//	$result[0]['isDefault'] = 1;
		//	$this->session->set('Module',$result[0]['id']);	
		//}

		return $result;
	}


	public function getRoles() {
		
		return $this->db->table('tblgroups')
			->select("grp_id id,upper(grp_desc) name")
			->where('flag','Y')
			->orderBy('grp_desc', 'ASC')
			->get()
			->getResultArray();
	}	

	
}
