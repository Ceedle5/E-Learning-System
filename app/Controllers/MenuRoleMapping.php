<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SystemMenuRoleMappingModel;
class MenuRoleMapping extends BaseController
{
    protected $systemmenurolemappingModel;

    public function __construct(){
      //   $this->systemmenurolemappingModel = new SystemMenuRoleMappingModel;
    }

    public function index()
    {
        return view('systemmenurolemapping_view');
    }

    public function saveSystemMenuRoleMapping(){
		$data=$this->systemmenurolemappingModel->save_systemMenuRoleMapping();
		return $this->response->setJSON($data);
	}

	public function systemMenuRoleMappingData(){
		$data=$this->systemmenurolemappingModel->list_systemMenuRoleMapping();
		return $this->response->setJSON($data);
	}

	public function updateSystemMenuRoleMapping(){
		$data=$this->systemmenurolemappingModel->update_systemMenuRoleMapping();
		return $this->response->setJSON($data);
	}

	public function deleteSystemMenuRoleMapping(){
		$data=$this->systemmenurolemappingModel->delete_systemMenuRoleMapping();
		return $this->response->setJSON($data);
	}
}
