<?php

namespace App\Controllers\settings;

use Exception;

use App\Controllers\BaseController;

class Products extends BaseController
{
	protected $session;
	protected $db;
	protected $table = 'stock_items';

	public function __construct()
	{
		$this->db = \Config\Database::connect();
		$this->session = \Config\Services::session();
		$this->session->start();
	}

	public function index()
	{
		if (!$this->session->has('loggedIn')) {
			$this->session->destroy();
			return redirect()->to(base_url('welcome'));
		} else {
			return view('Settings/product_models_view');
		}
	}

	private function storeDocument($code, $base64File, $extensionFile)
	{
		$baseDir = 'assets/uploads/products/' . $code . '/';

		// Check if the directory exists, if not, create it recursively
		if (!is_dir($baseDir)) {
			// Create the directory with proper permissions (e.g., 0755)
			if (!mkdir($baseDir, 0755, true)) {
				throw new Exception("Failed to create directory: " . $baseDir);
			}
		}

		$fileKey = $code . '_' . date('YmdHis') . '_' . uniqid();

		$newfilename = $fileKey . '.' . $extensionFile;
		$path = $baseDir . $newfilename;
		$link = $baseDir . $newfilename;

		// Save the file
		$fileContent = base64_decode($base64File);
		file_put_contents($path, $fileContent);

		return ['path' => $path, 'fileName' => $newfilename, 'directory' => $baseDir];
	}

	public function save()
	{

		$uid = $this->session->get('UserID');
		$data = $this->request->getJSON(true);
		$data['created_by'] = $uid;

		$colors = $data['variants'];

		unset($data['variants']);
		$result = $this->insertOrUpdate($data);

		if ($result['id'] > 0) {
			foreach ($colors as $item) {
				$file = $this->storeDocument($data['code'], $item['base64_file'], $item['extension_file']);

				$variant = [
					'product_code' => $data['code'],
					'code' => $item['color'],
					'image_path' => $file['path'],
					'created_by' => $uid
				];

				$this->insertOrUpdateColor($variant);
			}
		}

		return $this->response->setJSON($result);
	}

	private function insertOrUpdate($data)
	{
		$builder = $this->db->table($this->table);
		$builder->select('id');
		$builder->where('code', $data['code']);

		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			$record = $query->getRow();
			$id = $record->id;

			$builder->where('id', $id);
			$builder->update($data);
		} else {
			$builder->insert($data);
			$id = $this->db->insertID();
		}

		return ['status' => 'success', 'message' => 'Successfully saved!', 'id' => $id];
	}

	private function insertOrUpdateColor($data)
	{
		$builder = $this->db->table('stock_items_color');
		$builder->select('id');
		$builder->where('product_code', $data['product_code']);
		$builder->where('code', $data['code']);

		$query = $builder->get();

		if ($query->getNumRows() > 0) {
			$record = $query->getRow();
			$id = $record->id;

			$builder->where('id', $id);
			$builder->update($data);
		} else {
			$builder->insert($data);
			$id = $this->db->insertID();
		}
		return ['status' => 'success', 'message' => 'Successfully saved!', 'id' => $id];
	}

	public function carousel()
	{
		if (!$this->session->has('loggedIn')) {

			$this->session->destroy();
			return redirect()->to(base_url('welcome'));
		} else {
			$str = "SELECT si.code,si.name model,sic.image_path
					fROM stock_items_color sic, stock_items si
					where sic.product_code = si.code";

			$query = $this->db->query($str);
			$result = $query->getResultArray();

			return $this->response->setJSON($result);
		}
	}

	public function dropdown()
	{
		if (!$this->session->has('loggedIn')) {

			$this->session->destroy();
			return redirect()->to(base_url('welcome'));
		} else {
			$builder = $this->db->table($this->table);
			$builder->select('id, product, brand');
			$builder->where('model', 1);
			$builder->orderBy('brand', 'ASC');
			$data = $builder->get()->getResultArray();

			return $this->response->setJSON($data);
		}
	}

	public function getProductPrice()
	{
		$data = $this->request->getJSON(true);

		$str = "SELECT si.code,si.name,sp.cash_price,sp.installment_price,sp.annual_addon_rate
				FROM stock_items si
				INNER JOIN stock_prices sp ON si.code = sp.product_code
				WHERE si.brand = ?";

		$query = $this->db->query($str, [$data['brand']]);

		$result = $query->getResultArray();

		return $this->response->setJSON($result);
	}


	public function getItemModel()
	{
		if (!$this->session->has('loggedIn')) {
			$this->session->destroy();
			return redirect()->to(base_url('welcome'));
		} else {
			$data = $this->request->getJSON(true);
			$builder = $this->db->table('stock_items');

			// Filter based on product type or brand
			if (isset($data['product_type'])) {
				$builder->select('code id, name');
				$builder->where('product_type', $data['product_type']);
			} elseif (isset($data['brand'])) {
				$builder->select('coce id, name');
				$builder->where('brand', $data['brand']);
			}

			// Get the product models
			$query = $builder->get();
			$result = $query->getResultArray();

			return $this->response->setJSON($result);
		}
	}


	// public function getModelImage()
	//     {
	//         if (!$this->session->has('loggedIn')) {
	//             $this->session->destroy();
	//             return redirect()->to(base_url('welcome'));
	//         } else {
	//             $data = $this->request->getJSON(true);
	//             if (!isset($data['id'])) {
	//                 return $this->response->setJSON(['status' => 400, 'error' => 'Product ID is missing.']);
	//             }

	//             $builder = $this->db->table('stock_items_color'); // Use the correct table
	//             $builder->select('image_path');
	//             $builder->where('product_code', $data['id']); // Use product_code to find image
	//             $query = $builder->get();
	//             $result = $query->getResultArray();

	//             $images = [];
	//             foreach ($result as $row) {
	//                 $imagePath = $row['image_path'];
	//                 if (file_exists($imagePath)) {
	//                     $imageData = base64_encode(file_get_contents($imagePath));
	//                     $imageExtension = pathinfo($imagePath, PATHINFO_EXTENSION);
	//                     $images[] = [
	//                         'image' => $imageData,
	//                         'extension' => $imageExtension
	//                     ];
	//                 } else {
	//                     // Handle missing image (e.g., log error, return default image)
	//                     log_message('error', "Image not found: " . $imagePath);
	//                     $images[] = ['error' => 'Image not found']; // Or a default image
	//                 }
	//             }
	//             return $this->response->setJSON(['status' => 200, 'images' => $images]);
	//         }
	//     }

	public function getModelImage()
	{
		if (!$this->session->has('loggedIn')) {
			$this->session->destroy();
			return redirect()->to(base_url('welcome'));
		} else {
			$data = $this->request->getJSON(true);
			if (!isset($data['id'])) {
				return $this->response->setJSON(['status' => 400, 'error' => 'Product ID is missing.']);
			}

			$builder = $this->db->table('stock_items_color');
			$builder->select('image_path');
			$builder->where('product_code', $data['id']);
			$query = $builder->get();
			$result = $query->getResultArray();

			$images = [];
			foreach ($result as $row) {
				$imagePath = $row['image_path'];
				if (file_exists($imagePath)) {
					$imageData = base64_encode(file_get_contents($imagePath));
					$imageExtension = pathinfo($imagePath, PATHINFO_EXTENSION);
					$images[] = [
						'image' => $imageData,
						'extension' => $imageExtension
					];
				} else {
					log_message('error', "Image not found: " . $imagePath);
					$images[] = ['error' => 'Image not found'];
				}
			}
			return $this->response->setJSON(['status' => 200, 'images' => $images]);
		}
	}

	public function getColors()
	{

		$data = $this->request->getJSON(true);
		if (!isset($data['id'])) {
			return $this->response->setJSON(['status' => 400, 'error' => 'Product ID is missing.']);
		}

		$builder = $this->db->table('stock_items_color sic');
		$builder->select('sic.id,sic.product_code,sic.code as color_code,gv.name color_name,sic.image_path,sic.is_active');
		$builder->join("generic_values gv", "sic.code = gv.code and gv.category = 'PRODUCT_COLORS'", "left");
		$builder->where('sic.product_code', $data['id']);
		$query = $builder->get();
		$result = $query->getResultArray();


		return $this->response->setJSON($result);
	}



	// public function getColors()
	// {
	//     if (!$this->session->has('loggedIn')) {
	//         $this->session->destroy();
	//         return redirect()->to(base_url('welcome'));
	//     } else {
	//         $data = $this->request->getJSON(true);
	//         if (!isset($data['id'])) {
	//             return $this->response->setJSON(['status' => 400, 'error' => 'Product ID is missing.']);
	//         }

	//         $builder = $this->db->table('stock_items_color sic');
	//         $builder->select('gv.name color_name'); // Select color name, not just color codes
	//         $builder->join("generic_values gv", "sic.code = gv.code and gv.category = 'PRODUCT_COLORS'", "left");
	//         $builder->where('sic.product_code', $data['id']);
	//         $query = $builder->get();
	//         $result = $query->getResultArray();

	//         $colors = [];
	//         foreach ($result as $row) {
	//             $colorName = $row['color_name'];
	//             if ($colorName) { // Check if color name is not empty
	//                 $colors[] = $colorName;
	//             }
	//         }

	//         return $this->response->setJSON(['status' => 200, 'colors' => $colors]);
	//     }
	// }





	public function getDetail()
	{
		if (!$this->session->has('loggedIn')) {

			$this->session->destroy();
			return redirect()->to(base_url('welcome'));
		} else {
			$data = $this->request->getJSON(true);
			$builder = $this->db->table($this->table);
			$builder->where('id', $data['id']);
			$builder->orderBy('brand', 'ASC');
			$data = $builder->get()->getRow();

			return $this->response->setJSON($data);
		}
	}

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

			// Search filter (if provided)
			if (!empty($search)) {
				$builder->groupStart()
					->like('code', $search)
					->orLike('name', $search)
					->orLike('product_type', $search)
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
			return $this->response->setJSON($response);
		}
	}


	public function listProductColors()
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
			$product_code = $this->request->getPost('product_code');

			$builder = $this->db->table('stock_items_color sic');
			$builder->select("sic.id,sic.code,gv.name color_name,sic.image_path");
			$builder->join("generic_values gv", "sic.code = gv.code and gv.category = 'PRODUCT_COLORS'", "left");
			$builder->where("sic.product_code", $product_code);

			// Get total records before filtering
			$totalBuilder = clone $builder;
			$totalRecords = $totalBuilder->countAllResults(false);

			// Search filter (if provided)
			if (!empty($search)) {
				$builder->groupStart()
					->like('code', $search)
					->orLike('color_name', $search)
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
			return $this->response->setJSON($response);
		}
	}
}
