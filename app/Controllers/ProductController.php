<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\ModelModel;
use App\Models\ColorModel;
use App\Models\PictureModel;

class ProductController extends BaseController
{

    protected $session;
    protected $db;
	protected $table = '`models`'; 

    public function index()
    {
        
        $modelModel = new ModelModel();
        $models = $modelModel->findAll();
        return view('settings/product_view', ['models' => $models]);
    }

    public function getColors($model_id)
    {
        $colorModel = new ColorModel();
        $colors = $colorModel->getColorsByModel($model_id);
        return $this->response->setJSON($colors);
    }

    public function getImage($color_id)
    {
        $pictureModel = new PictureModel();
        $image = $pictureModel->getImageByColor($color_id);
        return $this->response->setJSON($image);
    }
     
    // /**
	// 	Get list of values that will be used for dropdown	
	// */
 	// public function dropdown(){
	// 	if (!$this->session->has('loggedIn')) {
           
	// 	   $this->session->destroy();	
	// 	   return redirect()->to(base_url('welcome'));
		   
    //     }else{
	// 		$data = $this->request->getJSON(true);
	// 		$builder = $this->db->table($this->table);
	// 		$builder->select('code,name');
	// 		$builder->where('category',$data['category']);
	// 		$builder->where('is_active',1);
	// 		$builder->orderBy('name', 'ASC');
	// 		$data = $builder->get()->getResultArray();
			
	// 		return $this->response->setJSON($data);

	// 	}			
	// }
    
}
