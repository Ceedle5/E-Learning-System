<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AcceptanceModel;
use App\Models\RRMmodel;
use App\Models\ApprovalModel;
use App\Model\AssetModels;
use App\Models\AssetModel;
use App\Models\DashboardModel;
use App\Models\Anno;
use App\Models\NotificationModel;


class Dashboard extends BaseController
{
    protected $session;
    protected $acceptanceModel;
    protected $rrmModel;
    protected $employee_id;
    protected $approvalModel;
    protected $rm;
    protected $assetModel;
    protected $dashboardModel;
    protected $announcementModel;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->session->start();

        $this->acceptanceModel = new AcceptanceModel();
        $this->rrmModel = new RRMmodel();
        $this->employee_id = $this->session->get('EmployeeNo');
        $userid = session('UserID');

        $this->approvalModel = new ApprovalModel();
        $this->assetModel = new AssetModel();
        $this->dashboardModel = new DashboardModel();
        $this->announcementModel = new NotificationModel();
    }
    public function index()
    {
        helper('Reusable'); // Load your custom helper

        if (!$this->session->has('loggedIn')) {
            $this->session->destroy();
            return redirect()->to(base_url('welcome'));
        }
        $employee_id = session()->get('EmployeeNo');



        $userid = $this->session->get('UserID');
        $data['users_info'] = $this->rrmModel->get_users_info($userid);
        $data['foa_for_approval_count'] = count($this->approvalModel->forapproval_list($data['users_info']->employee_id));


        //    $data['myfoaa_ForApproved'] = $this->assetModel->myasset_list($data['users_info']->employee_id);

        $data['myfoaa_ForApproved'] = $this->assetModel->myAsset($employee_id);

        $type_list = $this->rrmModel->ffeType_list();
        $type_data = [];

        foreach ($type_list as $key) {
            $type_data[$key->id] = [
                'ho' => $this->dashboardModel->typeNBV_HO($key->id),
                'branch' => $this->dashboardModel->typeNBV_Branch($key->id),
                'warehouse' => $this->dashboardModel->typeNBV_Warehouse($key->id),
            ];
        }

        $data['type_list'] = $type_list;
        $data['type_data'] = $type_data;


        $data['foa_for_acceptance_count'] = count($this->approvalModel->asset_for_acceptance($data['users_info']->employee_id));
        $data['foa_approved_count'] = count($this->assetModel->myasset_list($data['users_info']->employee_id) ?? []);
        $data['myrrm_forApproval'] = count($this->approvalModel->myrrm_ctr(1, $data['users_info']->employee_id));
        $data['rrm_approved_count'] = count($this->approvalModel->myrrm_ctr(3, $data['users_info']->employee_id));
        $data['myrrm_forDecline'] = count($this->approvalModel->myrrm_ctr(3, $data['users_info']->employee_id));

        $data['myacquire_approval'] = count($this->approvalModel->myacquire_approval($data['users_info']->employee_id));
        $data['myacquire_approved'] = count($this->approvalModel->myacquire_ctr(3, $data['users_info']->employee_id));

        $data['acquire_myDecline'] = count($this->approvalModel->myacquire_ctr(8, $data['users_info']->employee_id));





        return view('dashboard_view', $data);
    }


    public function ffeChart()
    {
        $db = \Config\Database::connect('ffe'); // 'ffe' is your secondary DB connection
        $builder = $db->query("
            SELECT 
                ft.label AS ffe_type, 
                lt.label AS location_type, 
                COUNT(1) AS total
            FROM 
                tblffe_masterfile fm, 
                tblffe_type ft, 
                tbllocation_type lt
            WHERE 
                fm.ffe_type = ft.id 
                AND fm.location_type = lt.id
            GROUP BY 
                ft.label, lt.label
        ");

        return $this->response->setJSON($builder->getResult());
    }


    //     public function ffeTypeDistribution()
    // {
    //     $db = \Config\Database::connect('ffe'); // if you're using the `ffe` connection
    //     $builder = $db->table('tblffe_masterfile fm');
    //     $builder->select('ft.label AS ffe_type, COUNT(1) AS total');
    //     $builder->join('tblffe_type ft', 'fm.ffe_type = ft.id');
    //     $builder->groupBy('ft.label');
    //     $query = $builder->get();

    //     return $this->response->setJSON($query->getResult());
    // }



    public function ffeTypeDistribution()
    {
        $db = \Config\Database::connect('ffe'); // 'ffe' is your secondary DB connection

        $builder = $db->query("
        SELECT 
            ft.label AS ffe_type, 
            COUNT(1) AS total
        FROM 
            tblffe_masterfile fm, 
            tblffe_type ft
        WHERE 
            fm.ffe_type = ft.id
        GROUP BY 
            ft.label
    ");

        return $this->response->setJSON($builder->getResult());
    }


    public function acquisitionCostChartData()
    {
        $db = \Config\Database::connect('ffe');

        $rawQuery = $db->query("
        SELECT 
            acquisition_date, 
            acquisition_cost 
        FROM 
            tblffe_masterfile 
        WHERE 
            acquisition_date IS NOT NULL 
        ORDER BY 
            acquisition_date ASC
    ");
        $rawData = $rawQuery->getResult();

        $monthlyTotals = [];
        $yearlyTotals = [];

        foreach ($rawData as $row) {
            $date = strtotime($row->acquisition_date);
            $month = date('Y-m', $date);
            $year = date('Y', $date);
            $cost = (float) $row->acquisition_cost;

            // Monthly
            if (!isset($monthlyTotals[$month])) {
                $monthlyTotals[$month] = 0;
            }
            $monthlyTotals[$month] += $cost;

            // Yearly
            if (!isset($yearlyTotals[$year])) {
                $yearlyTotals[$year] = 0;
            }
            $yearlyTotals[$year] += $cost;
        }

        return $this->response->setJSON([
            'monthly' => $monthlyTotals,
            'yearly' => $yearlyTotals
        ]);
    }

    public function check()
    {
        $branchCode = session()->get('BranchCode');

        $count = $this->announcementModel->countAnnouncements($branchCode);

        return $this->response->setJSON([
            'count' => $count
        ]);
    }



    // public function list()
    // {
    //     $branchCode = session()->get('BranchCode');

    //     // print_r($branchCode);
    //     // return false;

    //     $data = $this->announcementModel->getActiveAnnouncements($branchCode);

    //     return $this->response->setJSON($data);
    // }

    // public function list()
    // {
    //     $branchCode = session()->get('BranchCode');
    //     $rows = $this->announcementModel->getActiveAnnouncements($branchCode);

    //     foreach ($rows as &$row) {
    //         if (!empty($row['Attachment'])) {
    //             $row['Attachment'] = ltrim($row['Attachment'], '/\\');

    //             if (!str_starts_with($row['Attachment'], 'assets/')) {
    //                 $row['Attachment'] = 'assets/' . $row['Attachment'];
    //             }

    //             $row['AttachmentUrl'] = base_url($row['Attachment']);

    //             $fullPath = FCPATH . $row['Attachment'];
    //             $row['FileExists'] = file_exists($fullPath);
    //         } else {
    //             $row['AttachmentUrl'] = null;
    //             $row['FileExists'] = false;
    //         }
    //     }

    //     return $this->response->setJSON($rows);
    // }

    public function list()
    {
        $branchCode = session()->get('BranchCode');
        $rows = $this->announcementModel->getActiveAnnouncements($branchCode);

        $uploadDir = 'assets/uploads/notifications/';

        foreach ($rows as &$row) {
            if (!empty($row['Attachment'])) {

                $filename = basename($row['Attachment']);

                $relativePath = $uploadDir . $filename;
                $absolutePath = FCPATH . $relativePath;

                if (file_exists($absolutePath)) {
                    $row['AttachmentUrl'] = base_url($relativePath);
                    $row['FileExists']    = true;
                } else {
                    $row['AttachmentUrl'] = null;
                    $row['FileExists']    = false;
                }
            } else {
                $row['AttachmentUrl'] = null;
                $row['FileExists']    = false;
            }
        }

        return $this->response->setJSON($rows);
    }
}
