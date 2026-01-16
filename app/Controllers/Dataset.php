<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DatasetModel;
class Dataset extends BaseController
{
    protected $session;
    protected $db;
    protected $helper;
	 protected $datasetModel;

    public function __construct(){
        $this->db = \Config\Database::connect();
        $this->session = \Config\Services::session();
        $this->datasetModel = new DatasetModel();
        helper('utility');
        $this->session->start();

    }
	 
	
    public function index() {
		if(!$this->session->has('loggedIn')) {
            $this->session->destroy();
            return redirect()->to('welcome');
        }else{
            return view('dataset_view');
        }
    }

    public function getGenericValues() {
		if(!$this->session->has('loggedIn')) {
            $this->session->destroy();
            return redirect()->to('welcome');
        }else{
			$category = $_POST['category'];

			$role =	$this->session->get('UserRole');
			$dept =	$this->session->get('Department');
			
			if($role == 'USER' && $category == 'DEPARTMENT'){
				$data = $this->datasetModel->getGenericValues($category,$dept);	
				return $this->response->setJSON($data);
			}else{
				$data = $this->datasetModel->getGenericValues($category);
				return $this->response->setJSON($data);
			}
			
        }
    }
	

    public function save() {
		if(!$this->session->has('loggedIn')) {
            $this->session->destroy();
            return redirect()->to('welcome');
        }else{			
			$batchId = GUID();
			$data =  $this->datasetModel->saveDataset();

			$response = array();

			if($data != false){
				echo json_encode($data);
			}else{
				$response = ['done' => false];
				echo_json_encode($response);
			}
		}
    }

	public function getDetail(){
		if(!$this->session->has('loggedIn')) {
			$this->session->destroy();
			return redirect()->to('welcome');
		}else{		   
			$data =  $this->datasetModel->getDetail();
			echo json_encode($data);
		}
	}
  
	public function listDatasets() {
		if(!$this->session->has('loggedIn')) {
			$this->session->destroy();
			return redirect()->to('welcome');
		}else{		   
			$limit = $this->request->getPost('length');
			$start = $this->request->getPost('start');
			$order = $this->request->getPost('order');
			$search = $this->request->getPost('search');
			$category = $this->request->getPost('category');
			$searchValue = $search['value'];

			$col = 0;
			$dir = "";
			if (!empty($order)) {
				foreach ($order as $o) {
					$col = $o['column'];
					$dir = $o['dir'];
				}
			}

			$columns = ['id','code','name','category'];
			$orderColumn = isset($columns[$col]) ? $columns[$col] : $columns[0];

			$data = $this->datasetModel->listDataset($limit, $start, $searchValue, $orderColumn, $dir,$category);
			$totalFiltered = $this->datasetModel->countFiltered($searchValue,$category);
			$totalData = $this->datasetModel->countAll($category);

			$json_data = [
				"draw" => intval($this->request->getPost('draw')),
				"recordsTotal" => intval($totalData),
				"recordsFiltered" => intval($totalFiltered),
				"data" => $data
			];

			return $this->response->setJSON($json_data);
		}

    }
	

}
?>
