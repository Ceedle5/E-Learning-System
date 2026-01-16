<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsersModel;
use App\Models\SystemMenusModel;

class Users extends BaseController
{
    protected $session;
	protected $usersModel;
	protected $db;
    protected $helper;
	protected $table = 'users';
	
    public function __construct(){
		$this->db = \Config\Database::connect();
        $this->usersModel = new UsersModel();
        $this->session = \Config\Services::session();
		$this->systemmenusModel = new SystemMenusModel();
        helper('utility');
    }
    public function index()
    {
        return view('users_view');
    }

	public function save() {
		$uid = $this->session->get('UserID');

		$data = $this->request->getJSON(true);
		$data['created_by'] = $uid;
		$result = $this->usersModel->insertOrUpdate($data);

		return $this->response->setJSON($result);
	}
	
	public function dropdown()
	{
		$builder = $this->db->table($this->table);
		$builder->select("user_id AS id, CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name) AS name");
		$builder->where('is_active', 1);
		$builder->orderBy('name', 'ASC');
		$data = $builder->get()->getResultArray();

		return $this->response->setJSON($data);
	}
	
	public function getUserRoles()
	{
		$builder = $this->db->table('system_roles');
		$builder->select("id, name");
		$builder->where('is_active', 1);
		$builder->orderBy('name', 'ASC');
		$data = $builder->get()->getResultArray();

		return $this->response->setJSON($data);
	}	

	public function getDetail(){

		$data = $this->request->getJSON(true);
		$builder = $this->db->table($this->table);
		$builder->where('user_id',$data['id']);
		$data = $builder->get()->getRow();
		
		return $this->response->setJSON($data);		
	}
	

	public function resetPassword() {
		
		$id = $this->request->getJSON(true)['id'];
		
		$result = $this->usersModel->resetPassword($id);
		
		return $this->response->setJSON($result);
		
	}
        		
	public function listData()
    {
		$draw = $this->request->getPost('draw');
		$start = $this->request->getPost('start');
		$length = $this->request->getPost('length');
		$search = $this->request->getPost('search')['value'];
		$order = $this->request->getPost('order');
		$columns = $this->request->getPost('columns');
		
		$result = $this->usersModel->listData($draw,$start,$length,$search,$order,$columns);
		return $this->response->setJSON($result);
    }
	
}
