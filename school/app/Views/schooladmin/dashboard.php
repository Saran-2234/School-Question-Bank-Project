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
            <a href="#" class="flex items-center px-6 py-3 text-blue-600 bg-blue-50 border-r-4 border-blue-600" onclick="showSection('dashboard')">
                <i class="fas fa-tachometer-alt mr-3"></i>
                Dashboard
            </a>
            <a href="#" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 transition-colors" onclick="showSection('questions')">
                <i class="fa fa-question-circle mr-3"></i>
                Questions
            </a>
            <a href="#" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 transition-colors" onclick="showSection('question-papers')">
                <i class="fas fa-file-alt mr-3"></i>
                Question Papers
            </a>
            <a href="#" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 transition-colors" onclick="showSection('users')">
                <i class="fas fa-users mr-3"></i>
                Users
            </a>
            <a href="#" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 transition-colors" onclick="showSection('settings')">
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
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-medium">A</span>
                        </div>
                        <span class="text-gray-700 font-medium"><?= isset($school_name) ? esc($school_name) . ' Admin' : 'Admin User' ?></span>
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
                        <h3 class="text-lg font-semibold text-gray-800">Question Management</h3>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fa fa-plus mr-2"></i>Add Question
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="mb-4 flex flex-col sm:flex-row gap-4">
                            <input type="text" placeholder="Search questions..." class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option>All Subjects</option>
                                <option>Mathematics</option>
                                <option>Physics</option>
                                <option>Chemistry</option>
                            </select>
                            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option>All Statuses</option>
                                <option>Approved</option>
                                <option>Pending</option>
                                <option>Rejected</option>
                            </select>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="border-b border-gray-200">
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Question</th>
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Subject</th>
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Difficulty</th>
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Status</th>
                                        <th class="text-left py-3 px-4 font-medium text-gray-600">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="py-3 px-4">What is the derivative of x²?</td>
                                        <td class="py-3 px-4">
                                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">Mathematics</span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Easy</span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Approved</span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <button class="text-blue-600 hover:text-blue-800 mr-3" title="View" onclick="showQuestionModal()">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="text-blue-600 hover:text-blue-800 mr-3" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="text-red-600 hover:text-red-800" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="py-3 px-4">Calculate the force when mass is 10kg and acceleration is 5m/s²</td>
                                        <td class="py-3 px-4">
                                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs">Physics</span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Medium</span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Pending</span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <button class="text-blue-600 hover:text-blue-800 mr-3" title="View" onclick="showQuestionModal()">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="text-green-600 hover:text-green-800 mr-3" title="Approve">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button class="text-red-600 hover:text-red-800" title="Reject">
                                                <i class="fas fa-times"></i>
                                            </button>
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
                                <tbody>
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="py-3 px-4 flex items-center">
                                            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                                                <span class="text-white text-sm font-medium">A</span>
                                            </div>
                                            Admin User
                                        </td>
                                        <td class="py-3 px-4">admin@school.com</td>
                                        <td class="py-3 px-4">
                                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Admin</span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <button class="text-blue-600 hover:text-blue-800 mr-3" title="View" onclick="showUserDetailsModal()">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="text-blue-600 hover:text-blue-800 mr-3" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="py-3 px-4 flex items-center">
                                            <div class="w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center mr-3">
                                                <span class="text-white text-sm font-medium">J</span>
                                            </div>
                                            John Smith
                                        </td>
                                        <td class="py-3 px-4">john.smith@school.com</td>
                                        <td class="py-3 px-4">
                                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">Teacher</span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <button class="text-blue-600 hover:text-blue-800 mr-3" title="View" onclick="showUserDetailsModal()">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="text-blue-600 hover:text-blue-800 mr-3" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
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
                        <label for="userRole" class="block text-sm font-medium text-gray-700 mb-1">User Role</label>
                        <select id="userRole" name="userRole" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Select Role</option>
                            <option value="admin">Admin</option>
                            <option value="teacher">Teacher</option>
                            <option value="student">Student</option>
                        </select>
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
    <div id="questionModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Question Details</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="hideQuestionModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="mb-6">
                    <h4 class="text-md font-medium text-gray-700 mb-2">Question:</h4>
                    <p class="text-gray-800 bg-gray-50 p-4 rounded-lg">
                        Solve the equation: 2x + 5 = 15
                    </p>
                </div>
                <div class="mb-6">
                    <h4 class="text-md font-medium text-gray-700 mb-2">Options:</h4>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs mr-2">A</span>
                            <span class="text-gray-800">x = 5</span>
                        </li>
                        <li class="flex items-center">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs mr-2">B</span>
                            <span class="text-gray-800">x = 10</span>
                        </li>
                    </ul>
                </div>
                <div class="mb-6">
                    <h4 class="text-md font-medium text-gray-700 mb-2">Correct Answer:</h4>
                    <p class="text-gray-800 bg-green-50 p-4 rounded-lg">
                        A (x = 5)
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                        <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option>Mathematics</option>
                            <option>Physics</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Difficulty</label>
                        <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option>Easy</option>
                            <option selected>Medium</option>
                            <option>Hard</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end space-x-3">
                    <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50" onclick="hideQuestionModal()">
                        Close
                    </button>
                    <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        <i class="fas fa-times mr-2"></i>Reject
                    </button>
                    <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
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
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">User Details</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="hideUserDetailsModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="flex items-center justify-center mb-6">
                    <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center text-white text-3xl font-bold">
                        A
                    </div>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Full Name</label>
                        <p class="text-gray-800 mt-1">Admin User</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Email</label>
                        <p class="text-gray-800 mt-1">admin@school.com</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Role</label>
                        <p class="text-gray-800 mt-1">Administrator</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Last Login</label>
                        <p class="text-gray-800 mt-1">Today at 10:30 AM</p>
                    </div>
                </div>
                <div class="mt-6 flex justify-center">
                    <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50" onclick="hideUserDetailsModal()">
                        Close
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
function showSection(sectionName) {
    // Hide all sections
    const sections = document.querySelectorAll('.section');
    sections.forEach(section => section.classList.add('hidden'));
    
    // Show selected section
    document.getElementById(sectionName + '-section').classList.remove('hidden');
    
    // Update navigation
    const navLinks = document.querySelectorAll('nav a');
    navLinks.forEach(link => {
        link.classList.remove('text-blue-600', 'bg-blue-50', 'border-r-4', 'border-blue-600');
        link.classList.add('text-gray-600');
    });
    
    event.target.classList.remove('text-gray-600');
    event.target.classList.add('text-blue-600', 'bg-blue-50', 'border-r-4', 'border-blue-600');
}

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
});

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
    
    // Create user object (in a real app, this would be sent to your backend)
    const newUser = {
        fullName: formData.get('fullName'),
        email: formData.get('email'),
        role: formData.get('userRole'),
        isActive: formData.get('isActive') === 'on',
        avatar: formData.get('fullName').charAt(0).toUpperCase(),
        lastLogin: 'Never'
    };
    
    // In a real application, you would send this data to your backend API
    // For this example, we'll just log it and simulate success
    console.log('New user data:', newUser);
    
    // Simulate API call (replace with actual fetch/axios call)
    setTimeout(() => {
        // Close modal
        hideUserModal();
        
        // Show success message
        alert('User added successfully!');
        
        // In a real app, you would refresh the user list or add the new user to the table
        // For this example, we'll just reset the form
        form.reset();
    }, 1000);
}

// Add these functions if not already present in your script
function showUserModal() {
    document.getElementById('userModal').classList.remove('hidden');
}

function hideUserModal() {
    document.getElementById('userModal').classList.add('hidden');
}


</script>
</body>
</html>