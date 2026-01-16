<?php
namespace App\Controllers\Ffe;

use CodeIgniter\Controller;

class Gdtest extends Controller
{
    public function index()
    {
        if (extension_loaded('gd')) {
            echo "GD is loaded<br>";
            echo '<pre>';
            print_r(gd_info());
            echo '</pre>';
        } else {
            echo "GD is NOT loaded";
        }
    }
}
