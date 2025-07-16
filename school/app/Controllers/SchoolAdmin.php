<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SchoolModel;
use App\Models\UserModel;
use App\Models\UserProfileModel;
use App\Models\QuestionModel;
use App\Models\UserRoleModel;
use App\Models\SchoolSettingsModel;
use App\Services\EmailService;

class SchoolAdmin extends BaseController
{
    protected $schoolModel;
    protected $userModel;
    protected $userProfileModel;
    protected $userRoleModel;
    protected $emailService;
    protected $questionModel;
    protected $schoolSettingsModel;
    protected $schoolId;

    public function __construct()
    {
        // Initialize Models
        $this->schoolModel = new SchoolModel();
        $this->userModel = new UserModel();
        $this->userProfileModel = new UserProfileModel();
        $this->userRoleModel = new UserRoleModel();
        $this->emailService = new EmailService();
        $this->questionModel = new QuestionModel();
        $this->schoolSettingsModel = new SchoolSettingsModel();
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
            'recent_activity' => $this->getRecentActivity($school, 20), // Get more activities for the modal
            'subject_performance' => $this->getSubjectPerformance($school, 6),
            'school_name' => $school ? $school['name'] : 'School Dashboard',
            'school_email' => $school ? $school['email'] : '',
            'school_phone' => $school ? $school['phone'] : '',
            'school_address' => $school ? $school['address'] : '',
            'school_status' => $school ? $school['status'] : 'active'
        ];

        return view('schooladmin/dashboard', $dashboardData);
    }

    /**
     * Helper method to get and set school ID
     */
    private function getSchoolId()
    {
        if (!$this->schoolId) {
            $this->schoolId = session()->get('school_id');

            if (!$this->schoolId) {
                // Try to get first active school as fallback
                $school = $this->schoolModel->where('status', 'active')->first();
                if ($school) {
                    $this->schoolId = $school['id'];
                    session()->set('school_id', $this->schoolId);
                }
            }
        }

        return $this->schoolId;
    }

    /**
     * Check authentication and set school ID
     */
    private function checkAuth()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Authentication required'
            ]);
        }

        if (!$this->getSchoolId()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'School information not found'
            ]);
        }

        return null; // No error
    }

    /**
     * Get dashboard statistics using questions table
     */
    private function getDashboardStats($school)
    {
        $stats = [
            'total_questions' => 0,
            'pending_review' => 0,
            'approved_questions' => 0,
            'rejected_questions' => 0,
            'active_users' => 1,
            'success_rate' => 0,
            'total_staff' => 0,
            'total_subjects' => 0
        ];

        if ($school) {
            // Get real question statistics
            $questionStats = $this->questionModel->getAdminStats($school['id']);
            $stats = array_merge($stats, $questionStats);

            // Get active users count (staff members)
            $stats['active_users'] = $this->userModel->where('school_id', $school['id'])
                                                   ->where('status', 'active')
                                                   ->where('is_deleted', 0)
                                                   ->countAllResults();

            // Get total staff count
            $stats['total_staff'] = $stats['active_users'];

            // Get unique subjects count
            $stats['total_subjects'] = $this->questionModel->select('subject')
                                                         ->where('school_id', $school['id'])
                                                         ->groupBy('subject')
                                                         ->countAllResults();

            // Calculate success rate (approved / total submitted)
            $totalSubmitted = $stats['total_questions'];
            if ($totalSubmitted > 0) {
                $stats['success_rate'] = round(($stats['approved_questions'] / $totalSubmitted) * 100, 1);
            }

            // Add pending review alias for backward compatibility
            $stats['pending_review'] = $stats['pending_reviews'];
        }

        return $stats;
    }

    /**
     * Get recent activity data for dashboard
     */
    private function getRecentActivity($school, $limit = 10)
    {
        $activities = [];

        if (!$school) {
            return $activities;
        }

        $schoolId = $school['id'];

        // Get recent question activities (approved, rejected, submitted)
        $recentQuestions = $this->questionModel->select('questions.*, users.name as staff_name')
                                             ->join('users', 'users.id = questions.staff_id', 'left')
                                             ->where('questions.school_id', $schoolId)
                                             ->whereIn('questions.status', ['approved', 'rejected', 'pending'])
                                             ->orderBy('questions.updated_at', 'DESC')
                                             ->limit($limit)
                                             ->findAll();

        foreach ($recentQuestions as $question) {
            $activity = [
                'type' => 'question',
                'status' => $question['status'],
                'title' => '',
                'description' => '',
                'time' => $question['updated_at'],
                'icon' => '',
                'color' => ''
            ];

            switch ($question['status']) {
                case 'approved':
                    $activity['title'] = 'Question approved';
                    $activity['description'] = $question['subject'] . ' - Class ' . $question['standard'];
                    $activity['icon'] = 'fas fa-check';
                    $activity['color'] = 'green';
                    break;
                case 'rejected':
                    $activity['title'] = 'Question rejected';
                    $activity['description'] = $question['subject'] . ' - Class ' . $question['standard'];
                    $activity['icon'] = 'fas fa-times';
                    $activity['color'] = 'red';
                    break;
                case 'pending':
                    $activity['title'] = 'New question submitted';
                    $activity['description'] = $question['subject'] . ' - Class ' . $question['standard'] . ' by ' . ($question['staff_name'] ?? 'Unknown');
                    $activity['icon'] = 'fas fa-clock';
                    $activity['color'] = 'yellow';
                    break;
            }

            $activities[] = $activity;
        }

        // Get recent staff additions
        $recentStaff = $this->userModel->where('school_id', $schoolId)
                                     ->where('is_deleted', 0)
                                     ->orderBy('created_at', 'DESC')
                                     ->limit(3)
                                     ->findAll();

        foreach ($recentStaff as $staff) {
            $activities[] = [
                'type' => 'staff',
                'status' => 'added',
                'title' => 'Staff member added',
                'description' => $staff['name'] . ' joined the team',
                'time' => $staff['created_at'],
                'icon' => 'fas fa-user-plus',
                'color' => 'blue'
            ];
        }

        // Sort all activities by time (most recent first)
        usort($activities, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        // Return only the requested number of activities
        return array_slice($activities, 0, $limit);
    }

    /**
     * Get subject performance data for dashboard
     */
    private function getSubjectPerformance($school, $limit = 6)
    {
        $subjects = [];

        if (!$school) {
            return $subjects;
        }

        $schoolId = $school['id'];

        // Get subjects with question counts
        $subjectData = $this->questionModel->select('subject, COUNT(*) as total_questions,
                                                   SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved_questions,
                                                   SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_questions,
                                                   SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejected_questions')
                                          ->where('school_id', $schoolId)
                                          ->groupBy('subject')
                                          ->orderBy('total_questions', 'DESC')
                                          ->limit($limit)
                                          ->findAll();

        // Define subject icons
        $subjectIcons = [
            'Mathematics' => 'fas fa-calculator',
            'Math' => 'fas fa-calculator',
            'Science' => 'fas fa-flask',
            'Physics' => 'fas fa-atom',
            'Chemistry' => 'fas fa-vial',
            'Biology' => 'fas fa-dna',
            'English' => 'fas fa-book',
            'Tamil' => 'fas fa-language',
            'History' => 'fas fa-landmark',
            'Geography' => 'fas fa-globe',
            'Computer Science' => 'fas fa-laptop-code',
            'Economics' => 'fas fa-chart-line',
            'Commerce' => 'fas fa-briefcase',
            'Accountancy' => 'fas fa-calculator',
            'Business Studies' => 'fas fa-handshake'
        ];

        // Define subject colors
        $subjectColors = [
            'Mathematics' => 'blue',
            'Math' => 'blue',
            'Science' => 'green',
            'Physics' => 'purple',
            'Chemistry' => 'red',
            'Biology' => 'green',
            'English' => 'indigo',
            'Tamil' => 'orange',
            'History' => 'yellow',
            'Geography' => 'teal',
            'Computer Science' => 'gray',
            'Economics' => 'pink',
            'Commerce' => 'cyan',
            'Accountancy' => 'blue',
            'Business Studies' => 'emerald'
        ];

        foreach ($subjectData as $subject) {
            $subjectName = $subject['subject'];
            $subjects[] = [
                'name' => $subjectName,
                'total_questions' => (int)$subject['total_questions'],
                'approved_questions' => (int)$subject['approved_questions'],
                'pending_questions' => (int)$subject['pending_questions'],
                'rejected_questions' => (int)$subject['rejected_questions'],
                'icon' => $subjectIcons[$subjectName] ?? 'fas fa-book',
                'color' => $subjectColors[$subjectName] ?? 'gray'
            ];
        }

        return $subjects;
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

            // Store plain password for email before hashing
            $plainPassword = $this->request->getPost('password');
            $userName = $this->request->getPost('name');
            $userEmail = $this->request->getPost('email');

            $userData = [
                'school_id' => $this->schoolId,
                'name' => $userName,
                'email' => $userEmail,
                'password' => $plainPassword, // Will be hashed by createUser method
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

                // Get school information for email
                $school = $this->schoolModel->find($this->schoolId);
                $schoolName = $school ? $school['name'] : 'School Question Bank';

                // Assign default role to user
                $this->userRoleModel->assignDefaultRole($userId, $this->schoolId, 'Staff');

                // Send welcome email
                $emailSent = $this->emailService->sendWelcomeEmail(
                    $userEmail,
                    $userName,
                    $plainPassword,
                    $schoolName,
                    $this->schoolId,
                    $userId
                );

                // Log email status
                if ($emailSent) {
                    log_message('info', "Welcome email sent successfully to: {$userEmail}");
                } else {
                    log_message('error', "Failed to send welcome email to: {$userEmail}");
                }

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'User added successfully' . ($emailSent ? ' and welcome email sent' : ' but email failed to send'),
                    'email_sent' => $emailSent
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

        // Validate user ID
        if (!is_numeric($userId) || $userId <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid user ID'
            ]);
        }

        // Verify user belongs to this school and is not already deleted
        $user = $this->userModel->where('id', $userId)
                                ->where('school_id', $this->schoolId)
                                ->where('is_deleted', 0)
                                ->first();

        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not found or already deleted'
            ]);
        }

        // Log the deletion attempt
        log_message('info', "Attempting to delete user ID: {$userId} by school admin ID: {$this->schoolId}");

        // Soft delete user
        $deleteResult = $this->userModel->softDelete($userId);

        if ($deleteResult) {
            // Verify the deletion was successful by checking the database
            $deletedUser = $this->userModel->where('id', $userId)->first();

            if ($deletedUser && $deletedUser['is_deleted'] == 1 && !empty($deletedUser['deleted_at'])) {
                log_message('info', "Successfully deleted user ID: {$userId}. Deleted at: {$deletedUser['deleted_at']}");
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'User deleted successfully',
                    'deleted_at' => $deletedUser['deleted_at']
                ]);
            } else {
                log_message('error', "Delete operation returned true but user was not properly marked as deleted. User ID: {$userId}");
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Delete operation failed - user not properly marked as deleted'
                ]);
            }
        } else {
            log_message('error', "Failed to delete user ID: {$userId}");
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
     * Restore deleted user
     */
    public function restoreUser($userId)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Validate user ID
        if (!is_numeric($userId) || $userId <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid user ID'
            ]);
        }

        // Verify user belongs to this school and is deleted
        $user = $this->userModel->where('id', $userId)
                                ->where('school_id', $this->schoolId)
                                ->where('is_deleted', 1)
                                ->first();

        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Deleted user not found'
            ]);
        }

        // Restore user
        if ($this->userModel->restoreUser($userId)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'User restored successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to restore user'
            ]);
        }
    }

    /**
     * Test soft delete functionality
     */
    public function testSoftDelete()
    {
        // This is a test method to verify soft delete is working
        $testResults = [];

        // Test 1: Create a test user
        $testUser = [
            'school_id' => 1,
            'name' => 'Test User ' . time(),
            'email' => 'test' . time() . '@example.com',
            'password' => password_hash('testpass', PASSWORD_DEFAULT),
            'status' => 'active',
            'is_deleted' => 0
        ];

        $userId = $this->userModel->insert($testUser);
        $testResults['user_created'] = $userId ? 'Success' : 'Failed';

        if ($userId) {
            // Test 2: Soft delete the user
            $deleteResult = $this->userModel->softDelete($userId);
            $testResults['soft_delete'] = $deleteResult ? 'Success' : 'Failed';

            // Test 3: Check if deleted_at is set
            $deletedUser = $this->userModel->find($userId);
            $testResults['deleted_at_set'] = !empty($deletedUser['deleted_at']) ? 'Success' : 'Failed';
            $testResults['is_deleted_set'] = $deletedUser['is_deleted'] == 1 ? 'Success' : 'Failed';
            $testResults['deleted_at_value'] = $deletedUser['deleted_at'];

            // Test 4: Restore the user
            $restoreResult = $this->userModel->restoreUser($userId);
            $testResults['restore'] = $restoreResult ? 'Success' : 'Failed';

            // Clean up: Hard delete the test user
            $this->userModel->delete($userId, true);
            $testResults['cleanup'] = 'Completed';
        }

        return $this->response->setJSON([
            'test_results' => $testResults
        ]);
    }

    // ==================== QUESTION REVIEW METHODS ====================

    /**
     * Get questions for review (AJAX)
     */
    public function getQuestionsForReview()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $status = $this->request->getGet('status') ?? 'pending';
        $questions = $this->questionModel->getQuestionsForReview($this->schoolId, $status);

        return $this->response->setJSON([
            'success' => true,
            'questions' => $questions
        ]);
    }

    /**
     * Approve question
     */
    public function approveQuestion($questionId)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Validate question ID
        if (!is_numeric($questionId) || $questionId <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid question ID'
            ]);
        }

        // Get feedback from request
        $feedback = $this->request->getPost('feedback');

        // Verify question belongs to this school
        $question = $this->questionModel->where('id', $questionId)
                                       ->where('school_id', $this->schoolId)
                                       ->first();

        if (!$question) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Question not found'
            ]);
        }

        // Approve question
        $adminId = session()->get('user_id');
        if ($this->questionModel->approveQuestion($questionId, $adminId, $feedback)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question approved successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to approve question'
            ]);
        }
    }

    /**
     * Reject question
     */
    public function rejectQuestion($questionId)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Validate question ID
        if (!is_numeric($questionId) || $questionId <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid question ID'
            ]);
        }

        // Get feedback from request (required for rejection)
        $feedback = $this->request->getPost('feedback');
        if (empty($feedback)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Feedback is required for rejection'
            ]);
        }

        // Verify question belongs to this school
        $question = $this->questionModel->where('id', $questionId)
                                       ->where('school_id', $this->schoolId)
                                       ->first();

        if (!$question) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Question not found'
            ]);
        }

        // Reject question
        $adminId = session()->get('user_id');
        if ($this->questionModel->rejectQuestion($questionId, $adminId, $feedback)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question rejected successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to reject question'
            ]);
        }
    }

    /**
     * Get question details for review modal
     */
    public function getQuestionDetails($questionId)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Validate question ID
        if (!is_numeric($questionId) || $questionId <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid question ID'
            ]);
        }

        // Get question with staff details
        $question = $this->questionModel->select('questions.*, users.name as staff_name')
                                       ->join('users', 'users.id = questions.staff_id')
                                       ->where('questions.id', $questionId)
                                       ->where('questions.school_id', $this->schoolId)
                                       ->first();

        if (!$question) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Question not found'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'question' => $question
        ]);
    }

    /**
     * Test JSON endpoint
     */
    public function testJson()
    {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'JSON test successful',
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get staff data for admin dashboard
     */
    public function getStaff()
    {
        try {
            // Set proper headers
            $this->response->setHeader('Content-Type', 'application/json');

            // Check authentication
            $session = session();
            if (!$session->get('logged_in') || $session->get('role') !== 'schooladmin') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Authentication required'
                ]);
            }

            // Get school ID from session
            $schoolId = $session->get('school_id');
            if (!$schoolId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'School ID not found in session'
                ]);
            }

            // Get users with their profiles
            $staff = $this->userModel->select('users.*, user_profiles.designation, user_profiles.phone')
                                   ->join('user_profiles', 'user_profiles.user_id = users.id', 'left')
                                   ->where('users.school_id', $schoolId)
                                   ->where('users.is_deleted', false)
                                   ->orderBy('users.created_at', 'DESC')
                                   ->findAll();

            // Add question statistics for each staff member
            foreach ($staff as &$member) {
                // Get total question count for this staff member
                $questionCount = $this->questionModel->where('staff_id', $member['id'])
                                                   ->where('school_id', $schoolId)
                                                   ->countAllResults();

                // Get approved questions count
                $approvedCount = $this->questionModel->where('staff_id', $member['id'])
                                                   ->where('school_id', $schoolId)
                                                   ->where('status', 'approved')
                                                   ->countAllResults();

                // Calculate approval rate
                $approvalRate = $questionCount > 0 ? round(($approvedCount / $questionCount) * 100, 1) : 0;

                // Add statistics to staff member data
                $member['question_count'] = $questionCount;
                $member['approved_count'] = $approvedCount;
                $member['approval_rate'] = $approvalRate;

                // Ensure designation and phone are set
                $member['designation'] = $member['designation'] ?? 'Staff';
                $member['phone'] = $member['phone'] ?? 'N/A';
            }

            $data = [
                'success' => true,
                'staff' => $staff,
                'stats' => [
                    'total_staff' => count($staff),
                    'active_staff' => count(array_filter($staff, fn($s) => $s['status'] === 'active')),
                    'inactive_staff' => count(array_filter($staff, fn($s) => $s['status'] !== 'active'))
                ]
            ];

            return $this->response->setJSON($data);

        } catch (\Exception $e) {
            log_message('error', 'Error in getStaff: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }


    }

    /**
     * Helper method to determine department from designation
     */
    private function getDepartmentFromDesignation($designation)
    {
        $designation = strtolower($designation);

        if (strpos($designation, 'math') !== false) {
            return 'Mathematics';
        } elseif (strpos($designation, 'science') !== false || strpos($designation, 'physics') !== false ||
                 strpos($designation, 'chemistry') !== false || strpos($designation, 'biology') !== false) {
            return 'Science';
        } elseif (strpos($designation, 'english') !== false || strpos($designation, 'language') !== false) {
            return 'Languages';
        } elseif (strpos($designation, 'social') !== false || strpos($designation, 'history') !== false ||
                 strpos($designation, 'geography') !== false) {
            return 'Social Studies';
        } elseif (strpos($designation, 'computer') !== false || strpos($designation, 'it') !== false) {
            return 'Computer Science';
        } elseif (strpos($designation, 'principal') !== false || strpos($designation, 'head') !== false ||
                 strpos($designation, 'admin') !== false) {
            return 'Administration';
        } else {
            return 'General';
        }
    }

    /**
     * Helper method to get question count for a staff member
     */
    private function getQuestionCount($staffId)
    {
        return $this->questionModel->where('staff_id', $staffId)->countAllResults() ?? 0;
    }

    /**
     * Helper method to get approval rate for a staff member
     */
    private function getApprovalRate($staffId)
    {
        $totalQuestions = $this->questionModel->where('staff_id', $staffId)->countAllResults();
        if ($totalQuestions === 0) {
            return 0;
        }

        $approvedQuestions = $this->questionModel->where('staff_id', $staffId)
                                               ->where('status', 'approved')
                                               ->countAllResults();

        return round(($approvedQuestions / $totalQuestions) * 100);
    }

    /**
     * Helper method to calculate staff statistics
     */
    private function calculateStaffStats($staff)
    {
        $total = count($staff);
        $active = count(array_filter($staff, function($s) { return $s['status'] === 'active'; }));

        return [
            'total_staff' => $total,
            'active_staff' => $active,
            'inactive_staff' => $total - $active,
            'departments' => $this->countDepartments($staff)
        ];
    }

    /**
     * Helper method to count staff by department
     */
    private function countDepartments($staff)
    {
        $departments = [];
        foreach ($staff as $member) {
            $dept = $member['department'];
            if (!isset($departments[$dept])) {
                $departments[$dept] = 0;
            }
            $departments[$dept]++;
        }

        return $departments;
    }

    /**
     * Get single staff member details
     */
    public function getStaffMember($staffId)
    {
        // ✅ AUTH CHECK
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $schoolId = $this->getSchoolId();
        if (!$schoolId) {
            return $this->response->setJSON(['success' => false, 'message' => 'School not found']);
        }

        try {
            // Get staff member
            $staff = $this->userModel->where('id', $staffId)
                                   ->where('school_id', $schoolId)
                                   ->where('is_deleted', false)
                                   ->first();

            if (!$staff) {
                return $this->response->setJSON(['success' => false, 'message' => 'Staff member not found']);
            }

            // Get profile information
            $profile = $this->userProfileModel->where('user_id', $staffId)->first();

            // Enhanced staff data
            $staffData = [
                'id' => $staff['id'],
                'name' => $staff['name'],
                'email' => $staff['email'],
                'phone' => $profile['phone'] ?? '',
                'designation' => $profile['designation'] ?? 'Staff Member',
                'department' => $this->getDepartmentFromDesignation($profile['designation'] ?? ''),
                'status' => $staff['status'] ?? 'active',
                'created_at' => $staff['created_at'],
                'updated_at' => $staff['updated_at'],
                'question_count' => $this->getQuestionCount($staff['id']),
                'approval_rate' => $this->getApprovalRate($staff['id']),
                'profile' => $profile
            ];

            return $this->response->setJSON([
                'success' => true,
                'staff' => $staffData
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error getting staff member: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Error retrieving staff member']);
        }
    }

    /**
     * Update staff member
     */
    public function updateStaffMember($staffId)
    {
        // ✅ AUTH CHECK
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $schoolId = $this->getSchoolId();
        if (!$schoolId) {
            return $this->response->setJSON(['success' => false, 'message' => 'School not found']);
        }

        // Validation rules
        $validation = \Config\Services::validation();
        $validation->setRules([
            'name' => 'required|min_length[3]|max_length[255]',
            'email' => "required|valid_email|is_unique[users.email,id,{$staffId}]",
            'designation' => 'permit_empty|max_length[255]',
            'phone' => 'permit_empty|min_length[10]|max_length[20]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'success' => false,
                'errors' => $validation->getErrors()
            ]);
        }

        try {
            // Verify staff member belongs to this school
            $staff = $this->userModel->where('id', $staffId)
                                   ->where('school_id', $schoolId)
                                   ->where('is_deleted', false)
                                   ->first();

            if (!$staff) {
                return $this->response->setJSON(['success' => false, 'message' => 'Staff member not found']);
            }

            // Update user data
            $userData = [
                'name' => $this->request->getPost('name'),
                'email' => $this->request->getPost('email')
            ];

            $this->userModel->update($staffId, $userData);

            // Update or create profile
            $profileData = [
                'designation' => $this->request->getPost('designation'),
                'phone' => $this->request->getPost('phone'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $existingProfile = $this->userProfileModel->where('user_id', $staffId)->first();

            if ($existingProfile) {
                $this->userProfileModel->update($existingProfile['id'], $profileData);
            } else {
                $profileData['user_id'] = $staffId;
                $profileData['school_id'] = $schoolId;
                $profileData['created_at'] = date('Y-m-d H:i:s');
                $this->userProfileModel->insert($profileData);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Staff member updated successfully'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error updating staff member: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Error updating staff member']);
        }
    }

    /**
     * Toggle staff member status
     */
    public function toggleStaffStatus($staffId)
    {
        // ✅ AUTH CHECK
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $schoolId = $this->getSchoolId();
        if (!$schoolId) {
            return $this->response->setJSON(['success' => false, 'message' => 'School not found']);
        }

        try {
            // Verify staff member belongs to this school
            $staff = $this->userModel->where('id', $staffId)
                                   ->where('school_id', $schoolId)
                                   ->where('is_deleted', false)
                                   ->first();

            if (!$staff) {
                return $this->response->setJSON(['success' => false, 'message' => 'Staff member not found']);
            }

            // Toggle status
            $newStatus = ($staff['status'] === 'active') ? 'inactive' : 'active';

            $this->userModel->update($staffId, ['status' => $newStatus]);

            return $this->response->setJSON([
                'success' => true,
                'message' => "Staff member has been {$newStatus}d successfully",
                'new_status' => $newStatus
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error toggling staff status: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Error updating staff status']);
        }
    }

    /**
     * Delete staff member (soft delete)
     */
    public function deleteStaffMember($staffId)
    {
        // ✅ AUTH CHECK
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $schoolId = $this->getSchoolId();
        if (!$schoolId) {
            return $this->response->setJSON(['success' => false, 'message' => 'School not found']);
        }

        try {
            // Verify staff member belongs to this school
            $staff = $this->userModel->where('id', $staffId)
                                   ->where('school_id', $schoolId)
                                   ->where('is_deleted', false)
                                   ->first();

            if (!$staff) {
                return $this->response->setJSON(['success' => false, 'message' => 'Staff member not found']);
            }

            // Soft delete the staff member
            $this->userModel->update($staffId, [
                'is_deleted' => true,
                'deleted_at' => date('Y-m-d H:i:s'),
                'status' => 'inactive'
            ]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Staff member deleted successfully'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error deleting staff member: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Error deleting staff member']);
        }
    }

    /**
     * Get subjects with question counts
     */
    public function getSubjects()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $schoolId = session()->get('school_id');
        if (!$schoolId) {
            return $this->response->setJSON(['success' => false, 'message' => 'School not found']);
        }

        try {
            // Get subjects with question counts
            $subjects = $this->questionModel->select('subject,
                                                     COUNT(*) as question_count,
                                                     SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved_count,
                                                     SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_count,
                                                     SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejected_count')
                                           ->where('school_id', $schoolId)
                                           ->where('subject IS NOT NULL')
                                           ->where('subject !=', '')
                                           ->groupBy('subject')
                                           ->orderBy('question_count', 'DESC')
                                           ->findAll();

            return $this->response->setJSON([
                'success' => true,
                'subjects' => $subjects
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error fetching subjects: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Error fetching subjects data']);
        }
    }

    // ==================== SETTINGS METHODS ====================

    /**
     * Display settings page
     */
    public function settings()
    {
        // ✅ AUTH CHECK
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return redirect()->to('/login/superadmin')->with('error', 'Please login first.');
        }

        // Get school ID from session
        $schoolId = $this->getSchoolId();
        if (!$schoolId) {
            return redirect()->to('/login/superadmin')->with('error', 'School information not found.');
        }

        // Get school data
        $school = $this->schoolModel->find($schoolId);
        if (!$school) {
            return redirect()->to('/login/superadmin')->with('error', 'School not found.');
        }

        // Prepare data for view
        $data = [
            'school_name' => $school['name'],
            'school_email' => $school['email'],
            'school_phone' => $school['phone'] ?? '',
            'school_address' => $school['address'] ?? '',
            'school_status' => $school['status']
        ];

        return view('schooladmin/settings', $data);
    }

    /**
     * Update school profile settings
     */
    public function updateSchoolProfile()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = $this->getSchoolId();

        // Get input data
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address')
        ];

        // Validate required fields
        if (empty($data['name']) || empty($data['email'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'School name and email are required'
            ]);
        }

        // Validate email format
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please enter a valid email address'
            ]);
        }

        try {
            // Update school profile
            $updated = $this->schoolModel->update($schoolId, $data);

            if ($updated) {
                // Update session data
                session()->set('school_name', $data['name']);

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'School profile updated successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update school profile'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while updating the profile'
            ]);
        }
    }

    /**
     * Get school settings
     */
    public function getSchoolSettings()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = $this->getSchoolId();

        try {
            // Get school data
            $school = $this->schoolModel->find($schoolId);

            if (!$school) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'School not found'
                ]);
            }

            // Get settings from database
            $dbSettings = $this->schoolSettingsModel->getSchoolSettings($schoolId);

            // Prepare settings data with school profile
            $settings = [
                'school_profile' => [
                    'name' => $school['name'],
                    'email' => $school['email'],
                    'phone' => $school['phone'] ?? '',
                    'address' => $school['address'] ?? '',
                    'status' => $school['status']
                ]
            ];

            // Merge database settings
            $settings = array_merge($settings, $dbSettings);

            // Ensure all categories exist with defaults if not in database
            if (!isset($settings['question_bank'])) {
                $settings['question_bank'] = [
                    'question_require_approval' => true,
                    'question_auto_approve_senior' => false,
                    'question_notification_enabled' => true,
                    'question_auto_approval_days' => 7
                ];
            }

            if (!isset($settings['user_management'])) {
                $settings['user_management'] = [
                    'user_registration_method' => 'admin-only',
                    'user_email_verification' => true,
                    'user_self_profile_update' => false,
                    'user_default_role' => 'teacher'
                ];
            }

            if (!isset($settings['notifications'])) {
                $settings['notifications'] = [
                    'notification_email_new_questions' => true,
                    'notification_email_approvals' => true,
                    'notification_email_registrations' => false,
                    'notification_email_maintenance' => true,
                    'notification_email_weekly_summary' => false,
                    'notification_app_badges' => true,
                    'notification_app_sounds' => true,
                    'notification_app_desktop' => false,
                    'notification_retention_days' => 30
                ];
            }

            if (!isset($settings['system'])) {
                $settings['system'] = [
                    'system_timezone' => 'Asia/Kolkata',
                    'system_date_format' => 'DD/MM/YYYY',
                    'system_language' => 'en',
                    'system_maintenance_mode' => false,
                    'system_data_retention_months' => 12,
                    'system_auto_backup' => true,
                    'system_backup_frequency' => 'daily'
                ];
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $settings
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching school settings: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while fetching settings'
            ]);
        }
    }

    /**
     * Save all settings
     */
    public function saveAllSettings()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = $this->getSchoolId();

        try {
            // Get all settings data from request
            $settingsData = $this->request->getJSON(true);

            // Update school profile if provided
            if (isset($settingsData['school_profile'])) {
                $profileData = $settingsData['school_profile'];
                unset($profileData['status']); // Don't allow status changes from settings

                $this->schoolModel->update($schoolId, $profileData);

                // Update session
                if (isset($profileData['name'])) {
                    session()->set('school_name', $profileData['name']);
                }
            }

            // Save other settings to the settings table
            $settingsToSave = $settingsData;
            unset($settingsToSave['school_profile']); // Remove school profile as it's handled separately

            if (!empty($settingsToSave)) {
                $this->schoolSettingsModel->updateSettings($schoolId, $settingsToSave);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'All settings saved successfully'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error saving school settings: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while saving settings'
            ]);
        }
    }

    /**
     * Export selected questions to CSV
     */
    public function exportQuestions()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $questionIds = $this->request->getPost('question_ids');

        if (empty($questionIds) || !is_array($questionIds)) {
            return redirect()->back()->with('error', 'No questions selected for export');
        }

        try {
            // Get questions with staff details
            $questions = $this->questionModel
                ->select('questions.*, users.name as staff_name, users.email as staff_email')
                ->join('users', 'users.id = questions.staff_id')
                ->whereIn('questions.id', $questionIds)
                ->where('questions.school_id', $this->schoolId)
                ->findAll();

            if (empty($questions)) {
                return redirect()->back()->with('error', 'No questions found for export');
            }

            // Generate CSV content
            $csvContent = $this->generateQuestionsCsv($questions);

            // Set headers for download
            $filename = 'questions_export_' . date('Y-m-d_H-i-s') . '.csv';

            return $this->response
                ->setHeader('Content-Type', 'text/csv')
                ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->setHeader('Cache-Control', 'no-cache, must-revalidate')
                ->setBody($csvContent);

        } catch (\Exception $e) {
            log_message('error', 'Export questions error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to export questions');
        }
    }

    /**
     * Generate CSV content for questions
     */
    private function generateQuestionsCsv($questions)
    {
        $csv = [];

        // CSV Headers
        $csv[] = [
            'ID',
            'Question Text',
            'Subject',
            'Standard',
            'Question Type',
            'Difficulty',
            'Marks',
            'Chapter',
            'Chapter Name',
            'Topic Name',
            'Option A',
            'Option B',
            'Option C',
            'Option D',
            'Correct Answer',
            'Answer/Explanation',
            'Status',
            'Staff Name',
            'Staff Email',
            'Admin Feedback',
            'Created At',
            'Reviewed At'
        ];

        // Add question data
        foreach ($questions as $question) {
            $csv[] = [
                $question['id'],
                $this->cleanCsvField($question['question_text']),
                $question['subject'],
                'Class ' . $question['standard'],
                $this->getQuestionTypeText($question['question_type']),
                ucfirst($question['difficulty']),
                $question['marks'],
                $question['chapter'] ?? '',
                $question['chapter_name'] ?? '',
                $question['topic_name'] ?? '',
                $this->cleanCsvField($question['option_a'] ?? ''),
                $this->cleanCsvField($question['option_b'] ?? ''),
                $this->cleanCsvField($question['option_c'] ?? ''),
                $this->cleanCsvField($question['option_d'] ?? ''),
                $question['correct_answer'] ?? '',
                $this->cleanCsvField($question['answer'] ?? ''),
                ucfirst($question['status']),
                $question['staff_name'],
                $question['staff_email'],
                $this->cleanCsvField($question['admin_feedback'] ?? ''),
                $question['created_at'],
                $question['reviewed_at'] ?? ''
            ];
        }

        // Convert to CSV string
        $output = fopen('php://temp', 'r+');
        foreach ($csv as $row) {
            fputcsv($output, $row);
        }
        rewind($output);
        $csvString = stream_get_contents($output);
        fclose($output);

        return $csvString;
    }

    /**
     * Clean CSV field to prevent injection and formatting issues
     */
    private function cleanCsvField($field)
    {
        if (empty($field)) return '';

        // Remove HTML tags
        $field = strip_tags($field);

        // Replace multiple spaces with single space
        $field = preg_replace('/\s+/', ' ', $field);

        // Trim whitespace
        $field = trim($field);

        return $field;
    }

    /**
     * Get human-readable question type text
     */
    private function getQuestionTypeText($type)
    {
        switch ($type) {
            case 'multiple_choice':
                return 'Multiple Choice';
            case 'short_answer':
                return 'Short Answer';
            case 'long_answer':
                return 'Long Answer';
            case 'essay':
                return 'Essay';
            default:
                return ucfirst($type);
        }
    }

    /**
     * Update staff profile
     */
    public function updateStaff()
    {
        try {
            // Set proper headers
            $this->response->setHeader('Content-Type', 'application/json');

            // Check authentication
            if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Authentication required'
                ]);
            }

            // Get JSON input
            $input = $this->request->getJSON(true);

            if (!$input) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid input data'
                ]);
            }

            // Validate required fields
            $requiredFields = ['staff_id', 'name', 'email', 'designation', 'status'];
            foreach ($requiredFields as $field) {
                if (empty($input[$field])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => "Field '{$field}' is required"
                    ]);
                }
            }

            // Validate email format
            if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid email format'
                ]);
            }

            // Get school ID from session
            $schoolId = session()->get('school_id');
            if (!$schoolId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'School ID not found in session'
                ]);
            }

            // Load user model
            $userModel = new \App\Models\UserModel();

            // Check if staff member exists and belongs to this school
            $staff = $userModel->where('id', $input['staff_id'])
                              ->where('school_id', $schoolId)
                              ->where('is_deleted', false)
                              ->first();

            if (!$staff) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Staff member not found'
                ]);
            }

            // Check if email is already taken by another user
            $existingUser = $userModel->where('email', $input['email'])
                                    ->where('id !=', $input['staff_id'])
                                    ->where('is_deleted', false)
                                    ->first();

            if ($existingUser) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Email is already taken by another user'
                ]);
            }

            // Prepare user table update data (only fields that belong to users table)
            $userUpdateData = [
                'name' => trim($input['name']),
                'email' => trim($input['email']),
                'status' => trim($input['status']),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Update user table
            $userUpdated = $userModel->update($input['staff_id'], $userUpdateData);

            if (!$userUpdated) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update staff profile'
                ]);
            }

            // Prepare profile data (designation and phone belong to user_profiles table)
            $profileData = [
                'designation' => isset($input['designation']) ? trim($input['designation']) : null,
                'phone' => isset($input['phone']) ? trim($input['phone']) : null,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Update or create user profile
            $profileUpdated = $this->userProfileModel->saveProfile($input['staff_id'], $schoolId, $profileData);

            if ($profileUpdated) {
                // Combine data for response
                $responseData = array_merge($userUpdateData, $profileData);

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Staff profile updated successfully',
                    'data' => $responseData
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update staff profile details'
                ]);
            }

        } catch (\Exception $e) {
            log_message('error', 'Error updating staff: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Server error occurred'
            ]);
        }
    }
}
