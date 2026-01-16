<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProfileModel;
class Profile extends BaseController
{
    protected $db;
    protected $session;
    protected $helper;
    protected $profileModel;

    public function __construct(){
        $this->db = \Config\Database::connect();
        $this->session = \Config\Services::session();
        $this->session->start();
        $this->profileModel = new ProfileModel();
        helper('utility');
        helper('url');
    }
    public function index()
    {
        // if(!$this->session->has('loggedIn')){
        //     $this->session->destroy();
        //     return redirect()->to(base_url('welcome'));
        // }else{
        //     $id = $_SESSION['UserID'];
        //     $data['profile_pic'] = $this->profileModel->get_uploaded_image($id);
        //     return view('profile_view', $data);
        // }
        $id = session()->get('UserID');
        $sql = "SELECT * FROM profile WHERE Uid = '$id'";
        $query = $this->db->query($sql,[$id]);

        $data['profile_pic'] = null;

        if($query->getNumRows() > 0){
            $row = $query->getRow();
            $data['profile_pic'] = $row->Path;
        }
        return view('profilepic_view',$data);
    }

    public function change_profile(){
        $filename = $_FILES['file']['name'];
        $id = $_POST['id'];

		if(!is_dir("assets/images/profile/".$id."/")) {
            mkdir("assets/images/profile/".$id."/", 0777, TRUE); 
        }

	
		  $location = "assets/images/profile/".$id."/".$filename;
		  $uploadOk = 1;

		if($uploadOk == 0){
        echo 0;
        }else{
 
        if(move_uploaded_file($_FILES['file']['tmp_name'], $location)){
            // echo $location;
        }else{
            echo 0;
        }

		$data = [   
			'Uid'   => $id,
            'Path'  =>  $location,
			'UploadDate' => date('Y-m-d H:i:s') 
        ];
        $result = $this->profileModel->save_profile($data);
			if($result){
				$response['status'] = '1';
			}else{
				$response['status'] = '0';
			}
			echo json_encode($result);
		}
    }

    public function update_profile(){
        $newfilename = $_FILES['file']['name'];
        $id = $_POST['id'];

		if(!is_dir("assets/images/profile/".$id."/")) {
            mkdir("assets/images/profile/".$id."/", 0777, TRUE); 
        }

	
		  $newlocation = "assets/images/profile/".$id."/".$newfilename;
		  $uploadOk = 1;

		if($uploadOk == 0){
        echo 0;
        }else{
 
        if(move_uploaded_file($_FILES['file']['tmp_name'], $newlocation)){
            // echo $location;
        }else{
            echo 0;
        }

		$data = [   
			'Uid'   => $id,
            'Path'  =>  $newlocation,
			'UploadDate' => date('Y-m-d H:i:s') 
        ];
        $result = $this->profileModel->update_prof($data,$id);
			if($result){
				$response['status'] = '1';
			}else{
				$response['status'] = '0';
			}
			echo json_encode($result);
		}
    }

    // public function userProfile(){
    //     $id = session()->get('UserID');
    //     $sql = "SELECT * FROM profile WHERE Uid = '$id'";
    //     $query = $this->db->query($sql,[$id]);

    //     $data['profile_pic'] = null;

    //     if($query->getNumRows() > 0){
    //         $row = $query->getRow();
    //         $data['profile_pic'] = $row->Path;
    //     }
    //     return view('userprofile_view',$data);
	// }
}
