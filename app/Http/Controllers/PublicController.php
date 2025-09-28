<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Inertia\Inertia;


class PublicController extends Controller {
    
public function landing(){

return Inertia::render('Public/Landing');
}
}