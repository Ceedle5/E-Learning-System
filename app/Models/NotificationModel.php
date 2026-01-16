<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $paccss;
    protected $ffe;
    protected $table = 'Announcements';
    protected $primaryKey = 'RecId';
    protected $allowedFields = ['Subject', 'MessageBody', 'MakerId', 'MakerDate', 'Attachment', 'Expiration', 'Visibility', 'BranchSpecific'];
    protected $useTimestamps = false;
    protected $returnType = 'array';

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->paccss = \Config\Database::connect('paccss');
        $this->ffe = \Config\Database::connect('ffe');
    }

    public function saveNotification($notificationId, $data)
    {
        $result = null;

        if (!empty($notificationId)) {
            $builder = $this->ffe->table($this->table);
            $builder->select('RecId');
            $builder->where('RecId', $notificationId);
            $query = $builder->get();

            if ($query->getNumRows() > 0) {
                $builder = $this->ffe->table($this->table);
                $builder->where('RecId', $notificationId);
                $builder->update($data);

                $result = $notificationId;
            } else {
                return [ 'status' => 'ERROR', 'msg' => 'Notification not found.'];
            }
        } else {
            $builder = $this->ffe->table($this->table);
            $builder->insert($data);
            $result = $this->ffe->insertID();
        }

        if ($result) { return ['status' => 'SUCCESS', 'msg' => 'Successfully saved!', 'data' => $result];
        } else {
            return [ 'status' => 'ERROR', 'msg' => 'Failed to save notification.'];
        }
    }

    public function countAnnouncements($branchCode)
    {
        $sql = " SELECT COUNT(*) AS total FROM Announcements
        WHERE (Expiration IS NULL OR Expiration >= CAST(GETDATE() AS DATE))
          AND ( BranchSpecific IS NULL OR BranchSpecific = '' OR CHARINDEX(?, BranchSpecific) > 0 ) ";

        return (int) $this->ffe
            ->query($sql, [$branchCode])
            ->getRow()
            ->total;
    }

    public function getActiveAnnouncements($branchCode)
    {
        $sql = " SELECT RecId, Subject, MessageBody, Attachment, MakerDate, BranchSpecific
        FROM Announcements
        WHERE (Expiration IS NULL OR Expiration >= CAST(GETDATE() AS DATE))
          AND ( BranchSpecific IS NULL OR BranchSpecific = '' OR BranchSpecific = 'All Branches' OR CHARINDEX(',' + ? + ',', ',' + BranchSpecific + ',') > 0 )
        ORDER BY MakerDate DESC ";

        return $this->ffe->query($sql, [$branchCode])->getResultArray();
    }

    public function allBranch()
    {
        return $this->ffe->query(" SELECT DISTINCT branch_code, branch_desc
        FROM tblbranch
        WHERE branch_code IS NOT NULL  AND branch_desc IS NOT NULL ORDER BY branch_desc ")->getResultArray();
    }

    public function getHeadOfficeBranches()
    {
        return $this->ffe->query("
        SELECT DISTINCT branch_code, branch_desc FROM tblbranch WHERE branch_code IS NOT NULL AND branch_desc IS NOT NULL  AND branch_desc LIKE '%HEAD OFFICE' OR branch_desc LIKE '%HEAD OFICE'
        ORDER BY branch_desc
    ")->getResultArray();
    }

    public function allBranchesExceptHeadOffice()
    {
        return $this->ffe->query(" SELECT branch_code, branch_desc FROM tblbranch
        WHERE branch_desc NOT LIKE '%HEAD OFFICE' OR branch_desc LIKE '%HEAD OFICE'
                ORDER BY branch_desc
    ")->getResultArray();
    }

    public function allRoles()
    {
        return $this->ffe->query(" SELECT DISTINCT role_name FROM tblroles WHERE is_active = 1 ORDER BY role_name
    ")->getResultArray();
    }

    public function getAnnouncements()
        {
            $results = $this->ffe->query("
                SELECT RecId, Subject, MessageBody, MakerDate, Expiration, Visibility, BranchSpecific
                FROM Announcements
                ORDER BY MakerDate DESC
            ")->getResultArray();

            $visibilityMap = [
                'head_office' => 'Head Office',
                'branches'    => 'All Branches',
                'employees'   => 'All Employees',
                'branch_spe'  => 'Branch Specific'
            ];

            foreach ($results as &$row) {
                if (!empty($row['Visibility'])) {
                    $codes = explode(',', $row['Visibility']);
                    $labels = [];

                    foreach ($codes as $code) {
                        if (isset($visibilityMap[$code])) {
                            $labels[] = $visibilityMap[$code];
                        }
                    }

                    $row['Visibility'] = !empty($labels) ? implode(', ', $labels) : 'All Users';
                } else {
                    $row['Visibility'] = 'All Users';
                }
            }

            return $results;
        }

}
