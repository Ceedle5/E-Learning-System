<?php

namespace App\Controllers;

use App\Models\UsersModel;
use App\Models\SystemMenusModel;
use App\Models\GeneralSettingsModel;

class Login extends BaseController
{
    protected $session;
    protected $usersModel;
    protected $menuModel;
    protected $settings;
    protected $ffeDb;
    protected $db;

    public function __construct()
    {
        helper(['utility', 'url']); // Load both at once
        $this->ffeDb      = \Config\Database::connect('ffe');
        $this->db         = \Config\Database::connect();
        $this->usersModel = new UsersModel();
        $this->menuModel  = new SystemMenusModel();
        $this->settings   = new GeneralSettingsModel();
        $this->session    = \Config\Services::session();
        $this->session->start(); // Ensure session starts
    }

    public function index()
    {
        if (!$this->session->get('loggedIn')) {
            return redirect()->to(base_url('welcome_message'));
        }

        return redirect()->to(base_url('dashboard'));
    }


    public function authenticate()
    {
        $username = decryptData($this->request->getPost('UserName'), getKey());
        $password = decryptData($this->request->getPost('Password'), getKey());

        log_message('debug', "Username: $username | Password: $password");

        if (!empty($username) && !empty($password)) {
            $user = $this->usersModel->usersLogin($username, $password);

            log_message('debug', 'Login result: ' . print_r($user, true));

            if ($user && isset($user->UserID) && intval($user->UserID) > 0) {
                // Use object notation to access properties
                $this->session->set([
                    
                    'UserID'       => $user->UserID,
                    'systemId'       => $user->systemId,
                	// 'OAS_UserID'  => $user->Oas_UserId,
                    'Position'     => $user->Position,
                    'EmployeeNo'   => $user->EmployeeNo,
                    'EmployeeName' => $user->EmployeeName,
                    'departmentName' => $user->departmentName,
                    'location'     => $user->location,     
                    'BaseDeptID'   => $user->BaseDeptID,  
                    'reportsToId'  => $user->ReportsToId,  
                    'employeeType' => $user->EmployeeType,
                    'position'     => $user->position,
                    'BranchCode'   => $user->branch_code,
                    'loggedIn'     => true,
                    'CurrentDate'  => $this->settings->getCurrenDate()

                ]);




                // Set menu
                $menuTree = $this->menuModel->buildTree($user->user_role);
                $menuList = $this->displayMenu($menuTree);
                $this->session->set('menuData', $menuList);

                $response = ['verified' => true, 'page' => base_url('dashboard'), 'EmployeeName' => $user->EmployeeName];
            } else {
                $response = ['verified' => false, 'page' => ''];
            }
        } else {
            $response = ['verified' => false, 'page' => ''];
        }

        return $this->response->setJSON($response);
    }



    public function logout()
    {
        $this->session->destroy();
        return redirect()->to(base_url('welcome_message'));
    }

    private function displayMenu($array)
    {
        $menu = '';

        foreach ($array as $item) {
            $menu .= '<li class="nav-item">';
            $menu .= '<a class="nav-link" ';

            if (!empty($item["children"])) {
                $menu .= 'data-toggle="collapse" href="#mnu' . $item['menu_id'] . '" aria-expanded="false" aria-controls="mnu' . $item['menu_id'] . '"';
            } else {
                $menu .= 'href="' . base_url($item['path']) . '"';
            }

            $menu .= '><i data-feather="' . $item['icon'] . '" width="18" height="18"></i><span class="menu-title">&nbsp;' . $item['menu_name'] . '</span>';

            if (!empty($item['children'])) {
                $menu .= ' <i class="ti-angle-right"></i>';
            }

            $menu .= '</a>';

            if (!empty($item['children'])) {
                $menu .= '<div class="collapse" id="mnu' . $item['menu_id'] . '"><ul class="nav flex-column sub-menu">';
                $menu .= $this->displayMenu($item['children']);
                $menu .= '</ul></div>';
            }

            $menu .= '</li>';
        }

        return $menu;
    }

    public function keycard()
    {
        $key = encryptData(getKey(), getExtractor());
        return $this->response->setJSON(['key' => $key]);
    }

    public function extractor()
    {
        return $this->response->setJSON(['key' => getExtractor()]);
    }
}
