<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class SchoolController extends BaseController
{
    public function showRegistrationForm()
{
    return view('register'); // adjust if your view file has a different name
}
public function register()
{
    $validation = \Config\Services::validation();

    $rules = [
        'name'      => 'required|min_length[3]',
        'email'     => 'required|valid_email|is_unique[schools.email]',
        'password'  => 'required|min_length[8]',
        'plan_id'   => 'required|in_list[basic,standard,premium]', // adjust if using numeric IDs
        'address'   => 'required',
        'phone'     => 'required|min_length[10]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $validation->getErrors());
    }

    $schoolModel = new \App\Models\SchoolModel();

    $schoolModel->save([
        'name'      => $this->request->getPost('name'),
        'email'     => $this->request->getPost('email'),
        'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'plan_id'   => $this->request->getPost('plan_id'),
        'address'   => $this->request->getPost('address'),
        'phone'     => $this->request->getPost('phone'),
        'status'    => 'pending',
    ]);

    return redirect()->to('/school/register')->with('success', 'School registered successfully. Please wait for verification.');
}


}
