<?php

namespace App\Controllers\FFE;

use App\Controllers\BaseController;
use App\Models\VendorModel;

class ApprovalSequence extends BaseController
{
    protected $session;
    protected $ffeDb;
    protected $rrmModel;
    protected $vendorModel;

    public function __construct()
    {
        $this->ffeDb = \Config\Database::connect('ffe');
        $this->session = \Config\Services::session();

        $this->vendorModel = new VendorModel();
    }


    public function index()
    {
        if (!session()->has('loggedIn')) {
            return redirect()->to(base_url('welcome'));
        }

        return view('ffe/approvalSequence');
    }




    public function listData()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setBody('Forbidden');
        }

        $systemId = $this->session->get('systemId');

        if (!$systemId) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'System ID missing']);
        }

        $approvalList = $this->vendorModel->listApprovers();

        $data = [];
        foreach ($approvalList as $row) {
            $data[] = [
                'id' => $row->id,
                'itemType' => $row->itemType,
                'sequence' => $row->sequence,
                'signatory' => $row->signatory,
                'departmentName' => $row->departmentName,
                'employeeName' => $row->employeeName,
                'employeeNo' => $row->employeeNo,
                // 'approval_group' => $row->approval_group ?? null, 
            ];
        }
        return $this->response->setJSON(['data' => $data]);
    }

    public function getCategory()
    {
        $data = $this->vendorModel->category();

        return $this->response->setJSON($data);
    }

    public function getEmployee()
    {
        $data = $this->vendorModel->employee();

        return $this->response->setJSON($data);
    }


    public function getDepartment()
    {
        $data = $this->vendorModel->department();

        return $this->response->setJSON($data);
    }


    public function getSequence()
    {
        $data = $this->vendorModel->sequence();

        return $this->response->setJSON($data);
    }

    public function getApprovalGroup()
    {
        $data = $this->vendorModel->apgroup();

        return $this->response->setJSON($data);
    }

    public function saveApprover()
    {
        if ($this->request->getMethod() !== 'post') {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid request method.'
            ]);
        }

        $data = $this->request->getPost();
        if (empty($data)) {
            $data = $this->request->getJSON(true);
        }


        $insertData = [
            'itemType'       => $data['item_type'] ?? null,
            'sequence'       => $data['sequence'] ?? null,
            'signatory'      => $data['signatory'] ?? null,
            'departmentName' => $data['department'] ?? null,
            // 'approval_group' => $data['approval_group'] ?? null,
            'holder'         =>     $data['employee_no'] ?? null
        ];


        // print_r($data);
        // return false;



        if ($this->vendorModel->saveSequence($insertData)) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Approver added successfully.'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to add approver.'
        ]);
    }





    public function getApprover()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setBody('Forbidden');
        }

        $id = $this->request->getPost('id');

        if (!$id) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'ID is required'
            ]);
        }

        $data = $this->vendorModel->getApproverById($id);

        if ($data) {
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $data
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Approver not found'
        ]);
    }

    public function updateApprover()
    {
        if ($this->request->getMethod() !== 'post') {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid request method.'
            ]);
        }

        $data = $this->request->getPost();
        if (empty($data)) {
            $data = $this->request->getJSON(true);
        }

        $id = $data['id'] ?? null;

        if (!$id) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'ID is required'
            ]);
        }

        $updateData = [
            'itemType'       => $data['item_type'] ?? null,
            'sequence'       => $data['sequence'] ?? null,
            'signatory'      => $data['signatory'] ?? null,
            'departmentName' => $data['department'] ?? null,
            // 'approval_group' => $data['approval_group'] ?? null,
            'holder'         => $data['employee_no'] ?? null
        ];

        if ($this->vendorModel->updateSequence($id, $updateData)) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Approver updated successfully.'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to update approver.'
        ]);
    }

    public function deleteApprover()
    {
        if (!$this->request->isAJAX() && $this->request->getMethod() !== 'post') {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid request method'
            ]);
        }

        $id = $this->request->getPost('id');

        log_message('info', 'Delete request received for ID: ' . $id);

        if (!$id) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'No ID provided'
            ]);
        }

        try {
            $exists = $this->vendorModel->getApproverById($id);

            if (!$exists) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Approver not found'
                ]);
            }

            $result = $this->vendorModel->deleteSequence($id);

            if ($result) {
                log_message('info', 'Successfully deleted approver ID: ' . $id);
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Approver deleted successfully.'
                ]);
            }

            log_message('error', 'Failed to delete approver ID: ' . $id);
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete approver.'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Exception deleting approver: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'An error occurred: ' . $e->getMessage()
            ]);
        }
    }




    public function loadEmployees()
    {
        $db = $this->ffeDb;

        $sql = "
            SELECT 
                systemId,
                employeeNo,
                employeeName,
                departmentName,
                position,
                employmentStatus
            FROM DRC_Employee
            WHERE employmentStatus NOT IN ('Resigned', 'Terminated', 'Inactive')
            ORDER BY employeeName ASC
        ";

        $results = $db->query($sql)->getResult();

        return $this->response->setJSON([
            'status' => 'success',
            'data' => $results
        ]);
    }



    public function getSequences()
    {
        $db = $this->ffeDb;

        $sql = "
            SELECT 
                hs.id,
                hs.itemType,
                hs.sequence,
                hs.signatory,
                hs.departmentName,
                hs.approval_group,
                emp.employeeName,
                emp.employeeNo,
                emp.position,
                emp.departmentName as emp_department
            FROM tbl_holder_sequence hs
            LEFT JOIN DRC_Employee emp ON hs.signatory = CAST(emp.systemId AS VARCHAR(100))
            ORDER BY 
                CASE WHEN hs.itemType IS NULL THEN 1 ELSE 0 END,
                hs.itemType,
                hs.sequence,
                hs.approval_group
        ";

        $results = $db->query($sql)->getResult();

        return $this->response->setJSON([
            'status' => 'success',
            'data' => $results
        ]);
    }
}
