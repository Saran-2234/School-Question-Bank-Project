<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <title>Super Admin Dashboard QuestionBank Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        /* Error styling for form inputs */
        .border-red-500 {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 1px #ef4444;
        }

        .error-message {
            font-size: 0.875rem;
            line-height: 1.25rem;
        }

        /* Modal animations */
        .modal-enter {
            animation: modalEnter 0.3s ease-out;
        }

        @keyframes modalEnter {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .status-active {
            background-color: rgb(220 252 231);
            color: rgb(22 101 52);
        }

        .status-trial {
            background-color: rgb(254 249 195);
            color: rgb(133 77 14);
        }

        .status-expired {
            background-color: rgb(254 226 226);
            color: rgb(153 27 27);
        }

        .status-suspended {
            background-color: rgb(243 244 246);
            color: rgb(55 65 81);
        }

        .section {
            display: none;
        }

        .section.active {
            display: block;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Sidebar -->
    <div id="sidebar" class="fixed left-0 top-0 h-full w-64 bg-white shadow-lg z-40 sidebar-transition">
        <div class="p-6 border-b">
            <div class="flex items-center">
                <i class="fas fa-graduation-cap text-2xl text-indigo-600 mr-3"></i>
                <div>
                    <h2 class="text-lg font-bold text-gray-800">Question Bank Pro</h2>
                    <p class="text-sm text-gray-500">Super Admin</p>
                </div>
            </div>
        </div>
        <nav class="mt-6">
            <a href="#" onclick="showSection('dashboard')"
                class="nav-item active flex items-center px-6 py-3 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition duration-200">
                <i class="fas fa-tachometer-alt mr-3"></i>
                Dashboard
            </a>
            <a href="#" onclick="showSection('schools')"
                class="nav-item flex items-center px-6 py-3 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition duration-200">
                <i class="fas fa-school mr-3"></i>
                Schools Management
            </a>
            <a href="#" onclick="showSection('users')"
                class="nav-item flex items-center px-6 py-3 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition duration-200">
                <i class="fas fa-users mr-3"></i>
                User Management
            </a>
            <a href="#" onclick="showSection('subscriptions')"
                class="nav-item flex items-center px-6 py-3 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition duration-200">
                <i class="fas fa-credit-card mr-3"></i>
                Subscriptions
            </a>
            <a href="#" onclick="showSection('analytics')"
                class="nav-item flex items-center px-6 py-3 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition duration-200">
                <i class="fas fa-chart-bar mr-3"></i>
                Analytics
            </a>
            <a href="#" onclick="showSection('system')"
                class="nav-item flex items-center px-6 py-3 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition duration-200">
                <i class="fas fa-cog mr-3"></i>
                System Settings
            </a>
            <a href="#" onclick="showSection('audit')"
                class="nav-item flex items-center px-6 py-3 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition duration-200">
                <i class="fas fa-history mr-3"></i>
                Audit Logs
            </a>
        </nav>
        <div class="absolute bottom-0 w-full p-6 border-t">
            <div class="flex items-center">
                <div
                    class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center text-white font-semibold">
                    SA</div>
                <div class="ml-3">
                    <p class="text-sm font-semibold text-gray-800">Super Admin</p>
                    <p class="text-xs text-gray-500">admin@questionbankpro.com</p>
                </div>
            </div>
            <a href="<?= site_url('logout') ?>" class="mt-3 w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition duration-200 inline-block text-center">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="ml-64">
        <!-- Top Header -->
        <header class="bg-white shadow-sm border-b px-6 py-4">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800" id="pageTitle">Dashboard Overview</h1>
                    <p class="text-gray-600" id="pageSubtitle">Welcome back, manage your entire platform from here</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <button class="p-2 text-gray-400 hover:text-gray-600 relative">
                            <i class="fas fa-bell text-xl"></i>
                            <span
                                class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <main class="p-6">
            <!-- Dashboard Section -->
            <div id="dashboard-section" class="section active">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="card-hover bg-white p-6 rounded-xl shadow-md">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Schools</p>
                                <p class="text-3xl font-bold text-gray-800">247</p>
                                <p class="text-green-600 text-sm mt-1">
                                    <i class="fa fa-arrow-up mr-1"></i>12% from last month
                                </p>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-full">
                                <i class="fas fa-school text-2xl text-blue-600"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-hover bg-white p-6 rounded-xl shadow-md">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Active Users</p>
                                <p class="text-3xl font-bold text-gray-800">1,847</p>
                                <p class="text-green-600 text-sm mt-1">
                                    <i class="fa fa-arrow-up mr-1"></i>8% from last month
                                </p>
                            </div>
                            <div class="bg-green-100 p-3 rounded-full">
                                <i class="fas fa-users text-2xl text-green-600"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-hover bg-white p-6 rounded-xl shadow-md">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Questions</p>
                                <p class="text-3xl font-bold text-gray-800">45,892</p>
                                <p class="text-green-600 text-sm mt-1">
                                    <i class="fa fa-arrow-up mr-1"></i>15% from last month
                                </p>
                            </div>
                            <div class="bg-purple-100 p-3 rounded-full">
                                <i class="fa fa-question-circle text-2xl text-purple-600"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-hover bg-white p-6 rounded-xl shadow-md">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Monthly Revenue</p>
                                <p class="text-3xl font-bold text-gray-800">$12,094</p>
                                <p class="text-green-600 text-sm mt-1">
                                    <i class="fa fa-arrow-up mr-1"></i>23% from last month
                                </p>
                            </div>
                            <div class="bg-yellow-100 p-3 rounded-full">
                                <i class="fa fa-dollar-sign text-2xl text-yellow-600"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="grid lg:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold mb-4">School Growth Trend</h3>
                        <div class="relative h-[250px]">
                            <canvas id="schoolGrowthChart"></canvas>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold mb-4">Subscription Distribution</h3>
                        <div class="relative h-[250px]">
                            <canvas id="subscriptionChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-xl shadow-md">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold">Recent Activity</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                                <div class="bg-blue-600 p-2 rounded-full mr-4">
                                    <i class="fas fa-school text-white"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold">New school registered</p>
                                    <p class="text-sm text-gray-600">Springfield High School joined the platform</p>
                                </div>
                                <span class="text-sm text-gray-500">2 hours ago</span>
                            </div>
                            <div class="flex items-center p-3 bg-green-50 rounded-lg">
                                <div class="bg-green-600 p-2 rounded-full mr-4">
                                    <i class="fas fa-credit-card text-white"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold">Subscription upgraded</p>
                                    <p class="text-sm text-gray-600">Lincoln Academy upgraded to Professional plan</p>
                                </div>
                                <span class="text-sm text-gray-500">4 hours ago</span>
                            </div>
                            <div class="flex items-center p-3 bg-yellow-50 rounded-lg">
                                <div class="bg-yellow-600 p-2 rounded-full mr-4">
                                    <i class="fa fa-exclamation-triangle text-white"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold">Trial expiring soon</p>
                                    <p class="text-sm text-gray-600">5 schools have trials expiring in 3 days</p>
                                </div>
                                <span class="text-sm text-gray-500">6 hours ago</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- schools-section -->
            <div id="schools-section" class="section hidden">
                <div class="bg-white rounded-xl shadow-md">
                    <div class="p-6 border-b flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-semibold">Schools Management</h3>
                            <div class="flex space-x-3 mt-2">
                                <button onclick="showSchoolTab('all')" class="px-4 py-1 rounded-lg border border-indigo-600 text-indigo-600 hover:bg-indigo-50">All Schools</button>
                                <button onclick="showSchoolTab('pending')" class="px-4 py-1 rounded-lg border border-yellow-600 text-yellow-600 hover:bg-yellow-50">Pending Approval</button>
                                <button onclick="showSchoolTab('active')" class="px-4 py-1 rounded-lg border border-green-600 text-green-600 hover:bg-green-50">Active</button>
                            </div>
                        </div>
                        <div class="flex space-x-3">
                            <input type="text" id="school-search" placeholder="Search schools..."
                                class="px-4 py-2 border rounded-lg focus:outline-none focus:border-indigo-500">
                            <button onclick="openAddSchoolModal()"
                                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition duration-200">
                                <i class="fa fa-plus mr-2"></i>Add New School
                            </button>
                        </div>
                    </div>

                    <!-- Schools Table -->
                    <div id="schools-table" class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 font-semibold uppercase text-left">School Name</th>
                                    <th class="px-6 py-4 font-semibold uppercase text-left">Email</th>
                                    <th class="px-6 py-4 font-semibold uppercase text-left">Phone</th>
                                    <th class="px-6 py-4 font-semibold uppercase text-left">Address</th>
                                    <th class="px-6 py-4 font-semibold uppercase text-left">Status</th>
                                    <th class="px-6 py-4 font-semibold uppercase text-left">Registered At</th>
                                    <th class="px-6 py-4 font-semibold uppercase text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="schools-tbody" class="divide-y divide-gray-200">
                                <!-- Dynamic content will be loaded here -->
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        <i class="fas fa-spinner fa-spin mr-2"></i>Loading schools...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Add School Modal -->
            <div id="addSchoolModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
                <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                    <!-- Modal Header -->
                    <div class="flex justify-between items-center p-6 border-b">
                        <h2 class="text-xl font-semibold text-gray-800">Add New School</h2>
                        <button id="closeAddSchoolModal" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">
                            &times;
                        </button>
                    </div>

                    <!-- Modal Content -->
                    <div class="p-6">
                        <form id="addSchoolForm" class="space-y-6">
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">School Name *</label>
                                    <input type="text" name="name" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                    <input type="email" name="email" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                                    <input type="tel" name="phone" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Subscription Plan *</label>
                                    <select name="plan_id" required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">Select Plan</option>
                                        <option value="1">Free Trial (30 days)</option>
                                        <option value="2">Professional ($49/month)</option>
                                        <option value="3">Enterprise ($99/month)</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">School Address *</label>
                                <textarea name="address" required rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                          placeholder="Enter complete school address"></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                                <input type="password" name="password" required minlength="8"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                       placeholder="Minimum 8 characters">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password *</label>
                                <input type="password" name="confirm_password" required minlength="8"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                       placeholder="Re-enter password">
                            </div>

                            <!-- Status Selection -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Initial Status</label>
                                <select name="status"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="inactive">Pending Approval</option>
                                    <option value="active">Active (Approved)</option>
                                </select>
                            </div>

                            <!-- Error/Success Messages -->
                            <div id="addSchoolMessages" class="hidden"></div>

                            <!-- Submit Button -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeAddSchoolModal()"
                                        class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                                    Cancel
                                </button>
                                <button type="submit"
                                        class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition duration-300">
                                    <i class="fas fa-plus mr-2"></i>Add School
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

          <!-- Users Management Section -->
            <div id="users-section" class="section hidden">
                <div class="bg-white rounded-xl shadow-md">
                    <div class="p-6 border-b flex justify-between items-center">
                        <h3 class="text-lg font-semibold">User Management</h3>
                        <button onclick="openAddUserModal()"
                                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition duration-200">
                            <i class="fa fa-plus mr-2"></i>Add New User
                        </button>
                    </div>
                    <div class="p-6">
                        <div class="grid md:grid-cols-3 gap-6 mb-6">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-blue-800">Super Admins</h4>
                                <p class="text-2xl font-bold text-blue-600">3</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-green-800">School Admins</h4>
                                <p class="text-2xl font-bold text-green-600">247</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-purple-800">Staff Members</h4>
                                <p class="text-2xl font-bold text-purple-600">1,597</p>
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-4">
                            <input type="text" placeholder="Search users..."
                                class="px-4 py-2 border rounded-lg focus:outline-none focus:border-indigo-500">
                            <select class="px-4 py-2 border rounded-lg focus:outline-none focus:border-indigo-500">
                                <option>All Roles</option>
                                <option>Super Admin</option>
                                <option>School Admin</option>
                                <option>Staff</option>
                            </select>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <div
                                        class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center text-white font-semibold mr-4">
                                        JS
                                    </div>
                                    <div>
                                        <p class="font-semibold">John Smith</p>
                                        <p class="text-sm text-gray-600">j.smith@springfield.edu School Admin</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="status-active px-2 py-1 rounded-full text-xs font-medium">Active</span>
                                    <button class="text-indigo-600 hover:text-indigo-800">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add User Modal -->
            <div id="addUserModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
                <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                    <!-- Modal Header -->
                    <div class="flex justify-between items-center p-6 border-b">
                        <h2 class="text-xl font-semibold text-gray-800">Add New User</h2>
                        <button id="closeAddUserModal" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">
                            &times;
                        </button>
                    </div>

                    <!-- Modal Content -->
                    <div class="p-6">
                        <form id="addUserForm" class="space-y-6">
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">School/User Name *</label>
                                    <input type="text" name="name" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <div class="error-message text-red-500 text-sm mt-1 hidden" id="name-error"></div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                    <input type="email" name="email" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <div class="error-message text-red-500 text-sm mt-1 hidden" id="email-error"></div>
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                                    <input type="tel" name="phone" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <div class="error-message text-red-500 text-sm mt-1 hidden" id="phone-error"></div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">User Role *</label>
                                    <select name="plan_id" required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">Select Role</option>
                                        <option value="1">School Admin (Free Trial)</option>
                                        <option value="2">School Admin (Professional)</option>
                                        <option value="3">School Admin (Enterprise)</option>
                                    </select>
                                    <div class="error-message text-red-500 text-sm mt-1 hidden" id="plan_id-error"></div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Address *</label>
                                <textarea name="address" required rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                          placeholder="Enter complete address"></textarea>
                                <div class="error-message text-red-500 text-sm mt-1 hidden" id="address-error"></div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                                    <input type="password" name="password" required minlength="8"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                           placeholder="Minimum 8 characters">
                                    <div class="error-message text-red-500 text-sm mt-1 hidden" id="password-error"></div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password *</label>
                                    <input type="password" name="confirm_password" required minlength="8"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                           placeholder="Re-enter password">
                                    <div class="error-message text-red-500 text-sm mt-1 hidden" id="confirm_password-error"></div>
                                </div>
                            </div>

                            <!-- Status Selection -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Account Status</label>
                                <select name="status"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="active">Active (Approved)</option>
                                    <option value="inactive">Pending Approval</option>
                                </select>
                                <div class="error-message text-red-500 text-sm mt-1 hidden" id="status-error"></div>
                            </div>

                            <!-- General Error Messages -->
                            <div id="addUserMessages" class="hidden"></div>

                            <!-- Submit Button -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="closeAddUserModal()"
                                        class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                                    Cancel
                                </button>
                                <button type="submit"
                                        class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition duration-300">
                                    <i class="fas fa-user-plus mr-2"></i>Add User
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- View School Details Modal -->
            <div id="viewSchoolModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
                <div class="bg-white rounded-xl shadow-2xl max-w-5xl w-full max-h-[90vh] overflow-y-auto transform transition-all duration-300">
                    <!-- Modal Header -->
                    <div class="flex justify-between items-center p-6 border-b border-gray-200 bg-gradient-to-r from-indigo-50 to-purple-50">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-school text-indigo-600"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800">School Details</h2>
                        </div>
                        <button id="closeViewSchoolModal" class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full p-2 transition-all duration-200">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>

                    <!-- Modal Content -->
                    <div class="p-6 bg-gray-50">
                        <!-- Loading State -->
                        <div id="schoolDetailsLoading" class="text-center py-12">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-100 rounded-full mb-4">
                                <i class="fas fa-spinner fa-spin text-2xl text-indigo-600"></i>
                            </div>
                            <p class="text-gray-600 text-lg">Loading school details...</p>
                            <div class="mt-4">
                                <div class="w-48 h-2 bg-gray-200 rounded-full mx-auto overflow-hidden">
                                    <div class="h-full bg-indigo-600 rounded-full animate-pulse"></div>
                                </div>
                            </div>
                        </div>

                        <!-- School Details Content -->
                        <div id="schoolDetailsContent" class="hidden">
                            <!-- Basic Information -->
                            <div class="grid md:grid-cols-2 gap-6 mb-6">
                                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200">
                                    <div class="flex items-center mb-4">
                                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-info-circle text-blue-600"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-800">Basic Information</h3>
                                    </div>
                                    <div class="space-y-4">
                                        <div class="border-l-4 border-blue-500 pl-4">
                                            <label class="block text-sm font-medium text-gray-500 mb-1">School Name</label>
                                            <p id="school-name" class="text-gray-900 font-semibold text-lg">-</p>
                                        </div>
                                        <div class="border-l-4 border-green-500 pl-4">
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Email Address</label>
                                            <p id="school-email" class="text-gray-900 font-medium">-</p>
                                        </div>
                                        <div class="border-l-4 border-purple-500 pl-4">
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Phone Number</label>
                                            <p id="school-phone" class="text-gray-900 font-medium">-</p>
                                        </div>
                                        <div class="border-l-4 border-yellow-500 pl-4">
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Status</label>
                                            <span id="school-status" class="inline-flex px-3 py-1 text-sm font-semibold rounded-full">-</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200">
                                    <div class="flex items-center mb-4">
                                        <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-clipboard-list text-indigo-600"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-800">Additional Details</h3>
                                    </div>
                                    <div class="space-y-4">
                                        <div class="border-l-4 border-indigo-500 pl-4">
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Subscription Plan</label>
                                            <p id="school-plan" class="text-gray-900 font-medium">-</p>
                                        </div>
                                        <div class="border-l-4 border-green-500 pl-4">
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Registration Date</label>
                                            <p id="school-created" class="text-gray-900 font-medium">-</p>
                                        </div>
                                        <div class="border-l-4 border-blue-500 pl-4">
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Last Updated</label>
                                            <p id="school-updated" class="text-gray-900 font-medium">-</p>
                                        </div>
                                        <div id="rejection-reason-container" class="hidden border-l-4 border-red-500 pl-4">
                                            <label class="block text-sm font-medium text-gray-500 mb-1">Rejection Reason</label>
                                            <div class="bg-red-50 p-3 rounded-lg">
                                                <p id="school-rejection-reason" class="text-red-700 font-medium">-</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200 mb-6">
                                <div class="flex items-center mb-4">
                                    <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-map-marker-alt text-orange-600"></i>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-800">Address Information</h3>
                                </div>
                                <div class="border-l-4 border-orange-500 pl-4">
                                    <label class="block text-sm font-medium text-gray-500 mb-2">Complete Address</label>
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <p id="school-address" class="text-gray-900 font-medium leading-relaxed">-</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div id="school-actions" class="flex justify-center space-x-4 pt-6 border-t border-gray-200">
                                <button id="approve-school-btn" onclick="approveSchoolFromModal()"
                                        class="hidden px-8 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:from-green-600 hover:to-green-700 transform hover:scale-105 transition-all duration-200 shadow-lg">
                                    <i class="fas fa-check mr-2"></i>Approve School
                                </button>
                                <button id="reject-school-btn" onclick="rejectSchoolFromModal()"
                                        class="hidden px-8 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl hover:from-red-600 hover:to-red-700 transform hover:scale-105 transition-all duration-200 shadow-lg">
                                    <i class="fas fa-times mr-2"></i>Reject School
                                </button>
                                <button onclick="closeViewSchoolModal()"
                                        class="px-8 py-3 bg-gradient-to-r from-gray-500 to-gray-600 text-white rounded-xl hover:from-gray-600 hover:to-gray-700 transform hover:scale-105 transition-all duration-200 shadow-lg">
                                    <i class="fas fa-times mr-2"></i>Close
                                </button>
                            </div>
                        </div>

                        <!-- Error State -->
                        <div id="schoolDetailsError" class="hidden text-center py-12">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mb-4">
                                <i class="fas fa-exclamation-triangle text-2xl text-red-600"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-800 mb-2">Unable to Load School Details</h3>
                            <p class="text-gray-600 mb-6">We encountered an error while fetching the school information. Please try again.</p>
                            <div class="space-x-3">
                                <button onclick="fetchSchoolDetails(currentSchoolId)"
                                        class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition duration-200">
                                    <i class="fas fa-redo mr-2"></i>Try Again
                                </button>
                                <button onclick="closeViewSchoolModal()"
                                        class="px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition duration-200">
                                    <i class="fas fa-times mr-2"></i>Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subscriptions Section -->
            <div id="subscriptions-section" class="section hidden">
                <!-- Loading State -->
                <div id="subscriptions-loading" class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-100 rounded-full mb-4">
                        <i class="fas fa-spinner fa-spin text-2xl text-indigo-600"></i>
                    </div>
                    <p class="text-gray-600 text-lg">Loading subscription data...</p>
                </div>

                <!-- Subscription Content -->
                <div id="subscriptions-content" class="hidden">
                    <!-- Statistics Cards -->
                    <div class="grid lg:grid-cols-4 gap-6 mb-6">
                        <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-xl shadow-md border border-green-200 hover:shadow-lg transition-shadow duration-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-check-circle text-white text-xl"></i>
                                </div>
                                <span class="text-green-600 text-sm font-medium">Active</span>
                            </div>
                            <h4 class="font-semibold text-gray-800 mb-2">Active Subscriptions</h4>
                            <p id="active-count" class="text-3xl font-bold text-green-600">-</p>
                            <p class="text-sm text-green-700 mt-2">Currently paying customers</p>
                        </div>

                        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 p-6 rounded-xl shadow-md border border-yellow-200 hover:shadow-lg transition-shadow duration-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-yellow-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-clock text-white text-xl"></i>
                                </div>
                                <span class="text-yellow-600 text-sm font-medium">Trial</span>
                            </div>
                            <h4 class="font-semibold text-gray-800 mb-2">Trial Users</h4>
                            <p id="trial-count" class="text-3xl font-bold text-yellow-600">-</p>
                            <p class="text-sm text-yellow-700 mt-2">Free trial period</p>
                        </div>

                        <div class="bg-gradient-to-br from-red-50 to-red-100 p-6 rounded-xl shadow-md border border-red-200 hover:shadow-lg transition-shadow duration-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                                </div>
                                <span class="text-red-600 text-sm font-medium">Expired</span>
                            </div>
                            <h4 class="font-semibold text-gray-800 mb-2">Expired/Suspended</h4>
                            <p id="expired-count" class="text-3xl font-bold text-red-600">-</p>
                            <p class="text-sm text-red-700 mt-2">Requires attention</p>
                        </div>

                        <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 p-6 rounded-xl shadow-md border border-indigo-200 hover:shadow-lg transition-shadow duration-200">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-indigo-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-rupee-sign text-white text-xl"></i>
                                </div>
                                <span class="text-indigo-600 text-sm font-medium">Revenue</span>
                            </div>
                            <h4 class="font-semibold text-gray-800 mb-2">Total Revenue</h4>
                            <p id="total-revenue" class="text-3xl font-bold text-indigo-600">-</p>
                            <p class="text-sm text-indigo-700 mt-2">All-time earnings</p>
                        </div>
                    </div>
                    <!-- Subscription Details Table -->
                    <div class="bg-white rounded-xl shadow-md border border-gray-100">
                        <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-credit-card text-indigo-600"></i>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800">Subscription Management</h3>
                                </div>
                                <div class="flex space-x-2">
                                    <button onclick="refreshSubscriptionData()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition duration-200">
                                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                                    </button>
                                    <button onclick="exportSubscriptionData()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-200">
                                        <i class="fas fa-download mr-2"></i>Export
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Search and Filter -->
                        <div class="p-4 border-b border-gray-200 bg-gray-50">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0">
                                <div class="flex-1 max-w-md">
                                    <div class="relative">
                                        <input type="text" id="subscription-search" placeholder="Search schools, plans, or status..."
                                               class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-search text-gray-400"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex space-x-3">
                                    <select id="status-filter" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">All Status</option>
                                        <option value="active">Active</option>
                                        <option value="trial">Trial</option>
                                        <option value="pending">Pending Payment</option>
                                        <option value="expired">Expired</option>
                                        <option value="cancelled">Cancelled</option>
                                        <option value="suspended">Suspended</option>
                                    </select>
                                    <select id="plan-filter" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">All Plans</option>
                                        <option value="Free Trial">Free Trial</option>
                                        <option value="Professional">Professional</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gradient-to-r from-gray-100 to-gray-200">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            <div class="flex items-center space-x-1">
                                                <i class="fas fa-school text-gray-500"></i>
                                                <span>School</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            <div class="flex items-center space-x-1">
                                                <i class="fas fa-tag text-gray-500"></i>
                                                <span>Plan</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            <div class="flex items-center space-x-1">
                                                <i class="fas fa-info-circle text-gray-500"></i>
                                                <span>Status</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            <div class="flex items-center space-x-1">
                                                <i class="fas fa-calendar text-gray-500"></i>
                                                <span>Next Billing</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            <div class="flex items-center space-x-1">
                                                <i class="fas fa-rupee-sign text-gray-500"></i>
                                                <span>Amount</span>
                                            </div>
                                        </th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            <div class="flex items-center space-x-1">
                                                <i class="fas fa-cogs text-gray-500"></i>
                                                <span>Actions</span>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="subscriptions-tbody" class="divide-y divide-gray-200 bg-white">
                                    <!-- Dynamic content will be loaded here -->
                                </tbody>
                            </table>
                        </div>

                        <!-- Empty State -->
                        <div id="subscriptions-empty" class="hidden text-center py-12">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                                <i class="fas fa-credit-card text-gray-400 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">No Subscriptions Found</h3>
                            <p class="text-gray-600">No subscription data matches your current filters.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Analytics Section -->
            <div id="analytics-section" class="section hidden">
                <div class="grid lg:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold mb-4">Platform Usage Analytics</h3>
                        <canvas id="usageChart" height="200"></canvas>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold mb-4">Revenue Analytics</h3>
                        <canvas id="revenueChart" height="200"></canvas>
                    </div>
                </div>
            </div>

            <!-- System Settings Section -->
            <div id="system-section" class="section hidden">
                <div class="bg-white rounded-xl shadow-md">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold">System Settings</h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <div>
                            <h4 class="font-semibold mb-3">Platform Configuration</h4>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Trial Period
                                        (days)</label>
                                    <input type="number" value="30"
                                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Max Questions
                                        (Trial)</label>
                                    <input type="number" value="50"
                                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-indigo-500">
                                </div>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-3">Email Notifications</h4>
                            <div class="space-y-3">
                                <label class="flex items-center">
                                    <input type="checkbox" checked class="mr-3">
                                    <span>Trial expiration warnings</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" checked class="mr-3">
                                    <span>New school registrations</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="mr-3">
                                    <span>Daily usage reports</span>
                                </label>
                            </div>
                        </div>
                        <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                            Save Settings
                        </button>
                    </div>
                </div>
            </div>

            <!-- Audit Logs Section -->
            <div id="audit-section" class="section hidden">
                <div class="bg-white rounded-xl shadow-md">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold">Audit Logs</h3>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <div class="flex space-x-3">
                                <input type="date"
                                    class="px-3 py-2 border rounded-lg focus:outline-none focus:border-indigo-500">
                                <select class="px-3 py-2 border rounded-lg focus:outline-none focus:border-indigo-500">
                                    <option>All Actions</option>
                                    <option>Create</option>
                                    <option>Update</option>
                                    <option>Delete</option>
                                </select>
                            </div>
                            <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                                Export Logs
                            </button>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-semibold">School Created</p>
                                    <p class="text-sm text-gray-600">Springfield High School was created by Super Admin
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500">2024-12-10 14:30:25</p>
                                    <p class="text-xs text-gray-400">IP: 192.168.1.100</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-semibold">User Role Updated</p>
                                    <p class="text-sm text-gray-600">John Smith role changed from Staff to School Admin
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500">2024-12-10 13:15:42</p>
                                    <p class="text-xs text-gray-400">IP: 192.168.1.101</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
<script>
    function showSection(sectionName) {
        document.querySelectorAll('.section').forEach(section => {
            section.classList.remove('active');
            section.classList.add('hidden');
        });

        const targetSection = document.getElementById(sectionName + '-section');
        if (targetSection) {
            targetSection.classList.remove('hidden');
            targetSection.classList.add('active');
        }

        document.querySelectorAll('.nav-item').forEach(item => {
            item.classList.remove('active', 'bg-indigo-50', 'text-indigo-600');
        });

        const clickedItem = event.currentTarget;
        clickedItem.classList.add('active', 'bg-indigo-50', 'text-indigo-600');

        const titles = {
            'dashboard': 'Dashboard Overview',
            'schools': 'Schools Management',
            'users': 'User Management',
            'subscriptions': 'Subscription Management',
            'analytics': 'Platform Analytics',
            'system': 'System Settings',
            'audit': 'Audit Logs'
        };

        const subtitles = {
            'dashboard': 'Welcome back, manage your entire platform from here',
            'schools': 'Manage all educational institutions on the platform',
            'users': 'Oversee all user accounts and permissions',
            'subscriptions': 'Monitor and manage subscription plans',
            'analytics': 'View detailed platform usage and performance metrics',
            'system': 'Configure global platform settings',
            'audit': 'Review all system activities and changes'
        };

        document.getElementById('pageTitle').textContent = titles[sectionName] || 'Dashboard Overview';
        document.getElementById('pageSubtitle').textContent = subtitles[sectionName] || 'Welcome back';

        if (sectionName === 'schools') {
            filterSchools('all'); // Default tab
        } else if (sectionName === 'subscriptions') {
            loadSubscriptionData(); // Load subscription data
        }
    }

    function filterSchools(status = 'all') {
        // Update tab styling
        updateTabStyling(status);

        // Determine the correct endpoint based on status
        let endpoint = '/admin/schools/all';
        if (status === 'active') {
            endpoint = '/admin/schools/active';
        } else if (status === 'inactive') {
            endpoint = '/admin/schools/pending';
        }

        const tbody = document.querySelector('#schools-tbody');
        tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-8 text-center text-gray-500"><i class="fas fa-spinner fa-spin mr-2"></i>Loading schools...</td></tr>';

        fetch(endpoint)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    tbody.innerHTML = '';

                    if (data.schools.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">No schools found.</td></tr>';
                        return;
                    }

                    data.schools.forEach(school => {
                        const row = document.createElement('tr');
                        row.className = 'hover:bg-gray-50';

                        const statusBadge = getStatusBadge(school.status);
                        const actionButtons = getActionButtons(school);

                        row.innerHTML = `
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">${escapeHtml(school.name)}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">${escapeHtml(school.email)}</td>
                            <td class="px-6 py-4 text-gray-600">${escapeHtml(school.phone || 'N/A')}</td>
                            <td class="px-6 py-4">
                                <div class="max-w-xs truncate text-gray-600" title="${escapeHtml(school.address)}">
                                    ${escapeHtml(school.address || 'N/A')}
                                </div>
                            </td>
                            <td class="px-6 py-4">${statusBadge}</td>
                            <td class="px-6 py-4 text-gray-600">${new Date(school.created_at).toLocaleDateString()}</td>
                            <td class="px-6 py-4">${actionButtons}</td>
                        `;
                        tbody.appendChild(row);
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-8 text-center text-red-500">Error loading schools: ' + (data.message || 'Unknown error') + '</td></tr>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-8 text-center text-red-500">Network error occurred. Please try again.</td></tr>';
            });
    }

    // Helper functions for school management
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function getStatusBadge(status) {
        const badges = {
            'active': '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>',
            'inactive': '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>',
            'rejected': '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Rejected</span>'
        };
        return badges[status] || '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Unknown</span>';
    }

    function getActionButtons(school) {
        let buttons = '';

        if (school.status === 'inactive') {
            buttons += `
                <button onclick="approveSchool(${school.id})" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 mr-2">
                    <i class="fas fa-check mr-1"></i>Approve
                </button>
                <button onclick="rejectSchool(${school.id})" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700 mr-2">
                    <i class="fas fa-times mr-1"></i>Reject
                </button>
            `;
        }

        buttons += `
            <button onclick="viewSchoolDetails(${school.id})" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                <i class="fas fa-eye mr-1"></i>View
            </button>
        `;

        return '<div class="flex space-x-1">' + buttons + '</div>';
    }

    function updateTabStyling(activeStatus) {
        // Reset all tab buttons
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.className = 'px-4 py-1 rounded-lg border text-gray-600 hover:bg-gray-50 tab-button';
        });

        // Set active tab styling
        const tabMap = {
            'all': 'border-indigo-600 text-indigo-600 bg-indigo-50',
            'inactive': 'border-yellow-600 text-yellow-600 bg-yellow-50',
            'active': 'border-green-600 text-green-600 bg-green-50'
        };

        const activeTab = document.querySelector(`[onclick="showSchoolTab('${activeStatus === 'inactive' ? 'pending' : activeStatus}')"]`);
        if (activeTab) {
            activeTab.className = `px-4 py-1 rounded-lg border ${tabMap[activeStatus]} tab-button`;
        }
    }

    function showSchoolTab(tabName) {
        if (tabName === 'pending') {
            filterSchools('inactive');
        } else if (tabName === 'active') {
            filterSchools('active');
        } else {
            filterSchools('all');
        }
    }

    function approveSchool(id) {
        if (confirm('Are you sure you want to approve this school?')) {
            fetch(`/admin/schools/approve/${id}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("School approved successfully!");
                    filterSchools('all');
                } else {
                    alert(data.message || 'Failed to approve school');
                }
            })
            .catch(error => {
                alert(error.message || 'Network error occurred');
            });
        }
    }

    function rejectSchool(id) {
        const reason = prompt('Please enter reason for rejection:');
        if (reason) {
            fetch(`/admin/schools/reject/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ reason: reason })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("School rejected successfully!");
                    filterSchools('all');
                } else {
                    alert(data.message || 'Failed to reject school');
                }
            })
            .catch(error => {
                alert(error.message || 'Network error occurred');
            });
        }
    }
    

    // Subscription Management Functions
    let subscriptionData = [];
    let filteredSubscriptionData = [];

    function loadSubscriptionData() {
        console.log('Loading subscription data...');

        // Show loading state
        document.getElementById('subscriptions-loading').classList.remove('hidden');
        document.getElementById('subscriptions-content').classList.add('hidden');

        fetch('/superadmin/getSubscriptionData', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Subscription data received:', data);
            if (data.success) {
                subscriptionData = data.subscriptions;
                filteredSubscriptionData = [...subscriptionData];
                updateSubscriptionStats(data.stats);
                displaySubscriptions(filteredSubscriptionData);

                // Hide loading, show content
                document.getElementById('subscriptions-loading').classList.add('hidden');
                document.getElementById('subscriptions-content').classList.remove('hidden');

                console.log('Subscription data loaded successfully');
            } else {
                console.error('API Error:', data.message);
                showSubscriptionError();
            }
        })
        .catch(error => {
            console.error('Error loading subscription data:', error);
            showSubscriptionError();
        });
    }

    function updateSubscriptionStats(stats) {
        document.getElementById('active-count').textContent = stats.active || 0;
        document.getElementById('trial-count').textContent = stats.trial || 0;
        document.getElementById('expired-count').textContent = (stats.expired || 0) + (stats.pending || 0);
        document.getElementById('total-revenue').textContent = '₹' + (parseFloat(stats.total_revenue || 0).toLocaleString('en-IN'));

        // Update the expired card to show pending payments
        const expiredCard = document.querySelector('.bg-red-50');
        if (expiredCard && stats.pending > 0) {
            const expiredTitle = expiredCard.querySelector('h3');
            const expiredIcon = expiredCard.querySelector('i');
            if (expiredTitle) expiredTitle.textContent = 'Pending Payments';
            if (expiredIcon) {
                expiredIcon.className = 'fas fa-clock text-orange-600';
                expiredCard.className = expiredCard.className.replace('bg-red-50', 'bg-orange-50');
            }
        }
    }

    function displaySubscriptions(subscriptions) {
        const tbody = document.getElementById('subscriptions-tbody');
        const emptyState = document.getElementById('subscriptions-empty');

        if (!subscriptions || subscriptions.length === 0) {
            tbody.innerHTML = '';
            emptyState.classList.remove('hidden');
            return;
        }

        emptyState.classList.add('hidden');

        tbody.innerHTML = subscriptions.map(subscription => `
            <tr class="hover:bg-gray-50 transition-colors duration-150">
                <td class="px-6 py-4">
                    <div class="flex flex-col">
                        <div class="font-semibold text-gray-900">${escapeHtml(subscription.school_name)}</div>
                        <div class="text-sm text-gray-500">${escapeHtml(subscription.school_email)}</div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center space-x-2">
                        <span class="inline-flex px-3 py-1 text-sm font-medium rounded-full ${getPlanBadgeClass(subscription.plan_name)}">
                            ${escapeHtml(subscription.plan_name)}
                        </span>
                        <span class="text-xs text-gray-500">${subscription.billing_cycle}</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    ${getSubscriptionStatusBadge(subscription.actual_status || subscription.status)}
                </td>
                <td class="px-6 py-4">
                    <div class="text-sm text-gray-900">
                        ${subscription.expires_at ? formatDate(subscription.expires_at) : 'N/A'}
                    </div>
                    ${subscription.trial_ends_at ? `<div class="text-xs text-yellow-600">Trial ends: ${formatDate(subscription.trial_ends_at)}</div>` : ''}
                </td>
                <td class="px-6 py-4">
                    <div class="font-semibold text-gray-900">₹${parseFloat(subscription.amount).toLocaleString('en-IN')}</div>
                    <div class="text-xs text-gray-500">per ${subscription.billing_cycle.replace('ly', '')}</div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex space-x-2">
                        <button onclick="viewSubscriptionDetails(${subscription.id})"
                                class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                            <i class="fas fa-eye mr-1"></i>View
                        </button>
                        <button onclick="manageSubscription(${subscription.id})"
                                class="text-green-600 hover:text-green-800 text-sm font-medium">
                            <i class="fas fa-cog mr-1"></i>Manage
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    function getPlanBadgeClass(planName) {
        switch (planName?.toLowerCase()) {
            case 'free trial':
                return 'bg-yellow-100 text-yellow-800 border border-yellow-200';
            case 'professional':
                return 'bg-blue-100 text-blue-800 border border-blue-200';
            default:
                return 'bg-gray-100 text-gray-800 border border-gray-200';
        }
    }

    function getSubscriptionStatusBadge(status) {
        const badges = {
            'active': '<span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800 border border-green-200"><i class="fas fa-check-circle mr-1"></i>Active</span>',
            'trial': '<span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200"><i class="fas fa-clock mr-1"></i>Trial</span>',
            'pending': '<span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-orange-100 text-orange-800 border border-orange-200"><i class="fas fa-hourglass-half mr-1"></i>Pending Payment</span>',
            'expired': '<span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800 border border-red-200"><i class="fas fa-times-circle mr-1"></i>Expired</span>',
            'cancelled': '<span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800 border border-gray-200"><i class="fas fa-ban mr-1"></i>Cancelled</span>',
            'suspended': '<span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-orange-100 text-orange-800 border border-orange-200"><i class="fas fa-pause-circle mr-1"></i>Suspended</span>'
        };
        return badges[status] || '<span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800 border border-gray-200"><i class="fas fa-question-circle mr-1"></i>Unknown</span>';
    }

    function showSubscriptionError() {
        document.getElementById('subscriptions-loading').classList.add('hidden');
        document.getElementById('subscriptions-content').classList.add('hidden');
        // You can add an error state here if needed
    }

    function refreshSubscriptionData() {
        loadSubscriptionData();
    }

    function exportSubscriptionData() {
        // Implement export functionality
        alert('Export functionality will be implemented soon!');
    }

    function viewSubscriptionDetails(subscriptionId) {
        // Implement view details functionality
        alert(`View details for subscription ID: ${subscriptionId}`);
    }

    function manageSubscription(subscriptionId) {
        // Implement manage subscription functionality
        alert(`Manage subscription ID: ${subscriptionId}`);
    }

    // Search and filter functionality
    function setupSubscriptionFilters() {
        const searchInput = document.getElementById('subscription-search');
        const statusFilter = document.getElementById('status-filter');
        const planFilter = document.getElementById('plan-filter');

        function applyFilters() {
            let filtered = [...subscriptionData];

            const searchTerm = searchInput?.value.toLowerCase() || '';
            const statusValue = statusFilter?.value || '';
            const planValue = planFilter?.value || '';

            if (searchTerm) {
                filtered = filtered.filter(sub =>
                    sub.school_name.toLowerCase().includes(searchTerm) ||
                    sub.school_email.toLowerCase().includes(searchTerm) ||
                    sub.plan_name.toLowerCase().includes(searchTerm) ||
                    (sub.actual_status || sub.status).toLowerCase().includes(searchTerm)
                );
            }

            if (statusValue) {
                filtered = filtered.filter(sub => (sub.actual_status || sub.status) === statusValue);
            }

            if (planValue) {
                filtered = filtered.filter(sub => sub.plan_name === planValue);
            }

            filteredSubscriptionData = filtered;
            displaySubscriptions(filteredSubscriptionData);
        }

        searchInput?.addEventListener('input', applyFilters);
        statusFilter?.addEventListener('change', applyFilters);
        planFilter?.addEventListener('change', applyFilters);
    }

    document.addEventListener('DOMContentLoaded', function() {
        showSection('dashboard');
        setupSubscriptionFilters();
    });

    // Enhanced search functionality
    document.getElementById('school-search')?.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase().trim();
        const rows = document.querySelectorAll('#schools-tbody tr');

        if (!searchTerm) {
            // Show all rows if search is empty
            rows.forEach(row => {
                row.style.display = '';
            });
            return;
        }

        rows.forEach(row => {
            // Skip loading/error rows
            if (row.cells.length < 7) {
                return;
            }

            // Search in school name, email, phone, and address
            const schoolName = row.cells[0].textContent.toLowerCase();
            const email = row.cells[1].textContent.toLowerCase();
            const phone = row.cells[2].textContent.toLowerCase();
            const address = row.cells[3].textContent.toLowerCase();

            const isMatch = schoolName.includes(searchTerm) ||
                           email.includes(searchTerm) ||
                           phone.includes(searchTerm) ||
                           address.includes(searchTerm);

            row.style.display = isMatch ? '' : 'none';
        });
    });

      function viewSchoolDetails(schoolId) {
        openViewSchoolModal(schoolId);
    }

    // Add School Modal Functions
    function openAddSchoolModal() {
        document.getElementById('addSchoolModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        // Clear form
        document.getElementById('addSchoolForm').reset();
        document.getElementById('addSchoolMessages').classList.add('hidden');
    }

    function closeAddSchoolModal() {
        document.getElementById('addSchoolModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
        // Clear form and messages
        document.getElementById('addSchoolForm').reset();
        document.getElementById('addSchoolMessages').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('addSchoolModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeAddSchoolModal();
        }
    });

    // Close modal button
    document.getElementById('closeAddSchoolModal')?.addEventListener('click', closeAddSchoolModal);

    // Handle Add School Form Submission
    document.getElementById('addSchoolForm')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;

        // Validate passwords match
        if (formData.get('password') !== formData.get('confirm_password')) {
            showAddSchoolMessage('Passwords do not match!', 'error');
            return;
        }

        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Adding School...';

        // Clear previous messages
        document.getElementById('addSchoolMessages').classList.add('hidden');

        fetch('<?= site_url('school/register') ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(data => {
            // Check if the response indicates success
            if (data.includes('success') || data.includes('Registration successful')) {
                showAddSchoolMessage('School added successfully!', 'success');
                setTimeout(() => {
                    closeAddSchoolModal();
                    // Refresh the schools list
                    filterSchools('all');
                }, 2000);
            } else if (data.includes('already registered') || data.includes('Duplicate entry')) {
                showAddSchoolMessage('Email address is already registered!', 'error');
            } else if (data.includes('error') || data.includes('failed')) {
                showAddSchoolMessage('Failed to add school. Please check all fields and try again.', 'error');
            } else {
                showAddSchoolMessage('School added successfully!', 'success');
                setTimeout(() => {
                    closeAddSchoolModal();
                    filterSchools('all');
                }, 2000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAddSchoolMessage('Network error occurred. Please try again.', 'error');
        })
        .finally(() => {
            // Reset button state
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    });

    function showAddSchoolMessage(message, type) {
        const messagesDiv = document.getElementById('addSchoolMessages');
        const alertClass = type === 'error' ? 'bg-red-100 text-red-800 border-red-200' : 'bg-green-100 text-green-800 border-green-200';
        messagesDiv.innerHTML = `
            <div class="p-3 rounded border ${alertClass}">
                ${message}
            </div>
        `;
        messagesDiv.classList.remove('hidden');
    }

    // Add User Modal Functions
    function openAddUserModal() {
        document.getElementById('addUserModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        // Clear form and errors
        document.getElementById('addUserForm').reset();
        clearAllErrors();
        document.getElementById('addUserMessages').classList.add('hidden');
    }

    function closeAddUserModal() {
        document.getElementById('addUserModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
        // Clear form and errors
        document.getElementById('addUserForm').reset();
        clearAllErrors();
        document.getElementById('addUserMessages').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('addUserModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeAddUserModal();
        }
    });

    // Close modal button
    document.getElementById('closeAddUserModal')?.addEventListener('click', closeAddUserModal);

    // Real-time validation for Add User form
    document.addEventListener('DOMContentLoaded', function() {
        const addUserForm = document.getElementById('addUserForm');
        if (addUserForm) {
            // Email validation
            const emailInput = addUserForm.querySelector('[name="email"]');
            emailInput?.addEventListener('blur', function() {
                const email = this.value.trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (email && !emailRegex.test(email)) {
                    showFieldError('email', 'Please enter a valid email address');
                } else if (email) {
                    clearFieldError('email');
                }
            });

            // Name validation
            const nameInput = addUserForm.querySelector('[name="name"]');
            nameInput?.addEventListener('blur', function() {
                const name = this.value.trim();
                if (name && name.length < 3) {
                    showFieldError('name', 'Name must be at least 3 characters long');
                } else if (name) {
                    clearFieldError('name');
                }
            });

            // Phone validation
            const phoneInput = addUserForm.querySelector('[name="phone"]');
            phoneInput?.addEventListener('blur', function() {
                const phone = this.value.trim();
                if (phone && phone.length < 10) {
                    showFieldError('phone', 'Phone number must be at least 10 characters');
                } else if (phone) {
                    clearFieldError('phone');
                }
            });

            // Password validation
            const passwordInput = addUserForm.querySelector('[name="password"]');
            passwordInput?.addEventListener('blur', function() {
                const password = this.value;
                if (password && password.length < 8) {
                    showFieldError('password', 'Password must be at least 8 characters long');
                } else if (password) {
                    clearFieldError('password');
                }
            });

            // Confirm password validation
            const confirmPasswordInput = addUserForm.querySelector('[name="confirm_password"]');
            confirmPasswordInput?.addEventListener('blur', function() {
                const password = passwordInput?.value;
                const confirmPassword = this.value;
                if (confirmPassword && password !== confirmPassword) {
                    showFieldError('confirm_password', 'Passwords do not match');
                } else if (confirmPassword) {
                    clearFieldError('confirm_password');
                }
            });

            // Address validation
            const addressInput = addUserForm.querySelector('[name="address"]');
            addressInput?.addEventListener('blur', function() {
                const address = this.value.trim();
                if (address && address.length < 10) {
                    showFieldError('address', 'Address must be at least 10 characters long');
                } else if (address) {
                    clearFieldError('address');
                }
            });
        }
    });

    // Clear error for specific field
    function clearFieldError(fieldName) {
        const errorElement = document.getElementById(fieldName + '-error');
        const inputElement = document.querySelector(`[name="${fieldName}"]`);

        if (errorElement) {
            errorElement.classList.add('hidden');
            errorElement.textContent = '';
        }

        if (inputElement) {
            inputElement.classList.remove('border-red-500');
            inputElement.classList.add('border-gray-300');
        }
    }

    // Clear all error messages
    function clearAllErrors() {
        document.querySelectorAll('.error-message').forEach(error => {
            error.classList.add('hidden');
            error.textContent = '';
        });
        // Reset input border colors
        document.querySelectorAll('#addUserForm input, #addUserForm select, #addUserForm textarea').forEach(input => {
            input.classList.remove('border-red-500');
            input.classList.add('border-gray-300');
        });
    }

    // Show error for specific field
    function showFieldError(fieldName, message) {
        const errorElement = document.getElementById(fieldName + '-error');
        const inputElement = document.querySelector(`[name="${fieldName}"]`);

        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.remove('hidden');
        }

        if (inputElement) {
            inputElement.classList.remove('border-gray-300');
            inputElement.classList.add('border-red-500');
        }
    }

    // Validate form fields
    function validateUserForm(formData) {
        clearAllErrors();
        let isValid = true;

        // Name validation
        if (!formData.get('name') || formData.get('name').trim().length < 3) {
            showFieldError('name', 'Name must be at least 3 characters long');
            isValid = false;
        }

        // Email validation
        const email = formData.get('email');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email || !emailRegex.test(email)) {
            showFieldError('email', 'Please enter a valid email address');
            isValid = false;
        }

        // Phone validation
        const phone = formData.get('phone');
        if (!phone || phone.trim().length < 10) {
            showFieldError('phone', 'Phone number must be at least 10 characters');
            isValid = false;
        }

        // Plan validation
        if (!formData.get('plan_id')) {
            showFieldError('plan_id', 'Please select a user role');
            isValid = false;
        }

        // Address validation
        const address = formData.get('address');
        if (!address || address.trim().length < 10) {
            showFieldError('address', 'Address must be at least 10 characters long');
            isValid = false;
        }

        // Password validation
        const password = formData.get('password');
        if (!password || password.length < 8) {
            showFieldError('password', 'Password must be at least 8 characters long');
            isValid = false;
        }

        // Confirm password validation
        const confirmPassword = formData.get('confirm_password');
        if (password !== confirmPassword) {
            showFieldError('confirm_password', 'Passwords do not match');
            isValid = false;
        }

        return isValid;
    }

    // Handle Add User Form Submission
    document.getElementById('addUserForm')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;

        // Validate form
        if (!validateUserForm(formData)) {
            return;
        }

        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Adding User...';

        // Clear previous messages
        document.getElementById('addUserMessages').classList.add('hidden');

        fetch('<?= site_url('school/register') ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(data => {
            // Parse response for specific errors
            if (data.includes('already registered') || data.includes('Duplicate entry')) {
                showFieldError('email', 'This email address is already registered');
            } else if (data.includes('success') || data.includes('Registration successful')) {
                showAddUserMessage('User added successfully!', 'success');
                setTimeout(() => {
                    closeAddUserModal();
                    // Refresh the page or update user list
                    location.reload();
                }, 2000);
            } else if (data.includes('validation') || data.includes('error')) {
                // Try to parse validation errors from response
                if (data.includes('email')) {
                    showFieldError('email', 'Invalid email format');
                }
                if (data.includes('name')) {
                    showFieldError('name', 'Name is required and must be valid');
                }
                if (data.includes('phone')) {
                    showFieldError('phone', 'Valid phone number is required');
                }
                if (data.includes('address')) {
                    showFieldError('address', 'Address is required');
                }
                if (data.includes('password')) {
                    showFieldError('password', 'Password must be at least 8 characters');
                }
                showAddUserMessage('Please fix the errors below and try again.', 'error');
            } else {
                showAddUserMessage('User added successfully!', 'success');
                setTimeout(() => {
                    closeAddUserModal();
                    location.reload();
                }, 2000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAddUserMessage('Network error occurred. Please try again.', 'error');
        })
        .finally(() => {
            // Reset button state
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    });

    function showAddUserMessage(message, type) {
        const messagesDiv = document.getElementById('addUserMessages');
        const alertClass = type === 'error' ? 'bg-red-100 text-red-800 border-red-200' : 'bg-green-100 text-green-800 border-green-200';
        messagesDiv.innerHTML = `
            <div class="p-3 rounded border ${alertClass}">
                ${message}
            </div>
        `;
        messagesDiv.classList.remove('hidden');
    }

    // View School Details Modal Functions
    let currentSchoolId = null;

    function openViewSchoolModal(schoolId) {
        currentSchoolId = schoolId;
        document.getElementById('viewSchoolModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        // Show loading state
        document.getElementById('schoolDetailsLoading').classList.remove('hidden');
        document.getElementById('schoolDetailsContent').classList.add('hidden');
        document.getElementById('schoolDetailsError').classList.add('hidden');

        // Fetch school details
        fetchSchoolDetails(schoolId);
    }

    function closeViewSchoolModal() {
        document.getElementById('viewSchoolModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
        currentSchoolId = null;
    }

    // Close modal when clicking outside
    document.getElementById('viewSchoolModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeViewSchoolModal();
        }
    });

    // Close modal button
    document.getElementById('closeViewSchoolModal')?.addEventListener('click', closeViewSchoolModal);

    function fetchSchoolDetails(schoolId) {
        // Show loading state
        document.getElementById('schoolDetailsLoading').classList.remove('hidden');
        document.getElementById('schoolDetailsContent').classList.add('hidden');
        document.getElementById('schoolDetailsError').classList.add('hidden');

        // Fetch school details from the dedicated endpoint
        fetch(`/superadmin/getSchoolDetails/${schoolId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success && data.school) {
                displaySchoolDetails(data.school);
            } else {
                console.error('API Error:', data.message);
                showSchoolDetailsError();
            }
        })
        .catch(error => {
            console.error('Error fetching school details:', error);
            showSchoolDetailsError();
        });
    }

    function displaySchoolDetails(school) {
        // Hide loading, show content
        document.getElementById('schoolDetailsLoading').classList.add('hidden');
        document.getElementById('schoolDetailsContent').classList.remove('hidden');
        document.getElementById('schoolDetailsError').classList.add('hidden');

        // Populate school details with enhanced data handling
        document.getElementById('school-name').textContent = school.name || 'Not Available';
        document.getElementById('school-email').textContent = school.email || 'Not Available';
        document.getElementById('school-phone').textContent = school.phone || 'Not Available';
        document.getElementById('school-address').textContent = school.address || 'Not Available';

        // Handle plan information
        const planText = getPlanName(school.plan_id);
        document.getElementById('school-plan').textContent = planText;

        // Format and display dates
        document.getElementById('school-created').textContent = formatDate(school.created_at);
        document.getElementById('school-updated').textContent = formatDate(school.updated_at);

        // Set status badge with enhanced styling
        const statusElement = document.getElementById('school-status');
        const statusBadge = getEnhancedStatusBadge(school.status);
        statusElement.outerHTML = '<span id="school-status">' + statusBadge + '</span>';

        // Show/hide rejection reason with enhanced styling
        const rejectionContainer = document.getElementById('rejection-reason-container');
        const rejectionReason = document.getElementById('school-rejection-reason');
        if (school.rejection_reason && school.rejection_reason.trim() !== '') {
            rejectionReason.textContent = school.rejection_reason;
            rejectionContainer.classList.remove('hidden');
        } else {
            rejectionContainer.classList.add('hidden');
        }

        // Show/hide action buttons based on status
        const approveBtn = document.getElementById('approve-school-btn');
        const rejectBtn = document.getElementById('reject-school-btn');

        if (school.status === 'inactive') {
            approveBtn.classList.remove('hidden');
            rejectBtn.classList.remove('hidden');
        } else {
            approveBtn.classList.add('hidden');
            rejectBtn.classList.add('hidden');
        }
    }

    function showSchoolDetailsError() {
        document.getElementById('schoolDetailsLoading').classList.add('hidden');
        document.getElementById('schoolDetailsContent').classList.add('hidden');
        document.getElementById('schoolDetailsError').classList.remove('hidden');
    }

    function getPlanName(planId) {
        const plans = {
            '1': 'Free Trial (30 days)',
            '2': 'Professional (₹2,999/month)'
        };
        return plans[planId] || (planId ? `Plan ${planId}` : 'Not Assigned');
    }

    function formatDate(dateString) {
        if (!dateString || dateString === 'N/A' || dateString === null) return 'Not Available';
        try {
            const date = new Date(dateString);
            if (isNaN(date.getTime())) return 'Invalid Date';

            return date.toLocaleDateString('en-IN', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });
        } catch (e) {
            return 'Invalid Date';
        }
    }

    function getEnhancedStatusBadge(status) {
        const badges = {
            'active': '<span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800 border border-green-200"><i class="fas fa-check-circle mr-1"></i>Active</span>',
            'inactive': '<span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200"><i class="fas fa-clock mr-1"></i>Pending Approval</span>',
            'rejected': '<span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800 border border-red-200"><i class="fas fa-times-circle mr-1"></i>Rejected</span>'
        };
        return badges[status] || '<span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800 border border-gray-200"><i class="fas fa-question-circle mr-1"></i>Unknown</span>';
    }

    function approveSchoolFromModal() {
        if (currentSchoolId && confirm('Are you sure you want to approve this school?')) {
            approveSchool(currentSchoolId);
            closeViewSchoolModal();
        }
    }

    function rejectSchoolFromModal() {
        if (currentSchoolId) {
            rejectSchool(currentSchoolId);
            closeViewSchoolModal();
        }
    }
</script>

<!-- Flash Messages -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>



</body>
</html>
