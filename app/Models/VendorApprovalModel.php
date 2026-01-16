<?php

namespace App\Models;

use CodeIgniter\Model;

class VendorApprovalModel extends Model
{
    protected $table = 'tbl_vendor_accreditation';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'transactionID',
        'holder',
        'status',
        'sequence',
        'remarks',
        'approved_date',
        'vendorId',
        'legalName',
        'rtr_approver',
        'rtr_sequence'
    ];
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect('ffe');
    }


    public function checkIfFinalApprover($transactionID, $systemId)
    {
        $vendor = $this->db->table('tbl_vendor_accreditation')
            ->where('transactionID', $transactionID)
            ->get()
            ->getRow();

        if (!$vendor) {
            return ['isFinal' => false];
        }

        $currentSequence = intval($vendor->sequence ?? 0);
        $maxSequence = $this->getMaxSequence();
        $holders = explode(',', $vendor->holder ?? '');
        $isCurrentHolder = in_array($systemId, $holders);
        $isFinalSequence = ($currentSequence == $maxSequence);

        return [
            'isFinal' => ($isCurrentHolder && $isFinalSequence),
            'currentSequence' => $currentSequence,
            'maxSequence' => $maxSequence
        ];
    }

    public function getMaxSequence()
    {
        return intval($this->db->table('tbl_holder_sequence')
            ->selectMax('sequence', 'maxSeq')
            ->get()
            ->getRow()
            ->maxSeq ?? 1);
    }


    // public function processApproval($data)
    // {
    //     $transactionID = $data['transactionID'];
    //     $decision = $data['decision'];
    //     $remarks = $data['remarks'];
    //     $vendorId = $data['vendorId'] ?? null;
    //     $legalName = $data['legalName'] ?? null;
    //     $userId = $data['userId'];
    //     $approverName = $data['approverName'];

    //     $vendor = $this->getVendorByTransaction($transactionID);

    //     if (!$vendor) {
    //         return ['status' => 'error', 'message' => 'Vendor record not found.'];
    //     }

    //     $currentSequence = intval($vendor->sequence ?? 0);
    //     $maxSequence = $this->getMaxSequence();


    //     $this->logApprovalHistory([
    //         'transactionID' => $transactionID,
    //         'sequence' => $currentSequence,
    //         'approver_id' => $userId,
    //         'approver_name' => $approverName,
    //         'decision' => $decision,
    //         'remarks' => $remarks,
    //         'approved_date' => date('Y-m-d H:i:s'),
    //         'status' => 'COMPLETED'
    //     ]);

    //     if ($decision === 'APPROVED') {
    //         $this->handleApproval(
    //             $transactionID,
    //             $vendor,
    //             $currentSequence,
    //             $maxSequence,
    //             $userId,
    //             $approverName,
    //             $remarks,
    //             $vendorId,
    //             $legalName
    //         );
    //     } elseif ($decision === 'RTR') {
    //         $this->handleRTR($transactionID, $vendor, $currentSequence, $userId, $approverName, $remarks);
    //     } elseif ($decision === 'DECLINED') {
    //         $this->handleRejection($transactionID, $decision, $remarks);
    //     }

    //     return ['status' => 'success'];
    // }


    public function processApproval($data)
    {
        $transactionID = $data['transactionID'];
        $decision = $data['decision'];
        $remarks = $data['remarks'];
        $vendorId = $data['vendorId'] ?? null;
        $legalName = $data['legalName'] ?? null;
        $userId = $data['userId'];
        $approverName = $data['approverName'];

        log_message('info', "=== Processing Approval ===");
        log_message('info', "Transaction: {$transactionID}, Decision: {$decision}, Approver: {$approverName}");
        log_message('info', "Vendor ID received: '{$vendorId}', Legal Name received: '{$legalName}'");

        $vendor = $this->getVendorByTransaction($transactionID);

        if (!$vendor) {return ['status' => 'error', 'message' => 'Vendor record not found.'];}

        $currentSequence = intval($vendor->sequence ?? 0);
        $maxSequence = $this->getMaxSequence();

        log_message('info', "Current Sequence: {$currentSequence}, Max Sequence: {$maxSequence}");

        if ($decision === 'APPROVED' && $currentSequence == 3) {
            if (empty(trim($vendorId)) || empty(trim($legalName))) {
                return ['status' => 'error','message' => 'Vendor ID and Legal Name are required for final approval.'];
            }
        }

        $this->logApprovalHistory([
            'transactionID' => $transactionID,
            'sequence' => $currentSequence,
            'approver_id' => $userId,
            'approver_name' => $approverName,
            'decision' => $decision,
            'remarks' => $remarks,
            'approved_date' => date('Y-m-d H:i:s'),
            'status' => 'COMPLETED'
        ]);

        if ($decision === 'APPROVED') {
            $this->handleApproval($transactionID,$vendor,$currentSequence,$maxSequence,$userId,$approverName,$remarks,$vendorId,$legalName);
        } elseif ($decision === 'RTR') {
            $this->handleRTR($transactionID, $vendor, $currentSequence, $userId, $approverName, $remarks);
        } elseif ($decision === 'DECLINED') {
            $this->handleRejection($transactionID, $decision, $remarks);
        }

        return ['status' => 'success'];
    }

    public function getVendorByTransaction($transactionID)
    {
        return $this->db->table('tbl_vendor_accreditation')
            ->where('transactionID', $transactionID)
            ->get()
            ->getRow();
    }

    private function handleApproval($transactionID, $vendor, $currentSequence, $maxSequence, $userId, $approverName, $remarks, $vendorId = null, $legalName = null)
    {
        $updateData = [
            'remarks' => $remarks,
            'approved_date' => date('Y-m-d H:i:s')
        ];

        if (!empty($vendorId)) {
            $updateData['vendorId'] = trim($vendorId);
        }

        if (!empty($legalName)) {
            $updateData['legalName'] = trim($legalName);
        }

        $this->db->table('tbl_vendor_accreditation')->update(
            $updateData,
            ['transactionID' => $transactionID]
        );

        $nextSequenceData = $this->findNextValidSequence(
            $currentSequence,
            $maxSequence,
            $vendor->itemType,
            $vendor->departmentName ?? null
        );

        if ($nextSequenceData) {
            $this->db->table('tbl_vendor_accreditation')->update([
                'sequence' => $nextSequenceData['sequence'],
                'holder' => $nextSequenceData['holders'],
                'status' => 'FOR APPROVAL',
            ], ['transactionID' => $transactionID]);

            log_message('info', "Transaction {$transactionID} moved to sequence {$nextSequenceData['sequence']} by {$approverName}");
        } else {
            $this->markAsCompleted(
                $transactionID,
                $userId,
                $approverName,
                'Final approval completed.',
                $vendorId,
                $legalName
            );
        }
    }



    private function findNextValidSequence($currentSequence, $maxSequence, $itemType = null, $departmentName = null)
    {
        $query = $this->db->table('tbl_holder_sequence')
            ->select('sequence, signatory, itemType, departmentName')
            ->where('sequence >', $currentSequence)
            ->where('sequence <=', $maxSequence)
            ->orderBy('sequence', 'ASC');

        $allSequences = $query->get()->getResult();

        if (empty($allSequences)) {
            return null;
        }

        $sequenceGroups = [];
        foreach ($allSequences as $record) {
            $seq = $record->sequence;
            if (!isset($sequenceGroups[$seq])) {
                $sequenceGroups[$seq] = [];
            }
            $sequenceGroups[$seq][] = $record;
        }

        foreach ($sequenceGroups as $seq => $records) {
            $matchingSignatories = [];

            foreach ($records as $record) {
                if (empty($record->signatory)) {
                    continue;
                }

                $isMatch = false;

                if ($seq == 2 && !empty($departmentName)) {
                    if ($record->departmentName === $departmentName || $record->departmentName === null) {
                        $isMatch = true;
                    }
                } elseif (!empty($itemType)) {
                    if ($record->itemType === $itemType || $record->itemType === null) {
                        $isMatch = true;
                    }
                } else {
                    $isMatch = true;
                }

                if ($isMatch) {
                    $matchingSignatories[] = $record->signatory;
                }
            }

            if (!empty($matchingSignatories)) {
                return [
                    'sequence' => $seq,
                    'holders' => implode(',', array_unique($matchingSignatories))
                ];
            }

            log_message('info', "Sequence {$seq} skipped - no matching signatories found");
        }

        return null;
    }


    // private function handleRTR($transactionID, $vendor, $currentSequence, $approverId, $approverName, $remarks)
    // {
    //     $requestorSystemId = $vendor->requestorId;

    //     if (!$requestorSystemId) {
    //         log_message('error', "No requestorId found in vendor record for {$transactionID}");
    //         return;
    //     }

    //     $requestorName = $this->getEmployeeName($requestorSystemId);

    //     $attachmentsJson = $vendor->attachment ?? '[]';

    //     $this->db->table('tbl_rtr_tracking')->insert([
    //         'transactionID' => $transactionID,
    //         'requestor' => $requestorSystemId,
    //         'requestor_name' => $requestorName,
    //         'approver' => $approverId,
    //         'approver_name' => $approverName,
    //         'rtr_date' => date('Y-m-d H:i:s'),
    //         'isValidate' => 0,
    //         'rtr_remarks' => $remarks,
    //         'returned_to_sequence' => $currentSequence,
    //         'attachment' => $attachmentsJson
    //     ]);

    //     $this->db->table('tbl_vendor_accreditation')->update([
    //         'holder' => $requestorSystemId,
    //         'status' => 'RTR',
    //         'sequence' => -1,
    //         'remarks' => "Returned by {$approverName}: {$remarks}",
    //         'rtr_approver' => $approverId,
    //         'rtr_sequence' => $currentSequence
    //     ], ['transactionID' => $transactionID]);

    //     log_message('info', "RTR: {$transactionID} → Requestor ID {$requestorSystemId}");
    // }

    private function handleRTR($transactionID, $vendor, $currentSequence, $approverId, $approverName, $remarks)
    {
        $requestorSystemId = $vendor->requestorId;

        if (!$requestorSystemId) {
            log_message('error', "No requestorId found in vendor record for {$transactionID}");
            return;
        }

        $requestorName = $this->getEmployeeName($requestorSystemId);


        $this->db->table('tbl_rtr_tracking')->insert([
            'transactionID' => $transactionID,
            'requestor' => $requestorSystemId,
            'requestor_name' => $requestorName,
            'approver' => $approverId,
            'approver_name' => $approverName,
            'rtr_date' => date('Y-m-d H:i:s'),
            'isValidate' => 0,
            'rtr_remarks' => $remarks,
            'returned_to_sequence' => $currentSequence,
            'attachment' => null
        ]);

        $this->db->table('tbl_vendor_accreditation')->update([
            'holder' => $requestorSystemId,
            'status' => 'RTR',
            'sequence' => -1,
            'remarks' => "Returned by {$approverName}: {$remarks}",
            'rtr_approver' => $approverId,
            'rtr_sequence' => $currentSequence
        ], ['transactionID' => $transactionID]);

        log_message('info', "RTR: {$transactionID} → Requestor ID {$requestorSystemId}, will return to sequence {$currentSequence}");
    }


    private function handleRejection($transactionID, $decision, $remarks)
    {
        $this->db->table('tbl_vendor_accreditation')->update([
            'holder' => null,
            'status' => $decision,
            'remarks' => $remarks
        ], ['transactionID' => $transactionID]);
    }


    private function markAsCompleted($transactionID, $userId, $approverName, $reason, $vendorId = null, $legalName = null)
    {
        $updateData = [
            'sequence' => 0,
            'holder' => null,
            'status' => 'COMPLETED',
            'approved_date' => date('Y-m-d H:i:s'),
            'remarks' => $reason
        ];

        if (!empty($vendorId)) {
            $updateData['vendorId'] = trim($vendorId);
        }

        if (!empty($legalName)) {
            $updateData['legalName'] = trim($legalName);
        }

        $this->db->table('tbl_vendor_accreditation')->update(
            $updateData,
            ['transactionID' => $transactionID]
        );

        $this->logApprovalHistory([
            'transactionID' => $transactionID,
            'sequence' => 0,
            'approver_id' => $userId,
            'approver_name' => $approverName,
            'decision' => 'COMPLETED',
            'remarks' => $reason,
            'approved_date' => date('Y-m-d H:i:s'),
            'status' => 'COMPLETED'
        ]);

        log_message('info', "Transaction {$transactionID} marked as COMPLETED by {$approverName}" .
            ($vendorId ? " with Vendor ID: {$vendorId}" : "") .
            ($legalName ? " and Legal Name: {$legalName}" : ""));
    }


    public function logApprovalHistory($data)
    {
        $this->db->table('tbl_approval_history')->insert($data);
    }


    public function getEmployeeName($employeeId)
    {
        $emp = $this->db->table('DRC_Employee')
            ->select('employeeName')
            ->where('systemId', $employeeId)
            ->get()
            ->getRow();

        if ($emp) {
            return $emp->employeeName;
        }

        $emp = $this->db->table('DRC_Employee')
            ->select('employeeName')
            ->where('EmployeeNo', $employeeId)
            ->get()
            ->getRow();

        return $emp ? $emp->employeeName : $employeeId;
    }

    public function getRequestViewData($transactionID, $requestorSystemId)
    {
        $vendor = $this->db->table('tbl_vendor_accreditation')
            ->where('transactionID', $transactionID)
            ->get()
            ->getRow();

        if (!$vendor) {return ['hasAccess' => false,'error' => 'Transaction not found'];}

        $isOwner = $this->db->table('tbl_rtr_tracking')
            ->where('transactionID', $transactionID)
            ->where('requestor', $requestorSystemId)
            ->countAllResults() > 0;

        $isCurrentHolder = ($vendor->holder == $requestorSystemId && $vendor->status == 'RTR');

        if (!$isOwner && !$isCurrentHolder) {return ['hasAccess' => false,'error' => 'Access denied'];}

        $rtrRecord = $this->db->table('tbl_rtr_tracking')
            ->where('transactionID', $transactionID)
            ->where('requestor', $requestorSystemId)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRow();

        $history = $this->getApprovalHistory($transactionID);

        return ['hasAccess' => true, 'data' => ['info' => $vendor, 'rtrRecord' => $rtrRecord, 'history' => $history]];
    }


    public function getApprovalHistory($transactionID)
    {
        return $this->db->table('tbl_approval_history')
            ->where('transactionID', $transactionID)
            ->orderBy('approved_date', 'DESC')
            ->get()
            ->getResult();
    }
}
