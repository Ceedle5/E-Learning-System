<?php

namespace App\Models;

use CodeIgniter\Model;

class VendorModel extends Model
{
    protected $db;
    protected $session;
    protected $table = 'tbl_vendor_accreditation';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'transactionID',
        'application',
        'accountName',
        'branch',
        'accountNumber',
        'contactPerson',
        'contactNumber',
        'tin',
        'address',
        'businessAddress',
        'emailAddress',
        'employeeName',
        'position',
        'applicationDate',
        'itemType',
        'company',
        'attachment',
        'idUpload',
        'holder',
        'sequence',
        'createdAt',
        'departmentName',
        'tradeDate',
        'EmployeeNo',
        'requestorId'
    ];


    public function __construct()
    {
        $this->db = \Config\Database::connect('ffe');
        $this->session = \Config\Services::session();
        helper('utility');
    }


    // public function saveForm(array $data)
    // {
    //     try {
    //         $builder = $this->db->table('tbl_vendor_accreditation');

    //         $formatDate = function ($date) {
    //             if (empty($date) || $date === '0000-00-00' || strtolower($date) === 'n/a') {
    //                 return null;
    //             }
    //             $timestamp = strtotime($date);
    //             return $timestamp ? date('Y-m-d', $timestamp) : null;
    //         };

    //         $insertData = [
    //             'transactionID'     => $data['transactionID'] ?? $this->generateTransactionId(),
    //             'application'       => $data['application'],
    //             'accountName'       => $data['accountName'],
    //             'branch'            => $data['branch'],
    //             'accountNumber'     => $data['accountNumber'],
    //             'tradeName'         => $data['tradeName'],
    //             'contactPerson'     => $data['contactPerson'],
    //             // 'contactNumber'     => $data['contactNumber'],
    //             'tin'               => $data['tin'],
    //             // 'address'           => $data['address'],
    //             'businessAddress'   => $data['businessAddress'],
    //             'emailAddress'      => $data['emailAddress'],
    //             // 'empEmail'          => $data['empEmail'],
    //             // 'department'        => $data['department'],
    //             // 'employeeName'      => $data['employeeName'],
    //             // 'position'          => $data['position'],
    //             'applicationDate'   => $formatDate($data['applicationDate']),
    //             'itemType'          => $data['itemType'],
    //             // 'empType'           => $data['empType'],
    //             'company'           => $data['company'],
    //             // 'companyEmployee'   => $data['companyEmployee'],
    //             // 'attachment'        => $data['attachment'],
    //             'attachment'        => $data['attachment'],

    //             // 'idUpload'          => $data['idUpload'],
    //             // 'formType'          => $data['formType'],
    //             'tradeDate'            => $data['tradeDate'],
    //             'holder'            => $data['signatory'],
    //             'sequence'          => $data['sequence'],
    //             'createdAt'         => date('Y-m-d H:i:s'),
    //             'departmentName'    => $data['departmentName'],
    //             'EmployeeNo'        => $data['EmployeeNo'],
    //             'requestorId'            => $data['requestorId'],
    //         ];

    //         foreach ($insertData as $key => $value) {
    //             if ($value === '') {
    //                 $insertData[$key] = null;
    //             }
    //         }


    //         $builder->insert($insertData);

    //         if ($this->db->affectedRows() > 0) {
    //             return [
    //                 'success' => true,
    //                 'icon'    => 'success',
    //                 'message' => 'Vendor accreditation form has been saved successfully.'
    //             ];
    //         }

    //         return [
    //             'success' => false,
    //             'icon'    => 'error',
    //             'message' => 'Failed to save vendor accreditation data.'
    //         ];
    //     } catch (\Throwable $e) {
    //         log_message('error', '[VendorModel::saveForm] ' . $e->getMessage());
    //         return [
    //             'success' => false,
    //             'icon'    => 'error',
    //             'message' => 'Database error: ' . $e->getMessage()
    //         ];
    //     }
    // }



    public function saveForm(array $data)
    {
        try {
            $builder = $this->db->table('tbl_vendor_accreditation');

            // Convert company array → comma-separated string (SQL Server does not accept array)
            if (isset($data['company']) && is_array($data['company'])) {
                $data['company'] = implode(',', $data['company']);
            }

            // Convert dates (clean & validate)
            $formatDate = function ($date) {
                if (empty($date) || $date === '0000-00-00' || strtolower($date) === 'n/a') {
                    return null;
                }
                $timestamp = strtotime($date);
                return $timestamp ? date('Y-m-d', $timestamp) : null;
            };

            $insertData = [
                'transactionID'     => $data['transactionID'] ?? null,
                'application'       => $data['application'] ?? null,
                'accountName'       => $data['accountName'] ?? null,
                'branch'            => $data['branch'] ?? null,
                'accountNumber'     => $data['accountNumber'] ?? null,
                'tradeName'         => $data['tradeName'] ?? null,
                'tradeDate'         => $formatDate($data['tradeDate'] ?? null),
                'contactPerson'     => $data['contactPerson'] ?? null,
                'tin'               => $data['tin'] ?? null,
                'businessAddress'   => $data['businessAddress'] ?? null,
                'emailAddress'      => $data['emailAddress'] ?? null,
                'applicationDate'   => $formatDate($data['applicationDate'] ?? null),
                'itemType'          => $data['itemType'] ?? null,
                'company'           => $data['company'] ?? null,
                'attachment'        => $data['attachment'] ?? null,
                'holder'            => $data['signatory'] ?? null,
                'sequence'          => $data['sequence'] ?? 1,
                'createdAt'         => $data['createdAt'] ?? date('Y-m-d H:i:s'),
                'departmentName'    => $data['departmentName'] ?? null,
                'EmployeeNo'        => $data['EmployeeNo'] ?? null,
                'requestorId'       => $data['requestorId'] ?? null,
                'status'            => 'Pending',
            ];

            // Convert empty strings to NULL
            foreach ($insertData as $key => $value) {
                if ($value === "" || $value === []) {
                    $insertData[$key] = null;
                }
            }

            // Insert
            $builder->insert($insertData);

            if ($this->db->affectedRows() > 0) {
                return [
                    'success' => true,
                    'icon'    => 'success',
                    'message' => 'Vendor accreditation form has been saved successfully.'
                ];
            }

            return [
                'success' => false,
                'icon'    => 'error',
                'message' => 'Failed to save vendor accreditation data.'
            ];
        } catch (\Throwable $e) {
            log_message('error', '[VendorModel::saveForm] ' . $e->getMessage());
            return [
                'success' => false,
                'icon'    => 'error',
                'message' => 'Database error: ' . $e->getMessage()
            ];
        }
    }

    public function getAttachmentDocuments($transactionID)
    {
        try {
            $builder = $this->db->table('tbl_vendor_accreditation');
            $result = $builder->select('attachment')
                ->where('transactionID', $transactionID)
                ->get()
                ->getRow();

            if ($result && !empty($result->attachment)) {
                return json_decode($result->attachment, true);
            }

            return [];
        } catch (\Throwable $e) {
            log_message('error', '[VendorModel::getAttachmentDocuments] ' . $e->getMessage());
            return [];
        }
    }


    public function getDocumentsByTransaction($transactionID)
    {
        try {
            $builder = $this->db->table('tblVendorDocuments');
            $query = $builder->where('transactionID', $transactionID)
                ->orderBy('uploadedAt', 'ASC')
                ->get();

            return $query->getResultArray();
        } catch (\Throwable $e) {
            log_message('error', '[VendorModel::getDocumentsByTransaction] ' . $e->getMessage());
            return [];
        }
    }

    public function saveDocuments($documents)
    {
        if (empty($documents)) return [];

        try {
            $builder = $this->db->table('tblVendorDocuments');
            $savedDocuments = [];

            foreach ($documents as $doc) {
                if (empty($doc['filePath'])) continue;

                $insertData = [
                    'transactionID' => $doc['transactionID'],
                    'docName'       => $doc['docName'],
                    'filePath'      => $doc['filePath'],
                    'uploadedAt'    => $doc['uploadedAt'] ?? date('Y-m-d H:i:s')
                ];

                $builder->insert($insertData);

                $insertedId = $this->db->insertID();

                $savedDocuments[] = [
                    'id'            => $insertedId,
                    'transactionID' => $insertData['transactionID'],
                    'docName'       => $insertData['docName'],
                    'filePath'      => $insertData['filePath'],
                    'uploadedAt'    => $insertData['uploadedAt']
                ];
            }

            return $savedDocuments;
        } catch (\Throwable $e) {
            log_message('error', '[VendorModel::saveDocuments] ' . $e->getMessage());
            return [];
        }
    }


    public function generateTransactionId()
    {
        $lastId = $this->getNextPafId();
        $currentYear = date('Y');
        return sprintf('VAF-%d-%09d', $currentYear, $lastId);
    }

    private function getNextPafId()
    {
        $builder = $this->db->table('tbl_vendor_accreditation');
        $lastRecord = $builder->select('id')
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        return $lastRecord ? $lastRecord['id'] + 1 : 1;
    }


    public function saveSequence($data)
    {
        return $this->db->table('tbl_holder_sequence')->insert([
            'itemType'       => $data['itemType'] ?? null,
            'sequence'       => $data['sequence'] ?? null,
            'signatory'      => $data['signatory'] ?? null,
            'departmentName' => $data['departmentName'] ?? null,
            'approval_group' => $data['approval_group'] ?? null,
            'holder'         => $data['holder'] ?? null
        ]);
    }


    public function getApproverById($id)
    {
        $sql = "
        SELECT 
            hs.id,
            hs.itemType,
            hs.sequence,
            hs.signatory,
            hs.departmentName,
            hs.approval_group,
            hs.holder,
            emp.employeeName,
            emp.employeeNo
        FROM tbl_holder_sequence hs
        LEFT JOIN DRC_Employee emp ON hs.signatory = CAST(emp.systemId AS VARCHAR(100))
        WHERE hs.id = ?
    ";

        return $this->db->query($sql, [$id])->getRow();
    }

    public function listApprovers()
    {
        $sql = "
        SELECT 
            hs.id,
            hs.itemType,
            hs.sequence,
            hs.signatory,
            hs.departmentName,
            hs.approval_group,
            hs.holder,
            emp.employeeName,
            emp.employeeNo
        FROM tbl_holder_sequence hs
        LEFT JOIN DRC_Employee emp ON hs.signatory = CAST(emp.systemId AS VARCHAR(100))
        ORDER BY 
            CASE WHEN hs.itemType IS NULL THEN 1 ELSE 0 END,
            hs.itemType,
            hs.sequence,
            hs.approval_group
    ";

        return $this->db->query($sql)->getResult();
    }



    public function updateSequence($id, $data)
    {
        return $this->db->table('tbl_holder_sequence')
            ->where('id', $id)
            ->update([
                'itemType'       => $data['itemType'] ?? null,
                'sequence'       => $data['sequence'] ?? null,
                'signatory'      => $data['signatory'] ?? null,
                'departmentName' => $data['departmentName'] ?? null,
                'approval_group' => $data['approval_group'] ?? null,
                'holder'         => $data['holder'] ?? null
            ]);
    }

    public function deleteSequence($id)
    {
        try {
            $result = $this->db->table('tbl_holder_sequence')
                ->where('id', $id)
                ->delete();

            $affectedRows = $this->db->affectedRows();

            log_message('info', 'Delete query executed. Affected rows: ' . $affectedRows);

            return $affectedRows > 0;
        } catch (\Exception $e) {
            log_message('error', 'Delete error: ' . $e->getMessage());
            return false;
        }
    }



    public function getHolderByType($itemType)
    {
        $builder = $this->db->table('tbl_holder_sequence');
        $builder->select('signatory');
        $builder->where('itemType', $itemType);
        $builder->orderBy('sequence', 'ASC');
        $builder->limit(1);
        $row = $builder->get()->getRowArray();
        return $row['signatory'] ?? null;
    }





    public function forApprovalList($systemId)
    {
        $sql = "
        SELECT 
            a.id,
            a.application,
            a.accountName,
            a.branch,
            a.accountNumber,
            a.tradeName,
            a.contactPerson,
            a.tin,
            a.businessAddress,
            a.emailAddress,
            a.applicationDate,
            a.itemType,
            a.company,
            a.attachment,
            a.createdAt,
            a.holder,
            a.status,
            e.employeeName AS holderName,
            a.sequence,
            a.transactionId
        FROM tbl_vendor_accreditation AS a
        LEFT JOIN DRC_Employee e 
            ON CHARINDEX(',' + CONVERT(VARCHAR(20), e.systemId) + ',', ',' + a.holder + ',') > 0
           AND e.systemId = ?
        WHERE CHARINDEX(',' + CONVERT(VARCHAR(20), ?) + ',', ',' + a.holder + ',') > 0
        ORDER BY a.id ASC;
    ";

        return $this->db->query($sql, [$systemId, $systemId])->getResult();
    }



    public function category()
    {
        $sql = "SELECT  MIN(itemType) AS id, itemType AS name FROM tbl_holder_sequence GROUP BY itemType ORDER BY name;";
        return $this->db->query($sql)->getResult();
    }

    // public function employee()
    // {
    //     $sql = "SELECT systemId as id, employeeName as name FROM DRC_Employee WHERE employmentStatus NOT IN ('Resigned', 'Terminated', 'Inactive')";
    //     return $this->db->query($sql)->getResult();
    // }

    public function employee()
    {
        $sql = "SELECT systemId as id, employeeName as name, employeeNo FROM DRC_Employee WHERE employmentStatus NOT IN ('Resigned', 'Terminated', 'Inactive')";
        return $this->db->query($sql)->getResult();
    }


    public function department()
    {
        $sql = " SELECT DISTINCT UPPER(departmentName) AS id,  UPPER(departmentName) AS name FROM DRC_Employee WHERE departmentName IS NOT NULL
          AND LTRIM(RTRIM(departmentName)) <> '' AND employmentStatus <> 'Resigned' ORDER BY UPPER(departmentName)";

        return $this->db->query($sql)->getResult();
    }



    public function sequence()
    {
        $sql = "SELECT MIN(sequence) AS id, CAST(sequence AS varchar(50)) AS name FROM tbl_holder_sequence GROUP BY sequence ORDER BY sequence;";
        return $this->db->query($sql)->getResult();
    }

    public function apgroup()
    {
        $sql = "SELECT  MIN(approval_group) AS id, approval_group AS name FROM tbl_holder_sequence WHERE approval_group IS NOT NULL GROUP BY approval_group ORDER BY approval_group;";
        return $this->db->query($sql)->getResult();
    }





    public function getDocumentsByTransactionId($transactionID)
    {
        return $this->db->table('tblVendorDocuments')
            ->select('id, transactionID, docName, filePath, uploadedAt')
            ->where('transactionID', $transactionID)
            ->get()
            ->getResultArray();
    }


    public function decision_list($transactionID)
    {
        $builder = $this->db->table('tbl_approval_history a');
        $builder->select("
            a.id,
            a.transactionID,
            a.sequence AS stage,
            a.approver_name AS decision_by,
            a.decision AS decision_status,
            a.remarks AS decision_remarks,
            a.approved_date AS decision_stamp,
            a.status
        ");
        $builder->where('a.transactionID', $transactionID);
        $builder->orderBy('a.sequence', 'ASC');

        $query = $builder->get();
        return $query->getResult();
    }


    public function asset_for_acceptance($employee_id)
    {
        $sql = "
            SELECT  
                a.id, 
                a.transactionID,
                a.sequence,
                a.approver_name,
                a.decision,
                a.remarks,
                a.approved_date,
                a.status
            FROM tbl_approval_history a
            INNER JOIN tbl_vendor_accreditation v ON a.transactionID = v.transactionID
            WHERE v.next_approver = ?
            ORDER BY a.transactionID, a.sequence ASC
        ";

        return $this->db->query($sql, [$employee_id])->getResult();
    }
    public function getApprovedHistory($transactionID)
    {
        $sql = "
        SELECT 
            sequence,
            approver_name,
            decision,
            remarks,
            approved_date,
            status
        FROM tbl_approval_history
        WHERE transactionID = ?
          AND (decision = 'Approved' OR status = 'Approved')
        ORDER BY sequence ASC
    ";

        $query = $this->db->query($sql, [$transactionID]);
        return $query->getResult();
    }


    public function requested($systemId)
    {
        $sql = "
            SELECT 
                a.id,
                a.application,
                a.accountName,
                a.branch,
                a.accountNumber,
                a.tradeName,
                a.contactPerson,
                a.tin,
                a.businessAddress,
                a.emailAddress,
                a.applicationDate,
                a.itemType,
                a.company,
                a.attachment,
                a.createdAt,
                a.remarks,
                a.holder,
                a.requestorId,
                a.status,
                emp.employeeName AS holderName,
                a.sequence,
                a.transactionId
            FROM tbl_vendor_accreditation AS a
            OUTER APPLY (
                SELECT TOP 1 e.employeeName
                FROM STRING_SPLIT(a.holder, ',') AS s
                JOIN DRC_Employee e ON e.systemId = TRY_CAST(s.value AS INT)
            ) AS emp
            WHERE a.EmployeeNo = ?;
        ";

        return $this->db->query($sql, [$systemId])->getResult();
    }



    public function details($transactionId)
    {
        $sql = "
            SELECT 
                a.id,
                a.application,
                a.accountName,
                a.branch,
                a.accountNumber,
                a.tradeName,
                a.contactPerson,
                a.tin,
                a.businessAddress,
                a.emailAddress,
                a.applicationDate,
                a.itemType,
                a.company,
                a.attachment,
                a.createdAt,
                a.holder,
                a.status,
                a.rtr_sequence,
                emp.employeeName AS holderName,
                a.sequence,
                a.transactionId
            FROM tbl_vendor_accreditation AS a
            LEFT JOIN DRC_Employee AS emp 
                ON CHARINDEX(',' + CONVERT(VARCHAR(20), emp.systemId) + ',', ',' + a.holder + ',') > 0
            WHERE a.transactionId = ?
            ORDER BY a.id ASC
        ";

        return $this->db->query($sql, [$transactionId])->getRow();
    }


    public function document_list($transactionId)
    {
        $sql = "
        SELECT 
            d.id,
            d.transactionID,
            d.docName AS document_name,
            d.filePath AS file_path,
            CONVERT(VARCHAR, d.uploadedAt, 120) AS uploaded_at,
            v.accountName,
            v.tradeName
        FROM dbo.tblVendorDocuments d
        INNER JOIN dbo.tbl_vendor_accreditation v 
            ON d.transactionID = v.transactionID
        WHERE d.transactionID = ?
        ORDER BY d.uploadedAt DESC
    ";

        return $this->db->query($sql, [$transactionId])->getResultArray();
    }


    /**
     * Get document by ID from tblVendorDocuments
     * 
     * @param int $documentId
     * @return array|null
     */
    public function getDocumentById($documentId)
    {
        try {
            $builder = $this->db->table('tblVendorDocuments');
            $query = $builder->where('id', $documentId)->get();

            $result = $query->getRowArray();

            if ($result) {
                log_message('info', "Document {$documentId} retrieved successfully");
            } else {
                log_message('error', "Document {$documentId} not found");
            }

            return $result;
        } catch (\Throwable $e) {
            log_message('error', '[VendorModel::getDocumentById] ' . $e->getMessage());
            return null;
        }
    }
    public function getPendingRtrRecord($transactionID, $requestorSystemId)
    {
        try {
            log_message('info', "Searching RTR: Transaction={$transactionID}, Requestor={$requestorSystemId}");

            $result = $this->db->table('tbl_rtr_tracking')
                ->where('transactionID', $transactionID)
                ->where('requestor', $requestorSystemId)
                ->where('isValidate', 0)
                ->orderBy('id', 'DESC')
                ->get()
                ->getRow();

            if ($result) {
                log_message('info', "RTR record found: ID {$result->id}");
            } else {
                log_message('error', "No pending RTR found for {$transactionID}");
            }

            return $result;
        } catch (\Throwable $e) {
            log_message('error', '[VendorModel::getPendingRtrRecord] ' . $e->getMessage());
            return null;
        }
    }
    // public function saveVendorDocument($transactionID, $attachmentPath)
    // {
    //     return $this->db->table('tblVendorDocuments')->insert([
    //         'transactionID' => $transactionID,
    //         'docName'       => 'Vendor Attachment (Corrected - ' . date('Y-m-d H:i:s') . ')',
    //         'filePath'      => $attachmentPath,
    //         'uploadedAt'    => date('Y-m-d H:i:s')
    //     ]);
    // }

    /**
     * Save vendor document and return inserted ID
     * 
     * @param string $transactionID
     * @param string $attachmentPath
     * @param string|null $docName
     * @param string|null $uploadedBy
     * @return int|false
     */
    public function saveVendorDocument($transactionID, $attachmentPath, $docName = null, $uploadedBy = null)
    {
        try {
            $insertData = [
                'transactionID' => $transactionID,
                'docName'       => $docName ?? 'Vendor Attachment - ' . date('Y-m-d H:i:s'),
                'filePath'      => $attachmentPath,
                'uploadedAt'    => date('Y-m-d H:i:s')
            ];

            $builder = $this->db->table('tblVendorDocuments');
            $builder->insert($insertData);

            $insertedId = $this->db->insertID();

            if ($insertedId) {
                log_message('info', "Document inserted with ID: {$insertedId}");
                return $insertedId;
            }

            log_message('error', "Failed to insert document");
            return false;
        } catch (\Throwable $e) {
            log_message('error', '[VendorModel::saveVendorDocument] ' . $e->getMessage());
            return false;
        }
    }




    // public function saveDocuments($documents)
    // {
    //     $builder = $this->db->table('tblVendorDocuments');

    //     foreach ($documents as $doc) {
    //         if (empty($doc['filePath'])) continue;
    //         $existing = $builder->where('transactionID', $doc['transactionID'])->get()->getRow();

    //         if ($existing) {
    //             $builder->where('transactionID', $doc['transactionID'])
    //                 ->update([
    //                     'docName'  => $doc['docName'],
    //                     'filePath' => $doc['filePath']
    //                 ]);
    //         } else {
    //             $builder->insert($doc);
    //         }
    //     }
    // }


    /**
     * Complete RTR record with document
     * Stores document info as JSON in tbl_rtr_tracking
     * 
     * @param int $id RTR record ID
     * @param string $remarks Resubmit remarks
     * @param array $newDocument Document array with id, transactionID, docName, filePath, uploadedAt
     * @return bool
     */
    public function completeRtrRecord($id, $remarks, $newDocument)
    {
        try {
            // Get existing RTR record
            $rtrRecord = $this->db->table('tbl_rtr_tracking')
                ->where('id', $id)
                ->get()
                ->getRow();

            if (!$rtrRecord) {
                log_message('error', "RTR record {$id} not found");
                return false;
            }

            // Parse existing attachments from RTR record
            $existingAttachments = [];
            if (!empty($rtrRecord->attachment)) {
                $decoded = json_decode($rtrRecord->attachment, true);
                if (is_array($decoded)) {
                    $existingAttachments = $decoded;
                }
            }

            // Append new document to RTR attachments
            $existingAttachments[] = [
                'id'            => $newDocument['id'],
                'transactionID' => $newDocument['transactionID'],
                'docName'       => $newDocument['docName'],
                'filePath'      => $newDocument['filePath'],
                'uploadedAt'    => $newDocument['uploadedAt']
            ];

            // Convert to JSON
            $attachmentJson = json_encode($existingAttachments);

            log_message('info', "RTR {$id} attachments JSON: " . $attachmentJson);

            // Update RTR record
            $result = $this->db->table('tbl_rtr_tracking')->update([
                'isValidate'        => 1,
                'resubmit_date'     => date('Y-m-d H:i:s'),
                'resubmit_remarks'  => $remarks,
                'attachment'        => $attachmentJson  // JSON string, not file path
            ], ['id' => $id]);

            if ($result) {
                log_message('info', "RTR record {$id} completed with JSON attachments");
            } else {
                log_message('error', "Failed to complete RTR record {$id}");
            }

            return $result;
        } catch (\Throwable $e) {
            log_message('error', '[VendorModel::completeRtrRecord] ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update vendor after RTR resubmission
     * - Appends new document to JSON array
     * - Sets holder to the NEXT approver in the sequence
     * - Updates sequence to returned_to_sequence (where it was returned from)
     * 
     * @param string $transactionID
     * @param object $rtrRecord
     * @param string $remarks
     * @param string $requestorName
     * @param array $newDocument
     * @return bool
     */
    public function updateVendorAfterResubmit($transactionID, $rtrRecord, $remarks, $requestorName, $newDocument)
    {
        try {
            // Get current vendor record
            $vendor = $this->getVendorByTransactionID($transactionID);

            if (!$vendor) {
                log_message('error', "Vendor not found for transaction: {$transactionID}");
                return false;
            }

            log_message('info', "Current vendor status: {$vendor['status']}, sequence: {$vendor['sequence']}");
            log_message('info', "RTR returned_to_sequence: {$rtrRecord->returned_to_sequence}");
            log_message('info', "RTR approver (who will receive resubmission): {$rtrRecord->approver}");

            // Parse existing attachments from vendor
            $existingAttachments = [];
            if (!empty($vendor['attachment'])) {
                $decoded = json_decode($vendor['attachment'], true);
                if (is_array($decoded)) {
                    $existingAttachments = $decoded;
                    log_message('info', "Existing vendor attachments count: " . count($existingAttachments));
                }
            }

            // Append new document to vendor attachments
            $existingAttachments[] = [
                'id'            => $newDocument['id'],
                'transactionID' => $newDocument['transactionID'],
                'docName'       => $newDocument['docName'],
                'filePath'      => $newDocument['filePath'],
                'uploadedAt'    => $newDocument['uploadedAt']
            ];

            log_message('info', "Total vendor attachments after append: " . count($existingAttachments));

            // Convert to JSON
            $updatedAttachmentsJson = json_encode($existingAttachments);

            // IMPORTANT: Set sequence back to where it was returned from
            // The holder is the approver who returned it (they need to review again)
            $newSequence = $rtrRecord->returned_to_sequence;
            $newHolder = $rtrRecord->approver;

            log_message('info', "Setting vendor - Holder: {$newHolder}, Sequence: {$newSequence}");

            // Update vendor record
            $sql = "
            UPDATE tbl_vendor_accreditation 
            SET 
                holder = CAST(? AS VARCHAR(20)),
                sequence = ?,
                status = 'FOR APPROVAL',
                remarks = ?,
                approved_date = ?,
                attachment = ?,
                rtr_approver = NULL,
                rtr_sequence = NULL
            WHERE transactionID = ?";

            $result = $this->db->query($sql, [
                $newHolder,  // The approver who returned it
                $newSequence,  // The sequence it was returned from
                "Document updated by {$requestorName}: {$remarks}",
                date('Y-m-d H:i:s'),
                $updatedAttachmentsJson,  // JSON string with all documents
                $transactionID
            ]);

            if ($result) {
                log_message('info', "Vendor {$transactionID} updated - Holder: {$newHolder}, Sequence: {$newSequence}, Status: FOR APPROVAL");
                log_message('info', "Total documents: " . count($existingAttachments));
            } else {
                log_message('error', "Failed to update vendor {$transactionID}");
            }

            return $result;
        } catch (\Throwable $e) {
            log_message('error', '[VendorModel::updateVendorAfterResubmit] ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return false;
        }
    }

    /**
     * Get vendor by transaction ID
     * Returns array (not object)
     */
    public function getVendorByTransactionID($transactionID)
    {
        try {
            $builder = $this->db->table('tbl_vendor_accreditation');
            $query = $builder->where('transactionID', $transactionID)->get();

            $result = $query->getRowArray();  // Array, not object

            if ($result) {
                log_message('info', "Vendor found: {$transactionID}");
            } else {
                log_message('error', "Vendor not found: {$transactionID}");
            }

            return $result;
        } catch (\Throwable $e) {
            log_message('error', '[VendorModel::getVendorByTransactionID] ' . $e->getMessage());
            return null;
        }
    }


    public function logApprovalHistory($data)
    {
        return $this->db->table('tbl_approval_history')->insert($data);
    }
    public function getApprovalHistory($transactionID)
    {
        $sql = "
                    SELECT 
                a.sequence,
                a.approver_name,
                a.decision,
                a.remarks,
                a.approved_date,
                a.status,
                b.EmployeeNo,
                c.employeeName
            FROM 
                tbl_approval_history a
            LEFT JOIN 
                tbl_vendor_accreditation b ON a.transactionID = b.transactionID
            LEFT JOIN 
                DRC_Employee c ON b.EmployeeNo = c.employeeNo   
            WHERE 
                a.transactionID = ?
            ORDER BY 
                a.approved_date DESC;

        ";

        $query = $this->db->query($sql, [$transactionID]);
        $results = $query->getResult();

        $data = [];
        foreach ($results as $r) {
            $data[] = [
                'sequence'      => $r->sequence ?? '',
                'approver_name' => $r->approver_name ?? '',
                'employeeName' => $r->employeeName ?? '',

                'decision'      => $r->decision ?? '',
                'remarks'       => $r->remarks ?? '',
                'approved_date' => $r->approved_date ?? '',
                'status'        => $r->status ?? '',
            ];
        }

        return $data;
    }
}
