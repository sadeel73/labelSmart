<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Medicationtype;
use App\Libraries\Auth;



class Admin extends BaseController
{
    public function home()
    {
        // $typeModel=new Medicationtype();
        $data=[
            'pageTitle'=> 'HomePage',
        ];
      
     return view('layout/header', $data)
        . view('pages/homepage', $data)
        . view('layout/footer', $data);

    }//هنا كانه يقول بالهوم اعرض هذه البيج حقت الميديكيشن فورم
   
   
    public function adminform()
    {
        $typeModel=new Medicationtype();
        $data=[
            'pageTitle'=> 'Medication Form',
            'medication_type_list'=> $typeModel->findAll()
        ];
       // return view('layout/header', $data);
       // return view('pages/medication_form', $data);
       // return view('layout/footer', $data);
     return view('layout/header', $data)
        . view('pages/medication_form', $data)
        . view('layout/footer', $data);

    }
    
    
    
    public function form_post()
    {
        $data=[
            'pageTitle'=> 'Medication Form',
        ];
        return view('pages/medication_form', $data);
    }
    public  function logout(){
        Auth::forget();   
        return redirect()->route('login')->with('fail','you are logged out!')->withInput();

}
}
