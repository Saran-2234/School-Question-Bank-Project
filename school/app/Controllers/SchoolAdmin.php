<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SchoolModel;
use App\Models\UserModel;
use App\Models\UserProfileModel;
use App\Models\QuestionModel;
use App\Models\UserRoleModel;
use App\Models\SchoolSettingsModel;
use App\Models\SubscriptionModel;
use App\Models\PaymentLogModel;
use App\Models\QuestionPaperModel;
use App\Models\PaperQuestionModel;
use App\Services\EmailService;
use App\Services\AuditLogger;
use App\Services\PDFService;

class SchoolAdmin extends BaseController
{
    protected $schoolModel;
    protected $userModel;
    protected $userProfileModel;
    protected $userRoleModel;
    protected $emailService;
    protected $questionModel;
    protected $schoolSettingsModel;
    protected $subscriptionModel;
    protected $paymentLogModel;
    protected $questionPaperModel;
    protected $paperQuestionModel;
    protected $pdfService;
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
        $this->subscriptionModel = new SubscriptionModel();
        $this->paymentLogModel = new PaymentLogModel();
        $this->questionPaperModel = new QuestionPaperModel();
        $this->paperQuestionModel = new PaperQuestionModel();
        $this->pdfService = new PDFService();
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

        // Set user role name in session for frontend use
        try {
            $roleName = $this->getUserRoleName();
            session()->set('role_name', $roleName);
        } catch (\Exception $e) {
            // If error getting role name, set default
            session()->set('role_name', 'Staff');
        }

        // Get subscription data
        $currentSubscription = null;
        $recentTransactions = [];
        if ($schoolId) {
            $currentSubscription = $this->subscriptionModel->getCurrentSubscription($schoolId);
            $recentTransactions = $this->paymentLogModel->getRecentTransactions($schoolId, 5);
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
            'school_status' => $school ? $school['status'] : 'active',
            'current_subscription' => $currentSubscription,
            'recent_transactions' => $recentTransactions
        ];

        return view('schooladmin/dashboard', $dashboardData);
    }

    /**
     * Question Papers Management
     */
    public function questionPapers()
    {
        // ✅ AUTH CHECK
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return redirect()->to('/login/superadmin')->with('error', 'Please login first.');
        }

        // Get school ID from session
        $schoolId = session()->get('school_id');

        // If no school_id in session, try to get it from user data
        if (!$schoolId) {
            $school = $this->schoolModel->where('status', 'active')->first();
            if ($school) {
                $schoolId = $school['id'];
                session()->set('school_id', $schoolId);
            }
        }

        // Get school data
        $school = null;
        if ($schoolId) {
            $school = $this->schoolModel->find($schoolId);
        }

        // Prepare question papers data
        $questionPapersData = [
            'school' => $school,
            'school_name' => $school ? $school['name'] : 'School Dashboard',
            'school_email' => $school ? $school['email'] : '',
            'school_phone' => $school ? $school['phone'] : '',
            'school_address' => $school ? $school['address'] : '',
            'school_status' => $school ? $school['status'] : 'active'
        ];

        return view('schooladmin/question_papers', $questionPapersData);
    }

    /**
     * Test session status
     */
    public function testSession()
    {
        return $this->response->setJSON([
            'logged_in' => session()->get('logged_in'),
            'role' => session()->get('role'),
            'school_id' => session()->get('school_id'),
            'user_id' => session()->get('user_id'),
            'session_data' => session()->get()
        ]);
    }

    /**
     * Minimal test endpoint to generate and download a sample PDF using PDFService
     */
    public function testDownloadPDF()
    {
        try {
            $schoolId = session()->get('school_id') ?? 1;

            // Prepare sample paper data
            $paperData = [
                'title' => 'Test Question Paper',
                'academicYear' => date('Y'),
                'examType' => 'Regular',
                'examDate' => date('Y-m-d'),
                'duration' => 3,
                'totalMarks' => 10,
                'instructions' => 'This is a test question paper generated for PDF download testing.',
                'selectedQuestions' => [
                    [
                        'text' => 'Sample question 1?',
                        'marks' => 5,
                        'difficulty' => 'easy',
                        'chapter' => 'Chapter 1',
                        'section_name' => 'Part I'
                    ],
                    [
                        'text' => 'Sample question 2?',
                        'marks' => 5,
                        'difficulty' => 'medium',
                        'chapter' => 'Chapter 2',
                        'section_name' => 'Part I'
                    ]
                ]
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
            log_message('error', 'Test PDF download error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to generate test PDF: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Create a new question paper (AJAX)
     */
    public function createQuestionPaper()
    {
        // Debug session first
        log_message('debug', 'Session data in createQuestionPaper: ' . json_encode([
            'logged_in' => session()->get('logged_in'),
            'role' => session()->get('role'),
            'school_id' => session()->get('school_id')
        ]));

        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = session()->get('school_id');
        $userId = session()->get('user_id');

        // Handle school admin case - they don't have user_id in session
        if (!$userId && session()->get('role') === 'schooladmin') {
            $email = session()->get('email');
            log_message('debug', 'School admin creating question paper - email: ' . $email);

            // Try to find existing user record for this school admin
            $db = \Config\Database::connect();
            $existingUser = $db->table('users')
                              ->where('email', $email)
                              ->where('school_id', $schoolId)
                              ->get()
                              ->getRowArray();

            if ($existingUser) {
                $userId = $existingUser['id'];
                log_message('debug', 'Found existing user record with ID: ' . $userId);
            } else {
                log_message('debug', 'Creating new user record for school admin');
                // Create a user record for the school admin
                $userData = [
                    'school_id' => $schoolId,
                    'name' => session()->get('school_name') . ' Admin',
                    'email' => $email,
                    'password' => '', // Empty password since they login via school admin
                    'status' => 'active',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                $userId = $db->table('users')->insert($userData);
                log_message('debug', 'Created user record with ID: ' . $userId);

                if (!$userId) {
                    log_message('error', 'Failed to create user record for school admin');
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Failed to create user record for school admin'
                    ]);
                }
            }
        }

        log_message('debug', 'Final userId for question paper creation: ' . $userId);

        // Get data from JSON request or POST data
        $requestData = $this->request->getJSON(true);
        if (!$requestData) {
            // Fallback to POST data
            $requestData = [
                'title' => $this->request->getPost('title'),
                'standard' => $this->request->getPost('standard'),
                'subject' => $this->request->getPost('subject'),
                'duration' => $this->request->getPost('duration'),
                'total_marks' => $this->request->getPost('totalMarks') ?: $this->request->getPost('total_marks'),
                'selectedQuestions' => $this->request->getPost('selectedQuestions') ?: $this->request->getPost('selected_questions'),
                'status' => $this->request->getPost('status') ?: 'draft',
                'academic_year' => $this->request->getPost('academicYear'),
                'exam_type' => $this->request->getPost('examType'),
                'exam_date' => $this->request->getPost('examDate'),
                'instructions' => $this->request->getPost('instructions')
            ];
        }

        $title = $requestData['title'] ?? '';
        $standard = $requestData['standard'] ?? '';
        $subject = $requestData['subject'] ?? '';
        $duration = $requestData['duration'] ?? 3.0;
        $totalMarks = $requestData['total_marks'] ?? $requestData['totalMarks'] ?? 100;
        $selectedQuestions = $requestData['selectedQuestions'] ?? [];
        $status = $requestData['status'] ?? 'draft';
        $academicYear = $requestData['academic_year'] ?? $requestData['academicYear'] ?? date('Y');
        $examType = $requestData['exam_type'] ?? $requestData['examType'] ?? 'Regular';
        $examDate = $requestData['exam_date'] ?? $requestData['examDate'] ?? null;
        $instructions = $requestData['instructions'] ?? '';

        // Debug request parameters
        log_message('debug', 'Create question paper parameters: ' . json_encode([
            'title' => $title,
            'standard' => $standard,
            'subject' => $subject,
            'duration' => $duration,
            'total_marks' => $totalMarks,
            'status' => $status,
            'selected_questions_count' => is_array($selectedQuestions) ? count($selectedQuestions) : (is_string($selectedQuestions) ? count(json_decode($selectedQuestions, true)) : 0)
        ]));

        // Validate required fields
        if (!$title || !$standard || !$subject || !$selectedQuestions) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Title, standard, subject, and selected questions are required'
            ]);
        }

        // Parse selected questions
        if (is_array($selectedQuestions)) {
            $questionsData = $selectedQuestions;
        } else {
            $questionsData = json_decode($selectedQuestions, true);
        }

        if (!$questionsData || !is_array($questionsData)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid questions data format'
            ]);
        }

        // Final validation before database insert
        if (!$userId) {
            log_message('error', 'userId is still null after user handling logic - using default');
            // For now, use a default user ID to test functionality
            $userId = 1; // Temporary fix
        }

        try {
            $db = \Config\Database::connect();
            $db->transStart();

            // Insert question paper
            $paperData = [
                'school_id' => $schoolId,
                'title' => $title,
                'standard' => $standard,
                'subject' => $subject,
                'duration' => $duration ?: 3.0,
                'total_marks' => $totalMarks ?: 100,
                'status' => $status,
                'academic_year' => $academicYear,
                'exam_type' => $examType,
                'exam_date' => $examDate,
                'instructions' => $instructions,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            log_message('debug', 'About to insert question paper with userId: ' . $userId);

            $insertResult = $db->table('question_papers')->insert($paperData);
            if (!$insertResult) {
                throw new \Exception('Failed to create question paper');
            }

            $paperId = $db->insertID();
            log_message('debug', 'Question paper created with ID: ' . $paperId);

            // Insert paper questions
            log_message('debug', 'Inserting questions for paper ID: ' . $paperId);
            log_message('debug', 'Questions data: ' . json_encode($questionsData));

            foreach ($questionsData as $index => $questionData) {
                $paperQuestionData = [
                    'paper_id' => $paperId,
                    'question_id' => $questionData['question_id'],
                    'question_order' => $questionData['question_order'] ?? ($index + 1),
                    'marks' => $questionData['marks'] ?: 1,
                    'section_name' => $questionData['section_name'] ?? 'Part I',
                    'created_at' => date('Y-m-d H:i:s')
                ];

                log_message('debug', 'Inserting paper question: ' . json_encode($paperQuestionData));
                $insertResult = $db->table('paper_questions')->insert($paperQuestionData);
                log_message('debug', 'Insert result: ' . ($insertResult ? 'success' : 'failed'));
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Transaction failed');
            }

            log_message('debug', 'Question paper created successfully with ID: ' . $paperId);

            // Log question paper creation
            $auditLogger = new AuditLogger();
            $auditLogger->logCreate(
                'question_paper',
                $paperId,
                $title,
                [
                    'title' => $title,
                    'standard' => $standard,
                    'subject' => $subject,
                    'duration' => $duration,
                    'total_marks' => $totalMarks,
                    'questions_count' => count($questionsData),
                    'status' => $status,
                    'academic_year' => $academicYear,
                    'exam_type' => $examType
                ],
                $userId,
                $schoolId,
                "Question paper created: {$title} for {$standard} {$subject}"
            );

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question paper created successfully!',
                'paper_id' => $paperId,
                'data' => [
                    'id' => $paperId,
                    'title' => $title,
                    'subject' => $subject,
                    'standard' => $standard,
                    'total_marks' => $totalMarks,
                    'questions_count' => count($questionsData),
                    'status' => $status
                ]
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
     * Get created question papers (AJAX)
     */
    public function getQuestionPapers()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = session()->get('school_id');
        $status = $this->request->getGet('status'); // Optional filter
        $limit = $this->request->getGet('limit') ?: 10;
        $offset = $this->request->getGet('offset') ?: 0;

        try {
            $db = \Config\Database::connect();

            // Build query for question papers
            $builder = $db->table('question_papers qp')
                         ->select('qp.*, u.name as created_by_name, COUNT(pq.id) as questions_count')
                         ->join('users u', 'u.id = qp.created_by', 'left')
                         ->join('paper_questions pq', 'pq.paper_id = qp.id', 'left')
                         ->where('qp.school_id', $schoolId)
                         ->groupBy('qp.id');

            // Apply status filter if provided
            if ($status) {
                $builder->where('qp.status', $status);
            }

            // Get total count for pagination
            $totalBuilder = clone $builder;
            $total = $totalBuilder->countAllResults(false);

            // Get papers with pagination
            $papers = $builder->orderBy('qp.created_at', 'DESC')
                            ->limit($limit, $offset)
                            ->get()
                            ->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'data' => $papers,
                'pagination' => [
                    'total' => $total,
                    'limit' => $limit,
                    'offset' => $offset,
                    'has_more' => ($offset + $limit) < $total
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error fetching question papers: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching question papers: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get a specific question paper with its questions (AJAX)
     */
    public function getQuestionPaper($paperId)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = session()->get('school_id');

        try {
            $db = \Config\Database::connect();

            // Get question paper details
            $paper = $db->table('question_papers qp')
                       ->select('qp.*, u.name as created_by_name')
                       ->join('users u', 'u.id = qp.created_by', 'left')
                       ->where('qp.id', $paperId)
                       ->where('qp.school_id', $schoolId)
                       ->get()
                       ->getRowArray();

            if (!$paper) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Question paper not found'
                ]);
            }

            // Get questions for this paper
            log_message('debug', 'Fetching questions for paper ID: ' . $paperId);

            // First check if paper_questions exist
            $paperQuestionsCount = $db->table('paper_questions')
                                     ->where('paper_id', $paperId)
                                     ->countAllResults();
            log_message('debug', 'Paper questions count: ' . $paperQuestionsCount);

            $questions = $db->table('paper_questions pq')
                           ->select('pq.*, q.question_text, q.option_a, q.option_b, q.option_c, q.option_d, q.correct_answer, q.answer, q.question_type, q.difficulty, q.chapter, q.chapter_name, q.topic_name')
                           ->join('questions q', 'q.id = pq.question_id', 'left')
                           ->where('pq.paper_id', $paperId)
                           ->orderBy('pq.question_order', 'ASC')
                           ->get()
                           ->getResultArray();

            log_message('debug', 'Questions retrieved: ' . json_encode($questions));

            $paper['questions'] = $questions;
            $paper['questions_count'] = count($questions);

            return $this->response->setJSON([
                'success' => true,
                'data' => $paper
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error fetching question paper: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching question paper: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Delete question paper
     */
    public function deleteQuestionPaper($paperId)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = session()->get('school_id');

        if (!$paperId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Question paper ID is required'
            ]);
        }

        try {
            $db = \Config\Database::connect();

            // Verify question paper belongs to this school
            $paper = $db->table('question_papers')
                       ->where('id', $paperId)
                       ->where('school_id', $schoolId)
                       ->get()
                       ->getRowArray();

            if (!$paper) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Question paper not found or access denied'
                ]);
            }

            // Only allow deletion of draft papers
            if ($paper['status'] !== 'draft') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Only draft question papers can be deleted'
                ]);
            }

            $db->transStart();

            // Delete paper questions first (foreign key constraint)
            $db->table('paper_questions')->where('paper_id', $paperId)->delete();

            // Delete question paper
            $db->table('question_papers')->where('id', $paperId)->delete();

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Transaction failed');
            }

            log_message('debug', 'Question paper deleted successfully: ' . $paperId);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question paper deleted successfully'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error deleting question paper: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete question paper'
            ]);
        }
    }

    /**
     * Get approved questions for question paper creation (AJAX)
     */
    public function getApprovedQuestions()
    {
        // Debug session and request parameters
        log_message('debug', 'Session data in getApprovedQuestions: ' . json_encode([
            'logged_in' => session()->get('logged_in'),
            'role' => session()->get('role'),
            'school_id' => session()->get('school_id')
        ]));



        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = session()->get('school_id');
        $subject = $this->request->getGet('subject');
        $standard = $this->request->getGet('standard');
        $questionType = $this->request->getGet('question_type');
        $difficulty = $this->request->getGet('difficulty');
        $marks = $this->request->getGet('marks');

        // Debug request parameters
        log_message('debug', 'Request parameters: ' . json_encode([
            'subject' => $subject,
            'standard' => $standard,
            'question_type' => $questionType,
            'difficulty' => $difficulty,
            'marks' => $marks
        ]));

        if (!$subject) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Subject is required'
            ]);
        }

        try {
            log_message('debug', 'NEW CODE EXECUTING - Using database query builder');
            $db = \Config\Database::connect();

            // Build query for approved questions using query builder
            $builder = $db->table('questions')
                         ->select('questions.*, users.name as staff_name')
                         ->join('users', 'users.id = questions.staff_id', 'left')
                         ->where('questions.school_id', $schoolId)
                         ->where('questions.status', 'approved');

            // Debug: Log the filters being applied
            log_message('debug', 'Filters applied: subject=' . $subject . ', standard=' . $standard . ', question_type=' . $questionType);

            // Apply subject filter if provided
            if ($subject) {
                $builder->where('questions.subject', $subject);
            }

            // Apply filters
            if ($standard) {
                $builder->where('questions.standard', $standard);
            }

            if ($questionType) {
                $builder->where('questions.question_type', $questionType);
            }

            if ($difficulty) {
                $builder->where('questions.difficulty', $difficulty);
            }

            if ($marks) {
                $builder->where('questions.marks', $marks);
            }

            // Debug the SQL query before execution
            $sql = $builder->getCompiledSelect(false);
            log_message('debug', 'Generated SQL: ' . $sql);

            $questions = $builder->orderBy('questions.chapter', 'ASC')
                               ->orderBy('questions.created_at', 'DESC')
                               ->get()
                               ->getResultArray();

            // Debug the results
            log_message('debug', 'Query returned ' . count($questions) . ' questions');
            if (count($questions) > 0) {
                log_message('debug', 'First question: ' . json_encode($questions[0]));
                // Log all question texts for debugging
                $questionTexts = array_column($questions, 'question_text');
                log_message('debug', 'All question texts: ' . json_encode($questionTexts));
            }

            // Group questions by question type and marks for easier selection
            $groupedQuestions = [];
            foreach ($questions as $question) {
                $key = $question['question_type'] . '_' . $question['marks'];
                if (!isset($groupedQuestions[$key])) {
                    $groupedQuestions[$key] = [
                        'type' => $question['question_type'],
                        'marks' => $question['marks'],
                        'questions' => []
                    ];
                }
                $groupedQuestions[$key]['questions'][] = $question;
            }

            return $this->response->setJSON([
                'success' => true,
                'questions' => $questions,
                'grouped_questions' => $groupedQuestions,
                'total_count' => count($questions),
                'filters' => [
                    'subject' => $subject,
                    'standard' => $standard,
                    'question_type' => $questionType,
                    'difficulty' => $difficulty,
                    'marks' => $marks
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error fetching approved questions: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching questions: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get approved questions grouped by chapters for question paper creation
     */
    public function getApprovedQuestionsByChapter()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = session()->get('school_id');
        $subject = $this->request->getGet('subject');
        $standard = $this->request->getGet('standard');
        $questionType = $this->request->getGet('question_type');
        $marks = $this->request->getGet('marks');

        try {
            $db = \Config\Database::connect();

            // Build query for approved questions
            $builder = $db->table('questions')
                         ->select('questions.*, users.name as staff_name')
                         ->join('users', 'users.id = questions.staff_id', 'left')
                         ->where('questions.school_id', $schoolId)
                         ->where('questions.status', 'approved');

            // Apply filters
            if ($subject) {
                $builder->where('questions.subject', $subject);
            }
            if ($standard) {
                $builder->where('questions.standard', $standard);
            }
            if ($questionType) {
                $builder->where('questions.question_type', $questionType);
            }
            if ($marks) {
                $builder->where('questions.marks', $marks);
            }

            // Execute query
            $questions = $builder->orderBy('questions.chapter_name', 'ASC')
                               ->orderBy('questions.created_at', 'DESC')
                               ->get()
                               ->getResultArray();

            // Group questions by chapter
            $questionsByChapter = [];
            foreach ($questions as $question) {
                $chapterName = $question['chapter_name'] ?: $question['chapter'] ?: 'Uncategorized';
                if (!isset($questionsByChapter[$chapterName])) {
                    $questionsByChapter[$chapterName] = [];
                }
                $questionsByChapter[$chapterName][] = $question;
            }

            return $this->response->setJSON([
                'success' => true,
                'questions_by_chapter' => $questionsByChapter,
                'total_count' => count($questions),
                'chapter_count' => count($questionsByChapter),
                'filters' => [
                    'subject' => $subject,
                    'standard' => $standard,
                    'question_type' => $questionType,
                    'marks' => $marks
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in getApprovedQuestionsByChapter: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching questions by chapter: ' . $e->getMessage()
            ]);
        }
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
     * Get user's role name for session
     */
    private function getUserRoleName()
    {
        $userId = session()->get('user_id');
        $schoolId = $this->getSchoolId();

        try {
            $db = \Config\Database::connect();

            $userRole = $db->table('user_roles ur')
                          ->select('r.name')
                          ->join('roles r', 'r.id = ur.role_id', 'left')
                          ->where('ur.user_id', $userId)
                          ->where('ur.school_id', $schoolId)
                          ->orderBy('r.priority', 'ASC')
                          ->get()
                          ->getRowArray();

            return $userRole ? $userRole['name'] : 'Staff';

        } catch (\Exception $e) {
            log_message('error', 'Error getting user role name: ' . $e->getMessage());
            return 'Staff';
        }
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

        // Get recent payment transactions
        $paymentLogModel = new \App\Models\PaymentLogModel();
        $recentTransactions = $paymentLogModel->getRecentTransactions($schoolId, 5);

        // Debug: Log transaction data
        if (ENVIRONMENT === 'development') {
            log_message('debug', "Dashboard: School ID = $schoolId, Found " . count($recentTransactions) . " transactions");
            foreach ($recentTransactions as $i => $transaction) {
                log_message('debug', "Transaction $i: ID={$transaction['id']}, Status={$transaction['status']}, Amount={$transaction['amount']}");
            }
        }

        foreach ($recentTransactions as $transaction) {
            $statusColor = $transaction['status'] === 'completed' ? 'green' :
                          ($transaction['status'] === 'failed' ? 'red' : 'yellow');

            $statusIcon = $transaction['status'] === 'completed' ? 'fas fa-check-circle' :
                         ($transaction['status'] === 'failed' ? 'fas fa-times-circle' : 'fas fa-clock');

            $activities[] = [
                'type' => 'payment',
                'status' => $transaction['status'],
                'title' => 'Payment ' . ucfirst($transaction['status']),
                'description' => '₹' . number_format($transaction['amount']) . ' for ' . ($transaction['plan_name'] ?? 'subscription'),
                'time' => $transaction['created_at'],
                'icon' => $statusIcon,
                'color' => $statusColor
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
            // Get input data
            $name = trim($this->request->getPost('name'));
            $email = trim($this->request->getPost('email'));
            $password = $this->request->getPost('password');
            $designation = trim($this->request->getPost('designation'));
            $phone = trim($this->request->getPost('phone'));

            // Manual validation to avoid conflicts
            $errors = [];

            // Validate name
            if (empty($name) || strlen($name) < 3 || strlen($name) > 255) {
                $errors['name'] = 'Name must be between 3 and 255 characters.';
            }

            // Validate email
            if (empty($email)) {
                $errors['email'] = 'Email is required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Please enter a valid email address.';
            } else {
                // Check for existing active email (excluding soft-deleted users)
                $existingUser = $this->userModel->where('email', $email)
                                                ->where('is_deleted', false)
                                                ->first();
                if ($existingUser) {
                    $errors['email'] = 'This email is already registered.';
                }
            }

            // Enhanced password validation
            if (empty($password)) {
                $errors['password'] = 'Password is required.';
            } else {
                $passwordValidation = $this->validatePasswordStrength($password);
                if (!$passwordValidation['valid']) {
                    $errors['password'] = $passwordValidation['message'];
                }
            }

            // Validate phone (optional)
            if (!empty($phone) && (strlen($phone) < 10 || strlen($phone) > 20)) {
                $errors['phone'] = 'Phone number must be between 10 and 20 characters.';
            }

            // Validate designation (optional)
            if (!empty($designation) && strlen($designation) > 255) {
                $errors['designation'] = 'Designation must not exceed 255 characters.';
            }

            if (!empty($errors)) {
                return $this->response->setJSON([
                    'success' => false,
                    'errors' => $errors
                ]);
            }

            // Prepare user data
            $userData = [
                'school_id' => $this->schoolId,
                'name' => $name,
                'email' => $email,
                'password' => $password, // Will be hashed by createUser method
                'status' => 'active'
            ];

            // Create user without model validation to avoid conflicts
            try {
                // Temporarily disable model validation
                $this->userModel->skipValidation(true);
                $userId = $this->userModel->createUser($userData);
                $this->userModel->skipValidation(false);

                if ($userId) {
                    // Create profile if designation or phone provided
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

                    // Log user creation
                    $auditLogger = new AuditLogger();
                    $auditLogger->logCreate(
                        'user',
                        $userId,
                        $name,
                        [
                            'name' => $name,
                            'email' => $email,
                            'designation' => $designation,
                            'phone' => $phone,
                            'role' => 'Staff'
                        ],
                        session()->get('user_id'),
                        $this->schoolId,
                        "New staff member added: {$name} ({$email})"
                    );

                    // Send welcome email
                    $emailSent = $this->emailService->sendWelcomeEmail(
                        $email,
                        $name,
                        $password,
                        $schoolName,
                        $this->schoolId,
                        $userId
                    );

                    // Log email status
                    if ($emailSent) {
                        log_message('info', "Welcome email sent successfully to: {$email}");
                    } else {
                        log_message('error', "Failed to send welcome email to: {$email}");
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
            } catch (\Exception $e) {
                // Re-enable validation
                $this->userModel->skipValidation(false);

                log_message('error', 'Error adding user: ' . $e->getMessage());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to add user: ' . $e->getMessage()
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
     * Get staff members for filter dropdown (AJAX)
     */
    public function getStaffMembers()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        try {
            // Get all staff members for this school
            $staff = $this->userModel
                ->select('users.id, users.name')
                ->where('users.school_id', $this->schoolId)
                ->where('users.is_deleted', 0)
                ->orderBy('users.name', 'ASC')
                ->findAll();

            return $this->response->setJSON([
                'success' => true,
                'staff' => $staff
            ]);
        } catch (\Exception $e) {
            log_message('error', "Error in getStaffMembers: " . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load staff members'
            ]);
        }
    }

    /**
     * Get questions for review (AJAX)
     */
    public function getQuestionsForReview()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Debug: Check if we have questions in database
        try {
            $totalQuestions = $this->questionModel->where('school_id', $this->schoolId)->countAllResults();
            log_message('debug', "Total questions for school {$this->schoolId}: {$totalQuestions}");
        } catch (\Exception $e) {
            log_message('error', "Database error in getQuestionsForReview: " . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }

        $status = $this->request->getGet('status') ?? 'all';
        $subject = $this->request->getGet('subject');
        $standard = $this->request->getGet('standard');
        $type = $this->request->getGet('type');
        $staff = $this->request->getGet('staff');
        $search = $this->request->getGet('search');
        $page = (int)($this->request->getGet('page') ?? 1);
        $perPage = (int)($this->request->getGet('per_page') ?? 10);

        // Ensure valid pagination values
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage)); // Limit to max 100 per page

        $filters = [
            'status' => $status,
            'subject' => $subject,
            'standard' => $standard,
            'type' => $type,
            'staff' => $staff,
            'search' => $search
        ];

        $result = $this->questionModel->getQuestionsForReviewPaginated($this->schoolId, $filters, $page, $perPage);

        // Get statistics for the review center
        $stats = $this->questionModel->getReviewStats($this->schoolId);

        return $this->response->setJSON([
            'success' => true,
            'questions' => $result['questions'],
            'total' => $result['total'],
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => ceil($result['total'] / $perPage),
            'stats' => $stats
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
            // Log question approval
            $auditLogger = new AuditLogger();
            $auditLogger->logApproval(
                'question',
                $questionId,
                $question['question_text'] ? substr($question['question_text'], 0, 50) . '...' : 'Question #' . $questionId,
                $adminId,
                $this->schoolId,
                "Question approved by school admin" . ($feedback ? " with feedback: {$feedback}" : "")
            );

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
            // Log question rejection
            $auditLogger = new AuditLogger();
            $auditLogger->logRejection(
                'question',
                $questionId,
                $question['question_text'] ? substr($question['question_text'], 0, 50) . '...' : 'Question #' . $questionId,
                $feedback,
                $adminId,
                $this->schoolId
            );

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
     * Revoke approval (set back to pending)
     */
    public function revokeApproval($questionId)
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

        // Check if question is approved
        if ($question['status'] !== 'approved') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Only approved questions can have their approval revoked'
            ]);
        }

        $feedback = $this->request->getPost('feedback') ?? 'Approval revoked by admin';

        $data = [
            'status' => 'pending',
            'admin_feedback' => $feedback,
            'reviewed_by' => null,
            'reviewed_at' => null
        ];

        if ($this->questionModel->update($questionId, $data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question approval revoked successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to revoke approval'
            ]);
        }
    }

    /**
     * Bulk approve questions
     */
    public function bulkApproveQuestions()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Get question IDs and feedback
        $questionIds = json_decode($this->request->getPost('question_ids'), true);
        $feedback = $this->request->getPost('feedback');

        if (!is_array($questionIds) || empty($questionIds)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No questions selected'
            ]);
        }

        $approvedCount = 0;
        $adminId = session()->get('user_id');

        foreach ($questionIds as $questionId) {
            // Verify question belongs to this school
            $question = $this->questionModel->where('id', $questionId)
                                          ->where('school_id', $this->schoolId)
                                          ->first();

            if ($question && $question['status'] === 'pending') {
                if ($this->questionModel->approveQuestion($questionId, $adminId, $feedback)) {
                    $approvedCount++;
                }
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'approved_count' => $approvedCount,
            'message' => "$approvedCount questions approved successfully"
        ]);
    }

    /**
     * Bulk reject questions
     */
    public function bulkRejectQuestions()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Get question IDs and feedback
        $questionIds = json_decode($this->request->getPost('question_ids'), true);
        $feedback = $this->request->getPost('feedback');

        if (!is_array($questionIds) || empty($questionIds)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No questions selected'
            ]);
        }

        if (empty($feedback)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Feedback is required for rejection'
            ]);
        }

        $rejectedCount = 0;
        $adminId = session()->get('user_id');

        foreach ($questionIds as $questionId) {
            // Verify question belongs to this school
            $question = $this->questionModel->where('id', $questionId)
                                          ->where('school_id', $this->schoolId)
                                          ->first();

            if ($question && $question['status'] === 'pending') {
                if ($this->questionModel->rejectQuestion($questionId, $adminId, $feedback)) {
                    $rejectedCount++;
                }
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'rejected_count' => $rejectedCount,
            'message' => "$rejectedCount questions rejected successfully"
        ]);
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
     * Debug method to check questions in database
     */
    public function debugQuestions()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = session()->get('school_id');

        // Also test the getApprovedQuestions method directly
        $subject = $this->request->getGet('subject') ?: 'Mathematics';
        $standard = $this->request->getGet('standard') ?: 10;
        $questionType = $this->request->getGet('question_type') ?: 'multiple_choice';

        log_message('debug', 'Testing getApprovedQuestions with: subject=' . $subject . ', standard=' . $standard . ', question_type=' . $questionType);

        try {
            $db = \Config\Database::connect();

            // Get all questions for this school
            $allQuestions = $db->table('questions')
                              ->select('id, subject, standard, question_type, marks, status, chapter, created_at')
                              ->where('school_id', $schoolId)
                              ->orderBy('created_at', 'DESC')
                              ->get()
                              ->getResultArray();

            // Get approved questions specifically
            $approvedQuestions = $db->table('questions')
                                   ->select('id, subject, standard, question_type, marks, status, chapter, created_at')
                                   ->where('school_id', $schoolId)
                                   ->where('status', 'approved')
                                   ->orderBy('created_at', 'DESC')
                                   ->get()
                                   ->getResultArray();

            // Get Mathematics questions specifically
            $mathQuestions = $db->table('questions')
                               ->select('id, subject, standard, question_type, marks, status, chapter, created_at')
                               ->where('school_id', $schoolId)
                               ->where('subject', 'Mathematics')
                               ->orderBy('created_at', 'DESC')
                               ->get()
                               ->getResultArray();

            // Test getApprovedQuestions method
            $testBuilder = $db->table('questions')
                             ->select('questions.*, users.name as staff_name')
                             ->join('users', 'users.id = questions.staff_id', 'left')
                             ->where('questions.school_id', $schoolId)
                             ->where('questions.status', 'approved')
                             ->where('questions.subject', $subject)
                             ->where('questions.standard', $standard)
                             ->where('questions.question_type', $questionType);

            $testQuestions = $testBuilder->get()->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'school_id' => $schoolId,
                'total_questions' => count($allQuestions),
                'approved_questions' => count($approvedQuestions),
                'mathematics_questions' => count($mathQuestions),
                'test_approved_questions' => count($testQuestions),
                'all_questions' => $allQuestions,
                'approved_questions_list' => $approvedQuestions,
                'mathematics_questions_list' => $mathQuestions,
                'test_questions_list' => $testQuestions,
                'test_params' => [
                    'subject' => $subject,
                    'standard' => $standard,
                    'question_type' => $questionType
                ]
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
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
            log_message('error', 'School profile update error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while updating the profile: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Check if user has download permission based on role priority
     */
    private function checkDownloadPermission()
    {
        $userId = session()->get('user_id');
        $schoolId = $this->getSchoolId();

        try {
            $db = \Config\Database::connect();

            // Get user's role with priority
            $userRole = $db->table('user_roles ur')
                          ->select('r.name, r.priority, u.designation')
                          ->join('roles r', 'r.id = ur.role_id', 'left')
                          ->join('users u', 'u.id = ur.user_id', 'left')
                          ->where('ur.user_id', $userId)
                          ->where('ur.school_id', $schoolId)
                          ->orderBy('r.priority', 'ASC')
                          ->get()
                          ->getRowArray();

            if (!$userRole) {
                return false;
            }

            // Allow download for roles with priority <= 6 (Staff priority is 9)
            // This includes: Admin(1), Principal(2), Vice Principal(3), HOD(4), Senior Teacher(5), Teacher(6)
            if ($userRole['priority'] <= 6) {
                return true;
            }

            // Also check designation for additional permissions
            $designation = strtolower($userRole['designation'] ?? '');
            $allowedDesignations = ['admin', 'principal', 'vice principal', 'hod', 'head of department'];

            foreach ($allowedDesignations as $allowed) {
                if (strpos($designation, $allowed) !== false) {
                    return true;
                }
            }

            return false;

        } catch (\Exception $e) {
            log_message('error', 'Error checking download permission: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Download question paper as PDF
     */
    public function downloadQuestionPaperPDF($paperId = null)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Check download permission
        if (!$this->checkDownloadPermission()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You do not have permission to download question papers. Only Admin, Principal, Vice Principal, HOD, and Teachers can download.'
            ]);
        }

        $schoolId = $this->getSchoolId();

        try {
            // If paperId is provided, download existing paper
            if ($paperId) {
                // Get paper data using existing method logic
                $db = \Config\Database::connect();
                $paper = $db->table('question_papers qp')
                           ->select('qp.*, u.name as created_by_name')
                           ->join('users u', 'u.id = qp.created_by', 'left')
                           ->where('qp.id', $paperId)
                           ->where('qp.school_id', $schoolId)
                           ->get()
                           ->getRowArray();

                if (!$paper) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Question paper not found'
                    ]);
                }

                // Validate question completeness before allowing PDF export
                $validationResult = $this->validateQuestionPaperCompleteness($paperId, $paper['total_marks']);
                if (!$validationResult['isComplete']) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => $validationResult['message'],
                        'validation_error' => true,
                        'details' => $validationResult['details']
                    ]);
                }

                // Get questions for this paper
                $questions = $db->table('paper_questions pq')
                               ->select('pq.*, q.question_text, q.difficulty, q.chapter_name, q.marks as original_marks')
                               ->join('questions q', 'q.id = pq.question_id', 'left')
                               ->where('pq.paper_id', $paperId)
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
            } else {
                // Generate PDF from preview data (POST request)
                $request = $this->request->getJSON(true);
                if (!$request) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'No data provided for PDF generation'
                    ]);
                }
                $paperData = $request;

                // Validate question completeness for preview PDF
                if (isset($paperData['selectedQuestions']) && isset($paperData['totalMarks'])) {
                    $actualMarks = array_sum(array_column($paperData['selectedQuestions'], 'marks'));
                    log_message('debug', 'Actual marks: ' . $actualMarks . ', Expected marks: ' . $paperData['totalMarks']);
                    if ($actualMarks != $paperData['totalMarks']) {
                        return $this->response->setJSON([
                            'success' => false,
                            'message' => "Cannot export PDF: Question marks total ({$actualMarks}) does not match the specified total marks ({$paperData['totalMarks']}). Please ensure all questions are added and marks are correctly distributed.",
                            'validation_error' => true,
                            'details' => [
                                'expected_marks' => $paperData['totalMarks'],
                                'actual_marks' => $actualMarks,
                                'questions_count' => count($paperData['selectedQuestions'])
                            ]
                        ]);
                    }
                }
            }

            // Generate PDF using PDFService
            $pdfResult = $this->pdfService->generateQuestionPaperPDF($paperData, $schoolId);

            // Debug log PDF content length
            log_message('debug', 'Generated PDF content length: ' . strlen($pdfResult['content']));

            // Check for PDF generation error
            if (isset($pdfResult['error']) && $pdfResult['error']) {
                log_message('error', 'PDF generation error: ' . $pdfResult['error']);
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to generate PDF: ' . $pdfResult['error']
                ]);
            }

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
            log_message('error', 'PDF download error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to generate PDF: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get count of approved question papers for notification badge
     */
    public function getApprovedQuestionPapersCount()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = $this->getSchoolId();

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
            log_message('error', 'Error getting approved question papers count: ' . $e->getMessage());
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
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = $this->getSchoolId();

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
            log_message('error', 'Error getting subjects: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error getting subjects'
            ]);
        }
    }

    /**
     * Get approved question papers for admin dashboard
     */
    public function getApprovedQuestionPapers()
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = $this->getSchoolId();
        $page = $this->request->getGet('page') ?? 1;
        $subject = $this->request->getGet('subject') ?? 'all';
        $standard = $this->request->getGet('standard') ?? 'all';

        try {
            $db = \Config\Database::connect();

            // Debug: Log the query parameters
            log_message('info', "Getting approved papers for school_id: $schoolId, subject: $subject, standard: $standard");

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
                         ->where('qp.school_id', $schoolId)
                         ->where('qp.status', 'approved')
                         ->groupBy('qp.id');

            // Debug: Check total approved papers first
            $totalApproved = $db->table('question_papers')
                               ->where('school_id', $schoolId)
                               ->where('status', 'approved')
                               ->countAllResults();
            log_message('info', "Total approved papers found: $totalApproved");

            // Apply filters
            if ($subject !== 'all') {
                $builder->where('qp.subject', $subject);
            }

            if ($standard !== 'all') {
                $builder->where('qp.standard', $standard);
            }

            // Get papers with pagination
            $limit = 10;
            $offset = ($page - 1) * $limit;

            $papers = $builder->orderBy('qp.reviewed_at', 'DESC')
                            ->limit($limit, $offset)
                            ->get()
                            ->getResultArray();

            // Get total count for pagination
            $totalBuilder = $db->table('question_papers qp')
                              ->where('qp.school_id', $schoolId)
                              ->where('qp.status', 'approved');

            if ($subject !== 'all') {
                $totalBuilder->where('qp.subject', $subject);
            }

            if ($standard !== 'all') {
                $totalBuilder->where('qp.standard', $standard);
            }

            $totalCount = $totalBuilder->countAllResults();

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
            log_message('error', 'Error fetching approved question papers: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error loading approved question papers'
            ]);
        }
    }

    /**
     * Download question paper answer key as PDF
     */
    public function downloadAnswerKeyPDF($paperId = null)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Check download permission
        if (!$this->checkDownloadPermission()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You do not have permission to download answer keys. Only Admin, Principal, Vice Principal, HOD, and Teachers can download.'
            ]);
        }

        $schoolId = $this->getSchoolId();

        try {
            if ($paperId) {
                // Get paper data using existing method logic
                $db = \Config\Database::connect();
                $paper = $db->table('question_papers qp')
                           ->select('qp.*, u.name as created_by_name')
                           ->join('users u', 'u.id = qp.created_by', 'left')
                           ->where('qp.id', $paperId)
                           ->where('qp.school_id', $schoolId)
                           ->get()
                           ->getRowArray();

                if (!$paper) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Question paper not found'
                    ]);
                }

                // Validate question completeness before allowing answer key export
                $validationResult = $this->validateQuestionPaperCompleteness($paperId, $paper['total_marks']);
                if (!$validationResult['isComplete']) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => $validationResult['message'],
                        'validation_error' => true,
                        'details' => $validationResult['details']
                    ]);
                }

                // Get questions with answers
                $questions = $db->table('paper_questions pq')
                               ->select('pq.*, q.question_text, q.question_type, q.difficulty,
                                        q.option_a, q.option_b, q.option_c, q.option_d,
                                        q.correct_answer, q.answer, q.chapter_name, q.marks as original_marks')
                               ->join('questions q', 'q.id = pq.question_id', 'left')
                               ->where('pq.paper_id', $paperId)
                               ->orderBy('pq.question_order', 'ASC')
                               ->get()
                               ->getResultArray();

                // Format paper data for PDF generation
                $paperData = [
                    'title' => $paper['title'] . ' - Answer Key',
                    'academicYear' => $paper['academic_year'],
                    'examType' => $paper['exam_type'],
                    'examDate' => $paper['exam_date'],
                    'duration' => $paper['duration'],
                    'totalMarks' => $paper['total_marks'],
                    'instructions' => 'This is the answer key for the question paper.',
                    'selectedQuestions' => array_map(function($q) {
                        return [
                            'text' => $q['question_text'],
                            'question_text' => $q['question_text'],
                            'question_type' => $q['question_type'],
                            'marks' => $q['marks'] ?: $q['original_marks'],
                            'difficulty' => $q['difficulty'],
                            'chapter' => $q['chapter_name'],
                            'section_name' => $q['section_name'] ?? 'Part I',
                            'option_a' => $q['option_a'],
                            'option_b' => $q['option_b'],
                            'option_c' => $q['option_c'],
                            'option_d' => $q['option_d'],
                            'correct_answer' => $q['correct_answer'],
                            'answer' => $q['answer']
                        ];
                    }, $questions)
                ];
            } else {
                // Generate answer key from preview data (POST request)
                $request = $this->request->getJSON(true);
                if (!$request) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'No data provided for answer key generation'
                    ]);
                }
                $paperData = $request;
                $paperData['title'] = ($paperData['title'] ?? 'Question Paper') . ' - Answer Key';
                $paperData['instructions'] = 'This is the answer key for the question paper.';
            }

            // Generate PDF with answers using PDFService
            $pdfResult = $this->pdfService->generateQuestionPaperPDF($paperData, $schoolId, true);

            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'attachment; filename="' . $pdfResult['filename'] . '"')
                ->setHeader('Cache-Control', 'no-cache, must-revalidate')
                ->setBody($pdfResult['content']);

        } catch (\Exception $e) {
            log_message('error', 'Answer key PDF download error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to generate answer key PDF: ' . $e->getMessage()
            ]);
        }
    }



    /**
     * Get question paper data for editing
     */
    public function getQuestionPaperForEdit($paperId)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = $this->getSchoolId();

        // Debug logging
        log_message('info', "Edit request - Paper ID: $paperId, School ID: $schoolId");

        try {
            $db = \Config\Database::connect();

            // Get question paper details
            $paper = $db->table('question_papers qp')
                       ->select('qp.*')
                       ->where('qp.id', $paperId)
                       ->where('qp.school_id', $schoolId)
                       // Allow editing of both draft and published papers
                       ->whereIn('qp.status', ['draft', 'published'])
                       ->get()
                       ->getRowArray();

            log_message('info', "Paper found: " . ($paper ? 'Yes' : 'No'));

            if ($paper) {
                log_message('info', "Paper details: " . json_encode($paper));
                log_message('info', "Paper subject specifically: " . ($paper['subject'] ?? 'NULL'));
                log_message('info', "Paper standard specifically: " . ($paper['standard'] ?? 'NULL'));
            }

            if (!$paper) {
                // Check if paper exists with different status or school
                $anyPaper = $db->table('question_papers')
                              ->where('id', $paperId)
                              ->get()
                              ->getRowArray();

                if ($anyPaper) {
                    log_message('info', "Paper exists but status: {$anyPaper['status']}, school_id: {$anyPaper['school_id']}");
                    if ($anyPaper['school_id'] != $schoolId) {
                        return $this->response->setJSON([
                            'success' => false,
                            'message' => 'Access denied: Question paper belongs to different school'
                        ]);
                    } else {
                        return $this->response->setJSON([
                            'success' => false,
                            'message' => 'Question paper cannot be edited (status: ' . $anyPaper['status'] . ')'
                        ]);
                    }
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Question paper not found'
                    ]);
                }
            }

            // Get questions for this paper
            $questions = $db->table('paper_questions pq')
                           ->select('pq.*, q.question_text, q.difficulty, q.chapter_name, q.subject, q.standard, q.question_type')
                           ->join('questions q', 'q.id = pq.question_id', 'left')
                           ->where('pq.paper_id', $paperId)
                           ->get()
                           ->getResultArray();

            log_message('info', "Questions found: " . count($questions));

            // Format questions for editing
            $formattedQuestions = [];
            foreach ($questions as $question) {
                $formattedQuestions[] = [
                    'id' => $question['question_id'] ?? null,
                    'text' => $question['question_text'] ?? '',
                    'marks' => $question['marks'] ?? 0,
                    'difficulty' => $question['difficulty'] ?? '',
                    'chapter' => $question['chapter_name'] ?? '',
                    'subject' => $question['subject'] ?? '',
                    'standard' => $question['standard'] ?? '',
                    'question_type' => $question['question_type'] ?? '',
                    'section_name' => $question['section_name'] ?? 'Section A' // Default section
                ];
            }

            // Log the final response data
            log_message('info', "Final response paper data: " . json_encode($paper));
            log_message('info', "Final response paper subject: " . ($paper['subject'] ?? 'NULL'));

            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'paper' => $paper,
                    'questions' => $formattedQuestions
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Get question paper for edit error: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load question paper for editing: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Update existing question paper
     */
    public function updateQuestionPaper($paperId)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = $this->getSchoolId();

        try {
            $request = $this->request->getJSON(true);

            if (!$request) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No data provided'
                ]);
            }

            $db = \Config\Database::connect();

            // Verify paper exists and is editable
            $existingPaper = $db->table('question_papers')
                               ->where('id', $paperId)
                               ->where('school_id', $schoolId)
                               ->where('status', 'draft')
                               ->get()
                               ->getRowArray();

            if (!$existingPaper) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Question paper not found or cannot be edited'
                ]);
            }

            // Start transaction
            $db->transStart();

            // Update paper details
            $paperData = [
                'title' => $request['title'],
                'subject' => $request['subject'],
                'standard' => $request['standard'],
                'academic_year' => $request['academicYear'],
                'exam_type' => $request['examType'],
                'exam_date' => $request['examDate'],
                'duration' => $request['duration'],
                'total_marks' => $request['totalMarks'],
                'instructions' => $request['instructions'],
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $db->table('question_papers')
              ->where('id', $paperId)
              ->update($paperData);

            // Delete existing questions
            $db->table('paper_questions')
              ->where('paper_id', $paperId)
              ->delete();

            // Insert updated questions
            if (!empty($request['selectedQuestions'])) {
                foreach ($request['selectedQuestions'] as $question) {
                    $questionData = [
                        'paper_id' => $paperId,
                        'question_id' => $question['id'],
                        'section_name' => $question['section_name'],
                        'marks' => $question['marks'],
                        'created_at' => date('Y-m-d H:i:s')
                    ];

                    $db->table('paper_questions')->insert($questionData);
                }
            }

            // Complete transaction
            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update question paper'
                ]);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Question paper updated successfully',
                'paper_id' => $paperId
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Update question paper error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update question paper'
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

            // Log the input for debugging
            log_message('debug', 'UpdateStaff input: ' . json_encode($input));

            if (!$input) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid input data'
                ]);
            }

            // Validate required fields (make phone optional)
            $requiredFields = ['staff_id', 'name', 'email', 'status'];
            foreach ($requiredFields as $field) {
                if (!isset($input[$field]) || trim($input[$field]) === '') {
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

            // Handle profile data (designation and phone)
            $profileUpdated = true; // Default to true

            if (isset($input['designation']) || isset($input['phone'])) {
                // Prepare profile data
                $profileData = [
                    'user_id' => $input['staff_id'],
                    'school_id' => $schoolId,
                    'designation' => isset($input['designation']) ? trim($input['designation']) : null,
                    'phone' => isset($input['phone']) ? trim($input['phone']) : null,
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                // Check if profile exists
                $existingProfile = $this->userProfileModel
                    ->where('user_id', $input['staff_id'])
                    ->where('school_id', $schoolId)
                    ->first();

                if ($existingProfile) {
                    // Update existing profile
                    $profileUpdated = $this->userProfileModel->update($existingProfile['id'], [
                        'designation' => $profileData['designation'],
                        'phone' => $profileData['phone'],
                        'updated_at' => $profileData['updated_at']
                    ]);
                } else {
                    // Create new profile
                    $profileData['created_at'] = date('Y-m-d H:i:s');
                    $profileUpdated = $this->userProfileModel->insert($profileData);
                }

                log_message('debug', 'Profile update result: ' . ($profileUpdated ? 'success' : 'failed'));
            }

            if ($profileUpdated) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Staff profile updated successfully'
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

    /**
     * Validate question paper completeness before PDF export
     */
    private function validateQuestionPaperCompleteness($paperId, $expectedTotalMarks)
    {
        try {
            $db = \Config\Database::connect();

            // Get all questions for this paper with their marks
            $questions = $db->table('paper_questions pq')
                           ->select('pq.marks, q.question_text')
                           ->join('questions q', 'q.id = pq.question_id', 'left')
                           ->where('pq.paper_id', $paperId)
                           ->get()
                           ->getResultArray();

            $questionsCount = count($questions);
            $actualTotalMarks = array_sum(array_column($questions, 'marks'));

            // Check if marks match
            if ($actualTotalMarks != $expectedTotalMarks) {
                return [
                    'isComplete' => false,
                    'message' => "Cannot export PDF: Question marks total ({$actualTotalMarks}) does not match the specified total marks ({$expectedTotalMarks}). Please ensure all questions are added and marks are correctly distributed before exporting.",
                    'details' => [
                        'expected_marks' => $expectedTotalMarks,
                        'actual_marks' => $actualTotalMarks,
                        'questions_count' => $questionsCount,
                        'missing_marks' => $expectedTotalMarks - $actualTotalMarks
                    ]
                ];
            }

            // Check if there are any questions at all
            if ($questionsCount == 0) {
                return [
                    'isComplete' => false,
                    'message' => "Cannot export PDF: No questions have been added to this question paper. Please add questions before exporting.",
                    'details' => [
                        'expected_marks' => $expectedTotalMarks,
                        'actual_marks' => 0,
                        'questions_count' => 0,
                        'missing_marks' => $expectedTotalMarks
                    ]
                ];
            }

            return [
                'isComplete' => true,
                'message' => 'Question paper is complete and ready for export',
                'details' => [
                    'expected_marks' => $expectedTotalMarks,
                    'actual_marks' => $actualTotalMarks,
                    'questions_count' => $questionsCount
                ]
            ];

        } catch (\Exception $e) {
            log_message('error', 'Error validating question paper completeness: ' . $e->getMessage());
            return [
                'isComplete' => false,
                'message' => 'Error validating question paper. Please try again.',
                'details' => []
            ];
        }
    }


    /**
     * Get notification count for school admin
     */
    public function getNotificationCount()
    {
        try {
            // Debug: Log the request
            log_message('info', 'getNotificationCount called');

            // Check authentication
            if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
                log_message('info', 'Authentication failed in getNotificationCount');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Authentication required',
                    'count' => 0
                ]);
            }

            $schoolId = session()->get('school_id');
            if (!$schoolId) {
                log_message('info', 'No school_id in session');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'School information not found',
                    'count' => 0
                ]);
            }

            log_message('info', 'Getting notifications for school_id: ' . $schoolId);
            $count = 0;

            // Count pending questions
            $pendingQuestions = $this->questionModel
                ->where('school_id', $schoolId)
                ->where('status', 'pending')
                ->countAllResults();
            $count += $pendingQuestions;
            log_message('info', 'Pending questions: ' . $pendingQuestions);

            // Count new staff registrations in last 7 days
            $newStaff = $this->userModel
                ->where('school_id', $schoolId)
                ->where('is_deleted', 0)
                ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-7 days')))
                ->countAllResults();
            $count += $newStaff;
            log_message('info', 'New staff: ' . $newStaff);

            log_message('info', 'Total notification count: ' . $count);

            return $this->response->setJSON([
                'success' => true,
                'count' => $count
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error getting notification count: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'count' => 0,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Test time handling
     */
    public function testTime()
    {
        // Get current server time in different formats
        $serverTime = date('Y-m-d H:i:s');
        $serverTimezone = date_default_timezone_get();
        $serverTimestamp = time();

        // Get a recent question for testing
        $recentQuestion = $this->questionModel
            ->where('school_id', 1)
            ->orderBy('created_at', 'DESC')
            ->first();

        $questionTime = null;
        $questionIso = null;
        if ($recentQuestion) {
            $questionTime = $recentQuestion['created_at'];
            $questionDateTime = new \DateTime($questionTime);
            $questionIso = $questionDateTime->format('c');
        }

        return $this->response->setJSON([
            'server_time' => $serverTime,
            'server_timezone' => $serverTimezone,
            'server_timestamp' => $serverTimestamp,
            'question_time' => $questionTime,
            'question_iso' => $questionIso,
            'current_iso' => (new \DateTime())->format('c')
        ]);
    }

    /**
     * Get school admin profile data for popup
     */
    public function getProfile()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        try {
            $schoolId = session()->get('school_id');
            $userId = session()->get('user_id');

            // Get school information
            $school = $this->schoolModel->find($schoolId);
            if (!$school) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'School not found'
                ]);
            }

            // Get staff count
            $staffCount = $this->userModel->where('school_id', $schoolId)
                                        ->where('is_deleted', false)
                                        ->countAllResults();

            // Get total questions count
            $questionCount = $this->questionModel->where('school_id', $schoolId)
                                                ->countAllResults();

            // Format the data for the popup
            $formattedProfile = [
                'name' => $school['name'] ?? 'School Administrator',
                'email' => $school['email'] ?? 'admin@school.com',
                'school_name' => $school['name'] ?? 'Your School',
                'status' => ucfirst($school['status'] ?? 'active'),
                'account_created' => isset($school['created_at']) ? date('M j, Y', strtotime($school['created_at'])) : 'Jan 2024',
                'last_login' => 'Today, ' . date('g:i A'),
                'staff_count' => $staffCount,
                'question_count' => $questionCount
            ];

            return $this->response->setJSON([
                'success' => true,
                'profile' => $formattedProfile
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Failed to load profile: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load profile: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Change school admin password
     */
    public function changePassword()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        $currentPassword = $this->request->getPost('current_password');
        $newPassword = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        // Validate input
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'All fields are required'
            ]);
        }

        if ($newPassword !== $confirmPassword) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'New passwords do not match'
            ]);
        }

        // Enhanced password validation
        $passwordValidation = $this->validatePasswordStrength($newPassword);
        if (!$passwordValidation['valid']) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $passwordValidation['message']
            ]);
        }

        try {
            $schoolId = session()->get('school_id');

            // Get current school data
            $school = $this->schoolModel->find($schoolId);
            if (!$school) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'School not found'
                ]);
            }

            // Verify current password
            if (!password_verify($currentPassword, $school['password'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Current password is incorrect'
                ]);
            }

            // Update password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $updated = $this->schoolModel->update($schoolId, ['password' => $hashedPassword]);

            if ($updated) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Password updated successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update password'
                ]);
            }

        } catch (\Exception $e) {
            log_message('error', 'Password change error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while updating password: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Validate password strength with comprehensive requirements
     */
    private function validatePasswordStrength($password)
    {
        $errors = [];

        // Check minimum length
        if (strlen($password) < 8) {
            $errors[] = 'at least 8 characters';
        }

        // Check for uppercase letter
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'one uppercase letter (A-Z)';
        }

        // Check for lowercase letter
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'one lowercase letter (a-z)';
        }

        // Check for number
        if (!preg_match('/\d/', $password)) {
            $errors[] = 'one number (0-9)';
        }

        // Check for special character
        if (!preg_match('/[@$!%*?&]/', $password)) {
            $errors[] = 'one special character (@$!%*?&)';
        }

        if (empty($errors)) {
            return [
                'valid' => true,
                'message' => 'Password meets all requirements'
            ];
        } else {
            return [
                'valid' => false,
                'message' => 'Password must contain: ' . implode(', ', $errors)
            ];
        }
    }

    /**
     * Get question papers for review
     */
    public function getQuestionPapersForReview()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        $schoolId = session()->get('school_id');
        $page = (int)($this->request->getGet('page') ?? 1);
        $status = $this->request->getGet('status') ?? 'all';
        $perPage = 10;

        try {
            $questionPaperModel = new \App\Models\QuestionPaperModel();

            // Build query
            $builder = $questionPaperModel->builder();
            $builder->select('question_papers.*, users.name as staff_name')
                    ->join('users', 'users.id = question_papers.created_by', 'left')
                    ->where('question_papers.school_id', $schoolId);

            // Apply status filter
            if ($status !== 'all') {
                $builder->where('question_papers.status', $status);
            }

            // Get total count for pagination
            $totalCount = $builder->countAllResults(false);

            // Apply pagination
            $offset = ($page - 1) * $perPage;
            $papers = $builder->orderBy('question_papers.created_at', 'DESC')
                             ->limit($perPage, $offset)
                             ->get()
                             ->getResultArray();

            // Calculate pagination info
            $totalPages = ceil($totalCount / $perPage);

            return $this->response->setJSON([
                'success' => true,
                'papers' => $papers,
                'pagination' => [
                    'currentPage' => $page,
                    'totalPages' => $totalPages,
                    'totalCount' => $totalCount,
                    'perPage' => $perPage
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error loading question papers for review: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error loading question papers'
            ]);
        }
    }

    /**
     * Approve a question paper
     */
    public function approveQuestionPaper($paperId = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        $schoolId = session()->get('school_id');
        $adminId = session()->get('user_id');

        try {
            // Get feedback from POST data
            $feedback = $this->request->getPost('feedback') ?? '';

            if (!$paperId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Paper ID is required'
                ]);
            }

            $questionPaperModel = new \App\Models\QuestionPaperModel();

            // Verify paper belongs to this school
            $paper = $questionPaperModel->where('id', $paperId)
                                       ->where('school_id', $schoolId)
                                       ->first();

            if (!$paper) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Question paper not found'
                ]);
            }

            // Update paper status
            $updateData = [
                'status' => 'approved',
                'admin_feedback' => $feedback,
                'reviewed_by' => $adminId,
                'reviewed_at' => date('Y-m-d H:i:s')
            ];

            if ($questionPaperModel->update($paperId, $updateData)) {
                // Log the approval
                $auditLogger = new AuditLogger();
                $auditLogger->logApproval(
                    'question_paper',
                    $paperId,
                    $paper['title'],
                    $adminId,
                    $schoolId,
                    'Question paper approved by school admin'
                );

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Question paper approved successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error updating question paper status'
                ]);
            }

        } catch (\Exception $e) {
            log_message('error', 'Error approving question paper: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error approving question paper'
            ]);
        }
    }

    /**
     * Reject a question paper
     */
    public function rejectQuestionPaper($paperId = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        $schoolId = session()->get('school_id');
        $adminId = session()->get('user_id');

        try {
            // Get feedback from POST data
            $feedback = $this->request->getPost('feedback') ?? '';

            if (!$paperId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Paper ID is required'
                ]);
            }

            if (empty($feedback)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Rejection reason is required'
                ]);
            }

            $questionPaperModel = new \App\Models\QuestionPaperModel();

            // Verify paper belongs to this school
            $paper = $questionPaperModel->where('id', $paperId)
                                       ->where('school_id', $schoolId)
                                       ->first();

            if (!$paper) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Question paper not found'
                ]);
            }

            // Update paper status
            $updateData = [
                'status' => 'rejected',
                'admin_feedback' => $feedback,
                'reviewed_by' => $adminId,
                'reviewed_at' => date('Y-m-d H:i:s')
            ];

            if ($questionPaperModel->update($paperId, $updateData)) {
                // Log the rejection
                $auditLogger = new AuditLogger();
                $auditLogger->logRejection(
                    'question_paper',
                    $paperId,
                    $paper['title'],
                    $feedback,
                    $adminId,
                    $schoolId
                );

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Question paper rejected'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error updating question paper status'
                ]);
            }

        } catch (\Exception $e) {
            log_message('error', 'Error rejecting question paper: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error rejecting question paper'
            ]);
        }
    }

    /**
     * View question paper details (for review)
     */
    public function viewQuestionPaper($paperId)
    {
        // Check authentication
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $schoolId = session()->get('school_id');

        try {
            $db = \Config\Database::connect();

            // Get question paper details
            $paper = $db->table('question_papers qp')
                       ->select('qp.*, u.name as created_by_name')
                       ->join('users u', 'u.id = qp.created_by', 'left')
                       ->where('qp.id', $paperId)
                       ->where('qp.school_id', $schoolId)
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
                           ->select('pq.*, q.question_text, q.option_a, q.option_b, q.option_c, q.option_d, q.correct_answer, q.answer, q.question_type, q.difficulty, q.chapter, q.chapter_name, q.topic_name')
                           ->join('questions q', 'q.id = pq.question_id', 'left')
                           ->where('pq.paper_id', $paperId)
                           ->orderBy('pq.question_order', 'ASC')
                           ->get()
                           ->getResultArray();

            $paper['questions'] = $questions;
            $paper['questions_count'] = count($questions);

            return $this->response->setJSON([
                'success' => true,
                'data' => $paper
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error viewing question paper: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error viewing question paper: ' . $e->getMessage()
            ]);
        }
    }

}
