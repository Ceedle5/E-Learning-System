<?php

namespace App\Models;

use CodeIgniter\Model;

class UsersModel extends Model
{

	protected $table = 'users';
	protected $primaryKey = 'user_id';
	protected $session;
	// protected $db;
	protected $ffeDb;
	protected $helper;
	protected $settings;

	protected $validationRules = [
		'user_id' => 'required|integer',
		'username' => 'required|max_length[100]',
		'email' => 'required|valid_email',
		'password' => 'required',
	];

	public function __construct()
	{
		// $this->db = \Config\Database::connect();
		$this->settings = new GeneralSettingsModel();
		helper('utility');
		$this->ffeDb = \Config\Database::connect('ffe');
	}

	public function insertOrUpdate($data)
	{
		$builder = $this->db->table($this->table);

		$builder->select('user_id');
		if (intval($data['user_id']) > 0) {
			$builder->where('user_id', $data['user_id']);
		} else {
			$builder->where('user_name', $data['user_name']);
			$builder->orWhere('employee_no', $data['employee_no']);
		}

		$query = $builder->get();

		$password =  null;

		if ($query->getNumRows() > 0) {
			$record = $query->getRow();
			$id = $record->user_id;

			$builder->where('user_id', $id);
			unset($data['user_id']);
			unset($data['password']);

			$builder->update($data);
		} else {

			$password = generatePassword();

			$hashedPassword = passwordHash($password);

			unset($data['user_id']);
			$data['user_password'] = $hashedPassword;

			$builder->insert($data);
			$id = $this->db->insertID();
		}

		$item = ['user_id' => $id, 'is_active' => 1, 'created_by' => $data['created_by']];

		$this->insertOrUpdateUserBranch($item);

		return ['status' => 'success', 'message' => 'Successfully saved!', 'password' => $password];
	}

	public function insertOrUpdateUserBranch($data)
	{
		$builder = $this->db->table('user_branch_mapping');

		$builder->select('user_id');
		$builder->where('user_id', $data['user_id']);

		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			$record = $query->getRow();
			$id = $record->user_id;

			$builder->where('user_id', $id);
			unset($data['user_id']);

			$builder->update($data);
		} else {

			$builder->insert($data);
			$id = $this->db->insertID();
		}
		return ['status' => 'success'];
	}

	public function resetPassword($id)
	{

		$builder = $this->db->table($this->table);

		$builder->select('user_id');
		$builder->where('user_id', $id);

		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			$record = $query->getRow();
			$id = $record->user_id;

			$password = generatePassword();
			$hashedPassword = passwordHash($password);
			$data = ['user_password' => $hashedPassword];

			$builder->where('user_id', $id);

			$builder->update($data);

			$result = ['status' => 'success', 'message' => 'Password successfully reset.', 'password' => $password];
		} else {
			$result = ['status' => 'success', 'message' => 'Unable to reset the password.'];
		}

		return $result;
	}

	public function listData($draw, $start, $length, $search, $order, $columns)
	{

		$builder = $this->db->table('users u');
		$builder->select("u.user_id as id ,u.employee_no,
						CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name) AS name,u.user_name,
						r.name role_name,u.is_active,u.is_locked");
		$builder->join('system_roles r', 'u.user_role = r.id', 'left');

		// Get total records before filtering
		$totalBuilder = clone $builder;
		$totalRecords = $totalBuilder->countAllResults(false);

		// Search filter (if provided)
		if (!empty($search)) {
			$builder->groupStart()
				->like('employee_no', $search)
				->orLike('first_name', $search)
				->orLike('last_name', $search)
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
		return $response;
	}

	// public function usersLogin($username, $password)
	// {
	// 	log_message('debug', "Trying login with: $username | password: $password");

	// 	$sql = "SELECT 
	// 				u.UserID,
	// 				u.EmployeeNo,
	// 				u.user_role,
	// 				u.Position,
	// 				u.Password,
	// 				u.EmployeeName,
	// 				e.departmentId,
	// 				e.departmentName,
	// 				e.locationId,
	// 				e.location,
	// 				e.systemId,
	// 				e.departmentId   AS BaseDeptID,
	// 				e.reportsToId    AS ReportsToId,
	// 				e.employeeType   AS EmployeeType, 
	// 				p.Pos_Desc as position
	// 			FROM tbluser u
	// 			LEFT JOIN DRC_Employee e 
	// 				ON u.EmployeeNo = e.employeeNo
	// 		    LEFT JOIN tblposition p ON u.Position = p.Pos_ID
	// 			WHERE u.UserName = ? AND u.LogIn = '1'";

	// 	$query = $this->ffeDb->query($sql, [$username]);

	// 	if ($query->getNumRows() === 1) {
	// 		$user = $query->getRow();

	// 		if ($user->Password === sha1(md5($password))) {
	// 			log_message('debug', 'Password match, user authenticated');
	// 			return $user;
	// 		} else {
	// 			log_message('debug', 'Password mismatch');
	// 			return null;
	// 		}
	// 	} else {
	// 		log_message('debug', 'Login failed: user not found or inactive');
	// 		return null;
	// 	}
	// }


	public function usersLogin($username, $password)
	{
		log_message('debug', "Trying login with: $username | password: $password");

		$sql = "SELECT 
				u.UserID,
				u.EmployeeNo,
				u.user_role,
				u.Position,
				u.Password,
				u.EmployeeName,

				-- Department
				e.departmentId,
				e.departmentName,
				e.locationId,
				e.location,
				e.systemId,
				e.departmentId   AS BaseDeptID,
				e.reportsToId    AS ReportsToId,
				e.employeeType   AS EmployeeType,

				-- Position
				p.Pos_Desc AS position,

				-- Branch
				u.Branch,
				br.branch_code

			FROM tbluser u

			LEFT JOIN DRC_Employee e 
				ON u.EmployeeNo = e.employeeNo

			LEFT JOIN tblposition p 
				ON u.Position = p.Pos_ID

			LEFT JOIN tblbranch br 
				ON br.branchid = u.Branch
				AND br.flag = 'Y'

			WHERE u.UserName = ?
			  AND u.LogIn = '1'";

		$query = $this->ffeDb->query($sql, [$username]);

		if ($query->getNumRows() === 1) {
			$user = $query->getRow();

			if ($user->Password === sha1(md5($password))) {
				log_message('debug', 'Password match, user authenticated');
				return $user;
			} else {
				log_message('debug', 'Password mismatch');
				return null;
			}
		} else {
			log_message('debug', 'Login failed: user not found or inactive');
			return null;
		}
	}



	public function list_Users()
	{
		$hasil = $this->db->get('users');
		return $hasil->getResult();
	}


	public function userLog($userID, $logType)
	{
		$data = array(
			'UserID' => $userID,
			'LogDate' => date("Y-m-d H:i:s"),
			'LogType' => $logType
		);

		// $result= $this->db->insert('users_log',$data);
		// return $result;		
		return $this->insert($data);
	}


	public function email_exists($email)
	{
		if (!empty($email)) {
			$this->db->where('Email', $email);
			$query = $this->db->get('users');
			if ($query->num_rows() > 0) {
				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	public function mobile_exists($mobile)
	{
		if (!empty($mobile)) {
			$this->db->where('MobileNbr', $mobile);
			$query = $this->db->get('users');
			if ($query->num_rows() > 0) {
				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	public function dropdownList()
	{
		$str = "SELECT UserID id,concat(firstName,' ',lastName) name FROM users ORDER BY concat(firstName,' ',lastName)";

		$query = $this->db->query($str);

		return $query->getResult();
	}

	public function changePassword()
	{

		$UserID = $this->request->getPost('UserID');
		$Password = $this->request->getPost('Password');

		$this->db->set('UserPassword', passwordHash($Password));

		$this->db->where('UserID', $UserID);

		$result = $this->db->update('users');
		return $result;
	}




	public function getUserById($userId)
	{
		return $this->where('user_id', $userId)->first();
	}
}
