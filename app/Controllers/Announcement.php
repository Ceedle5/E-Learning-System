<?php

namespace App\Controllers;

use App\Models\NotificationModel;


class Announcement extends BaseController
{
    protected $session;
    protected $notificationModel;


    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->notificationModel = new NotificationModel();
    }

    public function index()
    {
        if (!$this->session->has('loggedIn')) {

            $this->session->destroy();
            return redirect()->to(base_url('welcome'));
        } else {
            return view('Announcement');
        }
    }



    public function check()
    {
        $branchCode = session()->get('BranchCode');

        $count = $this->notificationModel->countAnnouncements($branchCode);

        return $this->response->setJSON([
            'count' => $count
        ]);
    }




    public function save()
    {
        $rawData = $this->request->getPost('data');

        if (!$rawData) {
            return $this->response->setJSON(['status' => 'ERROR', 'msg' => 'Invalid request data.']);
        }

        $json = json_decode($rawData, true);

        if (!is_array($json)) {
            return $this->response->setJSON(['status' => 'ERROR', 'msg' => 'Malformed request.']);
        }

        $maker = (int) $this->session->get('UserID');

        if (empty($json['subject']) || empty($json['messageBody'])) {
            return $this->response->setJSON(['status' => 'ERROR', 'msg' => 'Subject and Message Body are required.']);
        }

        $attachmentFilename = null;
        $file = $this->request->getFile('attachment');

        if ($file && $file->isValid() && !$file->hasMoved()) {

            $allowedMime = [ 'image/png', 'image/jpeg', 'image/jpg', 'image/gif','image/webp', 'application/pdf', 'video/mp4',
                'video/webm', 'audio/mpeg', 'audio/wav','application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            ];

            $allowedExt = ['png', 'jpg', 'jpeg', 'gif', 'webp', 'pdf', 'mp4', 'webm','mp3','wav', 'doc', 'docx', 'xls', 'xlsx'];

            if (!in_array($file->getMimeType(), $allowedMime) || !in_array($file->getExtension(), $allowedExt)) {
                return $this->response->setJSON(['status' => 'ERROR', 'msg' => 'Invalid file type.']);
            }

            if ($file->getSize() > 10485760) {
                return $this->response->setJSON(['status' => 'ERROR', 'msg' => 'File size must be less than 10MB.']);
            }

            $uploadPath = FCPATH . 'assets/uploads/notifications/';
            if (!is_dir($uploadPath)) {
                if (!mkdir($uploadPath, 0755, true) && !is_dir($uploadPath)) {
                    return $this->response->setJSON(['status' => 'ERROR', 'msg' => 'Failed to create upload directory.']);
                }
            }
            
            $newName = $file->getRandomName();
            $file->move($uploadPath, $newName);

            $attachmentFilename = $newName;
        }

        $data = [
            'Subject'        => esc($json['subject']),
            'MessageBody'    => esc($json['messageBody'], 'raw'),
            'Expiration'     => !empty($json['expiration']) ? $json['expiration'] : null,
            'Visibility'     => !empty($json['visibility']) ? implode(',', $json['visibility']) : null,
            'BranchSpecific' => !empty($json['branches']) ? implode(',', $json['branches']) : null,
            'MakerId'        => $maker,
            'MakerDate'      => date('Y-m-d H:i:s')
        ];

        if ($attachmentFilename) {
            $data['Attachment'] = $attachmentFilename;
        }

        $result = $this->notificationModel->saveNotification(
            $json['notification_id'] ?? null,
            $data
        );

        return $this->response->setJSON($result);
    }

    public function view($id)
    {
        try {
            $notification = $this->notificationModel->getAnnouncementById($id);

            if ($notification) {
                return $this->response->setJSON($notification);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Notification not found'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Notification view error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error retrieving notification'
            ]);
        }
    }

    public function branchList()
    {
        $rows = $this->notificationModel->allBranch();

        $data = [];
        foreach ($rows as $row) {
            $data[] = [
                'id'   => $row['branch_code'],
                'name' => $row['branch_desc']
            ];
        }

        return $this->response->setJSON($data);
    }

    public function branchListHeadOffice()
    {
        $rows = $this->notificationModel->getHeadOfficeBranches();

        $data = [];
        foreach ($rows as $row) {
            $data[] = [
                'id'   => $row['branch_code'],
                'name' => $row['branch_desc']
            ];
        }

        return $this->response->setJSON($data);
    }
    public function branchListExceptHeadOffice()
    {
        $rows = $this->notificationModel->allBranchesExceptHeadOffice();

        $data = [];
        foreach ($rows as $row) {
            $data[] = [
                'id'   => $row['branch_code'],
                'name' => $row['branch_desc']
            ];
        }

        return $this->response->setJSON($data);
    }

    public function list()
    {
        if (!$this->request->isAJAX()) {
            return $this->response
                ->setStatusCode(403)
                ->setBody('Forbidden');
        }

        $systemId = $this->session->get('EmployeeNo');

        $rows = $this->notificationModel->getAnnouncements();

        $data = [];
        foreach ($rows as $row) {
            $data[] = [
                'Subject'     => $row['Subject'],
                'MessageBody' => $row['MessageBody'],
                'Expiration'  => $row['Expiration'],
                'Visibility'  => $row['Visibility'] ?: 'All',
                'Branch'      => $row['BranchSpecific'] ?: 'All',
                'DateCreated' => $row['MakerDate'],
            ];
        }

        return $this->response->setJSON([
            'data' => $data
        ]);
    }
}
