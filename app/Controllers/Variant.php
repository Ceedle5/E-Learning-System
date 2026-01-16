<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Variant extends BaseController
{
   public function index()
    {
        // Database connection
        $db = \Config\Database::connect();

        // Fetch distinct dropdown options
        $products = $db->query("SELECT DISTINCT product_name FROM motorcycles")->getResultArray();
        $brands = $db->query("SELECT DISTINCT brand FROM motorcycles")->getResultArray();
        $models = $db->query("SELECT DISTINCT model FROM motorcycles")->getResultArray();
        $colors = $db->query("SELECT DISTINCT color FROM motorcycles")->getResultArray();

        return view('motorcycle_view', [
            'products' => $products,
            'brands' => $brands,
            'models' => $models,
            'colors' => $colors,
        ]);
    }   

      public function fetchProductImage()
    {
        // Get selected options from POST request
        $product = $this->request->getPost('product');
        $brand = $this->request->getPost('brand');
        $model = $this->request->getPost('model');
        $color = $this->request->getPost('color');

        // Database connection
        $db = \Config\Database::connect();

        // Fetch matching product image
        $query = $db->query("SELECT image_url FROM motorcycles WHERE product_name = ? AND brand = ? AND model = ? AND color = ?", [
            $product,
            $brand,
            $model,
            $color,
        ]);

        $result = $query->getRow();

        // Return the image URL as JSON
        return $this->response->setJSON($result);
    }
}
