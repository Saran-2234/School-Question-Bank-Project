<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Landing::index');
// 📌 Use this one only if Landing handles register:
$routes->get('/register', 'Landing::register');

// 📌 Or this, if SchoolController handles it (comment one):
// $routes->get('register', 'SchoolController::showRegisterForm');
$routes->post('school/register', 'SchoolController::register');

// 🔐 Email OTP verification
$routes->post('/register/send-otp', 'Register::sendOtp');
$routes->post('/register/verify-otp', 'Register::verifyOtp');

// ✅ Combined login logic
$routes->get('login', 'Auth::schooladminLogin'); // Default login redirects to school admin login
$routes->get('login/superadmin', 'Auth::superadminLogin');
$routes->get('login/schooladmin', 'Auth::schooladminLogin');
$routes->post('auth/login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// Universal logout route (can be used by all user types)
$routes->get('auth/logout', 'Auth::logout');

// ✅ Forgot Password routes
$routes->get('forgot-password/reset', 'ForgotPassword::resetFormFromUrl'); // Handle reset links from email (must come before the general route)
$routes->post('forgot-password/send', 'ForgotPassword::sendResetLink');
$routes->post('forgot-password/reset', 'ForgotPassword::resetPassword');
$routes->get('forgot-password/(:segment)', 'ForgotPassword::index/$1');
$routes->get('forgot-password', 'ForgotPassword::index'); // Default to user type
$routes->get('auth/reset-password/(:segment)', 'ForgotPassword::resetForm/$1');
$routes->get('staff/reset-password/(:segment)', 'ForgotPassword::resetForm/$1');

// ✅ Dashboard routes
$routes->get('superadmin/dashboard', 'SuperAdmin::dashboard');
$routes->get('schooladmin/dashboard', 'SchoolAdmin::dashboard');
$routes->get('schooladmin/question-papers', 'SchoolAdmin::questionPapers');

// 💳 Subscription Routes
$routes->group('subscription', ['filter' => 'auth:schooladmin'], function($routes) {
    $routes->get('plans', 'Subscription::plans');
    $routes->post('select-plan', 'Subscription::selectPlan');
    $routes->get('current', 'Subscription::current');
    $routes->get('upgrade', 'Subscription::upgrade');
    $routes->post('upgrade', 'Subscription::processUpgrade');
    $routes->post('cancel', 'Subscription::cancel');
    $routes->get('usage', 'Subscription::getUsage');
});

// 💰 Payment Routes (Razorpay Integration)
$routes->group('payment', ['filter' => 'auth:schooladmin'], function($routes) {
    $routes->get('process', 'Payment::process');
    $routes->post('initiate', 'Payment::initiate');
    $routes->post('verify', 'Payment::verify');
    $routes->get('success', 'Payment::success');
    $routes->get('failure', 'Payment::failure');
    $routes->get('history', 'Payment::history');
    $routes->get('transaction-details/(:num)', 'Payment::transactionDetails/$1');
    $routes->get('invoice/(:num)', 'Payment::invoice/$1');
    $routes->post('webhook/(:segment)', 'Payment::webhook/$1');

    // Development webhook testing (remove in production)
    if (ENVIRONMENT === 'development') {
        $routes->get('test-webhook/(:segment)', 'Payment::testWebhook/$1');
        $routes->get('debugCompletePending', 'Payment::debugCompletePending');
        $routes->get('debugSession', 'Payment::debugSession');
    }
});

// ✅ SuperAdmin AJAX approve/reject group
$routes->group('superadmin', ['filter' => 'auth'], function($routes) {
    $routes->post('approve/(:num)', 'SuperAdmin::approveSchool/$1');
    $routes->post('reject/(:num)', 'SuperAdmin::rejectSchool/$1');
    $routes->get('school/(:num)/details', 'SuperAdmin::viewSchoolDetails/$1');


    // User Management Routes
    $routes->get('getUsers', 'SuperAdmin::getUsers');
    $routes->get('getUserStats', 'SuperAdmin::getUserStats');
    $routes->get('getUserDetails/(:num)', 'SuperAdmin::getUserDetails/$1');
    $routes->post('toggleUserStatus/(:num)', 'SuperAdmin::toggleUserStatus/$1');
    $routes->delete('deleteUser/(:num)', 'SuperAdmin::deleteUser/$1');

    // Audit Log Routes
    $routes->get('getAuditLogs', 'SuperAdmin::getAuditLogs');
    $routes->get('getAuditStats', 'SuperAdmin::getAuditStats');
    $routes->get('getSuperAdminLogs', 'SuperAdmin::getSuperAdminLogs');
    $routes->get('exportAuditLogs', 'SuperAdmin::exportAuditLogs');
    $routes->get('getAuditFilterOptions', 'SuperAdmin::getAuditFilterOptions');

    // Dashboard Activity Routes
    $routes->get('getRecentActivities', 'SuperAdmin::getRecentActivities');
    $routes->get('getNotifications', 'SuperAdmin::getNotifications');

    $routes->get('getSchoolDetails/(:num)', 'SuperAdmin::getSchoolDetails/$1');
    $routes->get('getSubscriptionData', 'SuperAdmin::getSubscriptionData');
    $routes->get('getAnalyticsData', 'SuperAdmin::getAnalyticsData');

    // Subscription Management Routes
    $routes->post('updateSubscriptionStatus/(:num)', 'SuperAdmin::updateSubscriptionStatus/$1');
    $routes->post('extendSubscription/(:num)', 'SuperAdmin::extendSubscription/$1');
    $routes->post('changeSubscriptionPlan/(:num)', 'SuperAdmin::changeSubscriptionPlan/$1');
    $routes->post('cancelSubscription/(:num)', 'SuperAdmin::cancelSubscription/$1');
    $routes->get('getAvailablePlans', 'SuperAdmin::getAvailablePlans');
    $routes->get('exportSubscriptionData', 'SuperAdmin::exportSubscriptionData');

    // System Settings Routes
    $routes->get('getSystemSettings', 'SuperAdmin::getSystemSettings');
    $routes->post('updateSystemSettings', 'SuperAdmin::updateSystemSettings');
    $routes->post('updateSetting', 'SuperAdmin::updateSetting');

    // Profile Management Routes
    $routes->get('testProfile', 'SuperAdmin::testProfile');
    $routes->get('getProfile', 'SuperAdmin::getProfile');
    $routes->post('changePassword', 'SuperAdmin::changePassword');

    // Test/Demo Routes (remove in production)
    $routes->get('populateSampleData', 'SuperAdmin::populateSampleData');

});

// ✅ School status views
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->group('schools', function($routes) {
        $routes->get('pending', 'SchoolController::pending');
        $routes->post('approve/(:num)', 'SchoolController::approve/$1');
        $routes->post('superadmin/reject/(:num)', 'SuperAdmin::rejectSchool/$1');
        $routes->get('active', 'SchoolController::active');
        $routes->get('all', 'SchoolController::all');
    });
});
$routes->get('superadmin/dashboard', 'SuperAdmin::dashboard', ['filter' => 'auth:superadmin']);
$routes->get('schooladmin/dashboard', 'SchoolAdmin::dashboard', ['filter' => 'auth:schooladmin']);

// ✅ SchoolAdmin User Management Routes
$routes->get('schooladmin/getUsers', 'SchoolAdmin::getUsers');
$routes->get('schooladmin/getStaff', 'SchoolAdmin::getStaff');
$routes->post('schooladmin/addUser', 'SchoolAdmin::addUser');
$routes->post('schooladmin/deleteUser/(:num)', 'SchoolAdmin::deleteUser/$1');
$routes->post('schooladmin/restoreUser/(:num)', 'SchoolAdmin::restoreUser/$1');
$routes->get('schooladmin/getDeletedUsers', 'SchoolAdmin::getDeletedUsers');
$routes->get('schooladmin/getUserDetails/(:num)', 'SchoolAdmin::getUserDetails/$1');

// ✅ SchoolAdmin Staff Management Routes
$routes->get('schooladmin/getStaffMember/(:num)', 'SchoolAdmin::getStaffMember/$1');
$routes->post('schooladmin/updateStaffMember/(:num)', 'SchoolAdmin::updateStaffMember/$1');
$routes->post('schooladmin/updateStaff', 'SchoolAdmin::updateStaff'); // Alternative route for staff updates
$routes->post('schooladmin/toggleStaffStatus/(:num)', 'SchoolAdmin::toggleStaffStatus/$1');
$routes->delete('schooladmin/deleteStaffMember/(:num)', 'SchoolAdmin::deleteStaffMember/$1');
$routes->get('schooladmin/testSoftDelete', 'SchoolAdmin::testSoftDelete'); // Remove in production

// ✅ SchoolAdmin Settings Routes
$routes->get('schooladmin/settings', 'SchoolAdmin::settings');
$routes->post('schooladmin/updateSchoolProfile', 'SchoolAdmin::updateSchoolProfile');
$routes->get('schooladmin/getSchoolSettings', 'SchoolAdmin::getSchoolSettings');
$routes->post('schooladmin/saveAllSettings', 'SchoolAdmin::saveAllSettings');

// ✅ SchoolAdmin Question Review Routes
$routes->get('schooladmin/getStaffMembers', 'SchoolAdmin::getStaffMembers');
$routes->get('schooladmin/getQuestionsForReview', 'SchoolAdmin::getQuestionsForReview');
$routes->post('schooladmin/approveQuestion/(:num)', 'SchoolAdmin::approveQuestion/$1');
$routes->post('schooladmin/rejectQuestion/(:num)', 'SchoolAdmin::rejectQuestion/$1');
$routes->get('schooladmin/getQuestionDetails/(:num)', 'SchoolAdmin::getQuestionDetails/$1');
$routes->post('schooladmin/exportQuestions', 'SchoolAdmin::exportQuestions');

// ✅ SchoolAdmin Question Paper Creation Routes
$routes->get('schooladmin/getApprovedQuestions', 'SchoolAdmin::getApprovedQuestions');
$routes->get('schooladmin/getApprovedQuestionsByChapter', 'SchoolAdmin::getApprovedQuestionsByChapter');
$routes->post('schooladmin/createQuestionPaper', 'SchoolAdmin::createQuestionPaper');
$routes->get('schooladmin/getQuestionPapers', 'SchoolAdmin::getQuestionPapers');
$routes->get('schooladmin/getQuestionPaper/(:num)', 'SchoolAdmin::getQuestionPaper/$1');
$routes->delete('schooladmin/deleteQuestionPaper/(:num)', 'SchoolAdmin::deleteQuestionPaper/$1');
$routes->get('schooladmin/testSession', 'SchoolAdmin::testSession');
$routes->get('schooladmin/debugQuestions', 'SchoolAdmin::debugQuestions');
$routes->post('schooladmin/downloadQuestionPaperPDF', 'SchoolAdmin::downloadQuestionPaperPDF');
$routes->get('schooladmin/downloadQuestionPaperPDF/(:num)', 'SchoolAdmin::downloadQuestionPaperPDF/$1');
$routes->post('schooladmin/downloadAnswerKeyPDF', 'SchoolAdmin::downloadAnswerKeyPDF');
$routes->get('schooladmin/downloadAnswerKeyPDF/(:num)', 'SchoolAdmin::downloadAnswerKeyPDF/$1');
$routes->get('schooladmin/getQuestionPaperForEdit/(:num)', 'SchoolAdmin::getQuestionPaperForEdit/$1');
$routes->put('schooladmin/updateQuestionPaper/(:num)', 'SchoolAdmin::updateQuestionPaper/$1');

// ✅ SchoolAdmin Question Paper Review Routes
$routes->get('schooladmin/getQuestionPapersForReview', 'SchoolAdmin::getQuestionPapersForReview');
$routes->post('schooladmin/approveQuestionPaper/(:num)', 'SchoolAdmin::approveQuestionPaper/$1');
$routes->post('schooladmin/rejectQuestionPaper/(:num)', 'SchoolAdmin::rejectQuestionPaper/$1');
$routes->get('schooladmin/getQuestionPaperForReview/(:num)', 'SchoolAdmin::getQuestionPaperForReview/$1');
$routes->get('schooladmin/viewQuestionPaper/(:num)', 'SchoolAdmin::viewQuestionPaper/$1');

// ✅ SchoolAdmin Approved Question Papers Routes
$routes->get('schooladmin/getApprovedQuestionPapers', 'SchoolAdmin::getApprovedQuestionPapers');
$routes->get('schooladmin/getApprovedQuestionPapersCount', 'SchoolAdmin::getApprovedQuestionPapersCount');
$routes->get('schooladmin/getAllSubjects', 'SchoolAdmin::getAllSubjects');

// ✅ SchoolAdmin Notification Routes
$routes->get('schooladmin/getNotifications', 'SchoolAdmin::getNotifications');
$routes->get('schooladmin/getNotificationCount', 'SchoolAdmin::getNotificationCount');
$routes->get('schooladmin/testNotifications', 'SchoolAdmin::testNotifications');
$routes->get('schooladmin/testTime', 'SchoolAdmin::testTime');

// ✅ SchoolAdmin Profile Routes
$routes->get('schooladmin/getProfile', 'SchoolAdmin::getProfile');
$routes->post('schooladmin/changePassword', 'SchoolAdmin::changePassword');


// Staff Routes
$routes->get('staff/login', 'Staff::login');
$routes->post('staff/authenticate', 'Staff::authenticate');
$routes->get('staff/dashboard', 'Staff::dashboard');
$routes->get('staff/profile', 'Staff::profile');
$routes->post('staff/updateProfile', 'Staff::updateProfile');
$routes->get('staff/logout', 'Auth::logout');

// Staff Question Management Routes
$routes->get('staff/getSubjects', 'Staff::getSubjects');
$routes->post('staff/createQuestion', 'Staff::createQuestion');
$routes->post('staff/saveDraft', 'Staff::saveDraft');
$routes->get('staff/getQuestions', 'Staff::getQuestions');
$routes->get('staff/getQuestionDetails/(:num)', 'Staff::getQuestionDetails/$1');
$routes->post('staff/updateQuestion/(:num)', 'Staff::updateQuestion/$1');
$routes->put('staff/updateQuestion/(:num)', 'Staff::updateQuestion/$1');
$routes->delete('staff/deleteQuestion/(:num)', 'Staff::deleteQuestion/$1');
$routes->get('staff/getSubjectsWithCounts', 'Staff::getSubjectsWithCounts');
$routes->get('staff/getQuestionsBySubject/(:segment)', 'Staff::getQuestionsBySubject/$1');
$routes->get('staff/getDetailedReports', 'Staff::getDetailedReports');
$routes->get('staff/getRecentActivities', 'Staff::getRecentActivities');
$routes->get('staff/testUpdate/(:num)', 'Staff::testUpdate/$1');

// Staff Question Paper Management Routes
$routes->get('staff/getQuestionPapers', 'Staff::getQuestionPapers');
$routes->post('staff/createQuestionPaper', 'Staff::createQuestionPaper');
$routes->post('staff/saveQuestionPaperDraft', 'Staff::saveQuestionPaperDraft');
$routes->post('staff/submitQuestionPaperForReview', 'Staff::submitQuestionPaperForReview');
$routes->post('staff/generateAutomaticQuestions', 'Staff::generateAutomaticQuestions');
$routes->post('staff/regenerateSection', 'Staff::regenerateSection');
$routes->get('staff/getQuestionPaper/(:num)', 'Staff::getQuestionPaper/$1');
$routes->get('staff/viewQuestionPaper/(:num)', 'Staff::viewQuestionPaper/$1');
$routes->put('staff/updateQuestionPaper/(:num)', 'Staff::updateQuestionPaper/$1');
$routes->delete('staff/deleteQuestionPaper/(:num)', 'Staff::deleteQuestionPaper/$1');
$routes->delete('staff/deleteQuestionPaper/(:num)', 'Staff::deleteQuestionPaper/$1');
$routes->post('staff/checkDownloadPermissionAjax', 'Staff::checkDownloadPermissionAjax');
$routes->get('staff/downloadQuestionPaper/(:num)', 'Staff::downloadQuestionPaper/$1');
$routes->get('staff/downloadAnswerKey/(:num)', 'Staff::downloadAnswerKey/$1');

// Staff Approved Question Papers Routes
$routes->get('staff/getApprovedQuestionPapers', 'Staff::getApprovedQuestionPapers');
$routes->get('staff/getApprovedQuestionPapersCount', 'Staff::getApprovedQuestionPapersCount');
$routes->get('staff/getAllSubjects', 'Staff::getAllSubjects');
$routes->get('staff/downloadApprovedQuestionPaper/(:num)', 'Staff::downloadApprovedQuestionPaper/$1');
$routes->get('staff/downloadApprovedAnswerKey/(:num)', 'Staff::downloadApprovedAnswerKey/$1');

// In Routes.php
$routes->post('school/check-email', 'SchoolController::checkEmail');


