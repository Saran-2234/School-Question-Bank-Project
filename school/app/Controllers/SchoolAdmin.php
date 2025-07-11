<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SchoolModel;
use App\Models\UserModel;
use App\Models\UserProfileModel;

class SchoolAdmin extends BaseController
{
    protected $schoolModel;
    protected $userModel;
    protected $userProfileModel;

    public function __construct()
    {
        // Initialize Models
        $this->schoolModel = new SchoolModel();
        $this->userModel = new UserModel();
        $this->userProfileModel = new UserProfileModel();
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

    // ==================== USER MANAGEMENT METHODS ====================

    /**
     * Get users data for dashboard
     */
    public function getUsers()
    {
        // Check authentication for AJAX
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Authentication required'
            ]);
        }

        // Get school ID from session
        $schoolId = session()->get('school_id');
        if (!$schoolId) {
            // Try to get first active school as fallback
            $school = $this->schoolModel->where('status', 'active')->first();
            if ($school) {
                $schoolId = $school['id'];
                session()->set('school_id', $schoolId);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'School information not found'
                ]);
            }
        }

        // Get users with profiles for this school
        $users = $this->userModel->getUsersWithProfiles($schoolId);

        return $this->response->setJSON([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * Add new user
     */
    public function addUser()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        if ($this->request->getMethod() === 'POST') {
            $validation = \Config\Services::validation();

            $validation->setRules([
                'name' => 'required|min_length[3]|max_length[255]',
                'email' => 'required|valid_email|is_unique[users.email]',
                'password' => 'required|min_length[6]',
                'designation' => 'permit_empty|max_length[255]',
                'phone' => 'permit_empty|min_length[10]|max_length[20]'
            ]);

            if (!$validation->withRequest($this->request)->run()) {
                return $this->response->setJSON([
                    'success' => false,
                    'errors' => $validation->getErrors()
                ]);
            }

            $userData = [
                'school_id' => $this->schoolId,
                'name' => $this->request->getPost('name'),
                'email' => $this->request->getPost('email'),
                'password' => $this->request->getPost('password'),
                'status' => 'active'
            ];

            // Create user
            $userId = $this->userModel->createUser($userData);

            if ($userId) {
                // Create profile if designation or phone provided
                $designation = $this->request->getPost('designation');
                $phone = $this->request->getPost('phone');

                if ($designation || $phone) {
                    $profileData = [
                        'designation' => $designation,
                        'phone' => $phone
                    ];
                    $this->userProfileModel->saveProfile($userId, $this->schoolId, $profileData);
                }

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'User added successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to add user'
                ]);
            }
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid request method'
        ]);
    }

    /**
     * Delete user (soft delete)
     */
    public function deleteUser($userId)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Verify user belongs to this school
        $user = $this->userModel->where('id', $userId)
                                ->where('school_id', $this->schoolId)
                                ->first();

        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not found'
            ]);
        }

        // Soft delete user
        if ($this->userModel->softDelete($userId)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete user'
            ]);
        }
    }

    /**
     * Get user details
     */
    public function getUserDetails($userId)
    {
        // Check authentication for AJAX
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Authentication required'
            ]);
        }

        // Get school ID from session
        $schoolId = session()->get('school_id');
        if (!$schoolId) {
            // Try to get first active school as fallback
            $school = $this->schoolModel->where('status', 'active')->first();
            if ($school) {
                $schoolId = $school['id'];
                session()->set('school_id', $schoolId);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'School information not found'
                ]);
            }
        }

        // Get user with profile
        $user = $this->userModel->select('users.*, user_profiles.designation, user_profiles.phone')
                               ->join('user_profiles', 'user_profiles.user_id = users.id', 'left')
                               ->where('users.id', $userId)
                               ->where('users.school_id', $schoolId)
                               ->where('users.is_deleted', false)
                               ->first();

        if ($user) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $user
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not found'
            ]);
        }
    }

    /**
     * Check authentication and set school ID
     */
    private function checkAuth()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return redirect()->to('/login/superadmin')->with('error', 'Please login first.');
        }

        // Get school ID from session
        $this->schoolId = session()->get('school_id');

        if (!$this->schoolId) {
            // Try to get first active school as fallback
            $school = $this->schoolModel->where('status', 'active')->first();
            if ($school) {
                $this->schoolId = $school['id'];
                session()->set('school_id', $this->schoolId);
            } else {
                return redirect()->to('/login/superadmin')->with('error', 'School information not found.');
            }
        }

        return null; // No redirect needed
    }
}
