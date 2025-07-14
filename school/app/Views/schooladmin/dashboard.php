<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($school_name) ? esc($school_name) : 'School Question Bank' ?> - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg transform transition-transform duration-300 ease-in-out" id="sidebar">
        <div class="flex items-center justify-center h-16 bg-blue-600">
            <h1 class="text-white text-xl font-bold"><?= isset($school_name) ? esc($school_name) : 'School Question Bank' ?></h1>
        </div>
        <nav class="mt-8">
            <a href="#" class="flex items-center px-6 py-3 text-blue-600 bg-blue-50 border-r-4 border-blue-600" onclick="showSection('dashboard', this)">
                <i class="fas fa-tachometer-alt mr-3"></i>
                Dashboard
            </a>
            <a href="#" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 transition-colors" onclick="showSection('questions', this)">
                <i class="fa fa-question-circle mr-3"></i>
                Question Review
                <span id="pending-count" class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full hidden">0</span>
            </a>
            <a href="#" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 transition-colors" onclick="showSection('question-papers', this)">
                <i class="fas fa-file-alt mr-3"></i>
                Question Papers
            </a>
            <a href="#" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 transition-colors" onclick="showSection('users', this)">
                <i class="fas fa-users mr-3"></i>
                Users
            </a>
            <a href="#" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 transition-colors" onclick="showSection('settings', this)">
                <i class="fas fa-cog mr-3"></i>
                Settings
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="ml-64 min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center">
                    <button class="lg:hidden text-gray-600 hover:text-gray-900" onclick="toggleSidebar()">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-2xl font-semibold text-gray-800 ml-4"><?= isset($school_name) ? esc($school_name) . ' Dashboard' : 'Admin Dashboard' ?></h2>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="relative p-2 text-gray-600 hover:text-gray-900" aria-label="Notifications">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                    </button>
                    <div class="relative">
                        <button id="userMenuBtn" class="flex items-center space-x-3 hover:bg-gray-50 px-3 py-2 rounded-lg transition">
                            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-medium">A</span>
                            </div>
                            <span class="text-gray-700 font-medium"><?= isset($school_name) ? esc($school_name) . ' Admin' : 'Admin User' ?></span>
                            <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
                        </button>

                        <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50 border">
                            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-user mr-2"></i>Profile
                            </a>
                            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-cog mr-2"></i>Settings
                            </a>
                            <hr class="my-2">
                            <a href="<?= site_url('logout') ?>" class="block px-4 py-2 text-red-600 hover:bg-red-50">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <main class="p-6">
            <!-- Dashboard Section -->
            <div id="dashboard-section" class="section">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Questions</p>
                                <p class="text-3xl font-bold text-gray-900"><?= isset($stats['total_questions']) ? number_format($stats['total_questions']) : '0' ?></p>
                                <p class="text-sm text-green-600 mt-1">
                                    <i class="fa fa-arrow-up mr-1"></i>Ready to grow
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fa fa-question-circle text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Pending Review</p>
                                <p class="text-3xl font-bold text-gray-900"><?= isset($stats['pending_review']) ? $stats['pending_review'] : '0' ?></p>
                                <p class="text-sm text-red-600 mt-1">
                                    <i class="fas fa-exclamation-circle mr-1"></i><?= (isset($stats['pending_review']) && $stats['pending_review'] > 0) ? 'Needs attention' : 'All clear' ?>
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-clock text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Active Users</p>
                                <p class="text-3xl font-bold text-gray-900"><?= isset($stats['active_users']) ? number_format($stats['active_users']) : '1' ?></p>
                                <p class="text-sm text-green-600 mt-1">
                                    <i class="fa fa-arrow-up mr-1"></i>Growing team
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-users text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Success Rate</p>
                                <p class="text-3xl font-bold text-gray-900"><?= isset($stats['success_rate']) ? $stats['success_rate'] . '%' : '0%' ?></p>
                                <p class="text-sm text-green-600 mt-1">
                                    <i class="fa fa-arrow-up mr-1"></i>Excellent performance
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                <i class="fa fa-trophy text-orange-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Recent Activity</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-900"><?= isset($school_name) ? esc($school_name) : 'School' ?> dashboard accessed</p>
                                    <p class="text-xs text-gray-500">Just now</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-900">School information loaded successfully</p>
                                    <p class="text-xs text-gray-500">1 minute ago</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-900">Multi-tenant system initialized</p>
                                    <p class="text-xs text-gray-500">2 minutes ago</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-900">Ready to add questions and users</p>
                                    <p class="text-xs text-gray-500">5 minutes ago</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Questions Section -->
            <div id="questions-section" class="section hidden">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">Question Review</h3>
                        <div class="flex space-x-2">
                            <select id="review-status-filter" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onchange="loadQuestionsForReview()">
                                <option value="pending">Pending Review</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                            <button onclick="loadQuestionsForReview()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-refresh mr-2"></i>Refresh
                            </button>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="mb-4 flex flex-col sm:flex-row gap-4">
                            <input type="text" id="question-search" placeholder="Search questions..." class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <select id="subject-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" onchange="loadQuestionsForReview()">
                                <option value="">All Subjects</option>
                                <option value="Mathematics">Mathematics</option>
                                <option value="Physics">Physics</option>
                                <option value="Chemistry">Chemistry</option>
                                <option value="Biology">Biology</option>
                                <option value="Tamil">Tamil</option>
                                <option value="English">English</option>
                            </select>
                            <select id="status-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" onchange="loadQuestionsForReview()">
                                <option value="">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="border-b border-gray-200">
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Question</th>
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Staff</th>
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Subject</th>
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Standard</th>
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Type</th>
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Marks</th>
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Status</th>
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="questions-review-table">
                                    <tr>
                                        <td colspan="8" class="text-center py-8 text-gray-500">
                                            <i class="fas fa-spinner fa-spin mr-2"></i>Loading questions...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4 flex justify-between items-center">
                            <span class="text-sm text-gray-600">Showing 1 to 10 of 2,847 questions</span>
                            <div class="flex space-x-2">
                                <button class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">Previous</button>
                                <button class="px-3 py-1 bg-blue-600 text-white rounded-lg hover:bg-blue-700">1</button>
                                <button class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">2</button>
                                <button class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">Next</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Question Papers Section -->
            <div id="question-papers-section" class="section hidden">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">Question Papers</h3>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fa fa-plus mr-2"></i>Create Paper
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                                <div class="flex items-center justify-between mb-4">
                                    <h4 class="text-lg font-semibold text-gray-800">Mid-Term Exam 2023</h4>
                                    <div class="flex space-x-2">
                                        <button class="text-blue-600 hover:text-blue-800" onclick="showPaperModal()">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="text-blue-600 hover:text-blue-800">
                                            <i class="fas fa-download"></i>
                                        </button>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm mb-4">Mathematics - Class 10</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-700">25 Questions</span>
                                    <span class="text-sm text-gray-500">Created: 15 May 2023</span>
                                </div>
                            </div>
                            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                                <div class="flex items-center justify-between mb-4">
                                    <h4 class="text-lg font-semibold text-gray-800">Final Exam 2023</h4>
                                    <div class="flex space-x-2">
                                        <button class="text-blue-600 hover:text-blue-800" onclick="showPaperModal()">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="text-blue-600 hover:text-blue-800">
                                            <i class="fas fa-download"></i>
                                        </button>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm mb-4">Physics - Class 12</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-700">30 Questions</span>
                                    <span class="text-sm text-gray-500">Created: 10 Apr 2023</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users Section -->
            <div id="users-section" class="section hidden">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">User Management</h3>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors" onclick="showUserModal()">
                            <i class="fa fa-plus mr-2"></i>Add User
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="mb-4 flex flex-col sm:flex-row gap-4">
                            <input type="text" placeholder="Search users..." class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option>All Roles</option>
                                <option>Admin</option>
                                <option>Teacher</option>
                                <option>Student</option>
                            </select>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="border-b border-gray-200">
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Name</th>
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Email</th>
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Role</th>
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="usersTableBody">
                                    <!-- Users will be loaded dynamically -->
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-gray-500">
                                            <i class="fas fa-spinner fa-spin mr-2"></i>Loading users...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>






<!-- User Modal (for adding new users) -->
<div id="userModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">Register New User</h3>
            <button class="text-gray-500 hover:text-gray-700" onclick="hideUserModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-6">
            <form id="addUserForm" onsubmit="submitUserForm(event)">
                <div class="space-y-4">
                    <div>
                        <label for="fullName" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" id="fullName" name="fullName" required 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="John Doe">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" id="email" name="email" required 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="john@example.com">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" id="password" name="password" required 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="••••••••">
                    </div>
                    <div>
                        <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                        <input type="password" id="confirmPassword" name="confirmPassword" required 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="••••••••">
                    </div>
                    <div>
                        <label for="userRole" class="block text-sm font-medium text-gray-700 mb-1">Designation</label>
                        <select id="userRole" name="userRole" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Select Designation</option>
                            <option value="Principal">Principal</option>
                            <option value="Vice Principal">Vice Principal</option>
                            <option value="HOD">HOD</option>
                            <option value="Teacher">Teacher</option>
                            <option value="Assistant Teacher">Assistant Teacher</option>
                            <option value="Admin Staff">Admin Staff</option>
                        </select>
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="1234567890">
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" id="isActive" name="isActive" checked
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="isActive" class="ml-2 block text-sm text-gray-700">Active User</label>
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="hideUserModal()" 
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Add User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


            <!-- Settings Section -->
            <div id="settings-section" class="section hidden">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">System Settings</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">School Name</label>
                                <input type="text" value="<?= isset($school_name) ? esc($school_name) : 'School Name' ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">School Email</label>
                                <input type="email" value="<?= isset($school_email) ? esc($school_email) : '' ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">School Phone</label>
                                <input type="text" value="<?= isset($school_phone) ? esc($school_phone) : '' ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">School Address</label>
                                <textarea class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" rows="3"><?= isset($school_address) ? esc($school_address) : '' ?></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">School Status</label>
                                <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="active" <?= (isset($school_status) && $school_status === 'active') ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= (isset($school_status) && $school_status === 'inactive') ? 'selected' : '' ?>>Inactive</option>
                                    <option value="suspended" <?= (isset($school_status) && $school_status === 'suspended') ? 'selected' : '' ?>>Suspended</option>
                                </select>
                            </div>
                            <div class="pt-4">
                                <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                    Save Settings
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Question Review Modal -->
    <!-- Question Review Modal -->
    <div id="questionModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Question Review</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="hideQuestionModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <!-- Question Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Staff Member</label>
                        <p id="modal-staff-name" class="text-gray-800 bg-gray-50 p-3 rounded-lg">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                        <p id="modal-subject" class="text-gray-800 bg-gray-50 p-3 rounded-lg">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Standard</label>
                        <p id="modal-standard" class="text-gray-800 bg-gray-50 p-3 rounded-lg">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Question Type</label>
                        <p id="modal-question-type" class="text-gray-800 bg-gray-50 p-3 rounded-lg">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Difficulty</label>
                        <p id="modal-difficulty" class="text-gray-800 bg-gray-50 p-3 rounded-lg">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Marks</label>
                        <p id="modal-marks" class="text-gray-800 bg-gray-50 p-3 rounded-lg">-</p>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Question Text</label>
                    <div id="modal-question-text" class="text-gray-800 bg-gray-50 p-4 rounded-lg min-h-[100px]">-</div>
                </div>

                <!-- MCQ Options (shown only for MCQ) -->
                <div id="modal-mcq-options" class="mb-6 hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Answer Options</label>
                    <div id="modal-options-list" class="space-y-2">
                        <!-- Options will be populated dynamically -->
                    </div>
                </div>

                <!-- Answer/Solution -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Model Answer/Solution</label>
                    <div id="modal-answer" class="text-gray-800 bg-gray-50 p-4 rounded-lg min-h-[100px]">-</div>
                </div>

                <!-- Current Status -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Status</label>
                    <div id="modal-status" class="inline-block">
                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">Pending</span>
                    </div>
                </div>

                <!-- Admin Feedback -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Admin Feedback (Optional)</label>
                    <textarea id="admin-feedback" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Add feedback for the staff member..."></textarea>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-3">
                    <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50" onclick="hideQuestionModal()">
                        Close
                    </button>
                    <button id="reject-btn" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700" onclick="rejectQuestion()">
                        <i class="fas fa-times mr-2"></i>Reject
                    </button>
                    <button id="approve-btn" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700" onclick="approveQuestion()">
                        <i class="fas fa-check mr-2"></i>Approve
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Question Paper Modal -->
    <div id="paperModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Question Paper Preview</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="hidePaperModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold">ABC High School</h2>
                    <h3 class="text-xl">Mid-Term Examination 2023</h3>
                    <p class="text-gray-600">Mathematics - Class 10</p>
                    <p class="text-gray-600">Time: 3 Hours | Max Marks: 100</p>
                </div>
                <div class="space-y-6">
                    <div>
                        <h4 class="font-medium mb-2">1. Solve the equation: 2x + 5 = 15</h4>
                        <p class="text-gray-700 ml-4">a) x = 5</p>
                        <p class="text-gray-700 ml-4">b) x = 10</p>
                    </div>
                    <div>
                        <h4 class="font-medium mb-2">2. Calculate the area of a circle with radius 7cm</h4>
                        <p class="text-gray-700 ml-4">a) 154 cm²</p>
                        <p class="text-gray-700 ml-4">b) 22 cm²</p>
                    </div>
                </div>
                <div class="mt-8 flex justify-end">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-download mr-2"></i>Download PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- User Details Modal -->
    <div id="userDetailsModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">User Details</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="hideUserDetailsModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <!-- User Avatar -->
                <div class="flex items-center justify-center mb-6">
                    <div id="userAvatar" class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center text-white text-3xl font-bold">
                        A
                    </div>
                </div>

                <!-- User Details Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-gray-700">
                    <!-- Full Name -->
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 hover:shadow-sm transition-all duration-200 hover:border-blue-100">
                        <span class="font-medium text-gray-500 flex items-center gap-2 mb-1">
                            <i class="fas fa-user h-4 w-4"></i>
                            Full Name
                        </span>
                        <div id="userName" class="text-lg font-semibold text-gray-800">Loading...</div>
                    </div>

                    <!-- Email -->
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 hover:shadow-sm transition-all duration-200 hover:border-blue-100">
                        <span class="font-medium text-gray-500 flex items-center gap-2 mb-1">
                            <i class="fas fa-envelope h-4 w-4"></i>
                            Email Address
                        </span>
                        <div id="userEmail" class="text-lg font-semibold text-gray-800">Loading...</div>
                    </div>

                    <!-- Designation -->
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 hover:shadow-sm transition-all duration-200 hover:border-blue-100">
                        <span class="font-medium text-gray-500 flex items-center gap-2 mb-1">
                            <i class="fas fa-briefcase h-4 w-4"></i>
                            Designation
                        </span>
                        <div id="userDesignation" class="text-lg font-semibold text-gray-800">Loading...</div>
                    </div>

                    <!-- Phone -->
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 hover:shadow-sm transition-all duration-200 hover:border-blue-100">
                        <span class="font-medium text-gray-500 flex items-center gap-2 mb-1">
                            <i class="fas fa-phone h-4 w-4"></i>
                            Phone Number
                        </span>
                        <div id="userPhone" class="text-lg font-semibold text-gray-800">Loading...</div>
                    </div>

                    <!-- Status -->
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 hover:shadow-sm transition-all duration-200 hover:border-blue-100">
                        <span class="font-medium text-gray-500 flex items-center gap-2 mb-1">
                            <i class="fas fa-circle h-4 w-4"></i>
                            Status
                        </span>
                        <div id="userStatus" class="text-lg font-semibold text-gray-800">Loading...</div>
                    </div>

                    <!-- Created Date -->
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 hover:shadow-sm transition-all duration-200 hover:border-blue-100">
                        <span class="font-medium text-gray-500 flex items-center gap-2 mb-1">
                            <i class="fas fa-calendar h-4 w-4"></i>
                            Joined Date
                        </span>
                        <div id="userCreated" class="text-lg font-semibold text-gray-800">Loading...</div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 flex justify-center space-x-4">
                    <button class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors" onclick="hideUserDetailsModal()">
                        Close
                    </button>
                    <button id="editUserBtn" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        Edit User
                    </button>
                </div>
            </div>
        </div>
    </div>


<script>
// Sidebar toggle for mobile
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('-translate-x-full');
}

// Section navigation
function showSection(sectionName, targetElement = null) {
    // Hide all sections
    const sections = document.querySelectorAll('.section');
    sections.forEach(section => section.classList.add('hidden'));

    // Show selected section
    const targetSection = document.getElementById(sectionName + '-section');
    if (targetSection) {
        targetSection.classList.remove('hidden');
    }

    // Update navigation
    const navLinks = document.querySelectorAll('nav a');
    navLinks.forEach(link => {
        link.classList.remove('text-blue-600', 'bg-blue-50', 'border-r-4', 'border-blue-600');
        link.classList.add('text-gray-600');
    });

    // Update active nav link if targetElement is provided
    if (targetElement) {
        targetElement.classList.remove('text-gray-600');
        targetElement.classList.add('text-blue-600', 'bg-blue-50', 'border-r-4', 'border-blue-600');
    } else {
        // Find and activate the corresponding nav link
        const activeLink = document.querySelector(`nav a[onclick*="${sectionName}"]`);
        if (activeLink) {
            activeLink.classList.remove('text-gray-600');
            activeLink.classList.add('text-blue-600', 'bg-blue-50', 'border-r-4', 'border-blue-600');
        }
    }

    // Load data for specific sections
    if (sectionName === 'questions') {
        setTimeout(() => {
            loadQuestionsForReview();
        }, 100);
    }
}

// Load pending count for navigation badge
function loadPendingCount() {
    fetch('<?= site_url('schooladmin/getQuestionsForReview') ?>?status=pending', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const count = data.questions.length;
            const badge = document.getElementById('pending-count');
            if (count > 0) {
                badge.textContent = count;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }
    })
    .catch(error => {
        console.error('Error loading pending count:', error);
    });
}

// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    loadPendingCount();
    // Refresh pending count every 30 seconds
    setInterval(loadPendingCount, 30000);
});

// Question Modal functions
function showQuestionModal() {
    document.getElementById('questionModal').classList.remove('hidden');
}

function hideQuestionModal() {
    document.getElementById('questionModal').classList.add('hidden');
}

// Question Paper Modal functions
function showPaperModal() {
    document.getElementById('paperModal').classList.remove('hidden');
}

function hidePaperModal() {
    document.getElementById('paperModal').classList.add('hidden');
}

// User Details Modal functions
function showUserDetailsModal() {
    document.getElementById('userDetailsModal').classList.remove('hidden');
}

function hideUserDetailsModal() {
    document.getElementById('userDetailsModal').classList.add('hidden');
}

// User Modal functions (for adding new users)
function showUserModal() {
    document.getElementById('userModal').classList.remove('hidden');
}

function hideUserModal() {
    document.getElementById('userModal').classList.add('hidden');
}

// Make responsive sidebar work on mobile
window.addEventListener('resize', function() {
    if (window.innerWidth >= 1024) {
        document.getElementById('sidebar').classList.remove('-translate-x-full');
    }
});

// Initialize the dashboard section as active
document.addEventListener('DOMContentLoaded', function() {
    showSection('dashboard');
    loadUsers(); // Load users when page loads
});

// Load users function
function loadUsers() {
    fetch('<?= base_url('schooladmin/getUsers') ?>')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('usersTableBody');

            if (data.success && data.data.length > 0) {
                let html = '';
                data.data.forEach(user => {
                    const avatar = user.name.charAt(0).toUpperCase();
                    const designation = user.designation || 'Staff';
                    const phone = user.phone || 'N/A';

                    html += `
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-3 px-4 flex items-center">
                                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-white text-sm font-medium">${avatar}</span>
                                </div>
                                ${user.name}
                            </td>
                            <td class="py-3 px-4">${user.email}</td>
                            <td class="py-3 px-4">
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">${designation}</span>
                            </td>
                            <td class="py-3 px-4">
                                <button class="text-blue-600 hover:text-blue-800 mr-3" title="View" onclick="viewUser(${user.id})">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="text-red-600 hover:text-red-800" title="Delete" onclick="deleteUser(${user.id})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
                tbody.innerHTML = html;
            } else {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="4" class="py-8 text-center text-gray-500">
                            No users found. <a href="#" onclick="showUserModal()" class="text-blue-600 hover:underline">Add the first user</a>
                        </td>
                    </tr>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading users:', error);
            document.getElementById('usersTableBody').innerHTML = `
                <tr>
                    <td colspan="4" class="py-8 text-center text-red-500">
                        Error loading users. Please refresh the page.
                    </td>
                </tr>
            `;
        });
}

// View user details
function viewUser(userId) {
    console.log('Viewing user:', userId); // Debug log

    fetch(`<?= base_url('schooladmin/getUserDetails') ?>/${userId}`)
        .then(response => {
            console.log('Response status:', response.status); // Debug log
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data); // Debug log

            if (data.success) {
                const user = data.data;

                // Update modal content
                document.getElementById('userAvatar').textContent = user.name.charAt(0).toUpperCase();
                document.getElementById('userName').textContent = user.name;
                document.getElementById('userEmail').textContent = user.email;
                document.getElementById('userDesignation').textContent = user.designation || 'Not specified';
                document.getElementById('userPhone').textContent = user.phone || 'Not provided';
                document.getElementById('userStatus').innerHTML = user.status === 'active'
                    ? '<span class="text-green-600 font-semibold">Active</span>'
                    : '<span class="text-red-600 font-semibold">Inactive</span>';

                // Format created date
                const createdDate = new Date(user.created_at);
                document.getElementById('userCreated').textContent = createdDate.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });

                // Show modal
                showUserDetailsModal();
            } else {
                console.error('API Error:', data.message); // Debug log
                alert('Failed to load user details: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Fetch Error:', error);
            alert('Error loading user details: ' + error.message);
        });
}

// Delete user
function deleteUser(userId) {
    if (confirm('Are you sure you want to delete this user?')) {
        fetch(`<?= base_url('schooladmin/deleteUser') ?>/${userId}`, {
            method: 'POST'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('User deleted successfully');
                loadUsers(); // Refresh the list
            } else {
                alert(data.message || 'Failed to delete user');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error deleting user');
        });
    }
}

// Function to handle form submission
function submitUserForm(event) {
    event.preventDefault();

    // Get form values
    const form = document.getElementById('addUserForm');
    const formData = new FormData(form);

    // Simple validation - check if passwords match
    if (formData.get('password') !== formData.get('confirmPassword')) {
        alert('Passwords do not match!');
        return;
    }

    // Prepare data for API
    const userData = {
        name: formData.get('fullName'),
        email: formData.get('email'),
        password: formData.get('password'),
        designation: formData.get('userRole'), // Using userRole as designation
        phone: formData.get('phone') || ''
    };

    // Send to backend
    fetch('<?= base_url('schooladmin/addUser') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams(userData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            hideUserModal();

            // Show success message
            alert('User added successfully!');

            // Refresh user list
            loadUsers();

            // Reset form
            form.reset();
        } else {
            // Show error message
            if (data.errors) {
                let errorMsg = 'Validation errors:\n';
                for (let field in data.errors) {
                    errorMsg += `${field}: ${data.errors[field]}\n`;
                }
                alert(errorMsg);
            } else {
                alert(data.message || 'Failed to add user');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while adding the user');
    });
}

// Add these functions if not already present in your script
function showUserModal() {
    document.getElementById('userModal').classList.remove('hidden');
}

function hideUserModal() {
    document.getElementById('userModal').classList.add('hidden');
}

// User menu dropdown functionality
document.getElementById('userMenuBtn').addEventListener('click', function() {
    const menu = document.getElementById('userMenu');
    menu.classList.toggle('hidden');
});

// Close menu when clicking outside
document.addEventListener('click', function(event) {
    const menu = document.getElementById('userMenu');
    const button = document.getElementById('userMenuBtn');

    if (!button.contains(event.target) && !menu.contains(event.target)) {
        menu.classList.add('hidden');
    }
});

// Global variable to store current question ID
let currentQuestionId = null;

// Load questions for review
function loadQuestionsForReview() {
    const statusFilter = document.getElementById('status-filter').value || 'pending';
    const subjectFilter = document.getElementById('subject-filter').value;
    const tableBody = document.getElementById('questions-review-table');

    // Show loading
    tableBody.innerHTML = `
        <tr>
            <td colspan="8" class="text-center py-8 text-gray-500">
                <i class="fas fa-spinner fa-spin mr-2"></i>Loading questions...
            </td>
        </tr>
    `;

    // Build query parameters
    let url = '<?= site_url('schooladmin/getQuestionsForReview') ?>?status=' + statusFilter;
    if (subjectFilter) {
        url += '&subject=' + encodeURIComponent(subjectFilter);
    }

    fetch(url, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.questions.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="8" class="text-center py-8 text-gray-500">
                            <i class="fas fa-inbox mr-2"></i>No questions found
                        </td>
                    </tr>
                `;
                return;
            }

            let html = '';
            data.questions.forEach(question => {
                const statusClass = getStatusClass(question.status);
                const statusText = getStatusText(question.status);
                const questionText = question.question_text.length > 60 ?
                                   question.question_text.substring(0, 60) + '...' :
                                   question.question_text;

                html += `
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-3 px-4" title="${question.question_text}">${questionText}</td>
                        <td class="py-3 px-4">${question.staff_name || 'Unknown'}</td>
                        <td class="py-3 px-4">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">${question.subject}</span>
                        </td>
                        <td class="py-3 px-4">${question.standard}</td>
                        <td class="py-3 px-4">${getQuestionTypeText(question.question_type)}</td>
                        <td class="py-3 px-4">${question.marks}</td>
                        <td class="py-3 px-4">
                            <span class="${statusClass}">${statusText}</span>
                        </td>
                        <td class="py-3 px-4">
                            <button class="text-blue-600 hover:text-blue-800 mr-3" title="View Details" onclick="showQuestionDetails(${question.id})">
                                <i class="fas fa-eye"></i>
                            </button>
                            ${question.status === 'pending' ? `
                                <button class="text-green-600 hover:text-green-800 mr-3" title="Quick Approve" onclick="quickApprove(${question.id})">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button class="text-red-600 hover:text-red-800" title="Quick Reject" onclick="quickReject(${question.id})">
                                    <i class="fas fa-times"></i>
                                </button>
                            ` : ''}
                        </td>
                    </tr>
                `;
            });
            tableBody.innerHTML = html;
        } else {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center py-8 text-red-500">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Error loading questions
                    </td>
                </tr>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        tableBody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center py-8 text-red-500">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Error loading questions
                </td>
            </tr>
        `;
    });
}

// Helper functions
function getStatusClass(status) {
    switch(status) {
        case 'approved': return 'bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs';
        case 'pending': return 'bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs';
        case 'rejected': return 'bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs';
        default: return 'bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs';
    }
}

function getStatusText(status) {
    switch(status) {
        case 'approved': return 'Approved';
        case 'pending': return 'Pending';
        case 'rejected': return 'Rejected';
        default: return status;
    }
}

function getQuestionTypeText(type) {
    switch(type) {
        case 'multiple_choice': return 'MCQ';
        case 'short_answer': return 'Short Answer';
        case 'long_answer': return 'Long Answer';
        case 'essay': return 'Essay';
        default: return type;
    }
}

// Show question details in modal
function showQuestionDetails(questionId) {
    currentQuestionId = questionId;

    fetch(`<?= site_url('schooladmin/getQuestionDetails') ?>/${questionId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const question = data.question;

            // Populate modal fields
            document.getElementById('modal-staff-name').textContent = question.staff_name || 'Unknown';
            document.getElementById('modal-subject').textContent = question.subject;
            document.getElementById('modal-standard').textContent = question.standard;
            document.getElementById('modal-question-type').textContent = getQuestionTypeText(question.question_type);
            document.getElementById('modal-difficulty').textContent = question.difficulty;
            document.getElementById('modal-marks').textContent = question.marks;
            document.getElementById('modal-question-text').textContent = question.question_text;
            document.getElementById('modal-answer').textContent = question.answer || 'No answer provided';

            // Handle MCQ options
            const mcqOptions = document.getElementById('modal-mcq-options');
            const optionsList = document.getElementById('modal-options-list');

            if (question.question_type === 'multiple_choice' && question.options) {
                const options = JSON.parse(question.options);
                let optionsHtml = '';

                ['A', 'B', 'C', 'D'].forEach(letter => {
                    if (options[`option_${letter.toLowerCase()}`]) {
                        const isCorrect = question.correct_answer === letter;
                        optionsHtml += `
                            <div class="flex items-center ${isCorrect ? 'bg-green-50 border border-green-200 rounded-lg p-2' : ''}">
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs mr-3">${letter}</span>
                                <span class="text-gray-800">${options[`option_${letter.toLowerCase()}`]}</span>
                                ${isCorrect ? '<i class="fas fa-check text-green-600 ml-auto"></i>' : ''}
                            </div>
                        `;
                    }
                });

                optionsList.innerHTML = optionsHtml;
                mcqOptions.classList.remove('hidden');
            } else {
                mcqOptions.classList.add('hidden');
            }

            // Update status
            const statusElement = document.getElementById('modal-status');
            statusElement.innerHTML = `<span class="${getStatusClass(question.status)}">${getStatusText(question.status)}</span>`;

            // Show/hide action buttons based on status
            const approveBtn = document.getElementById('approve-btn');
            const rejectBtn = document.getElementById('reject-btn');

            if (question.status === 'pending') {
                approveBtn.style.display = 'inline-block';
                rejectBtn.style.display = 'inline-block';
            } else {
                approveBtn.style.display = 'none';
                rejectBtn.style.display = 'none';
            }

            // Clear previous feedback
            document.getElementById('admin-feedback').value = question.admin_feedback || '';

            // Show modal
            document.getElementById('questionModal').classList.remove('hidden');
        } else {
            alert('Error loading question details: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error loading question details');
    });
}

// Hide question modal
function hideQuestionModal() {
    document.getElementById('questionModal').classList.add('hidden');
    currentQuestionId = null;
}

// Approve question
function approveQuestion() {
    if (!currentQuestionId) return;

    const feedback = document.getElementById('admin-feedback').value;

    if (confirm('Are you sure you want to approve this question?')) {
        const formData = new FormData();
        formData.append('feedback', feedback);

        fetch(`<?= site_url('schooladmin/approveQuestion') ?>/${currentQuestionId}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Question approved successfully!');
                hideQuestionModal();
                loadQuestionsForReview();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error approving question');
        });
    }
}

// Reject question
function rejectQuestion() {
    if (!currentQuestionId) return;

    const feedback = document.getElementById('admin-feedback').value;

    if (!feedback.trim()) {
        alert('Please provide feedback for rejection');
        return;
    }

    if (confirm('Are you sure you want to reject this question?')) {
        const formData = new FormData();
        formData.append('feedback', feedback);

        fetch(`<?= site_url('schooladmin/rejectQuestion') ?>/${currentQuestionId}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Question rejected successfully!');
                hideQuestionModal();
                loadQuestionsForReview();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error rejecting question');
        });
    }
}

// Quick approve (without modal)
function quickApprove(questionId) {
    if (confirm('Are you sure you want to approve this question?')) {
        const formData = new FormData();
        formData.append('feedback', '');

        fetch(`<?= site_url('schooladmin/approveQuestion') ?>/${questionId}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Question approved successfully!');
                loadQuestionsForReview();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error approving question');
        });
    }
}

// Quick reject (with prompt for feedback)
function quickReject(questionId) {
    const feedback = prompt('Please provide feedback for rejection:');

    if (feedback === null) return; // User cancelled

    if (!feedback.trim()) {
        alert('Feedback is required for rejection');
        return;
    }

    const formData = new FormData();
    formData.append('feedback', feedback);

    fetch(`<?= site_url('schooladmin/rejectQuestion') ?>/${questionId}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Question rejected successfully!');
            loadQuestionsForReview();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error rejecting question');
    });
}

</script>
</body>
</html>