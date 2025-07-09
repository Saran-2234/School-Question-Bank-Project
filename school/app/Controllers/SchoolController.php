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
public function all()
{
    $schoolModel = new SchoolModel();
    $schools = $schoolModel->findAll();

    return $this->response->setJSON([
        'success' => true,
        'schools' => $schools
    ]);
}

public function active()
{
    $schoolModel = new SchoolModel();
    $activeSchools = $schoolModel->where('status', 'active')->findAll();

    return $this->response->setJSON([
        'success' => true,
        'schools' => $activeSchools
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
public function rejectSchool($id)
{
    $reason = $this->request->getPost('reason') ?? $this->request->getJSON(true)['reason'] ?? null;

    if (!$reason) {
        return $this->response->setStatusCode(400)->setJSON([
            'success' => false,
            'message' => 'Reason for rejection is required'
        ]);
    }

    $updated = $this->schoolModel->update($id, [
        'status' => 'rejected',
        'rejection_reason' => $reason
    ]);

    return $this->response->setJSON([
        'success' => $updated,
        'message' => $updated ? 'School rejected successfully' : 'Failed to reject school'
    ]);
}
}
