<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SchoolModel;

class SchoolAdmin extends BaseController
{
    protected $schoolModel;

    public function __construct()
    {
        // Initialize SchoolModel
        $this->schoolModel = new SchoolModel();
    }

    public function dashboard()
    {
        // ✅ AUTH CHECK
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return redirect()->to('/login/superadmin')->with('error', 'Please login first.');
        }

        // Get school ID from session (assuming it's stored during login)
        $schoolId = session()->get('school_id');

        // If no school_id in session, try to get it from user data or set a default
        if (!$schoolId) {
            // For now, let's get the first active school (you can modify this logic)
            $school = $this->schoolModel->where('status', 'active')->first();
            if ($school) {
                $schoolId = $school['id'];
                // Store in session for future use
                session()->set('school_id', $schoolId);
            }
        }

        // Get school data
        $school = null;
        if ($schoolId) {
            $school = $this->schoolModel->find($schoolId);
        }

        // Prepare dashboard data
        $dashboardData = [
            'school' => $school,
            'stats' => $this->getDashboardStats($school),
            'school_name' => $school ? $school['name'] : 'School Dashboard',
            'school_email' => $school ? $school['email'] : '',
            'school_phone' => $school ? $school['phone'] : '',
            'school_address' => $school ? $school['address'] : '',
            'school_status' => $school ? $school['status'] : 'active'
        ];

        return view('schooladmin/dashboard', $dashboardData);
    }

    /**
     * Get basic dashboard statistics using only schools table
     */
    private function getDashboardStats($school)
    {
        // Since we only have schools table, let's create some basic stats
        $stats = [
            'total_questions' => 0, // Will be dynamic when questions table exists
            'pending_review' => 0,  // Will be dynamic when questions table exists
            'active_users' => 1,    // At least current user
            'success_rate' => 0     // Will be calculated when we have questions
        ];

        // If school exists, we can show some basic info
        if ($school) {
            // Count total schools (just for demo)
            $totalSchools = $this->schoolModel->where('status', 'active')->countAllResults();

            // For now, let's use some placeholder values based on school data
            $stats['total_questions'] = rand(100, 500); // Placeholder
            $stats['pending_review'] = rand(1, 10);     // Placeholder
            $stats['active_users'] = rand(10, 50);      // Placeholder
            $stats['success_rate'] = rand(75, 95);      // Placeholder
        }

        return $stats;
    }
}
