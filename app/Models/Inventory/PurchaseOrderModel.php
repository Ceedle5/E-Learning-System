<?php

namespace App\Models\Inventory;

use CodeIgniter\Model;
use App\Models\GeneralSettingsModel;
class PurchaseOrderModel extends Model
{
	
    protected $table = 'purchase_orders';
    protected $primaryKey = 'id';
    protected $session;
	protected $db;
	
	protected $helper;
	protected $settings;
	
    public function __construct(){
		$this->db = \Config\Database::connect();
		$this->settings = new GeneralSettingsModel();
		helper('utility');
    }	

	public function insertOrUpdateOrder($header,$details = null) {
		$builder = $this->db->table($this->table);
		
		$builder->select('id');
		$builder->where('order_no', $header['order_no']);
		
		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			$record = $query->getRow();
			$id = $record->id;
			
			$builder->where('id', $id);
			
			$builder->update($header);
		} else {
			
			$builder->insert($header);
			$id = $this->db->insertID();
			
			$this->setTxnNo($id);
		}
		
		if(!empty($details) && $details != null){
			
			foreach($details as $item){
				$item['po_order_id'] = $id;
				$item['created_by'] = $header['created_by'];
				
				$this->insertOrUpdateOrderDetails($item);
			}
			
		}
		
		return ['status' => 'success', 'message' => 'Successfully saved!'];
	}

	private function setTxnNo($id){
		
		$paddedId = '1' . str_pad($id, 10, "0", STR_PAD_LEFT);
		$txnNo = 'PO'. checkDigit($paddedId);
		
		$builder = $this->db->table($this->table);
		$builder->where('id', $id);
		$builder->update(['order_no' => $txnNo]);
		
		return $txnNo;
	}
	
	public function insertOrUpdateOrderDetails($data) {
		$builder = $this->db->table('purchase_order_details');
		
		$builder->select('id');
		$builder->where('item_no', $data['item_no']);
		$builder->where('po_order_id', $data['po_order_id']);
		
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
      		
	public function listData($draw,$start,$length,$search,$order,$columns)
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

	
}