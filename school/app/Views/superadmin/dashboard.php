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
            <a href="<?= base_url('logout') ?>" class="mt-3 w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition duration-200 inline-block text-center">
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
                            <button onclick="window.location.href='<?= base_url('register') ?>'"
                                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition duration-200">
                                <i class="fa fa-plus mr-2"></i>Add New School
                            </button>
                        </div>
                    </div>

                    <!-- Pending Schools Table -->
                    <div id="pending-schools-table" class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 font-semibold uppercase">School Name</th>
                                    <th class="px-6 py-4 font-semibold uppercase">Email</th>
                                    <th class="px-6 py-4 font-semibold uppercase">Phone</th>
                                    <th class="px-6 py-4 font-semibold uppercase">Address</th>
                                    <th class="px-6 py-4 font-semibold uppercase">Registered At</th>
                                    <th class="px-6 py-4 font-semibold uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($pendingSchools as $school): ?>
                                    <tr>
                                        <td class="px-6 py-3">
                                            <div>
                                                <p class="font-medium uppercase"><?= esc($school['name']) ?></p>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4"><?= esc($school['email']) ?></td>
                                        <td class="px-6 py-4"><?= esc($school['phone']) ?></td>
                                        <td class="px-6 py-4">
                                            <div class="max-w-xs truncate font-medium uppercase" title="<?= esc($school['address']) ?>">
                                                <?= esc($school['address']) ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <?= date('M d, Y', strtotime($school['created_at'])) ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex space-x-2">
                                                <button onclick="approveSchool(<?= $school['id'] ?>)"
                                                    class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                                                    <i class="fas fa-check mr-1"></i>Approve
                                                </button>
                                                <button onclick="rejectSchool(<?= $school['id'] ?>)"
                                                    class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                                    <i class="fas fa-times mr-1"></i>Reject
                                                </button>
                                                <button onclick="window.location.href='<?= site_url('superadmin/school/' . $school['id'] . '/details') ?>'"
                                                class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                                                <i class="fas fa-eye mr-1"></i>View
                                                </button>

                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
          <!-- Users Management Section -->
            <div id="users-section" class="section hidden">
                <div class="bg-white rounded-xl shadow-md">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold">User Management</h3>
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

            <!-- Subscriptions Section -->
            <div id="subscriptions-section" class="section hidden">
                <div class="grid lg:grid-cols-3 gap-6 mb-6">
                    <div class="bg-white p-6 rounded-xl shadow-md">
                        <h4 class="font-semibold text-gray-800 mb-2">Active Subscriptions</h4>
                        <p class="text-3xl font-bold text-green-600">189</p>
                        <p class="text-sm text-gray-600">$9,261/month revenue</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-md">
                        <h4 class="font-semibold text-gray-800 mb-2">Trial Users</h4>
                        <p class="text-3xl font-bold text-yellow-600">43</p>
                        <p class="text-sm text-gray-600">15 expiring this week</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-md">
                        <h4 class="font-semibold text-gray-800 mb-2">Expired/Suspended</h4>
                        <p class="text-3xl font-bold text-red-600">15</p>
                        <p class="text-sm text-gray-600">Requires attention</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold">Subscription Details</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">School
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Plan
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Next
                                        Billing</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Revenue
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="px-6 py-4">Springfield High School</td>
                                    <td class="px-6 py-4">Professional</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="status-active px-2 py-1 rounded-full text-xs font-medium">Active</span>
                                    </td>
                                    <td class="px-6 py-4">Dec 15, 2024</td>
                                    <td class="px-6 py-4">$49/month</td>
                                    <td class="px-6 py-4">
                                        <button class="text-indigo-600 hover:text-indigo-800">Manage</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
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
        }
    }

    function filterSchools(status = 'all') {
        fetch('/admin/schools/all')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const tbody = document.querySelector('#schools-section tbody');
                    tbody.innerHTML = '';
                    data.schools
                        .filter(school => status === 'all' || school.status === status)
                        .forEach(school => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${school.name}</td>
                                <td>${school.email}</td>
                                <td>${school.phone}</td>
                                <td>${school.address}</td>
                                <td>${new Date(school.created_at).toLocaleDateString()}</td>
                                <td class="space-x-2">
                                    ${school.status === 'inactive' ? `
                                        <button onclick="approveSchool(${school.id})" class="bg-green-600 text-white px-2 py-1 rounded hover:bg-green-700">Approve</button>
                                        <button onclick="rejectSchool(${school.id})" class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">Reject</button>
                                    ` : ''}
                                    <button onclick="viewSchoolDetails(${school.id})" class="bg-blue-600 text-white px-2 py-1 rounded hover:bg-blue-700">View</button>
                                </td>
                            `;
                            tbody.appendChild(row);
                        });
                }
            });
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
    

    document.addEventListener('DOMContentLoaded', function() {
        showSection('dashboard');
    });

    document.getElementById('school-search')?.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        document.querySelectorAll('#schools-section tbody tr').forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

      function viewSchoolDetails(schoolId) {
        window.location.href = `/superadmin/school/${schoolId}/details`;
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
        }
    }

    function filterSchools(status = 'all') {
        fetch('/admin/schools/all')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const tbody = document.querySelector('#schools-section tbody');
                    tbody.innerHTML = '';
                    data.schools
                        .filter(school => status === 'all' || school.status === status)
                        .forEach(school => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${school.name}</td>
                                <td>${school.email}</td>
                                <td>${school.phone}</td>
                                <td>${school.address}</td>
                                <td>${new Date(school.created_at).toLocaleDateString()}</td>
                                <td class="space-x-2">
                                    ${school.status === 'inactive' ? `
                                        <button onclick="approveSchool(${school.id})" class="bg-green-600 text-white px-2 py-1 rounded hover:bg-green-700">Approve</button>
                                        <button onclick="rejectSchool(${school.id})" class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">Reject</button>
                                    ` : ''}
                                    <button onclick="viewSchoolDetails(${school.id})" class="bg-blue-600 text-white px-2 py-1 rounded hover:bg-blue-700">View</button>
                                </td>
                            `;
                            tbody.appendChild(row);
                        });
                }
            });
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

    document.addEventListener('DOMContentLoaded', function() {
        showSection('dashboard');
    });

    document.getElementById('school-search')?.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        document.querySelectorAll('#schools-section tbody tr').forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

       function viewSchoolDetails(schoolId) {
        window.location.href = `/superadmin/school/${schoolId}/details`;
    }
</script>

</body>
</html>
