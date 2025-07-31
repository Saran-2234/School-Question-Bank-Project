<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\UserProfileModel;
use App\Models\SchoolModel;
use App\Models\RoleModel;
use App\Models\UserRoleModel;
use App\Models\QuestionModel;
use App\Models\SubjectModel;
use App\Models\QuestionPaperModel;
use App\Models\PaperQuestionModel;

class Staff extends BaseController
{
    protected $userModel;
    protected $userProfileModel;
    protected $schoolModel;
    protected $roleModel;
    protected $userRoleModel;
    protected $questionModel;
    protected $subjectModel;
    protected $questionPaperModel;
    protected $paperQuestionModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->userProfileModel = new UserProfileModel();
        $this->schoolModel = new SchoolModel();
        $this->roleModel = new RoleModel();
        $this->userRoleModel = new UserRoleModel();
        $this->questionModel = new QuestionModel();
        $this->subjectModel = new SubjectModel();
        $this->questionPaperModel = new QuestionPaperModel();
        $this->paperQuestionModel = new PaperQuestionModel();
    }

    /**
     * Staff login page
     */
    public function login()
    {
        // If already logged in, redirect to dashboard
        if (session()->get('logged_in') && session()->get('role') === 'staff') {
            return redirect()->to('/staff/dashboard');
        }

        return view('staff/login');
    }

    /**
     * Handle staff login
     */
    public function authenticate()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $isAjax = $this->request->isAJAX();

        // Validate input
        if (!$email || !$password) {
            $message = 'Email and password are required';
            if ($isAjax) {
                return $this->response->setJSON(['success' => false, 'message' => $message]);
            }
            return redirect()->back()->with('error', $message);
        }

        // Find user by email
        $user = $this->userModel->where('email', $email)
                               ->where('is_deleted', 0)
                               ->first();

        if (!$user) {
            $message = 'Invalid email or password';
            if ($isAjax) {
                return $this->response->setJSON(['success' => false, 'message' => $message]);
            }
            return redirect()->back()->with('error', $message);
        }

        // Check password
        if (!password_verify($password, $user['password'])) {
            $message = 'Invalid email or password';
            if ($isAjax) {
                return $this->response->setJSON(['success' => false, 'message' => $message]);
            }
            return redirect()->back()->with('error', $message);
        }

        // Check if user is active
        if ($user['status'] !== 'active') {
            $message = 'Your account is inactive. Please contact your administrator.';
            if ($isAjax) {
                return $this->response->setJSON(['success' => false, 'message' => $message]);
            }
            return redirect()->back()->with('error', $message);
        }

        // Get user profile and school information
        $profile = $this->userProfileModel->where('user_id', $user['id'])->first();
        $school = $this->schoolModel->find($user['school_id']);

        // Get user roles
        $userRoles = $this->userRoleModel->getUserRoles($user['id']);

        // Set session data
        session()->set([
            'user_id' => $user['id'],
            'school_id' => $user['school_id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => 'staff',
            'designation' => $profile['designation'] ?? 'Staff',
            'school_name' => $school['name'] ?? 'Unknown School',
            'user_roles' => $userRoles,
            'logged_in' => true
        ]);

        // Log successful login
        log_message('info', "Staff login successful: {$email} from school ID: {$user['school_id']}");

        // Log audit trail for staff login
        try {
            $auditLogger = new \App\Services\AuditLogger();
            $auditLogger->logLogin($user['id'], $user['school_id'], 'staff');
        } catch (\Exception $e) {
            log_message('error', 'Failed to log staff login audit: ' . $e->getMessage());
        }

        if ($isAjax) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Login successful',
                'redirect' => site_url('staff/dashboard')
            ]);
        }

        return redirect()->to('/staff/dashboard');
    }

    /**
     * Staff dashboard
     */
    public function dashboard()
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return redirect()->to('/staff/login')->with('error', 'Please login first');
        }

        // Clear any error flashdata to avoid stale error messages
        if (session()->getFlashdata('error')) {
            session()->remove('error');
        }

        $userId = session()->get('user_id');
        $schoolId = session()->get('school_id');

        // Get user profile
        $profile = $this->userProfileModel->where('user_id', $userId)->first();
        
        // Get user roles and permissions
        $userRoles = $this->userRoleModel->getUserRoles($userId);
        
        // Get dashboard statistics based on user role
        $stats = $this->getDashboardStats($userId, $schoolId, $userRoles);

        $data = [
            'user' => [
                'id' => $userId,
                'name' => session()->get('name'),
                'email' => session()->get('email'),
                'designation' => session()->get('designation'),
                'profile' => $profile
            ],
            'school' => [
                'id' => $schoolId,
                'name' => session()->get('school_name')
            ],
            'roles' => $userRoles,
            'stats' => $stats,
            'permissions' => $this->getUserPermissions($userId)
        ];

        return view('staff/dashboard', $data);
    }

    /**
     * Get dashboard statistics based on user role
     */
    private function getDashboardStats($userId, $schoolId, $userRoles)
    {
        // Get question stats for this staff member
        $questionStats = $this->questionModel->getStaffStats($userId, $schoolId);

        // Get count of subjects that have questions created by this staff
        $subjectCount = $this->questionModel->select('subject')
                                           ->where('staff_id', $userId)
                                           ->where('school_id', $schoolId)
                                           ->groupBy('subject')
                                           ->countAllResults();

        // Basic stats that all staff can see
        $stats = [
            'questions_created' => $questionStats['questions_created'],
            'pending_reviews' => $questionStats['pending_reviews'],
            'approved_questions' => $questionStats['approved_questions'],
            'total_subjects' => $subjectCount
        ];

        // Add role-specific stats
        foreach ($userRoles as $role) {
            switch (strtolower($role['name'])) {
                case 'admin':
                case 'principal':
                    // Admin can see all school stats
                    $adminStats = $this->questionModel->getAdminStats($schoolId);
                    $stats = array_merge($stats, $adminStats);
                    $stats['total_users'] = $this->userModel->where('school_id', $schoolId)
                                                          ->where('is_deleted', 0)
                                                          ->countAllResults();
                    break;

                case 'teacher':
                case 'faculty':
                    // Teachers can see their subject-related stats
                    break;

                case 'reviewer':
                    // Reviewers can see review-related stats
                    break;
            }
        }

        return $stats;
    }

    /**
     * Get user permissions
     */
    private function getUserPermissions($userId)
    {
        // This would typically fetch from role_permissions table
        // For now, return basic permissions
        return [
            'can_create_questions' => true,
            'can_review_questions' => false,
            'can_approve_questions' => false,
            'can_manage_users' => false,
            'can_generate_papers' => true,
            'can_view_reports' => false
        ];
    }

    /**
     * Staff logout
     */
    public function logout()
    {
        $email = session()->get('email');
        $userId = session()->get('user_id');
        $schoolId = session()->get('school_id');

        // Log logout
        if ($email) {
            log_message('info', "Staff logout: {$email}");

            // Log audit trail for staff logout
            try {
                $auditLogger = new \App\Services\AuditLogger();
                $auditLogger->logLogout($userId, $schoolId, null, 'staff');
            } catch (\Exception $e) {
                log_message('error', 'Failed to log staff logout audit: ' . $e->getMessage());
            }
        }

        // Set flash message before destroying session
        session()->setFlashdata('logout_success', true);

        // Destroy session
        session()->destroy();

        // Redirect to homepage without URL parameter
        return redirect()->to('/');
    }

    /**
     * Profile page
     */
    public function profile()
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return redirect()->to('/staff/login');
        }

        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);
        $profile = $this->userProfileModel->where('user_id', $userId)->first();

        return view('staff/profile', [
            'user' => $user,
            'profile' => $profile
        ]);
    }

    /**
     * Update profile
     */
    public function updateProfile()
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return $this->response->setJSON(['success' => false, 'message' => 'Authentication required']);
        }

        $userId = session()->get('user_id');
        $schoolId = session()->get('school_id');

        // Validation rules
        $validation = \Config\Services::validation();
        $validation->setRules([
            'name' => 'required|min_length[3]|max_length[255]',
            'phone' => 'permit_empty|min_length[10]|max_length[20]',
            'designation' => 'permit_empty|max_length[255]',
            'department' => 'permit_empty|max_length[255]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'success' => false,
                'errors' => $validation->getErrors()
            ]);
        }

        // Update user name
        $this->userModel->update($userId, [
            'name' => $this->request->getPost('name')
        ]);

        // Update or create profile
        $profileData = [
            'phone' => $this->request->getPost('phone'),
            'designation' => $this->request->getPost('designation'),
            'department' => $this->request->getPost('department'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $existingProfile = $this->userProfileModel->where('user_id', $userId)->first();
        
        if ($existingProfile) {
            $this->userProfileModel->update($existingProfile['id'], $profileData);
        } else {
            $profileData['user_id'] = $userId;
            $profileData['school_id'] = $schoolId;
            $profileData['created_at'] = date('Y-m-d H:i:s');
            $this->userProfileModel->insert($profileData);
        }

        // Update session
        session()->set('name', $this->request->getPost('name'));
        session()->set('designation', $this->request->getPost('designation'));

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Profile updated successfully'
        ]);
    }

    /**
     * Get subjects for a standard (AJAX)
     */
    public function getSubjects()
    {
        $standard = $this->request->getGet('standard');
        $schoolId = session()->get('school_id');

        // Debug logging
        log_message('debug', 'getSubjects called with standard: ' . $standard . ', schoolId: ' . $schoolId);

        if (!$standard) {
            return $this->response->setJSON(['success' => false, 'message' => 'Standard is required']);
        }

        if (!$schoolId) {
            // For testing, use school ID 1 if session doesn't have it
            $schoolId = 1;
            log_message('debug', 'Using default school ID: 1');
        }

        $subjects = $this->subjectModel->getSubjectsByStandard($schoolId, $standard);

        log_message('debug', 'Found subjects: ' . json_encode($subjects));

        return $this->response->setJSON([
            'success' => true,
            'subjects' => $subjects
        ]);
    }

    /**
     * Create new question
     */
    public function createQuestion()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return $this->response->setJSON(['success' => false, 'message' => 'Authentication required']);
        }

        $userId = session()->get('user_id');
        $schoolId = session()->get('school_id');

        // Validation rules
        $validation = \Config\Services::validation();
        $validation->setRules([
            'standard' => 'required|integer|greater_than[0]|less_than[13]',
            'subject' => 'required|string|max_length[100]',
            'question_type' => 'required|in_list[multiple_choice,short_answer,long_answer,essay]',
            'difficulty' => 'required|in_list[easy,medium,hard]',
            'marks' => 'required|integer|greater_than[0]|less_than[21]',
            'question_text' => 'required|string'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'success' => false,
                'errors' => $validation->getErrors()
            ]);
        }

        $standard = $this->request->getPost('standard');
        $subject = $this->request->getPost('subject');
        $questionType = $this->request->getPost('question_type');
        $questionText = $this->request->getPost('question_text');

        // Check if staff can create questions for this subject and standard
        if (!$this->subjectModel->canStaffCreateQuestion($userId, $subject, $standard, $schoolId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You are not authorized to create questions for this subject and standard'
            ]);
        }

        // Check for duplicate question including difficulty
        $existingQuestion = $this->questionModel->where('staff_id', $userId)
                                                ->where('school_id', $schoolId)
                                                ->where('standard', $standard)
                                                ->where('subject', $subject)
                                                ->where('question_text', $questionText)
                                                ->where('difficulty', $this->request->getPost('difficulty'))
                                                ->first();

        if ($existingQuestion) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Duplicate question detected. This question already exists.'
            ]);
        }

        // Prepare question data
        $questionData = [
            'school_id' => $schoolId,
            'staff_id' => $userId,
            'standard' => $standard,
            'subject' => $subject,
            'question_type' => $questionType,
            'difficulty' => $this->request->getPost('difficulty'),
            'marks' => $this->request->getPost('marks'),
            'question_text' => $questionText,
            'chapter' => $this->request->getPost('chapter'),
            'chapter_name' => $this->request->getPost('chapter_name'),
            'topic_name' => $this->request->getPost('topic_name'),
            'status' => 'pending' // Submit directly for review
        ];

        // Debug: Log the chapter and topic data
        log_message('debug', 'Chapter data: ' . json_encode([
            'chapter' => $this->request->getPost('chapter'),
            'chapter_name' => $this->request->getPost('chapter_name'),
            'topic_name' => $this->request->getPost('topic_name')
        ]));

        // Handle MCQ options
        if ($questionType === 'multiple_choice') {
            $questionData['option_a'] = $this->request->getPost('option_a');
            $questionData['option_b'] = $this->request->getPost('option_b');
            $questionData['option_c'] = $this->request->getPost('option_c');
            $questionData['option_d'] = $this->request->getPost('option_d');
            $questionData['correct_answer'] = $this->request->getPost('correct_answer');

            // Validate MCQ options
            if (empty($questionData['option_a']) || empty($questionData['option_b']) ||
                empty($questionData['option_c']) || empty($questionData['option_d']) ||
                empty($questionData['correct_answer'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'All MCQ options and correct answer are required'
                ]);
            }
        } else {
            // Handle other question types
            $answer = $this->request->getPost('answer');
            if (empty($answer)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Answer/Solution is required'
                ]);
            }
            $questionData['answer'] = $answer;
        }

        // Insert question
        $questionId = $this->questionModel->insert($questionData);

        if ($questionId) {
            // Log question creation
            try {
                $auditLogger = new \App\Services\AuditLogger();
                $auditLogger->logCreate(
                    'question',
                    $questionId,
                    substr($questionData['question_text'], 0, 50) . '...',
                    $questionData,
                    $userId,
                    $schoolId,
                    "Question created by staff: {$questionData['question_type']} for {$questionData['standard']} {$questionData['subject']}"
                );
            } catch (\Exception $e) {
                log_message('error', 'Failed to log question creation: ' . $e->getMessage());
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question submitted successfully for review!',
                'question_id' => $questionId
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create question. Please try again.'
            ]);
        }
    }

    /**
     * Save question as draft
     */
    public function saveDraft()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return $this->response->setJSON(['success' => false, 'message' => 'Authentication required']);
        }

        $userId = session()->get('user_id');
        $schoolId = session()->get('school_id');

        // Prepare question data (minimal validation for draft)
        $questionData = [
            'school_id' => $schoolId,
            'staff_id' => $userId,
            'standard' => $this->request->getPost('standard'),
            'subject' => $this->request->getPost('subject'),
            'question_type' => $this->request->getPost('question_type'),
            'difficulty' => $this->request->getPost('difficulty'),
            'marks' => $this->request->getPost('marks'),
            'question_text' => $this->request->getPost('question_text'),
            'chapter' => $this->request->getPost('chapter'),
            'chapter_name' => $this->request->getPost('chapter_name'),
            'topic_name' => $this->request->getPost('topic_name'),
            'option_a' => $this->request->getPost('option_a'),
            'option_b' => $this->request->getPost('option_b'),
            'option_c' => $this->request->getPost('option_c'),
            'option_d' => $this->request->getPost('option_d'),
            'correct_answer' => $this->request->getPost('correct_answer'),
            'answer' => $this->request->getPost('answer'),
            'status' => 'draft'
        ];

        // Remove empty fields
        $questionData = array_filter($questionData, function($value) {
            return $value !== null && $value !== '';
        });

        // Insert question
        $questionId = $this->questionModel->insert($questionData);

        if ($questionId) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question saved as draft!',
                'question_id' => $questionId
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to save draft. Please try again.'
            ]);
        }
    }

    /**
     * Get staff questions (AJAX)
     */
    public function getQuestions()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return $this->response->setJSON(['success' => false, 'message' => 'Authentication required']);
        }

        $userId = session()->get('user_id');
        $schoolId = session()->get('school_id');

        // Get filters
        $filters = [
            'subject' => $this->request->getGet('subject'),
            'status' => $this->request->getGet('status'),
            'standard' => $this->request->getGet('standard')
        ];

        $questions = $this->questionModel->getQuestionsByStaff($userId, $schoolId, $filters);

        return $this->response->setJSON([
            'success' => true,
            'questions' => $questions
        ]);
    }

    /**
     * Get question details for editing
     */
    public function getQuestionDetails($questionId)
    {
        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id') ?: 1; // Fallback for testing

        if (!$questionId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Question ID is required'
            ]);
        }

        // Get question details - ensure it belongs to this staff member
        $question = $this->questionModel->where('id', $questionId)
                                       ->where('staff_id', $staffId)
                                       ->where('school_id', $schoolId)
                                       ->first();

        if (!$question) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Question not found or access denied'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'question' => $question
        ]);
    }

    /**
     * Update question
     */
    public function updateQuestion($questionId)
    {
        $staffId = session()->get('user_id') ?: 1; // Fallback for testing
        $schoolId = session()->get('school_id') ?: 1; // Fallback for testing

        if (!$questionId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Question ID is required'
            ]);
        }

        // Log the request for debugging
        log_message('debug', 'updateQuestion called with ID: ' . $questionId);
        log_message('debug', 'Request method: ' . $this->request->getMethod());
        log_message('debug', 'POST data: ' . json_encode($this->request->getPost()));

        // Verify question belongs to this staff member and can be edited
        $existingQuestion = $this->questionModel->where('id', $questionId)
                                               ->where('staff_id', $staffId)
                                               ->where('school_id', $schoolId)
                                               ->first();

        if (!$existingQuestion) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Question not found or access denied'
            ]);
        }

        // Only allow editing of draft and rejected questions
        if (!in_array($existingQuestion['status'], ['draft', 'rejected'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Only draft and rejected questions can be edited'
            ]);
        }

        // Validate input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'standard' => 'required|integer|greater_than[0]|less_than[13]',
            'subject' => 'required|max_length[100]',
            'question_type' => 'required|in_list[multiple_choice,short_answer,long_answer,essay]',
            'difficulty' => 'required|in_list[easy,medium,hard]',
            'marks' => 'required|integer|greater_than[0]|less_than[21]',
            'question_text' => 'required|min_length[10]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'success' => false,
                'errors' => $validation->getErrors()
            ]);
        }

        // Prepare update data
        $updateData = [
            'standard' => $this->request->getPost('standard'),
            'subject' => $this->request->getPost('subject'),
            'question_type' => $this->request->getPost('question_type'),
            'difficulty' => $this->request->getPost('difficulty'),
            'marks' => $this->request->getPost('marks'),
            'question_text' => $this->request->getPost('question_text'),
            'chapter' => $this->request->getPost('chapter'),
            'chapter_name' => $this->request->getPost('chapter_name'),
            'topic_name' => $this->request->getPost('topic_name'),
            'answer' => $this->request->getPost('answer'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Handle MCQ options
        if ($this->request->getPost('question_type') === 'multiple_choice') {
            $options = [
                'option_a' => $this->request->getPost('option_a'),
                'option_b' => $this->request->getPost('option_b'),
                'option_c' => $this->request->getPost('option_c'),
                'option_d' => $this->request->getPost('option_d')
            ];
            $updateData['options'] = json_encode($options);
            $updateData['correct_answer'] = $this->request->getPost('correct_answer');
        } else {
            $updateData['options'] = null;
            $updateData['correct_answer'] = null;
        }

        // Determine status based on request
        $requestedStatus = $this->request->getPost('status');
        log_message('debug', 'Requested status: ' . $requestedStatus);

        if ($requestedStatus === 'draft') {
            // Explicitly saving as draft
            $updateData['status'] = 'draft';
        } else if ($existingQuestion['status'] === 'rejected') {
            // Rejected question being resubmitted
            $updateData['status'] = 'pending'; // Re-submit for review
            $updateData['admin_feedback'] = null; // Clear previous feedback
            $updateData['reviewed_by'] = null;
            $updateData['reviewed_at'] = null;
        } else if ($existingQuestion['status'] === 'draft') {
            // Draft being submitted for review
            $updateData['status'] = 'pending';
        } else {
            // Keep existing status if not specified
            $updateData['status'] = $existingQuestion['status'];
        }

        // Update question
        if ($this->questionModel->update($questionId, $updateData)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question updated successfully',
                'question_id' => $questionId
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update question'
            ]);
        }
    }

    /**
     * Delete question
     */
    public function deleteQuestion($questionId)
    {
        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id') ?: 1; // Fallback for testing

        if (!$questionId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Question ID is required'
            ]);
        }

        // Verify question belongs to this staff member and can be deleted
        $question = $this->questionModel->where('id', $questionId)
                                       ->where('staff_id', $staffId)
                                       ->where('school_id', $schoolId)
                                       ->first();

        if (!$question) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Question not found or access denied'
            ]);
        }

        // Only allow deletion of draft and rejected questions
        if (!in_array($question['status'], ['draft', 'rejected'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Only draft and rejected questions can be deleted'
            ]);
        }

        // Delete question
        if ($this->questionModel->delete($questionId)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question deleted successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete question'
            ]);
        }
    }

    /**
     * Get subjects with question counts for staff
     */
    public function getSubjectsWithCounts()
    {
        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id') ?: 1; // Fallback for testing

        if (!$staffId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Authentication required'
            ]);
        }

        // Get subjects with question counts
        $subjects = $this->questionModel->select('subject, COUNT(*) as question_count,
                                                 SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved_count,
                                                 SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_count,
                                                 SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejected_count,
                                                 SUM(CASE WHEN status = "draft" THEN 1 ELSE 0 END) as draft_count')
                                        ->where('staff_id', $staffId)
                                        ->where('school_id', $schoolId)
                                        ->groupBy('subject')
                                        ->orderBy('question_count', 'DESC')
                                        ->findAll();

        return $this->response->setJSON([
            'success' => true,
            'subjects' => $subjects
        ]);
    }

    /**
     * Get questions by subject for staff
     */
    public function getQuestionsBySubject($subject)
    {
        // Enhanced session handling
        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id') ?: 1;

        // Fallback for testing - if no session, try to get Stark's ID
        if (!$staffId) {
            // For testing purposes, use Stark's ID if no session
            $staffId = 13; // Stark's ID
            $schoolId = 1;
        }

        // Get standard parameter for filtering
        $standard = $this->request->getGet('standard');

        // Debug logging
        log_message('debug', "getQuestionsBySubject called - staffId: {$staffId}, subject: {$subject}, standard: {$standard}");

        if (!$subject) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Subject parameter is required',
                'debug' => [
                    'staffId' => $staffId,
                    'subject' => $subject,
                    'standard' => $standard,
                    'session_data' => session()->get()
                ]
            ]);
        }

        try {
            // Get questions for this subject
            $decodedSubject = urldecode($subject);

            // Build query with standard filtering
            $builder = $this->questionModel->where('staff_id', $staffId)
                                          ->where('school_id', $schoolId)
                                          ->where('subject', $decodedSubject);

            // Apply standard filter if provided
            if ($standard) {
                $builder->where('standard', $standard);
            }

            $questions = $builder->orderBy('created_at', 'DESC')->findAll();

            // Filter approved questions for frontend
            $approvedQuestions = array_filter($questions, function($q) {
                return $q['status'] === 'approved';
            });

            return $this->response->setJSON([
                'success' => true,
                'subject' => $decodedSubject,
                'standard' => $standard,
                'questions' => array_values($questions), // All questions
                'approved_questions' => array_values($approvedQuestions), // Only approved
                'total_count' => count($questions),
                'approved_count' => count($approvedQuestions),
                'debug' => [
                    'staffId' => $staffId,
                    'schoolId' => $schoolId,
                    'subject' => $decodedSubject,
                    'standard' => $standard,
                    'raw_subject' => $subject
                ]
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage(),
                'debug' => [
                    'staffId' => $staffId,
                    'schoolId' => $schoolId,
                    'subject' => $subject,
                    'standard' => $standard
                ]
            ]);
        }
    }

    /**
     * Get detailed reports for staff
     */
    public function getDetailedReports()
    {
        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id') ?: 1; // Fallback for testing

        if (!$staffId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Authentication required'
            ]);
        }

        // Get overall statistics
        $overallStats = $this->questionModel->getStaffStats($staffId, $schoolId);

        // Get subject-wise statistics
        $subjectStats = $this->questionModel->select('subject,
                                                     COUNT(*) as total_questions,
                                                     SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved,
                                                     SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending,
                                                     SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejected,
                                                     SUM(CASE WHEN status = "draft" THEN 1 ELSE 0 END) as draft,
                                                     AVG(marks) as avg_marks')
                                            ->where('staff_id', $staffId)
                                            ->where('school_id', $schoolId)
                                            ->groupBy('subject')
                                            ->orderBy('total_questions', 'DESC')
                                            ->findAll();

        // Get question type distribution
        $typeStats = $this->questionModel->select('question_type, COUNT(*) as count')
                                        ->where('staff_id', $staffId)
                                        ->where('school_id', $schoolId)
                                        ->groupBy('question_type')
                                        ->findAll();

        // Get difficulty distribution
        $difficultyStats = $this->questionModel->select('difficulty, COUNT(*) as count')
                                              ->where('staff_id', $staffId)
                                              ->where('school_id', $schoolId)
                                              ->groupBy('difficulty')
                                              ->findAll();

        // Get monthly statistics (last 6 months)
        $monthlyStats = $this->questionModel->select('DATE_FORMAT(created_at, "%Y-%m") as month,
                                                     COUNT(*) as questions_created,
                                                     SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved')
                                           ->where('staff_id', $staffId)
                                           ->where('school_id', $schoolId)
                                           ->where('created_at >=', date('Y-m-d', strtotime('-6 months')))
                                           ->groupBy('month')
                                           ->orderBy('month', 'DESC')
                                           ->findAll();

        return $this->response->setJSON([
            'success' => true,
            'reports' => [
                'overall' => $overallStats,
                'subjects' => $subjectStats,
                'question_types' => $typeStats,
                'difficulty' => $difficultyStats,
                'monthly' => $monthlyStats
            ]
        ]);
    }

    /**
     * Get recent activities for staff
     */
    public function getRecentActivities()
    {
        $staffId = session()->get('user_id') ?: 1; // Fallback for testing
        $schoolId = session()->get('school_id') ?: 1; // Fallback for testing

        // Get recent questions with their activities
        $recentQuestions = $this->questionModel->select('id, subject, question_text, status, created_at, updated_at, admin_feedback')
                                              ->where('staff_id', $staffId)
                                              ->where('school_id', $schoolId)
                                              ->orderBy('updated_at', 'DESC')
                                              ->limit(10)
                                              ->findAll();

        $activities = [];

        foreach ($recentQuestions as $question) {
            $questionText = strlen($question['question_text']) > 50 ?
                           substr($question['question_text'], 0, 50) . '...' :
                           $question['question_text'];

            // Determine activity type and message
            $activity = [
                'id' => $question['id'],
                'question_text' => $questionText,
                'subject' => $question['subject'],
                'timestamp' => $question['updated_at'],
                'time_ago' => $this->timeAgo($question['updated_at'])
            ];

            switch ($question['status']) {
                case 'draft':
                    $activity['type'] = 'draft';
                    $activity['icon'] = 'fas fa-save';
                    $activity['color'] = 'gray';
                    $activity['message'] = "Saved as draft in {$question['subject']}";
                    break;
                case 'pending':
                    $activity['type'] = 'pending';
                    $activity['icon'] = 'fas fa-clock';
                    $activity['color'] = 'yellow';
                    $activity['message'] = "Submitted for review in {$question['subject']}";
                    break;
                case 'approved':
                    $activity['type'] = 'approved';
                    $activity['icon'] = 'fas fa-check';
                    $activity['color'] = 'green';
                    $activity['message'] = "Question approved in {$question['subject']}";
                    break;
                case 'rejected':
                    $activity['type'] = 'rejected';
                    $activity['icon'] = 'fas fa-times';
                    $activity['color'] = 'red';
                    $activity['message'] = "Question rejected in {$question['subject']}";
                    if ($question['admin_feedback']) {
                        $activity['feedback'] = $question['admin_feedback'];
                    }
                    break;
                default:
                    $activity['type'] = 'unknown';
                    $activity['icon'] = 'fas fa-question';
                    $activity['color'] = 'gray';
                    $activity['message'] = "Activity in {$question['subject']}";
            }

            $activities[] = $activity;
        }

        return $this->response->setJSON([
            'success' => true,
            'activities' => $activities
        ]);
    }

    /**
     * Helper function to calculate time ago
     */
    private function timeAgo($datetime)
    {
        $time = time() - strtotime($datetime);

        if ($time < 60) return 'Just now';
        if ($time < 3600) return floor($time/60) . ' minutes ago';
        if ($time < 86400) return floor($time/3600) . ' hours ago';
        if ($time < 2592000) return floor($time/86400) . ' days ago';
        if ($time < 31536000) return floor($time/2592000) . ' months ago';
        return floor($time/31536000) . ' years ago';
    }

    /**
     * Test update method
     */
    public function testUpdate($questionId)
    {
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Test update method called',
            'question_id' => $questionId,
            'method' => $this->request->getMethod(),
            'post_data' => $this->request->getPost()
        ]);
    }

    /**
     * Get question papers with comprehensive status display
     */
    public function getQuestionPapers()
    {
        // Enhanced session handling with fallback
        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id') ?: 1;

        // Fallback for testing - if no session, try to get Stark's ID
        if (!$staffId) {
            // For testing purposes, use Stark's ID if no session
            $staffId = 13; // Stark's ID
            $schoolId = 1;
        }

        // Debug logging
        log_message('debug', "getQuestionPapers called - staffId: {$staffId}, schoolId: {$schoolId}");

        try {
            $db = \Config\Database::connect();

            // Use raw query to avoid Query Builder issues
            $sql = "
                SELECT
                    qp.*,
                    COUNT(pq.id) as question_count,
                    u.name as created_by_name,
                    u.email as created_by_email,
                    up.designation as created_by_designation,
                    reviewer.name as reviewed_by_name,
                    CASE
                        WHEN qp.created_by = ? THEN 1
                        ELSE 0
                    END as is_own_paper
                FROM question_papers qp
                LEFT JOIN paper_questions pq ON pq.paper_id = qp.id
                LEFT JOIN users u ON u.id = qp.created_by
                LEFT JOIN user_profiles up ON up.user_id = u.id
                LEFT JOIN users reviewer ON reviewer.id = qp.reviewed_by
                WHERE qp.school_id = ?
                AND (qp.created_by = ? OR qp.status = 'approved')
                GROUP BY qp.id
                ORDER BY qp.created_at DESC
            ";

            $query = $db->query($sql, [$staffId, $schoolId, $staffId]);
            $papers = $query->getResultArray();

            // Add additional info for display
            foreach ($papers as &$paper) {
                $paper['is_own_paper'] = ($paper['created_by'] == $staffId);

                // Can edit/delete only own papers that are draft or rejected
                $paper['can_edit'] = ($paper['created_by'] == $staffId && in_array($paper['status'], ['draft', 'rejected']));
                $paper['can_delete'] = ($paper['created_by'] == $staffId && in_array($paper['status'], ['draft', 'rejected']));

                // Can download only own papers
                $paper['can_download'] = ($paper['created_by'] == $staffId);

                // View access: always available for own papers, only approved for others
                $paper['can_view'] = true; // All papers can be viewed
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $papers
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error fetching question papers: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching question papers'
            ]);
        }
    }

    /**
     * Create a new question paper
     */
    public function createQuestionPaper()
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id');

        try {
            $request = $this->request->getJSON(true);

            if (!$request) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No data provided'
                ]);
            }

            // Validate required fields
            $requiredFields = ['title', 'standard', 'subject', 'duration', 'total_marks'];
            foreach ($requiredFields as $field) {
                if (empty($request[$field])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => "Field '{$field}' is required"
                    ]);
                }
            }

            $db = \Config\Database::connect();
            $db->transStart();

            // Insert question paper
            $paperData = [
                'school_id' => $schoolId,
                'title' => $request['title'],
                'standard' => $request['standard'],
                'subject' => $request['subject'],
                'duration' => $request['duration'],
                'total_marks' => $request['total_marks'],
                'status' => $request['status'] ?? 'draft',
                'academic_year' => $request['academic_year'] ?? date('Y'),
                'exam_type' => $request['exam_type'] ?? 'Regular',
                'exam_date' => $request['exam_date'] ?? null,
                'instructions' => $request['instructions'] ?? '',
                'created_by' => $staffId,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $insertResult = $db->table('question_papers')->insert($paperData);
            if (!$insertResult) {
                throw new \Exception('Failed to create question paper');
            }

            $paperId = $db->insertID();

            // Insert selected questions if provided
            if (!empty($request['questions'])) {
                foreach ($request['questions'] as $index => $questionData) {
                    $paperQuestionData = [
                        'paper_id' => $paperId,
                        'question_id' => $questionData['id'] ?? $questionData['question_id'],
                        'question_order' => $index + 1,
                        'marks' => $questionData['marks'] ?? 1,
                        'section_name' => $questionData['section_name'] ?? '',
                        'created_at' => date('Y-m-d H:i:s')
                    ];

                    $db->table('paper_questions')->insert($paperQuestionData);
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Transaction failed');
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question paper created successfully',
                'paper_id' => $paperId
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error creating question paper: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error creating question paper: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get a specific question paper with its questions
     */
    public function getQuestionPaper($paperId)
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id');

        try {
            $db = \Config\Database::connect();

            // Get question paper
            $paper = $db->table('question_papers')
                       ->where('id', $paperId)
                       ->where('school_id', $schoolId)
                       ->where('created_by', $staffId)
                       ->get()
                       ->getRowArray();

            if (!$paper) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Question paper not found'
                ]);
            }

            // Get questions for this paper
            $questions = $db->table('paper_questions pq')
                           ->select('pq.*, q.question_text, q.question_type, q.option_a, q.option_b, q.option_c, q.option_d, q.correct_answer, q.answer')
                           ->join('questions q', 'q.id = pq.question_id')
                           ->where('pq.paper_id', $paperId)
                           ->orderBy('pq.question_order', 'ASC')
                           ->get()
                           ->getResultArray();

            $paper['questions'] = $questions;

            return $this->response->setJSON([
                'success' => true,
                'data' => $paper
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error fetching question paper: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching question paper'
            ]);
        }
    }

    /**
     * Check download permission via AJAX
     */
    public function checkDownloadPermissionAjax()
    {
        // Enhanced session handling with fallback
        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id') ?: 1;

        // Fallback for testing - if no session, use Stark's ID
        if (!$staffId) {
            $staffId = 13; // Stark's ID
            $schoolId = 1;
        }

        // Check download permission
        $hasPermission = $this->checkDownloadPermissionInternal();

        return $this->response->setJSON([
            'success' => $hasPermission,
            'message' => $hasPermission
                ? 'Permission granted'
                : 'You do not have permission to download question papers. Only Admin, Principal, Vice Principal, HOD, and Teachers can download.'
        ]);
    }

    /**
     * Internal method to check download permissions
     */
    private function checkDownloadPermissionInternal()
    {
        $designation = session()->get('designation') ?? 'staff';
        $roleName = session()->get('role_name') ?? 'Staff';

        // Check by designation
        $allowedDesignations = ['admin', 'hod', 'principal', 'head of department', 'vice principal', 'teacher', 'senior teacher'];
        $hasDesignationPermission = false;
        foreach ($allowedDesignations as $role) {
            if (stripos($designation, $role) !== false) {
                $hasDesignationPermission = true;
                break;
            }
        }

        // Check by role name (roles with priority <= 6)
        $allowedRoles = ['admin', 'principal', 'vice principal', 'head of department', 'senior teacher', 'teacher', 'assistant teacher', 'reviewer'];
        $hasRolePermission = false;
        foreach ($allowedRoles as $role) {
            if (stripos($roleName, $role) !== false) {
                $hasRolePermission = true;
                break;
            }
        }

        return $hasDesignationPermission || $hasRolePermission;
    }

    /**
     * Download question paper as PDF
     */
    public function downloadQuestionPaper($paperId)
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return redirect()->to('/staff/login');
        }

        // Check download permission
        if (!$this->checkDownloadPermission()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You do not have permission to download question papers. Only Admin, Principal, Vice Principal, HOD, and Teachers can download.'
            ]);
        }

        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id');

        try {
            $db = \Config\Database::connect();

            // Get question paper (own papers or approved papers from others)
            $paper = $db->table('question_papers')
                       ->where('id', $paperId)
                       ->where('school_id', $schoolId)
                       ->groupStart()
                           ->where('created_by', $staffId) // Own papers
                           ->orWhere('status', 'approved') // Or approved papers from others
                       ->groupEnd()
                       ->get()
                       ->getRowArray();

            if (!$paper) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Question paper not found'
                ]);
            }

            // Get questions for this paper
            $questions = $db->table('paper_questions pq')
                           ->select('pq.*, q.question_text, q.question_type, q.option_a, q.option_b, q.option_c, q.option_d, q.correct_answer, q.answer')
                           ->join('questions q', 'q.id = pq.question_id')
                           ->where('pq.paper_id', $paperId)
                           ->orderBy('pq.question_order', 'ASC')
                           ->get()
                           ->getResultArray();

            // Get school information
            $school = $this->schoolModel->find($schoolId);

            // Generate actual PDF using TCPDF
            require_once ROOTPATH . 'vendor/autoload.php';

            // Create new PDF document
            $pdf = new \TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

            // Set document information
            $pdf->SetCreator('School Management System');
            $pdf->SetAuthor($school['name'] ?? 'School');
            $pdf->SetTitle($paper['title']);
            $pdf->SetSubject('Question Paper');

            // Set default header data
            $pdf->SetHeaderData('', 0, $school['name'] ?? 'School', $paper['title'] . "\n" . 'Subject: ' . $paper['subject'] . ' | Standard: ' . $paper['standard'] . ' | Duration: ' . $paper['duration'] . ' hours | Total Marks: ' . $paper['total_marks']);

            // Set header and footer fonts
            $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
            $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

            // Set default monospaced font
            $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // Set margins
            $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
            $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
            $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

            // Set auto page breaks
            $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // Set image scale factor
            $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

            // Add a page
            $pdf->AddPage();

            // Set font
            $pdf->SetFont('helvetica', '', 12);

            // Generate PDF content
            $pdfContent = $this->generateQuestionPaperPDFContent($paper, $questions, $school);

            // Write content to PDF
            $pdf->writeHTML($pdfContent, true, false, true, false, '');

            // Generate filename
            $filename = 'question_paper_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $paper['title']) . '_' . date('Y-m-d') . '.pdf';

            // Output PDF as download
            $pdfOutput = $pdf->Output($filename, 'S'); // 'S' returns the PDF as string

            // Set proper headers for PDF download
            $this->response->setHeader('Content-Type', 'application/pdf');
            $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
            $this->response->setHeader('Content-Length', strlen($pdfOutput));
            $this->response->setHeader('Cache-Control', 'private, max-age=0, must-revalidate');
            $this->response->setHeader('Pragma', 'public');

            return $this->response->setBody($pdfOutput);

        } catch (\Exception $e) {
            log_message('error', 'Error downloading question paper: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error downloading question paper'
            ]);
        }
    }

    /**
     * Save question paper draft
     */
    public function saveQuestionPaperDraft()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id') ?: 1;

        if (!$staffId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Authentication required'
            ]);
        }

        $data = $this->request->getJSON(true);

        try {
            $paperData = [
                'school_id' => $schoolId,
                'created_by' => $staffId,
                'title' => $data['title'],
                'subject' => $data['subject'],
                'standard' => $data['standard'],
                'duration' => (float)$data['duration'],
                'total_marks' => (int)$data['totalMarks'],
                'exam_date' => $data['examDate'],
                'instructions' => $data['instructions'],
                'status' => 'draft',
                'academic_year' => date('Y') . '-' . (date('Y') + 1),
                'exam_type' => 'Regular',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $paperId = $this->questionPaperModel->insert($paperData);

            if ($paperId && !empty($data['selectedQuestions'])) {
                foreach ($data['selectedQuestions'] as $index => $question) {
                    $this->paperQuestionModel->insert([
                        'paper_id' => $paperId,
                        'question_id' => $question['id'],
                        'question_order' => $index + 1,
                        'marks' => $question['marks'],
                        'section_name' => $question['section_name'] ?? 'Section ' . ($question['sectionIndex'] + 1)
                    ]);
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question paper draft saved successfully',
                'paper_id' => $paperId
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error saving draft: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Submit question paper for review
     */
    public function submitQuestionPaperForReview()
    {
        // Add debugging
        log_message('info', 'submitQuestionPaperForReview called');

        if (!$this->request->isAJAX()) {
            log_message('error', 'submitQuestionPaperForReview: Not an AJAX request');
            return $this->response->setStatusCode(404);
        }

        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id') ?: 1;

        log_message('info', "submitQuestionPaperForReview: staffId=$staffId, schoolId=$schoolId");

        if (!$staffId) {
            log_message('error', 'submitQuestionPaperForReview: No staff ID in session');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Authentication required'
            ]);
        }

        $data = $this->request->getJSON(true);
        log_message('info', 'submitQuestionPaperForReview: Received data: ' . json_encode($data));

        try {
            $paperData = [
                'school_id' => $schoolId,
                'created_by' => $staffId,
                'title' => $data['title'],
                'subject' => $data['subject'],
                'standard' => $data['standard'],
                'duration' => (float)$data['duration'],
                'total_marks' => (int)$data['totalMarks'],
                'exam_date' => $data['examDate'],
                'instructions' => $data['instructions'],
                'status' => 'pending_review', // Submit for admin review
                'academic_year' => date('Y') . '-' . (date('Y') + 1),
                'exam_type' => 'Regular',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            log_message('info', 'submitQuestionPaperForReview: Inserting paper data: ' . json_encode($paperData));

            $paperId = $this->questionPaperModel->insert($paperData);
            log_message('info', "submitQuestionPaperForReview: Inserted paper with ID: $paperId");

            if ($paperId && !empty($data['selectedQuestions'])) {
                foreach ($data['selectedQuestions'] as $index => $question) {
                    $this->paperQuestionModel->insert([
                        'paper_id' => $paperId,
                        'question_id' => $question['id'],
                        'question_order' => $index + 1,
                        'marks' => $question['marks'],
                        'section_name' => $question['section_name'] ?? 'Section ' . ($question['sectionIndex'] + 1)
                    ]);
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question paper submitted for review successfully',
                'paper_id' => $paperId
            ]);

        } catch (\Exception $e) {
            log_message('error', 'submitQuestionPaperForReview: Exception: ' . $e->getMessage());
            log_message('error', 'submitQuestionPaperForReview: Stack trace: ' . $e->getTraceAsString());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error submitting for review: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Generate automatic questions for question paper
     */
    public function generateAutomaticQuestions()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id') ?: 1;

        if (!$staffId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Authentication required'
            ]);
        }

        $data = $this->request->getJSON(true);
        $subject = $data['subject'];
        $template = $data['template'];
        $standard = $data['standard'] ?? null; // Get standard from request

        try {
            $selectedQuestions = [];

            // Debug logging
            log_message('info', 'Automatic generation - Subject: ' . $subject . ', Standard: ' . ($standard ?? 'not provided'));
            log_message('info', 'Staff ID: ' . $staffId . ', School ID: ' . $schoolId);
            log_message('info', 'Template sections: ' . json_encode(array_map(function($s) { return $s['type']; }, $template['sections'])));

            foreach ($template['sections'] as $sectionIndex => $section) {
                // Get questions for this section type with standard filter
                $builder = $this->questionModel
                    ->where('staff_id', $staffId)
                    ->where('school_id', $schoolId)
                    ->where('subject', $subject)
                    ->where('status', 'approved')
                    ->where('question_type', $section['type']);

                // Add standard filter if provided
                if ($standard) {
                    $builder->where('standard', $standard);
                }

                // Get the question count - try both 'questionCount' and 'questions' for compatibility
                $questionCount = $section['questionCount'] ?? $section['questions'] ?? 5;

                $questions = $builder
                    ->orderBy('RAND()')
                    ->limit($questionCount)
                    ->findAll();

                // Log section generation details
                log_message('info', "Section {$sectionIndex} ({$section['type']}): Found " . count($questions) . " questions, needed {$questionCount}");

                foreach ($questions as $index => $question) {
                    log_message('info', "Adding question ID {$question['id']} to sectionIndex {$sectionIndex}");
                    $selectedQuestions[] = [
                        'id' => $question['id'],
                        'sectionIndex' => $sectionIndex,
                        'questionIndex' => $index,
                        'question_text' => $question['question_text'],
                        'difficulty' => $question['difficulty'],
                        'marks' => $section['marksEach'],
                        'chapter_name' => $question['chapter_name'],
                        'topic_name' => $question['topic_name'],
                        'question_type' => $question['question_type']
                    ];
                }
            }

            // Check if we have enough questions for all sections
            $sectionSummary = [];
            $totalExpected = 0;
            $totalFound = 0;

            foreach ($template['sections'] as $sectionIndex => $section) {
                $sectionQuestions = array_filter($selectedQuestions, function($q) use ($sectionIndex) {
                    return $q['sectionIndex'] === $sectionIndex;
                });

                $expectedCount = $section['questionCount'] ?? $section['questions'] ?? 5;
                $foundCount = count($sectionQuestions);

                $sectionSummary[] = [
                    'name' => $section['name'] ?? "Section " . ($sectionIndex + 1),
                    'type' => $section['type'],
                    'expected' => $expectedCount,
                    'found' => $foundCount,
                    'complete' => $foundCount >= $expectedCount
                ];

                $totalExpected += $expectedCount;
                $totalFound += $foundCount;
            }

            // Debug: Log the final selected questions with their section indices
            log_message('info', 'Final selected questions: ' . json_encode(array_map(function($q) {
                return ['id' => $q['id'], 'sectionIndex' => $q['sectionIndex'], 'type' => $q['question_type']];
            }, $selectedQuestions)));

            return $this->response->setJSON([
                'success' => true,
                'questions' => $selectedQuestions,
                'message' => 'Questions generated automatically',
                'summary' => [
                    'totalExpected' => $totalExpected,
                    'totalFound' => $totalFound,
                    'sections' => $sectionSummary,
                    'isComplete' => $totalFound >= $totalExpected
                ]
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error generating questions: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Regenerate questions for a specific section
     */
    public function regenerateSection()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id') ?: 1;

        if (!$staffId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Authentication required'
            ]);
        }

        $data = $this->request->getJSON(true);
        $subject = $data['subject'];
        $section = $data['section'];
        $sectionIndex = $data['sectionIndex'];
        $standard = $data['standard'] ?? null;
        $excludeQuestions = $data['excludeQuestions'] ?? [];

        try {
            // Get questions for this section type with standard filter
            $builder = $this->questionModel
                ->where('staff_id', $staffId)
                ->where('school_id', $schoolId)
                ->where('subject', $subject)
                ->where('status', 'approved')
                ->where('question_type', $section['type']);

            // Add standard filter if provided
            if ($standard) {
                $builder->where('standard', $standard);
            }

            // Exclude already selected questions
            if (!empty($excludeQuestions)) {
                $builder->whereNotIn('id', $excludeQuestions);
            }

            // Get the question count - try both 'questionCount' and 'questions' for compatibility
            $questionCount = $section['questionCount'] ?? $section['questions'] ?? 5;

            $questions = $builder
                ->orderBy('RAND()')
                ->limit($questionCount)
                ->findAll();

            $selectedQuestions = [];
            foreach ($questions as $index => $question) {
                $selectedQuestions[] = [
                    'id' => $question['id'],
                    'sectionIndex' => $sectionIndex,
                    'questionIndex' => $index,
                    'question_text' => $question['question_text'],
                    'difficulty' => $question['difficulty'],
                    'marks' => $section['marksEach'],
                    'chapter_name' => $question['chapter_name'],
                    'topic_name' => $question['topic_name'],
                    'question_type' => $question['question_type']
                ];
            }

            return $this->response->setJSON([
                'success' => true,
                'questions' => $selectedQuestions,
                'message' => 'Section questions regenerated successfully'
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error regenerating section: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Generate PDF content for question paper
     */
    private function generateQuestionPaperPDFContent($paper, $questions, $school)
    {
        $html = '<style>
            body { font-family: helvetica, sans-serif; }
            .paper-info { margin-bottom: 20px; padding: 10px; background-color: #f5f5f5; }
            .question { margin: 15px 0; padding: 10px; border-left: 3px solid #007bff; }
            .question-number { font-weight: bold; color: #007bff; font-size: 14px; }
            .question-text { margin: 8px 0; font-size: 12px; line-height: 1.4; }
            .options { margin: 8px 0 8px 15px; }
            .option { margin: 3px 0; font-size: 11px; }
            .instructions { margin: 15px 0; padding: 10px; background-color: #fff3cd; border: 1px solid #ffeaa7; }
            .section-header { font-weight: bold; font-size: 14px; margin: 20px 0 10px 0; color: #333; }
        </style>';

        // Paper information
        $html .= '<div class="paper-info">';
        $html .= '<h3>Examination Details</h3>';
        $html .= '<p><strong>Duration:</strong> ' . esc($paper['duration']) . ' hours</p>';
        $html .= '<p><strong>Total Marks:</strong> ' . esc($paper['total_marks']) . '</p>';
        $html .= '<p><strong>Academic Year:</strong> ' . esc($paper['academic_year'] ?? date('Y')) . '</p>';
        if (!empty($paper['exam_date'])) {
            $html .= '<p><strong>Exam Date:</strong> ' . date('d-m-Y', strtotime($paper['exam_date'])) . '</p>';
        }
        $html .= '</div>';

        // Instructions
        if (!empty($paper['instructions'])) {
            $html .= '<div class="instructions">';
            $html .= '<h4>Instructions:</h4>';
            $html .= '<p>' . nl2br(esc($paper['instructions'])) . '</p>';
            $html .= '</div>';
        }

        // Group questions by section
        $sections = [];
        foreach ($questions as $question) {
            $sectionName = $question['section_name'] ?? 'General';
            if (!isset($sections[$sectionName])) {
                $sections[$sectionName] = [];
            }
            $sections[$sectionName][] = $question;
        }

        // Generate questions by section
        foreach ($sections as $sectionName => $sectionQuestions) {
            $html .= '<div class="section-header">' . esc($sectionName) . '</div>';

            foreach ($sectionQuestions as $index => $question) {
                $questionNumber = $question['question_order'] ?? ($index + 1);

                $html .= '<div class="question">';
                $html .= '<div class="question-number">Question ' . $questionNumber . ': (' . esc($question['marks']) . ' marks)</div>';
                $html .= '<div class="question-text">' . nl2br(esc($question['question_text'])) . '</div>';

                // Add options for multiple choice questions
                if ($question['question_type'] === 'multiple_choice') {
                    $html .= '<div class="options">';
                    if (!empty($question['option_a'])) $html .= '<div class="option">A) ' . esc($question['option_a']) . '</div>';
                    if (!empty($question['option_b'])) $html .= '<div class="option">B) ' . esc($question['option_b']) . '</div>';
                    if (!empty($question['option_c'])) $html .= '<div class="option">C) ' . esc($question['option_c']) . '</div>';
                    if (!empty($question['option_d'])) $html .= '<div class="option">D) ' . esc($question['option_d']) . '</div>';
                    $html .= '</div>';
                }

                $html .= '</div>';
            }
        }

        return $html;
    }

    /**
     * Generate HTML for question paper
     */
    private function generateQuestionPaperHTML($paper, $questions, $school)
    {
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <title>' . esc($paper['title']) . '</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; margin-bottom: 30px; }
                .school-name { font-size: 18px; font-weight: bold; }
                .paper-title { font-size: 16px; margin: 10px 0; }
                .paper-info { margin: 20px 0; }
                .question { margin: 20px 0; }
                .question-number { font-weight: bold; }
                .options { margin-left: 20px; }
                .option { margin: 5px 0; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="school-name">' . esc($school['name'] ?? 'School') . '</div>
                <div class="paper-title">' . esc($paper['title']) . '</div>
                <div>Standard: ' . esc($paper['standard']) . ' | Subject: ' . esc($paper['subject']) . '</div>
            </div>

            <div class="paper-info">
                <p><strong>Duration:</strong> ' . esc($paper['duration']) . ' hours</p>
                <p><strong>Total Marks:</strong> ' . esc($paper['total_marks']) . '</p>
                <p><strong>Instructions:</strong> ' . esc($paper['instructions'] ?: 'Follow standard examination rules.') . '</p>
            </div>

            <hr>

            <div class="questions">';

        foreach ($questions as $index => $question) {
            $html .= '<div class="question">
                <div class="question-number">Q' . ($index + 1) . '. (' . esc($question['marks']) . ' marks)</div>
                <div>' . esc($question['question_text']) . '</div>';

            if ($question['question_type'] === 'mcq') {
                $html .= '<div class="options">
                    <div class="option">a) ' . esc($question['option_a']) . '</div>
                    <div class="option">b) ' . esc($question['option_b']) . '</div>
                    <div class="option">c) ' . esc($question['option_c']) . '</div>
                    <div class="option">d) ' . esc($question['option_d']) . '</div>
                </div>';
            }

            $html .= '</div>';
        }

        $html .= '</div>
        </body>
        </html>';

        return $html;
    }

    /**
     * View question paper details (for staff dashboard)
     */
    public function viewQuestionPaper($paperId = null)
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        if (!$paperId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Paper ID is required'
            ]);
        }

        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id');

        try {
            $db = \Config\Database::connect();

            // Get question paper details
            $paper = $db->table('question_papers qp')
                       ->select('qp.*, u.name as created_by_name')
                       ->join('users u', 'u.id = qp.created_by', 'left')
                       ->where('qp.id', $paperId)
                       ->where('qp.school_id', $schoolId)
                       ->groupStart()
                           ->where('qp.created_by', $staffId) // Own papers
                           ->orWhere('qp.status', 'approved') // OR approved papers
                       ->groupEnd()
                       ->get()
                       ->getRowArray();

            // Debug logging
            log_message('debug', 'Searching for paper ID: ' . $paperId . ' for staff: ' . $staffId . ' in school: ' . $schoolId);

            if (!$paper) {
                // Check if paper exists at all
                $paperExists = $db->table('question_papers')
                                 ->where('id', $paperId)
                                 ->countAllResults();

                log_message('debug', 'Paper exists in database: ' . ($paperExists > 0 ? 'Yes' : 'No'));

                if ($paperExists == 0) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Question paper not found (ID: ' . $paperId . ')'
                    ]);
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Access denied - you can only view your own papers or approved papers from others'
                    ]);
                }
            }

            // Get questions for this paper
            $questions = $db->table('paper_questions pq')
                           ->select('pq.*, q.question_text, q.question_type, q.option_a, q.option_b, q.option_c, q.option_d, q.correct_answer, q.difficulty')
                           ->join('questions q', 'q.id = pq.question_id')
                           ->where('pq.paper_id', $paperId)
                           ->orderBy('pq.section_name, pq.question_order')
                           ->get()
                           ->getResultArray();

            // Group questions by section
            $sections = [];
            foreach ($questions as $question) {
                $sectionName = $question['section_name'] ?: 'General';
                if (!isset($sections[$sectionName])) {
                    $sections[$sectionName] = [];
                }
                $sections[$sectionName][] = $question;
            }

            $paper['sections'] = $sections;
            $paper['is_own_paper'] = ($paper['created_by'] == $staffId);

            return $this->response->setJSON([
                'success' => true,
                'data' => $paper
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error viewing question paper: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error loading question paper details: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Update question paper (only own draft/rejected papers)
     */
    public function updateQuestionPaper($paperId = null)
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        if (!$paperId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Paper ID is required'
            ]);
        }

        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id');

        try {
            // Log the incoming request for debugging
            log_message('debug', 'updateQuestionPaper called with paper ID: ' . $paperId);
            log_message('debug', 'Request method: ' . $this->request->getMethod());
            log_message('debug', 'Raw input: ' . $this->request->getBody());

            $db = \Config\Database::connect();

            // Get question paper to verify ownership and editability
            $paper = $db->table('question_papers')
                       ->where('id', $paperId)
                       ->where('school_id', $schoolId)
                       ->where('created_by', $staffId) // Only own papers
                       ->get()
                       ->getRowArray();

            if (!$paper) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Question paper not found or access denied'
                ]);
            }

            // Check if paper can be edited (only draft and rejected papers)
            if (!in_array($paper['status'], ['draft', 'rejected'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Cannot edit question paper with status: ' . $paper['status']
                ]);
            }

            // Get JSON data from request body with comprehensive error handling
            $input = $this->request->getJSON(true);

            log_message('debug', 'Parsed input data: ' . json_encode($input));

            if (!$input) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No input data received'
                ]);
            }

            $title = trim($input['title'] ?? '');
            $subject = trim($input['subject'] ?? '');
            $standard = trim($input['standard'] ?? '');
            $duration = $input['duration'] ?? null;
            $total_marks = $input['total_marks'] ?? null;
            $instructions = trim($input['instructions'] ?? '');
            $removedQuestions = $input['removed_questions'] ?? [];
            $newQuestions = $input['new_questions'] ?? [];

            // Validate required fields
            if (empty($title) || empty($subject) || empty($standard)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Title, subject, and standard are required'
                ]);
            }

            // Validate questions data
            if (!is_array($removedQuestions)) {
                $removedQuestions = [];
            }
            if (!is_array($newQuestions)) {
                $newQuestions = [];
            }

            // Start transaction
            $db->transStart();

            // Update question paper
            $updateData = [
                'title' => $title,
                'subject' => $subject,
                'standard' => $standard,
                'duration' => $duration,
                'total_marks' => $total_marks,
                'instructions' => $instructions,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $db->table('question_papers')
               ->where('id', $paperId)
               ->update($updateData);

            // Handle question updates (like create question functionality)

            // Remove questions that were marked for removal
            if (!empty($removedQuestions)) {
                foreach ($removedQuestions as $questionId) {
                    $db->table('paper_questions')
                       ->where('paper_id', $paperId)
                       ->where('question_id', $questionId)
                       ->delete();
                }
            }

            // Add new questions
            if (!empty($newQuestions)) {
                // Get current max order for this paper
                $maxOrder = $db->table('paper_questions')
                              ->where('paper_id', $paperId)
                              ->selectMax('question_order')
                              ->get()
                              ->getRow()
                              ->question_order ?? 0;

                foreach ($newQuestions as $index => $question) {
                    $questionData = [
                        'paper_id' => $paperId,
                        'question_id' => $question['id'],
                        'question_order' => $maxOrder + $index + 1,
                        'marks' => $question['marks'] ?? 1,
                        'section_name' => $question['section_name'] ?? 'General',
                        'created_at' => date('Y-m-d H:i:s')
                    ];

                    $db->table('paper_questions')->insert($questionData);
                }
            }

            // Set status to pending_review for admin approval
            $db->table('question_papers')
               ->where('id', $paperId)
               ->update([
                   'status' => 'pending_review',
                   'updated_at' => date('Y-m-d H:i:s')
               ]);

            // Complete transaction
            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error updating question paper'
                ]);
            }

            // Log the update
            $auditLogger = new \App\Services\AuditLogger();
            $auditLogger->logUpdate(
                'question_paper',
                $paperId,
                $paper['title'],
                $paper,
                $updateData,
                $staffId,
                $schoolId,
                'Question paper updated by staff member'
            );

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question paper updated successfully and submitted for admin review'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error updating question paper: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error updating question paper: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Delete question paper (only own non-approved papers)
     */
    public function deleteQuestionPaper($paperId = null)
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        if (!$paperId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Paper ID is required'
            ]);
        }

        $staffId = session()->get('user_id');
        $schoolId = session()->get('school_id');

        try {
            $db = \Config\Database::connect();

            // Get question paper details to verify ownership and status
            $paper = $db->table('question_papers')
                       ->where('id', $paperId)
                       ->where('school_id', $schoolId)
                       ->where('created_by', $staffId) // Only own papers
                       ->get()
                       ->getRowArray();

            if (!$paper) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Question paper not found or access denied'
                ]);
            }

            // Check if paper can be deleted (only draft and rejected papers)
            if (!in_array($paper['status'], ['draft', 'rejected'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Cannot delete question paper with status: ' . $paper['status']
                ]);
            }

            // Start transaction
            $db->transStart();

            // Delete paper questions first (foreign key constraint)
            $db->table('paper_questions')
               ->where('paper_id', $paperId)
               ->delete();

            // Delete the question paper
            $db->table('question_papers')
               ->where('id', $paperId)
               ->delete();

            // Complete transaction
            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error deleting question paper'
                ]);
            }

            // Log the deletion
            $auditLogger = new \App\Services\AuditLogger();
            $auditLogger->logDelete(
                'question_paper',
                $paperId,
                $paper['title'],
                $paper,
                $staffId,
                $schoolId,
                'Question paper deleted by staff member'
            );

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question paper deleted successfully'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error deleting question paper: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error deleting question paper'
            ]);
        }
    }

    /**
     * Get approved question papers for staff dashboard
     */
    public function getApprovedQuestionPapers()
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        $schoolId = session()->get('school_id');
        $page = $this->request->getGet('page') ?? 1;
        $subject = $this->request->getGet('subject') ?? 'all';
        $standard = $this->request->getGet('standard') ?? 'all';
        $limit = 10;
        $offset = ($page - 1) * $limit;

        try {
            $db = \Config\Database::connect();

            // Build query for approved question papers with staff details
            $builder = $db->table('question_papers qp')
                         ->select('
                             qp.*,
                             u.name as staff_name,
                             u.email as staff_email,
                             up.designation as staff_designation,
                             up.phone as staff_phone,
                             COUNT(pq.id) as questions_count
                         ')
                         ->join('users u', 'u.id = qp.created_by', 'left')
                         ->join('user_profiles up', 'up.user_id = u.id', 'left')
                         ->join('paper_questions pq', 'pq.paper_id = qp.id', 'left')
                         ->where('qp.status', 'approved')
                         ->where('qp.school_id', $schoolId)
                         ->groupBy('qp.id');

            // Apply filters
            if ($subject !== 'all') {
                $builder->where('qp.subject', $subject);
            }
            if ($standard !== 'all') {
                $builder->where('qp.standard', $standard);
            }

            // Get total count for pagination
            $totalCount = $builder->countAllResults(false);

            // Get papers with pagination
            $papers = $builder->orderBy('qp.reviewed_at', 'DESC')
                            ->limit($limit, $offset)
                            ->get()
                            ->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'papers' => $papers,
                'pagination' => [
                    'current_page' => (int)$page,
                    'total_pages' => ceil($totalCount / $limit),
                    'total_count' => $totalCount,
                    'per_page' => $limit
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error fetching approved question papers for staff: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error loading approved question papers'
            ]);
        }
    }

    /**
     * Get count of approved question papers for notification badge
     */
    public function getApprovedQuestionPapersCount()
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        $schoolId = session()->get('school_id');

        try {
            $db = \Config\Database::connect();

            $count = $db->table('question_papers')
                       ->where('school_id', $schoolId)
                       ->where('status', 'approved')
                       ->countAllResults();

            return $this->response->setJSON([
                'success' => true,
                'count' => $count
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error getting approved question papers count for staff: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'count' => 0
            ]);
        }
    }

    /**
     * Get all subjects for dropdown filters
     */
    public function getAllSubjects()
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        $schoolId = session()->get('school_id');

        try {
            $db = \Config\Database::connect();

            // Get unique subjects from subjects table for this school
            $subjects = $db->table('subjects')
                          ->select('DISTINCT name')
                          ->where('school_id', $schoolId)
                          ->orderBy('name', 'ASC')
                          ->get()
                          ->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'subjects' => array_column($subjects, 'name')
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error getting subjects for staff: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error getting subjects'
            ]);
        }
    }

    /**
     * Check download permission based on user role
     */
    private function checkDownloadPermission()
    {
        $userId = session()->get('user_id');
        $schoolId = session()->get('school_id');

        try {
            $db = \Config\Database::connect();

            // Get user's role with priority
            $userRole = $db->table('user_roles ur')
                          ->select('r.name, r.priority, up.designation')
                          ->join('roles r', 'r.id = ur.role_id', 'left')
                          ->join('user_profiles up', 'up.user_id = ur.user_id', 'left')
                          ->where('ur.user_id', $userId)
                          ->where('ur.school_id', $schoolId)
                          ->orderBy('r.priority', 'ASC')
                          ->get()
                          ->getRowArray();

            if (!$userRole) {
                return false;
            }

            // Allow download for roles with priority <= 6 (Staff priority is 9)
            return $userRole['priority'] <= 6;

        } catch (\Exception $e) {
            log_message('error', 'Error checking download permission: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Download approved question paper as PDF
     */
    public function downloadApprovedQuestionPaper($paperId)
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return redirect()->to('/staff/login');
        }

        // Check download permission
        if (!$this->checkDownloadPermission()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You do not have permission to download question papers. Only Admin, Principal, Vice Principal, HOD, and Teachers can download.'
            ]);
        }

        $schoolId = session()->get('school_id');

        try {
            $db = \Config\Database::connect();

            // Get approved question paper
            $paper = $db->table('question_papers')
                       ->where('id', $paperId)
                       ->where('school_id', $schoolId)
                       ->where('status', 'approved')
                       ->get()
                       ->getRowArray();

            if (!$paper) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Approved question paper not found'
                ]);
            }

            // Get questions for this paper
            $questions = $db->table('paper_questions pq')
                           ->select('pq.*, q.question_text, q.difficulty, q.chapter_name, q.marks as original_marks')
                           ->join('questions q', 'q.id = pq.question_id', 'left')
                           ->where('pq.paper_id', $paperId)
                           ->orderBy('pq.question_order', 'ASC')
                           ->get()
                           ->getResultArray();

            // Format paper data for PDF generation
            $paperData = [
                'title' => $paper['title'],
                'academicYear' => $paper['academic_year'],
                'examType' => $paper['exam_type'],
                'examDate' => $paper['exam_date'],
                'duration' => $paper['duration'],
                'totalMarks' => $paper['total_marks'],
                'instructions' => $paper['instructions'],
                'selectedQuestions' => array_map(function($q) {
                    return [
                        'text' => $q['question_text'],
                        'marks' => $q['marks'] ?: $q['original_marks'],
                        'difficulty' => $q['difficulty'],
                        'chapter' => $q['chapter_name'],
                        'section_name' => $q['section_name'] ?? 'Part I'
                    ];
                }, $questions)
            ];

            // Generate PDF using PDFService
            $pdfResult = $this->pdfService->generateQuestionPaperPDF($paperData, $schoolId);

            // Clear output buffers to prevent corruption
            if (ob_get_length()) {
                ob_end_clean();
            }
            flush();

            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'attachment; filename="' . $pdfResult['filename'] . '"')
                ->setHeader('Cache-Control', 'no-cache, must-revalidate')
                ->setBody($pdfResult['content']);

        } catch (\Exception $e) {
            log_message('error', 'Error downloading approved question paper: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error downloading question paper'
            ]);
        }
    }

    /**
     * Download approved answer key as PDF
     */
    public function downloadApprovedAnswerKey($paperId)
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return redirect()->to('/staff/login');
        }

        // Check download permission
        if (!$this->checkDownloadPermission()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You do not have permission to download answer keys. Only Admin, Principal, Vice Principal, HOD, and Teachers can download.'
            ]);
        }

        $schoolId = session()->get('school_id');

        try {
            $db = \Config\Database::connect();

            // Get approved question paper
            $paper = $db->table('question_papers')
                       ->where('id', $paperId)
                       ->where('school_id', $schoolId)
                       ->where('status', 'approved')
                       ->get()
                       ->getRowArray();

            if (!$paper) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Approved question paper not found'
                ]);
            }

            // Get questions for this paper with answers
            $questions = $db->table('paper_questions pq')
                           ->select('pq.*, q.question_text, q.question_type, q.option_a, q.option_b, q.option_c, q.option_d, q.correct_answer, q.answer')
                           ->join('questions q', 'q.id = pq.question_id')
                           ->where('pq.paper_id', $paperId)
                           ->orderBy('pq.question_order', 'ASC')
                           ->get()
                           ->getResultArray();

            // Get school information
            $school = $this->schoolModel->find($schoolId);

            // Generate Answer Key HTML (simplified version)
            $html = $this->generateAnswerKeyHTML($paper, $questions, $school);

            // For now, return the HTML (in production, you'd use a PDF library)
            return $this->response->setContentType('text/html')->setBody($html);

        } catch (\Exception $e) {
            log_message('error', 'Error downloading approved answer key: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error downloading answer key'
            ]);
        }
    }

    /**
     * Generate Answer Key HTML
     */
    private function generateAnswerKeyHTML($paper, $questions, $school)
    {
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <title>Answer Key - ' . htmlspecialchars($paper['title']) . '</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; margin-bottom: 30px; }
                .question { margin-bottom: 20px; padding: 10px; border: 1px solid #ddd; }
                .answer { background-color: #f0f8ff; padding: 10px; margin-top: 10px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>' . htmlspecialchars($school['name']) . '</h1>
                <h2>Answer Key</h2>
                <h3>' . htmlspecialchars($paper['title']) . '</h3>
                <p>Subject: ' . htmlspecialchars($paper['subject']) . ' | Standard: ' . htmlspecialchars($paper['standard']) . '</p>
            </div>';

        foreach ($questions as $index => $question) {
            $html .= '<div class="question">
                <h4>Question ' . ($index + 1) . ':</h4>
                <p>' . htmlspecialchars($question['question_text']) . '</p>';

            if ($question['question_type'] === 'multiple_choice') {
                $html .= '<div class="answer">
                    <strong>Correct Answer:</strong> ' . htmlspecialchars($question['correct_answer']) . '
                </div>';
            } else {
                $html .= '<div class="answer">
                    <strong>Answer:</strong> ' . htmlspecialchars($question['answer']) . '
                </div>';
            }

            $html .= '</div>';
        }

        $html .= '</body></html>';
        return $html;
    }

    /**
     * Download answer key as PDF (for approved papers)
     */
    public function downloadAnswerKey($paperId)
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'staff') {
            return redirect()->to('/staff/login');
        }

        // Check download permission
        if (!$this->checkDownloadPermission()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You do not have permission to download answer keys. Only Admin, Principal, Vice Principal, HOD, and Teachers can download.'
            ]);
        }

        $schoolId = session()->get('school_id');

        try {
            $db = \Config\Database::connect();

            // Get question paper (must be approved)
            $paper = $db->table('question_papers')
                       ->where('id', $paperId)
                       ->where('school_id', $schoolId)
                       ->where('status', 'approved')
                       ->get()
                       ->getRowArray();

            if (!$paper) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Approved question paper not found'
                ]);
            }

            // Get questions for this paper with answers
            $questions = $db->table('paper_questions pq')
                           ->select('pq.*, q.question_text, q.question_type, q.option_a, q.option_b, q.option_c, q.option_d, q.correct_answer, q.answer')
                           ->join('questions q', 'q.id = pq.question_id')
                           ->where('pq.paper_id', $paperId)
                           ->orderBy('pq.question_order', 'ASC')
                           ->get()
                           ->getResultArray();

            // Get school information
            $school = $this->schoolModel->find($schoolId);

            // Generate Answer Key HTML (simplified version)
            $html = $this->generateAnswerKeyHTML($paper, $questions, $school);

            // For now, return the HTML (in production, you'd use a PDF library)
            return $this->response->setContentType('text/html')->setBody($html);

        } catch (\Exception $e) {
            log_message('error', 'Error downloading answer key: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error downloading answer key'
            ]);
        }
    }
}
