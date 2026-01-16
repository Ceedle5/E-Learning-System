<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class NewController extends BaseController
{
    // public function index()
    // {
       
    //         return view('NewView');
        
    // }

    protected $session;
    protected $db;
    protected $table = 'purchase_orders';
    //profile_practice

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
            return view('NewView');
        }
    }

    public function save()
    {
        if (!$this->session->has('loggedIn')) {
            $this->session->destroy();
            return redirect()->to(base_url('welcome'));
        } else {
            // Get user ID from session
            $uid = $this->session->UserID;
            $data = $this->request->getJSON(true);
            $data['created_by'] = $uid;

            // Handle Mode of Payment
            if (isset($data['mode_of_pay']) && $data['mode_of_pay'] === "Others") {
                $data['mode_of_pay'] = $data['otherPayment']; // Save user input instead
            }
            unset($data['otherPayment']); // Remove unnecessary field

            $documents = $data['documents'];
            unset($data['documents']);

            foreach ($documents as $item) {
                $file = $this->storeDocument(
                    $data['payment_ref_no'],
                    $item['base64_file'],
                    $item['extension_file'],
                    $item['original_file_name']
                );
                $data['ProofFile'] = $file['path'];
            }

            $result = $this->insertOrUpdate($data);

            // Return success result
            return $this->response->setJSON($result);
        }
    }

    private function storeDocument($code, $base64File, $extensionFile, $originalFileName)
    {
        $baseDir = 'assets/uploads/dealerspayables/' . $code . '/';

        // Ensure the directory exists
        if (!is_dir($baseDir)) {
            if (!mkdir($baseDir, 0755, true)) {
                throw new \Exception("Failed to create directory: " . $baseDir);
            }
        }

        // Sanitize the original filename (replace spaces with underscores)
        $safeFileName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', pathinfo($originalFileName, PATHINFO_FILENAME));
        $newFileName = $safeFileName . '.' . $extensionFile;

        $path = $baseDir . $newFileName;

        // Save the file
        $fileContent = base64_decode($base64File);
        file_put_contents($path, $fileContent);

        return ['path' => $path, 'fileName' => $newFileName, 'directory' => $baseDir];
    }


    private function insertOrUpdate($data)
    {
        $tableName = 'dealerspayables_records';
        $builder = $this->db->table($tableName);

        // Ensure ID is provided (from purchase_orders)
        if (!isset($data['id']) || empty($data['id'])) {
            return ['status' => 'ERROR', 'message' => 'ID is missing!'];
        }

        // Check if record exists
        $builder->where('id', $data['id']);
        $query = $builder->get();

        if ($query->getNumRows() > 0) {
            // If record exists, update it
            $existingRecord = $query->getRow();

            // Retain old ProofFile if no new file is uploaded
            if (empty($data['ProofFile'])) {
                $data['ProofFile'] = $existingRecord->ProofFile;
            }

            $builder->where('id', $data['id']);
            $builder->update($data);

            return ['status' => 'SUCCESS', 'message' => 'Successfully updated!', 'id' => $data['id']];
        } else {
            // Insert with the provided ID (override auto-increment)
            $data['id'] = intval($data['id']); // Ensure it's an integer
            $this->db->query("INSERT INTO $tableName (id, mode_of_pay, payment_ref_no,  payment_date, amount_paid, payment_status,ProofFile) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)", [
                $data['id'],
                $data['mode_of_pay'],
                $data['payment_ref_no'],
                $data['payment_date'],
                $data['amount_paid'],
                $data['payment_status'],
                $data['ProofFile']
            ]);

            return ['status' => 'SUCCESS', 'message' => 'Successfully saved!', 'id' => $data['id']];
        }
    }

    public function deleteFile()
    {
        $id = $this->request->getPost('id');

        if (!$id) {
            return $this->response->setJSON(['status' => 'ERROR', 'message' => 'Missing ID']);
        }

        $table = 'dealerspayables_records';
        $builder = $this->db->table($table);

        // Get existing file path
        $builder->where('id', $id);
        $record = $builder->get()->getRow();

        if (!$record || empty($record->ProofFile)) {
            return $this->response->setJSON(['status' => 'ERROR', 'message' => 'File not found']);
        }

        // Delete file from server
        $filePath = FCPATH . $record->ProofFile;
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Update database: Set ProofFile to empty
        $builder->where('id', $id);
        $builder->update(['ProofFile' => '']);

        return $this->response->setJSON(['status' => 'SUCCESS', 'message' => 'File deleted']);
    }




    //for display data
    public function listData()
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

            $builder = $this->db->table('purchase_orders po'); // ' table_name alias'
            $builder->select('po.id, sc.name company_name, po.order_no, s.invoice_no, po.quantity, dpr.payment_ref_no, dpr.payment_status, dpr.amount_paid, dpr.payment_date, dpr.mode_of_pay, dpr.ProofFile'); // arrangement ng columns sa table view
            $builder->join('system_companies sc', 'sc.id = po.id', 'left'); //'ikokonek na table_name alias', alias
            $builder->join('sales s', 's.id = po.id', 'left');
            $builder->join('dealerspayables_records dpr', 'dpr.id=po.id', 'left');

            // Get total records before filtering
            $totalBuilder = clone $builder;
            $totalRecords = $totalBuilder->countAllResults(false);

            // Search filter (if provided)
            if (!empty($search)) {
                $builder->groupStart()
                    ->like('sc.name', $search)
                    ->orLike('po.order_no', $search)
                    ->orLike('s.invoice_no', $search)
                    ->orLike('po.quantity', $search)
                    ->orLike('dpr.payment_ref_no', $search)
                    ->orLike('dpr.payment_status', $search)
                    ->orLike('dpr.amount_paid', $search)
                    ->orLike('dpr.payment_date', $search)
                    ->orLike('dpr.mode_of_pay', $search)
                    ->orLike('dpr.ProofFile', $search)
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



    public function listDetails()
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
            $po_number = $this->request->getPost('po_number');

            $builder = $this->db->table('purchase_order_details pod');
            $builder->select('pod.*,si.name model_name, gv.name color_name');
            $builder->join('stock_items si', 'pod.product_code = si.code', 'left');
            $builder->join('generic_values gv', 'pod.variant = gv.code AND gv.category = "PRODUCT_COLORS"', 'left');

            $builder->where('po_order_id', $po_number);

            // Get total records before filtering
            $totalBuilder = clone $builder;
            $totalRecords = $totalBuilder->countAllResults(false);

            // Search filter (if provided)
            if (!empty($search)) {
                $builder->groupStart()
                    ->like('sc.name', $search)
                    ->orLike('po.order_no', $search)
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
