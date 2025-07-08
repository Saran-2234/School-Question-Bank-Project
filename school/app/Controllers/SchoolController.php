<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SchoolModel;

class SchoolController extends BaseController
{
    public function showRegisterForm()
    {
        return view('school_register');
    }

    public function register()
    {
        $model = new SchoolModel();

        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'plan_id'  => $this->request->getPost('plan_id'),
            'address'  => $this->request->getPost('address'),
            'phone'    => $this->request->getPost('phone'),
            'status'   => 'inactive',
        ];

        $model->save($data);

        return redirect()->to('/register')->with('success', 'Registration successful!');
    }

    // Add these methods to your SchoolController
public function pending()
{
    $schoolModel = new SchoolModel();
    $pendingSchools = $schoolModel->getPendingSchools();
    
    return $this->response->setJSON([
        'success' => true,
        'schools' => $pendingSchools
    ]);
}

public function approve($id)
{
    $schoolModel = new SchoolModel();
    
    if ($schoolModel->approveSchool($id)) {
        return $this->response->setJSON(['success' => true]);
    }
    
    return $this->response->setJSON(['success' => false, 'message' => 'Failed to approve school']);
}

public function reject($id)
{
    $schoolModel = new SchoolModel();
    $reason = $this->request->getJSON()->reason;
    
    if ($schoolModel->update($id, ['status' => 'rejected', 'rejection_reason' => $reason])) {
        return $this->response->setJSON(['success' => true]);
    }
    
    return $this->response->setJSON(['success' => false, 'message' => 'Failed to reject school']);
}
}
