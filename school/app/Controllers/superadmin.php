<?php

namespace App\Controllers;

use App\Models\SchoolModel;
use App\Models\SubscriptionModel;
use App\Models\PlanModel;
use App\Models\PaymentLogModel;

class SuperAdmin extends BaseController
{
    protected $schoolModel;

    public function __construct()
    {
        $this->schoolModel = new SchoolModel();
    }

    public function dashboard()
    {
    if (!session()->get('logged_in') || session()->get('role') !== 'superadmin') {
        return redirect()->to('/login/superadmin')->with('error', 'Please login first.');
    }
      $data = [
            'schools' => $this->schoolModel->findAll(),
            'pendingSchools' => $this->schoolModel->where('status', 'inactive')->findAll()
        ];

        return view('superadmin/dashboard', $data);
    }

    // In app/Controllers/SuperAdmin.php

public function approveSchool($id)
{
    if (!$this->validate(['id' => 'required|is_natural_no_zero'])) {
        return $this->response->setStatusCode(400)->setJSON([
            'success' => false,
            'message' => 'Invalid school ID'
        ]);
    }

    $updated = $this->schoolModel->update($id, ['status' => 'active']);

    return $this->response->setJSON([
        'success' => $updated,
        'message' => $updated ? 'School approved successfully' : 'Failed to approve school'
    ]);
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
public function viewSchoolDetails($id)
{
    if (!session()->get('isSuperAdmin')) {
        return redirect()->to('/login')->with('error', 'Access denied.');
    }

    $school = $this->schoolModel->find($id);

    if (!$school) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("School not found");
    }

    return view('superadmin/view_school', ['school' => $school]);
}

public function getSchoolDetails($id)
{
    if (!session()->get('logged_in') || session()->get('role') !== 'superadmin') {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Access denied'
        ]);
    }

    $school = $this->schoolModel->find($id);

    if (!$school) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'School not found'
        ]);
    }

    return $this->response->setJSON([
        'success' => true,
        'school' => $school
    ]);
}

public function getSubscriptionData()
{
    if (!session()->get('logged_in') || session()->get('role') !== 'superadmin') {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Access denied'
        ]);
    }

    // Initialize models
    $subscriptionModel = new SubscriptionModel();
    $planModel = new PlanModel();
    $paymentLogModel = new PaymentLogModel();

    // Get subscription statistics
    $stats = [
        'active' => 0,
        'trial' => 0,
        'pending' => 0,
        'expired' => $subscriptionModel->whereIn('status', ['expired', 'cancelled', 'suspended'])->countAllResults(),
        'total_revenue' => $paymentLogModel->selectSum('amount')->where('status', 'completed')->get()->getRow()->amount ?? 0
    ];

    // Get detailed subscription data with school and plan information
    $subscriptions = $subscriptionModel
        ->select('subscriptions.*, schools.name as school_name, schools.email as school_email, plans.display_name as plan_name, plans.price_monthly, plans.price_yearly')
        ->join('schools', 'schools.id = subscriptions.school_id')
        ->join('plans', 'plans.id = subscriptions.plan_id')
        ->orderBy('subscriptions.created_at', 'DESC')
        ->findAll();

    // Update subscription status based on payment completion
    foreach ($subscriptions as &$subscription) {
        // Check if there are completed payments for this subscription
        $completedPayments = $paymentLogModel
            ->where('subscription_id', $subscription['id'])
            ->where('status', 'completed')
            ->countAllResults();

        // If subscription amount > 0 and no completed payments, mark as pending
        if ($subscription['amount'] > 0 && $completedPayments == 0) {
            $subscription['actual_status'] = 'pending';
        }
        // If it's a trial (amount = 0), keep as trial
        else if ($subscription['amount'] == 0) {
            $subscription['actual_status'] = 'trial';
        }
        // If has completed payments, use original status
        else {
            $subscription['actual_status'] = $subscription['status'];
        }

        // Update statistics based on actual status
        switch ($subscription['actual_status']) {
            case 'active':
                $stats['active']++;
                break;
            case 'trial':
                $stats['trial']++;
                break;
            case 'pending':
                $stats['pending']++;
                break;
        }
    }

    // Get recent payments
    $recentPayments = $paymentLogModel
        ->select('payment_logs.*, schools.name as school_name, plans.display_name as plan_name')
        ->join('subscriptions', 'subscriptions.id = payment_logs.subscription_id')
        ->join('schools', 'schools.id = payment_logs.school_id')
        ->join('plans', 'plans.id = subscriptions.plan_id')
        ->orderBy('payment_logs.created_at', 'DESC')
        ->limit(10)
        ->findAll();

    return $this->response->setJSON([
        'success' => true,
        'stats' => $stats,
        'subscriptions' => $subscriptions,
        'recent_payments' => $recentPayments
    ]);
}

}