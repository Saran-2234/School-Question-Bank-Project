<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title>Staff Dashboard - <?= esc($school['name']) ?></title>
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
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .stats-card { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stats-card-2 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stats-card-3 { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .stats-card-4 { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .nav-item { transition: all 0.3s ease; }
        .nav-item:hover { background: linear-gradient(90deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%); }
        .nav-item.active { background: linear-gradient(90deg, rgba(16, 185, 129, 0.15) 0%, rgba(16, 185, 129, 0.05) 100%); border-right: 4px solid #10b981; }
        .animate-fade-in { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .notification-badge { animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.1); } }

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

        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-approved {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-rejected {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .status-draft {
            background-color: #e5e7eb;
            color: #374151;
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

        .question-card {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .question-card:hover {
            border-left-color: #10b981;
            transform: translateX(4px);
        }

        .modal {
            display: none;
        }

        .modal.show {
            display: flex;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Enhanced Sidebar -->
    <div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-xl sidebar-transition flex flex-col">
        <!-- Staff Header -->
        <div class="gradient-bg h-20 flex items-center justify-center relative flex-shrink-0 py-3">
            <div class="absolute inset-0 bg-black opacity-10"></div>
            <div class="relative text-center px-4 w-full">
                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-1">
                    <i class="fas fa-user-tie text-white text-lg"></i>
                </div>
                <h1 class="text-white text-sm font-bold leading-none"><?= esc($user['name']) ?></h1>
                <p class="text-white text-xs opacity-90 leading-none">Staff Portal</p>
            </div>
        </div>
        <!-- Navigation Menu -->
        <nav class="mt-6 px-3 flex-grow overflow-y-auto">
            <div class="space-y-1">
                <a href="#" onclick="showSection('dashboard')"
                    class="nav-item active flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-tachometer-alt text-green-600 text-sm"></i>
                    </div>
                    <span>Dashboard</span>
                </a>
                <a href="#" onclick="showSection('questions')"
                    class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-question-circle text-blue-600 text-sm"></i>
                    </div>
                    <span>My Questions</span>
                </a>
                <a href="#" onclick="showSection('create-question')"
                    class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium">
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-plus-circle text-purple-600 text-sm"></i>
                    </div>
                    <span>Create Question</span>
                </a>
                <a href="#" onclick="showSection('question-papers')"
                    class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium">
                    <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-file-alt text-orange-600 text-sm"></i>
                    </div>
                    <span>Question Papers</span>
                </a>

                <a href="#" onclick="showSection('subjects')"
                    class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium">
                    <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-book text-indigo-600 text-sm"></i>
                    </div>
                    <span>Subjects</span>
                </a>
                <a href="#" onclick="showSection('reports')"
                    class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium">
                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-chart-bar text-yellow-600 text-sm"></i>
                    </div>
                    <span>Reports</span>
                </a>
                <a href="#" onclick="showSection('profile')"
                    class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium">
                    <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-user text-pink-600 text-sm"></i>
                    </div>
                    <span>Profile</span>
                </a>
            </div>
        </nav>

        <!-- Logout Button at Bottom -->
        <div class="px-3 pb-4">
            <a href="<?= site_url('staff/logout') ?>" class="nav-item flex items-center px-4 py-3 text-red-600 rounded-lg font-medium hover:bg-red-50 transition-colors">
                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-sign-out-alt text-red-600 text-sm"></i>
                </div>
                <span>Logout</span>
            </a>
        </div>

        <!-- User Profile Section -->
        <div class="p-4 border-t border-gray-200 flex-shrink-0">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 gradient-bg rounded-full flex items-center justify-center">
                    <span class="text-white font-bold text-sm"><?= strtoupper(substr($user['name'], 0, 2)) ?></span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate"><?= esc($user['name']) ?></p>
                    <p class="text-xs text-gray-500 truncate"><?= esc($user['designation'] ?? 'Staff Member') ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="ml-64 min-h-screen">
        <!-- Enhanced Header -->
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30">
            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center">
                    <button class="lg:hidden text-gray-600 hover:text-gray-900 p-2 rounded-lg hover:bg-gray-100" onclick="toggleSidebar()">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <div class="ml-4">
                        <h2 id="pageTitle" class="text-2xl font-bold text-gray-800">Staff Dashboard</h2>
                        <p id="pageSubtitle" class="text-sm text-gray-600 mt-1">Welcome back, <?= esc($user['name']) ?>!</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <button id="notificationBtn" class="p-2 text-gray-400 hover:text-gray-600 relative rounded-lg hover:bg-gray-100 transition-colors" onclick="toggleNotifications()">
                            <i class="fas fa-bell text-xl"></i>
                            <span id="notification-count" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center notification-badge" style="display: none;">0</span>
                        </button>

                        <!-- Notification Dropdown -->
                        <div id="notifications-dropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50" style="display: none;">
                            <div class="p-4 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800">Notifications</h3>
                            </div>
                            <div id="notifications-list" class="max-h-96 overflow-y-auto">
                                <div class="p-4 text-center text-gray-500">
                                    <i class="fas fa-bell-slash text-2xl mb-2"></i>
                                    <p>No new notifications</p>
                                </div>
                            </div>
                            <div class="p-3 border-t border-gray-200 text-center">
                                <button onclick="markAllAsRead()" class="text-blue-600 hover:text-blue-800 text-sm">Mark all as read</button>
                            </div>
                        </div>
                    </div>

                    <!-- User Menu -->
                    <div class="relative">
                        <button id="userMenuBtn" class="flex items-center space-x-3 hover:bg-gray-50 px-3 py-2 rounded-lg transition-colors" onclick="toggleUserMenu()">
                            <div class="w-8 h-8 gradient-bg rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-medium"><?= strtoupper(substr($user['name'], 0, 2)) ?></span>
                            </div>
                            <div class="hidden md:block text-left">
                                <p class="text-gray-700 font-medium text-sm"><?= esc($user['name']) ?></p>
                                <p class="text-gray-500 text-xs"><?= esc($user['designation'] ?? 'Staff Member') ?></p>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
                        </button>

                        <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 z-50 border border-gray-200">
                            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors" onclick="showSection('profile'); toggleUserMenu();">
                                <i class="fas fa-user mr-3 text-gray-400"></i>Profile Settings
                            </a>

                            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors" onclick="showSection('reports'); toggleUserMenu();">
                                <i class="fas fa-chart-bar mr-3 text-gray-400"></i>My Reports
                            </a>

                            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">
                                <i class="fas fa-question-circle mr-3 text-gray-400"></i>Help & Support
                            </a>

                            <div class="border-t border-gray-200 my-2"></div>

                            <a href="<?= site_url('staff/logout') ?>" class="block px-4 py-2 text-red-600 hover:bg-red-50 transition-colors">
                                <i class="fas fa-sign-out-alt mr-3 text-red-400"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <main class="p-6">
            <!-- Flash Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-6 border border-green-200">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <?= session()->getFlashdata('success') ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-100 text-red-800 px-4 py-3 rounded-lg mb-6 border border-red-200">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?= session()->getFlashdata('error') ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Dashboard Section -->
            <div id="dashboard-section" class="section active">
                <!-- Welcome Banner -->
                <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl shadow-lg p-8 mb-8 text-white relative overflow-hidden min-h-[120px]">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white bg-opacity-10 rounded-full -mr-16 -mt-16"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-white bg-opacity-5 rounded-full -ml-12 -mb-12"></div>
                    <div class="relative h-full flex items-center">
                        <div class="flex items-center justify-between gap-6 w-full">
                            <div class="flex-1 min-w-0 pr-4">
                                <h1 class="text-2xl font-bold text-white mb-3">Welcome back, Admin!</h1>
                                <p class="text-purple-100 text-sm leading-relaxed">Here's what's happening at</p>
                                <p class="text-white text-sm font-medium leading-relaxed"><?= esc($school['name'] ?? 'Government Model Higher secondary school') ?> today</p>
                            </div>
                            <div class="hidden md:block flex-shrink-0">
                                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-graduation-cap text-white text-2xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 animate-fade-in">
                    <div class="stats-card card-hover p-6 rounded-xl shadow-lg text-white relative overflow-hidden cursor-pointer transition-transform duration-200 hover:scale-105" onclick="showSection('questions')">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-white bg-opacity-10 rounded-full -mr-10 -mt-10"></div>
                        <div class="relative">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-white text-opacity-80 text-sm">Questions Created</p>
                                    <p class="text-3xl font-bold text-white"><?= $stats['total_questions'] ?? $stats['questions_created'] ?? 0 ?></p>
                                    <p class="text-white text-opacity-90 text-sm mt-1">
                                        <i class="fa fa-arrow-up mr-1"></i>Questions created
                                    </p>
                                </div>
                                <div class="bg-white bg-opacity-20 p-3 rounded-full">
                                    <i class="fas fa-question-circle text-2xl text-white"></i>
                                </div>
                            </div>
                            <div class="mt-3 text-white text-opacity-70 text-xs">
                                <i class="fas fa-mouse-pointer mr-1"></i>Click to view questions
                            </div>
                        </div>
                    </div>
                    <div class="stats-card-2 card-hover p-6 rounded-xl shadow-lg text-white relative overflow-hidden cursor-pointer transition-transform duration-200 hover:scale-105" onclick="showSection('questions')">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-white bg-opacity-10 rounded-full -mr-10 -mt-10"></div>
                        <div class="relative">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-white text-opacity-80 text-sm">Pending Reviews</p>
                                    <p class="text-3xl font-bold text-white"><?= $stats['pending_reviews'] ?? 0 ?></p>
                                    <p class="text-white text-opacity-90 text-sm mt-1">
                                        <i class="fa fa-clock mr-1"></i>Awaiting approval
                                    </p>
                                </div>
                                <div class="bg-white bg-opacity-20 p-3 rounded-full">
                                    <i class="fas fa-clock text-2xl text-white"></i>
                                </div>
                            </div>
                            <div class="mt-3 text-white text-opacity-70 text-xs">
                                <i class="fas fa-mouse-pointer mr-1"></i>Click to view pending
                            </div>
                        </div>
                    </div>
                    <div class="stats-card-3 card-hover p-6 rounded-xl shadow-lg text-white relative overflow-hidden cursor-pointer transition-transform duration-200 hover:scale-105" onclick="showSection('questions')">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-white bg-opacity-10 rounded-full -mr-10 -mt-10"></div>
                        <div class="relative">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-white text-opacity-80 text-sm">Approved Questions</p>
                                    <p class="text-3xl font-bold text-white"><?= $stats['approved_questions'] ?? 0 ?></p>
                                    <p class="text-white text-opacity-90 text-sm mt-1">
                                        <i class="fa fa-check mr-1"></i>Ready for use
                                    </p>
                                </div>
                                <div class="bg-white bg-opacity-20 p-3 rounded-full">
                                    <i class="fas fa-check-circle text-2xl text-white"></i>
                                </div>
                            </div>
                            <div class="mt-3 text-white text-opacity-70 text-xs">
                                <i class="fas fa-mouse-pointer mr-1"></i>Click to view approved
                            </div>
                        </div>
                    </div>
                    <div class="stats-card-4 card-hover p-6 rounded-xl shadow-lg text-white relative overflow-hidden cursor-pointer transition-transform duration-200 hover:scale-105" onclick="showSection('subjects')">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-white bg-opacity-10 rounded-full -mr-10 -mt-10"></div>
                        <div class="relative">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-white text-opacity-80 text-sm">Total Subjects</p>
                                    <p class="text-3xl font-bold text-white"><?= $stats['total_subjects'] ?? 0 ?></p>
                                    <p class="text-white text-opacity-90 text-sm mt-1">
                                        <i class="fa fa-book mr-1"></i>Subjects assigned
                                    </p>
                                </div>
                                <div class="bg-white bg-opacity-20 p-3 rounded-full">
                                    <i class="fas fa-book text-2xl text-white"></i>
                                </div>
                            </div>
                            <div class="mt-3 text-white text-opacity-70 text-xs">
                                <i class="fas fa-mouse-pointer mr-1"></i>Click to view subjects
                            </div>
                        </div>
                    </div>
                </div>

                    <!-- Recent Activity -->
                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200 mb-8">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Recent Activities</h3>
                            <button onclick="loadRecentActivities()" class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-refresh mr-1"></i>Refresh
                            </button>
                        </div>
                        <div id="recent-activities-list">
                            <div class="text-center py-4 text-gray-500">
                                <i class="fas fa-spinner fa-spin mr-2"></i>Loading activities...
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-plus-circle text-green-600 text-2xl"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-800 mb-2">Create Question</h4>
                                <p class="text-sm text-gray-600 mb-4">Add new questions following Tamil Nadu SSLC/HSC format</p>
                                <button onclick="showSection('create-question')" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition duration-200">
                                    Start Creating
                                </button>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-list text-blue-600 text-2xl"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-800 mb-2">My Questions</h4>
                                <p class="text-sm text-gray-600 mb-4">View and manage your created questions</p>
                                <button onclick="showSection('questions')" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                    View Questions
                                </button>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-file-alt text-orange-600 text-2xl"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-800 mb-2">Question Papers</h4>
                                <p class="text-sm text-gray-600 mb-4">Create and manage question papers</p>
                                <button onclick="showSection('question-papers')" class="w-full bg-orange-600 text-white py-2 rounded-lg hover:bg-orange-700 transition duration-200">
                                    Manage Papers
                                </button>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-chart-bar text-purple-600 text-2xl"></i>
                                </div>
                                <h4 class="text-lg font-semibold text-gray-800 mb-2">View Reports</h4>
                                <p class="text-sm text-gray-600 mb-4">Check your question creation statistics</p>
                                <button onclick="showSection('reports')" class="w-full bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700 transition duration-200">
                                    View Reports
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Approved Questions Section -->
                    <div class="mt-8">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-semibold text-gray-800">Recent Approved Questions</h3>
                            <button onclick="showSection('questions'); document.getElementById('filter-status').value='approved'; applyFilters();"
                                    class="text-green-600 hover:text-green-800 text-sm font-medium">
                                <i class="fas fa-arrow-right mr-1"></i>View All Approved
                            </button>
                        </div>

                        <div id="dashboard-approved-questions" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <!-- Approved questions will be loaded here -->
                            <div class="text-center py-8 col-span-full">
                                <i class="fas fa-spinner fa-spin text-gray-400 text-2xl mb-2"></i>
                                <p class="text-gray-500">Loading approved questions...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Question Papers Section -->
                    <div class="mt-8">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-semibold text-gray-800">Recent Question Papers</h3>
                            <button onclick="showSection('question-papers')"
                                    class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                <i class="fas fa-arrow-right mr-1"></i>View All Papers
                            </button>
                        </div>

                        <div id="dashboard-question-papers" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <!-- Question papers will be loaded here -->
                            <div class="text-center py-8 col-span-full">
                                <i class="fas fa-spinner fa-spin text-gray-400 text-2xl mb-2"></i>
                                <p class="text-gray-500">Loading question papers...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Create Question Section (Hidden by default) -->
                <div id="create-question-section" class="section hidden">
                    <!-- Create Question Form -->
                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200 mb-8">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-gray-800">Create New Question - Tamil Nadu SSLC/HSC Format</h3>
                            <button onclick="showSection('dashboard')" class="text-gray-600 hover:text-gray-800">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <form class="space-y-6" id="questionForm">
                            <!-- Standard and Subject Selection -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Standard *</label>
                                    <select id="standard" name="standard" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" required>
                                        <option value="">Select Standard</option>
                                        <option value="1">Standard 1</option>
                                        <option value="2">Standard 2</option>
                                        <option value="3">Standard 3</option>
                                        <option value="4">Standard 4</option>
                                        <option value="5">Standard 5</option>
                                        <option value="6">Standard 6</option>
                                        <option value="7">Standard 7</option>
                                        <option value="8">Standard 8</option>
                                        <option value="9">Standard 9</option>
                                        <option value="10">Standard 10 (SSLC)</option>
                                        <option value="11">Standard 11 (HSC)</option>
                                        <option value="12">Standard 12 (HSC)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                                    <div class="space-y-2">
                                        <select id="subject" name="subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" onchange="toggleCustomSubject()" required>
                                            <option value="">Select Subject</option>
                                            <!-- Options will be populated based on standard selection -->
                                            <option value="custom">Other (Enter Custom Subject)</option>
                                        </select>
                                        <input type="text" id="custom_subject" name="custom_subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 hidden" placeholder="Enter custom subject name">
                                    </div>
                                    <button type="button" onclick="testSubjects()" class="mt-1 text-xs text-blue-600">Test Subjects</button>
                                </div>
                            </div>

                            <!-- Chapter and Topic Selection -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Chapter</label>
                                    <div class="space-y-2">
                                        <select id="chapter" name="chapter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" onchange="toggleCustomChapter()">
                                            <option value="">Select Chapter</option>
                                            <!-- Options will be populated based on subject selection -->
                                            <option value="custom">Other (Enter Custom Chapter)</option>
                                        </select>
                                        <input type="text" id="custom_chapter" name="custom_chapter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 hidden" placeholder="Enter custom chapter name">
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">Select from dropdown or enter custom chapter</p>
                                </div>
                                <!-- Chapter Name field removed as requested -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Topic Name</label>
                                    <input type="text" id="topic_name" name="topic_name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Enter topic name">
                                    <p class="text-xs text-gray-500 mt-1">Specific topic within the chapter</p>
                                </div>
                            </div>

                            <!-- Question Type and Difficulty -->
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Question Type *</label>
                                    <select id="question_type" name="question_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" required>
                                        <option value="">Select Type</option>
                                        <option value="multiple_choice">Multiple Choice (MCQ)</option>
                                        <option value="short_answer">Short Answer (2-3 marks)</option>
                                        <option value="long_answer">Long Answer (5-8 marks)</option>
                                        <option value="essay">Essay Type (10+ marks)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Difficulty *</label>
                                    <select id="difficulty" name="difficulty" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" required>
                                        <option value="">Select Difficulty</option>
                                        <option value="easy">Easy</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="hard">Hard</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Marks *</label>
                                    <input type="number" id="marks" name="marks" min="1" max="20" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Enter marks" required>
                                </div>
                            </div>

                            <!-- Question Text -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Question Text *</label>
                                <textarea id="question_text" name="question_text" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Enter the question text following Tamil Nadu board format..." required></textarea>
                                <p class="text-xs text-gray-500 mt-1">Follow Tamil Nadu SSLC/HSC question paper format and language standards</p>
                            </div>

                            <!-- Multiple Choice Options (shown only for MCQ) -->
                            <div id="mcq-options" class="hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Answer Choices</label>
                                <div class="space-y-3">
                                    <div class="flex items-center space-x-3">
                                        <span class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-sm font-medium">A</span>
                                        <input type="text" name="option_a" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Option A">
                                        <input type="radio" name="correct_answer" value="A" class="text-green-600">
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-sm font-medium">B</span>
                                        <input type="text" name="option_b" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Option B">
                                        <input type="radio" name="correct_answer" value="B" class="text-green-600">
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-sm font-medium">C</span>
                                        <input type="text" name="option_c" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Option C">
                                        <input type="radio" name="correct_answer" value="C" class="text-green-600">
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-sm font-medium">D</span>
                                        <input type="text" name="option_d" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Option D">
                                        <input type="radio" name="correct_answer" value="D" class="text-green-600">
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">Select the correct answer by clicking the radio button</p>
                            </div>

                            <!-- Answer/Solution (for non-MCQ questions) -->
                            <div id="answer-section">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Model Answer/Solution *</label>
                                <textarea id="answer" name="answer" rows="6" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Provide the complete solution or model answer..." required></textarea>
                                <p class="text-xs text-gray-500 mt-1">Include step-by-step solution for better understanding</p>
                            </div>

                            <!-- Form Actions -->
                            <div class="flex justify-end space-x-4 pt-6 border-t">
                                <button type="button" onclick="cancelEdit()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200">
                                    Cancel
                                </button>
                                <button type="button" onclick="saveAsDraft()" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition duration-200">
                                    Save as Draft
                                </button>
                                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-200">
                                    Submit for Review
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- My Questions Section -->
                <div id="questions-section" class="section hidden">
                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-gray-800">My Questions</h3>
                            <button onclick="loadQuestions()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                <i class="fas fa-refresh mr-2"></i>Refresh
                            </button>
                        </div>

                        <!-- Filters -->
                        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                    <select id="filter-status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onchange="applyFilters()">
                                        <option value="">All Status</option>
                                        <option value="draft">Draft</option>
                                        <option value="pending">Pending Review</option>
                                        <option value="approved">Approved</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                    <select id="filter-subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onchange="applyFilters()">
                                        <option value="">All Subjects</option>
                                        <!-- Will be populated dynamically -->
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Chapter</label>
                                    <select id="filter-chapter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onchange="applyFilters()">
                                        <option value="">All Chapters</option>
                                        <!-- Will be populated dynamically -->
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Question Type</label>
                                    <select id="filter-type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onchange="applyFilters()">
                                        <option value="">All Types</option>
                                        <option value="multiple_choice">Multiple Choice</option>
                                        <option value="short_answer">Short Answer</option>
                                        <option value="long_answer">Long Answer</option>
                                        <option value="essay">Essay</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Topic</label>
                                    <input type="text" id="filter-topic" placeholder="Filter by topic..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onkeyup="applyFilters()">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                                    <input type="text" id="filter-search" placeholder="Search questions..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onkeyup="applyFilters()">
                                </div>
                            </div>
                            <div class="mt-4 flex items-center justify-between">
                                <div class="text-sm text-gray-600">
                                    <span id="filter-results-count">0</span> questions found
                                    <span id="filter-active-indicators" class="ml-2"></span>
                                </div>
                                <button onclick="clearFilters()" class="text-blue-600 hover:text-blue-800 text-sm">
                                    <i class="fas fa-times mr-1"></i>Clear Filters
                                </button>
                            </div>
                        </div>

                        <!-- Questions Table -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3">Question</th>
                                        <th class="px-6 py-3">Subject</th>
                                        <th class="px-6 py-3">Chapter</th>
                                        <th class="px-6 py-3">Topic</th>
                                        <th class="px-6 py-3">Standard</th>
                                        <th class="px-6 py-3">Type</th>
                                        <th class="px-6 py-3">Marks</th>
                                        <th class="px-6 py-3">Status</th>
                                        <th class="px-6 py-3">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="questions-table-body">
                                    <!-- Questions will be loaded dynamically -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Subjects Section -->
                <div id="subjects-section" class="section hidden">
                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-gray-800">My Subjects</h3>
                            <button onclick="loadSubjectsWithCounts()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                <i class="fas fa-refresh mr-2"></i>Refresh
                            </button>
                        </div>

                        <div id="subjects-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div class="col-span-full text-center py-8 text-gray-500">
                                <i class="fas fa-spinner fa-spin mr-2"></i>Loading subjects...
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reports Section -->
                <div id="reports-section" class="section hidden">
                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-gray-800">Question Creation Reports</h3>
                            <button onclick="loadDetailedReports()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                <i class="fas fa-refresh mr-2"></i>Refresh
                            </button>
                        </div>

                        <div id="reports-content">
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-spinner fa-spin mr-2"></i>Loading reports...
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Question Papers Section -->
                <div id="question-papers-section" class="section hidden">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800">Question Papers</h3>
                                    <p class="text-sm text-gray-600">Create and manage question papers using your approved questions</p>
                                </div>
                                <div class="flex gap-2">
                                    <button onclick="loadQuestionPapers()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                        <i class="fas fa-refresh mr-2"></i>Refresh Papers
                                    </button>
                                    <button onclick="showCreateQuestionPaperModal(this)" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                                        <i class="fas fa-plus mr-2"></i>Create Question Paper
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Question Papers List - Simplified Structure -->
                        <div class="p-6">
                            <!-- Filter and Search -->
                            <div class="mb-6 flex flex-col sm:flex-row gap-4">
                                <div class="flex-1">
                                    <input type="text" id="paper-search" placeholder="Search question papers..."
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                </div>
                                <div class="flex gap-2">
                                    <select id="paper-status-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                        <option value="">All Status</option>
                                        <option value="draft">Draft</option>
                                        <option value="pending_review">Pending Review</option>
                                        <option value="approved">Approved</option>
                                        <option value="rejected">Rejected</option>
                                        <option value="published">Published</option>
                                    </select>
                                    <select id="paper-subject-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                        <option value="">All Subjects</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Papers Grid - Direct Display -->
                            <div id="question-papers-grid">
                                <!-- Papers will be loaded here directly -->
                                <div class="text-center py-8">
                                    <i class="fas fa-spinner fa-spin text-gray-400 text-2xl mb-2"></i>
                                    <p class="text-gray-500">Loading question papers...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Section -->
                <div id="profile-section" class="section hidden">
                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-6">My Profile</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                                <input type="text" value="<?= esc($user['name']) ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" readonly>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" value="<?= esc($user['email']) ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" readonly>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Employee ID</label>
                                <input type="text" value="<?= esc($user['employee_id'] ?? 'EMP001') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" readonly>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                                <input type="text" value="<?= esc($user['department'] ?? 'Academic') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" readonly>
                            </div>
                        </div>
                    </div>
                </div>


            </main>
        </div>
    </div>

    <!-- Question View Modal -->
    <div id="questionViewModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Question Details</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="hideQuestionViewModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                        <p id="view-subject" class="text-gray-800 bg-gray-50 p-2 rounded">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Standard</label>
                        <p id="view-standard" class="text-gray-800 bg-gray-50 p-2 rounded">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Chapter</label>
                        <p id="view-chapter" class="text-gray-800 bg-gray-50 p-2 rounded">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Topic</label>
                        <p id="view-topic" class="text-gray-800 bg-gray-50 p-2 rounded">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <p id="view-type" class="text-gray-800 bg-gray-50 p-2 rounded">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Marks</label>
                        <p id="view-marks" class="text-gray-800 bg-gray-50 p-2 rounded">-</p>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Question</label>
                    <div id="view-question-text" class="text-gray-800 bg-gray-50 p-4 rounded min-h-[80px]">-</div>
                </div>

                <div id="view-options" class="mb-4 hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Options</label>
                    <div id="view-options-list" class="space-y-2">
                        <!-- Options will be populated -->
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Answer/Solution</label>
                    <div id="view-answer" class="text-gray-800 bg-gray-50 p-4 rounded min-h-[80px]">-</div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <div id="view-status">-</div>
                </div>

                <div id="view-feedback" class="mb-4 hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Admin Feedback</label>
                    <div id="view-feedback-text" class="text-gray-800 bg-yellow-50 p-4 rounded border-l-4 border-yellow-400">-</div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                <button class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700" onclick="hideQuestionViewModal()">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Subject Questions Modal -->
    <div id="subjectQuestionsModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-6xl max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 id="subject-modal-title" class="text-lg font-semibold text-gray-800">Subject Questions</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="hideSubjectQuestionsModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <!-- Subject Statistics -->
                <div id="subject-stats" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <!-- Stats will be populated -->
                </div>

                <!-- Questions Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th class="px-6 py-3">Question</th>
                                <th class="px-6 py-3">Chapter</th>
                                <th class="px-6 py-3">Topic</th>
                                <th class="px-6 py-3">Standard</th>
                                <th class="px-6 py-3">Type</th>
                                <th class="px-6 py-3">Marks</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Created</th>
                                <th class="px-6 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="subject-questions-table">
                            <tr>
                                <td colspan="9" class="text-center py-4">Loading questions...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-between">
                <button onclick="showSection('create-question')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                    <i class="fas fa-plus mr-2"></i>Create New Question
                </button>
                <button class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700" onclick="hideSubjectQuestionsModal()">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Question Paper View Modal -->
    <div id="questionPaperViewModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-6xl max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Question Paper Details</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="hideQuestionPaperViewModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <!-- Paper Details -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Paper Title</label>
                        <p id="view-paper-title" class="text-gray-800 bg-gray-50 p-3 rounded-lg font-semibold">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                        <p id="view-paper-subject" class="text-gray-800 bg-gray-50 p-3 rounded-lg">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Standard</label>
                        <p id="view-paper-standard" class="text-gray-800 bg-gray-50 p-3 rounded-lg">-</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Duration</label>
                        <p id="view-paper-duration" class="text-gray-800 bg-gray-50 p-3 rounded-lg">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Total Marks</label>
                        <p id="view-paper-marks" class="text-gray-800 bg-gray-50 p-3 rounded-lg">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <p id="view-paper-status" class="text-gray-800 bg-gray-50 p-3 rounded-lg">-</p>
                    </div>
                </div>

                <div class="mb-6" id="view-creator-info" style="display: none;">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Created By</label>
                    <p id="view-paper-creator" class="text-gray-800 bg-blue-50 p-3 rounded-lg">-</p>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Instructions</label>
                    <div id="view-paper-instructions" class="text-gray-800 bg-gray-50 p-4 rounded-lg min-h-[60px]">-</div>
                </div>

                <!-- Questions Section -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Questions</label>
                    <div id="view-paper-questions" class="bg-gray-50 p-4 rounded-lg max-h-96 overflow-y-auto">
                        <div class="text-center text-gray-500">Loading questions...</div>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                <button class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700" onclick="hideQuestionPaperViewModal()">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Template Selection Modal -->
    <div id="templateSelectionModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-6xl max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Create Question Paper</h3>
                    <p class="text-sm text-gray-600">Choose a template to get started</p>
                </div>
                <button class="text-gray-500 hover:text-gray-700" onclick="hideTemplateSelectionModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Tamil Nadu SSLC Template -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-indigo-400 hover:bg-indigo-50 transition-all cursor-pointer template-card" onclick="selectTemplate('tn-sslc')">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-indigo-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-graduation-cap text-indigo-600 text-2xl"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-800 mb-2">Tamil Nadu SSLC</h4>
                            <p class="text-sm text-gray-600 mb-4">Official TN Board Class 10 format</p>
                            <div class="flex items-center justify-center space-x-4 text-xs text-gray-500 mb-4">
                                <span><i class="fas fa-clock mr-1"></i>2.5 Hours</span>
                                <span><i class="fas fa-star mr-1"></i>100 Marks</span>
                            </div>
                            <button class="w-full bg-indigo-600 text-white py-2 px-4 rounded-lg hover:bg-indigo-700 transition-colors">
                                Use SSLC Template
                            </button>
                        </div>
                    </div>

                    <!-- Tamil Nadu HSC 1 Template -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-green-400 hover:bg-green-50 transition-all cursor-pointer template-card" onclick="selectTemplate('tn-hsc1')">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-university text-green-600 text-2xl"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-800 mb-2">Tamil Nadu HSC 1</h4>
                            <p class="text-sm text-gray-600 mb-4">Plus One (Standard 11) format</p>
                            <div class="flex items-center justify-center space-x-4 text-xs text-gray-500 mb-4">
                                <span><i class="fas fa-clock mr-1"></i>3 Hours</span>
                                <span><i class="fas fa-star mr-1"></i>100 Marks</span>
                            </div>
                            <button class="w-full bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">
                                Use HSC 1 Template
                            </button>
                        </div>
                    </div>

                    <!-- Tamil Nadu HSC 2 Template -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-emerald-400 hover:bg-emerald-50 transition-all cursor-pointer template-card" onclick="selectTemplate('tn-hsc2')">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-emerald-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-university text-emerald-600 text-2xl"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-800 mb-2">Tamil Nadu HSC 2</h4>
                            <p class="text-sm text-gray-600 mb-4">Plus Two (Standard 12) format</p>
                            <div class="flex items-center justify-center space-x-4 text-xs text-gray-500 mb-4">
                                <span><i class="fas fa-clock mr-1"></i>3 Hours</span>
                                <span><i class="fas fa-star mr-1"></i>100 Marks</span>
                            </div>
                            <button class="w-full bg-emerald-600 text-white py-2 px-4 rounded-lg hover:bg-emerald-700 transition-colors">
                                Use HSC 2 Template
                            </button>
                        </div>
                    </div>

                    <!-- Custom Template -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-purple-400 hover:bg-purple-50 transition-all cursor-pointer template-card" onclick="selectTemplate('custom')">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-cogs text-purple-600 text-2xl"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-800 mb-2">Custom Template</h4>
                            <p class="text-sm text-gray-600 mb-4">Design your own format</p>
                            <div class="flex items-center justify-center space-x-4 text-xs text-gray-500 mb-4">
                                <span><i class="fas fa-clock mr-1"></i>Flexible</span>
                                <span><i class="fas fa-star mr-1"></i>Custom</span>
                            </div>
                            <button class="w-full bg-purple-600 text-white py-2 px-4 rounded-lg hover:bg-purple-700 transition-colors">
                                Create Custom
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
// Utility functions - Define first to ensure availability
function checkStaffDownloadPermission() {
    // Get current user role/designation from session
    const userRole = '<?= session()->get('designation') ?? 'staff' ?>';
    const userRoleName = '<?= session()->get('role_name') ?? 'Staff' ?>';

    // Check by designation
    const allowedDesignations = ['admin', 'hod', 'principal', 'head of department', 'vice principal', 'teacher', 'senior teacher'];
    const hasDesignationPermission = allowedDesignations.some(role =>
        userRole.toLowerCase().includes(role.toLowerCase())
    );

    // Check by role name (roles with priority <= 6)
    const allowedRoles = ['admin', 'principal', 'vice principal', 'head of department', 'senior teacher', 'teacher', 'assistant teacher', 'reviewer'];
    const hasRolePermission = allowedRoles.some(role =>
        userRoleName.toLowerCase().includes(role.toLowerCase())
    );

    return hasDesignationPermission || hasRolePermission;
}

// Enhanced download functions for question papers
function downloadStaffQuestionPaper(paperId) {
    if (!checkStaffDownloadPermission()) {
        showPermissionDeniedModal(
            'Access Denied',
            'You do not have permission to download question papers.',
            [
                'Administrator',
                'Principal',
                'Vice Principal',
                'Head of Department (HOD)',
                'Senior Teacher',
                'Teacher'
            ]
        );
        return;
    }

    // Show loading notification
    showNotification('Checking permissions and preparing download...', 'info');

    // First, check permissions via AJAX
    fetch(`<?= site_url('staff/checkDownloadPermissionAjax') ?>`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify({
            type: 'question_paper',
            paper_id: paperId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Permission granted, proceed with download
            showNotification('Permission verified, starting download...', 'info');

            // Use direct link method for reliable PDF download
            const downloadUrl = `<?= site_url('staff/downloadQuestionPaper') ?>/${paperId}`;

            // Method 1: Try window.open first (works well for PDFs)
            const newWindow = window.open(downloadUrl, '_blank');

            // Method 2: Fallback to direct download link if popup blocked
            if (!newWindow || newWindow.closed || typeof newWindow.closed == 'undefined') {
                // Create and click download link
                const downloadLink = document.createElement('a');
                downloadLink.href = downloadUrl;
                downloadLink.download = `question_paper_${paperId}.pdf`;
                downloadLink.style.display = 'none';
                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
            }

            showNotification('PDF download initiated successfully!', 'success');
        } else {
            // Permission denied
            showPermissionDeniedModal(
                'Download Permission Required',
                data.message || 'You do not have permission to download question papers.',
                [
                    'Administrator',
                    'Principal',
                    'Vice Principal',
                    'Head of Department (HOD)',
                    'Senior Teacher',
                    'Teacher'
                ]
            );
        }
    })
    .catch(error => {
        console.error('Permission check error:', error);
        showNotification('Error checking download permissions', 'error');
    });
}

function downloadStaffAnswerKey(paperId) {
    if (!checkStaffDownloadPermission()) {
        showPermissionDeniedModal(
            'Access Denied',
            'You do not have permission to download answer keys.',
            [
                'Administrator',
                'Principal',
                'Vice Principal',
                'Head of Department (HOD)',
                'Senior Teacher',
                'Teacher'
            ]
        );
        return;
    }

    // Show loading notification
    showNotification('Checking permissions and preparing answer key...', 'info');

    // First, check permissions via AJAX
    fetch(`<?= site_url('staff/checkDownloadPermissionAjax') ?>`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify({
            type: 'answer_key',
            paper_id: paperId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Permission granted, proceed with download
            showNotification('Permission verified, starting answer key download...', 'info');

            // Use direct link method for reliable PDF download
            const downloadUrl = `<?= site_url('staff/downloadAnswerKey') ?>/${paperId}`;

            // Method 1: Try window.open first (works well for PDFs)
            const newWindow = window.open(downloadUrl, '_blank');

            // Method 2: Fallback to direct download link if popup blocked
            if (!newWindow || newWindow.closed || typeof newWindow.closed == 'undefined') {
                // Create and click download link
                const downloadLink = document.createElement('a');
                downloadLink.href = downloadUrl;
                downloadLink.download = `answer_key_${paperId}.pdf`;
                downloadLink.style.display = 'none';
                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
            }

            showNotification('Answer key PDF download initiated successfully!', 'success');
        } else {
            // Permission denied
            showPermissionDeniedModal(
                'Download Permission Required',
                data.message || 'You do not have permission to download answer keys.',
                [
                    'Administrator',
                    'Principal',
                    'Vice Principal',
                    'Head of Department (HOD)',
                    'Senior Teacher',
                    'Teacher'
                ]
            );
        }
    })
    .catch(error => {
        console.error('Permission check error:', error);
        showNotification('Error checking download permissions', 'error');
    });
}

// Button protection utility
function protectButton(buttonElement, loadingText = 'Processing...') {
    if (buttonElement.disabled) return false; // Already processing

    buttonElement.disabled = true;
    buttonElement.dataset.originalText = buttonElement.innerHTML;
    buttonElement.innerHTML = `<i class="fas fa-spinner fa-spin mr-2"></i>${loadingText}`;

    return true; // Proceed with operation
}

function restoreButton(buttonElement) {
    if (buttonElement && buttonElement.dataset.originalText) {
        buttonElement.disabled = false;
        buttonElement.innerHTML = buttonElement.dataset.originalText;
        delete buttonElement.dataset.originalText;
    }
}

// Navigation functionality - Define this first to ensure it's always available
function showSection(sectionName, event = null) {
    // Hide all sections
    const sections = document.querySelectorAll('.section');
    sections.forEach(section => {
        section.classList.remove('active');
        section.style.display = 'none';
    });

    // Show selected section
    const targetSection = document.getElementById(sectionName + '-section');
    if (targetSection) {
        targetSection.style.display = 'block';
        targetSection.classList.add('active');
    }

    // Update navigation active state
    const navItems = document.querySelectorAll('.nav-item');
    navItems.forEach(item => {
        item.classList.remove('active');
    });

    // Find and activate the clicked nav item
    let clickedItem = null;
    if (event && event.target) {
        clickedItem = event.target.closest('.nav-item');
    }

    if (!clickedItem) {
        clickedItem = document.querySelector(`[onclick*="showSection('${sectionName}')"]`);
    }

    if (clickedItem) {
        clickedItem.classList.add('active');
    }

    // Update page title and subtitle
    const titles = {
        'dashboard': 'Staff Dashboard',
        'questions': 'My Questions',
        'create-question': 'Create Question',
        'question-papers': 'Question Papers',

        'subjects': 'Subjects',
        'reports': 'Reports',
        'profile': 'Profile'
    };

    const subtitles = {
        'dashboard': 'Welcome back, manage your questions and papers efficiently',
        'questions': 'View and manage your created questions',
        'create-question': 'Create new questions following Tamil Nadu SSLC/HSC format',
        'question-papers': 'Create and manage question papers for exams',

        'subjects': 'Manage your assigned subjects and chapters',
        'reports': 'View your question creation statistics and performance',
        'profile': 'Manage your profile and account settings'
    };

    const pageTitle = document.getElementById('pageTitle');
    const pageSubtitle = document.getElementById('pageSubtitle');

    if (pageTitle) {
        pageTitle.textContent = titles[sectionName] || 'Staff Dashboard';
    }

    if (pageSubtitle) {
        pageSubtitle.textContent = subtitles[sectionName] || 'Welcome back, <?= esc($user["name"]) ?>!';
    }

    // Load data for specific sections
    if (sectionName === 'dashboard') {
        setTimeout(() => {
            loadRecentActivities();
            loadDashboardApprovedQuestions();
            loadDashboardQuestionPapers();
        }, 100);
    } else if (sectionName === 'questions') {
        loadQuestions();
    } else if (sectionName === 'create-question') {
        // Initialize form when create question section is shown
        setTimeout(() => {
            initializeCreateQuestionForm();
        }, 100);
    } else if (sectionName === 'subjects') {
        setTimeout(() => {
            loadSubjectsWithCounts();
        }, 100);
    } else if (sectionName === 'question-papers') {
        setTimeout(() => {
            loadQuestionPapers();
        }, 100);

    } else if (sectionName === 'reports') {
        setTimeout(() => {
            loadDetailedReports();
        }, 100);
    }
}

// Sidebar toggle for mobile
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('mobile-backdrop');
    sidebar.classList.toggle('show');
    backdrop.classList.toggle('show');
}

// Subject data fallback (Tamil Nadu curriculum)
const subjectsByStandard = {
    '1': ['Tamil', 'English', 'Mathematics', 'Environmental Science'],
    '2': ['Tamil', 'English', 'Mathematics', 'Environmental Science'],
    '3': ['Tamil', 'English', 'Mathematics', 'Environmental Science'],
    '4': ['Tamil', 'English', 'Mathematics', 'Environmental Science'],
    '5': ['Tamil', 'English', 'Mathematics', 'Environmental Science'],
    '6': ['Tamil', 'English', 'Mathematics', 'Science', 'Social Science'],
    '7': ['Tamil', 'English', 'Mathematics', 'Science', 'Social Science'],
    '8': ['Tamil', 'English', 'Mathematics', 'Science', 'Social Science'],
    '9': ['Tamil', 'English', 'Mathematics', 'Science', 'Social Science'],
    '10': ['Tamil', 'English', 'Mathematics', 'Science', 'Social Science'],
    '11': ['Tamil', 'English', 'Mathematics', 'Physics', 'Chemistry', 'Biology', 'Computer Science', 'Accountancy', 'Business Studies', 'Economics'],
    '12': ['Tamil', 'English', 'Mathematics', 'Physics', 'Chemistry', 'Biology', 'Computer Science', 'Accountancy', 'Business Studies', 'Economics']
};

// Chapter data by subject (Tamil Nadu curriculum)
const chaptersBySubject = {
    'Tamil': {
        '1': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '2': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '3': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '4': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '5': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '6': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '7': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '8': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '9': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '10': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '11': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '12': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15']
    },
    'English': {
        '1': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '2': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '3': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '4': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '5': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '6': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '7': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '8': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '9': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '10': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '11': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '12': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15']
    },
    'Mathematics': {
        '1': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '2': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '3': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '4': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '5': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '6': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '7': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '8': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '9': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '10': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '11': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '12': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15']
    },
    'Science': {
        '6': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '7': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '8': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '9': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '10': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15']
    },
    'Social Science': {
        '6': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '7': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '8': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '9': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '10': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15']
    },
    'Physics': {
        '11': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '12': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15']
    },
    'Chemistry': {
        '11': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '12': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15']
    },
    'Biology': {
        '11': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '12': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15']
    },
    'Computer Science': {
        '11': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '12': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15']
    },
    'Accountancy': {
        '11': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '12': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15']
    },
    'Business Studies': {
        '11': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '12': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15']
    },
    'Economics': {
        '11': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '12': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15']
    },
    'Environmental Science': {
        '1': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '2': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '3': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '4': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15'],
        '5': ['Chapter 1', 'Chapter 2', 'Chapter 3', 'Chapter 4', 'Chapter 5', 'Chapter 6', 'Chapter 7', 'Chapter 8', 'Chapter 9', 'Chapter 10', 'Chapter 11', 'Chapter 12', 'Chapter 13', 'Chapter 14', 'Chapter 15']
    }
};

// Subject dropdown population
function populateSubjects() {
    console.log('populateSubjects called');
    const standardSelect = document.getElementById('standard');
    const subjectSelect = document.getElementById('subject');
    const chapterSelect = document.getElementById('chapter');

    console.log('standardSelect:', standardSelect);
    console.log('subjectSelect:', subjectSelect);

    if (!standardSelect || !subjectSelect) {
        console.log('Elements not found');
        return;
    }

    const selectedStandard = standardSelect.value;
    console.log('selectedStandard:', selectedStandard);

    // Clear existing options
    subjectSelect.innerHTML = '<option value="">Select Subject</option>';
    if (chapterSelect) {
        chapterSelect.innerHTML = '<option value="">Select Chapter</option>';
    }

    if (selectedStandard) {
        console.log('Using fallback data for standard:', selectedStandard);
        // Use fallback data directly for now
        populateSubjectsFallback(selectedStandard);

        // Try to fetch subjects from server (but don't wait for it)
        fetch(`<?= site_url('staff/getSubjects') ?>?standard=${selectedStandard}`)
            .then(response => response.json())
            .then(data => {
                console.log('Server response:', data);
                if (data.success && data.subjects.length > 0) {
                    // Clear and repopulate with server data
                    subjectSelect.innerHTML = '<option value="">Select Subject</option>';
                    data.subjects.forEach(subject => {
                        const option = document.createElement('option');
                        option.value = subject.name;
                        option.textContent = subject.name;
                        subjectSelect.appendChild(option);
                    });

                    // Always add the custom option at the end
                    const customOption = document.createElement('option');
                    customOption.value = 'custom';
                    customOption.textContent = 'Other (Enter Custom Subject)';
                    subjectSelect.appendChild(customOption);
                }
            })
            .catch(error => {
                console.error('Error fetching subjects:', error);
            });
    }
}

// Fallback subject population
function populateSubjectsFallback(selectedStandard) {
    console.log('populateSubjectsFallback called with:', selectedStandard);
    const subjectSelect = document.getElementById('subject');

    if (selectedStandard && subjectsByStandard[selectedStandard]) {
        console.log('Available subjects:', subjectsByStandard[selectedStandard]);
        subjectsByStandard[selectedStandard].forEach(subject => {
            const option = document.createElement('option');
            option.value = subject;
            option.textContent = subject;
            subjectSelect.appendChild(option);
            console.log('Added subject:', subject);
        });
    } else {
        console.log('No subjects found for standard:', selectedStandard);
    }

    // Always add the custom option at the end
    const customOption = document.createElement('option');
    customOption.value = 'custom';
    customOption.textContent = 'Other (Enter Custom Subject)';
    subjectSelect.appendChild(customOption);
}

// Chapter dropdown population
function populateChapters() {
    console.log('populateChapters called');
    const standardSelect = document.getElementById('standard');
    const subjectSelect = document.getElementById('subject');
    const chapterSelect = document.getElementById('chapter');

    if (!standardSelect || !subjectSelect || !chapterSelect) {
        console.log('Elements not found');
        return;
    }

    const selectedStandard = standardSelect.value;
    const selectedSubject = subjectSelect.value;

    console.log('selectedStandard:', selectedStandard);
    console.log('selectedSubject:', selectedSubject);

    // Clear existing options
    chapterSelect.innerHTML = '<option value="">Select Chapter</option>';

    if (selectedStandard && selectedSubject) {
        // Check if we have chapter data for this subject and standard
        if (chaptersBySubject[selectedSubject] && chaptersBySubject[selectedSubject][selectedStandard]) {
            const chapters = chaptersBySubject[selectedSubject][selectedStandard];
            console.log('Available chapters:', chapters);

            chapters.forEach(chapter => {
                const option = document.createElement('option');
                option.value = chapter;
                option.textContent = chapter;
                chapterSelect.appendChild(option);
                console.log('Added chapter:', chapter);
            });
        } else {
            console.log('No chapters found for subject:', selectedSubject, 'standard:', selectedStandard);
            // Add a generic option to indicate no specific chapters available
            const option = document.createElement('option');
            option.value = 'general';
            option.textContent = 'General Topics';
            chapterSelect.appendChild(option);
        }

        // Always add the custom option at the end
        const customOption = document.createElement('option');
        customOption.value = 'custom';
        customOption.textContent = 'Other (Enter Custom Chapter)';
        chapterSelect.appendChild(customOption);
    }
}

// Question type change handler
function handleQuestionTypeChange() {
    const questionType = document.getElementById('question_type');
    const mcqOptions = document.getElementById('mcq-options');
    const answerSection = document.getElementById('answer-section');

    if (!questionType || !mcqOptions || !answerSection) return;

    if (questionType.value === 'multiple_choice') {
        mcqOptions.classList.remove('hidden');
        answerSection.classList.add('hidden');
        document.getElementById('answer').required = false;
    } else {
        mcqOptions.classList.add('hidden');
        answerSection.classList.remove('hidden');
        document.getElementById('answer').required = true;
    }
}

// Form submission
function submitQuestion() {
    const form = document.getElementById('questionForm');
    const formData = new FormData(form);
    const editId = form.getAttribute('data-edit-id');

    console.log('submitQuestion called');
    console.log('editId:', editId);
    console.log('Form data:', Object.fromEntries(formData));

    // Disable submit button to prevent duplicate submissions
    const submitBtn = document.querySelector('#questionForm button[type="submit"]');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
    }

    // Handle custom subject input
    const subjectSelect = document.getElementById('subject');
    const customSubjectInput = document.getElementById('custom_subject');
    if (subjectSelect && subjectSelect.value === 'custom' && customSubjectInput && customSubjectInput.value.trim()) {
        formData.set('subject', customSubjectInput.value.trim());
        console.log('Using custom subject:', customSubjectInput.value.trim());
    }

    // Handle custom chapter input
    const chapterSelect = document.getElementById('chapter');
    const customChapterInput = document.getElementById('custom_chapter');
    if (chapterSelect && chapterSelect.value === 'custom' && customChapterInput && customChapterInput.value.trim()) {
        formData.set('chapter', customChapterInput.value.trim());
        console.log('Using custom chapter:', customChapterInput.value.trim());
    }

    // Debug chapter and topic fields specifically
    console.log('Chapter:', formData.get('chapter'));
    console.log('Topic Name:', formData.get('topic_name'));

    // Additional debugging for form fields
    const topicNameInput = document.getElementById('topic_name');

    console.log('Chapter select element:', chapterSelect);
    console.log('Chapter select value:', chapterSelect ? chapterSelect.value : 'null');
    console.log('Topic name input:', topicNameInput);
    console.log('Topic name value:', topicNameInput ? topicNameInput.value : 'null');

    // Add validation here
    if (!form.checkValidity()) {
        form.reportValidity();
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Submit for Review';
        }
        return;
    }

    // Determine if this is create or update
    const isEdit = editId && editId !== 'null' && editId !== '';

    console.log('isEdit:', isEdit);

    let url, method;
    if (isEdit) {
        url = `<?= site_url('staff/updateQuestion') ?>/${editId}`;
        method = 'POST';
        formData.append('_method', 'PUT');
        console.log('Update URL:', url);
    } else {
        url = '<?= site_url('staff/createQuestion') ?>';
        method = 'POST';
        console.log('Create URL:', url);
    }

    // Submit to server
    fetch(url, {
        method: method,
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const message = isEdit ? 'Question updated successfully!' : 'Question submitted successfully for review!';
            showNotification(message, 'success');

            // Reset form and clear edit mode
            form.reset();
            form.removeAttribute('data-edit-id');

            // Reset form title
            const formTitle = document.querySelector('#create-question-section h3');
            if (formTitle) {
                formTitle.textContent = 'Create New Question - Tamil Nadu SSLC/HSC Format';
            }

            // Reset button texts
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Submit for Review';
            }

            const draftBtn = document.querySelector('button[onclick="saveAsDraft()"]');
            if (draftBtn) {
                draftBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Save as Draft';
            }

            // showSection('dashboard');
            // Refresh stats
            location.reload();
        } else {
            if (data.errors) {
                let errorMsg = 'Validation errors:\n';
                for (let field in data.errors) {
                    errorMsg += `- ${data.errors[field]}\n`;
                }
                showNotification(errorMsg, 'error');
            } else {
                showNotification('Error: ' + data.message, 'error');
            }
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Submit for Review';
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while submitting the question.', 'error');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Submit for Review';
        }
    });
}

// Save as draft
function saveAsDraft() {
    const form = document.getElementById('questionForm');
    const formData = new FormData(form);
    const editId = form.getAttribute('data-edit-id');

    // Handle custom subject input
    const subjectSelect = document.getElementById('subject');
    const customSubjectInput = document.getElementById('custom_subject');
    if (subjectSelect && subjectSelect.value === 'custom' && customSubjectInput && customSubjectInput.value.trim()) {
        formData.set('subject', customSubjectInput.value.trim());
    }

    // Handle custom chapter input
    const chapterSelect = document.getElementById('chapter');
    const customChapterInput = document.getElementById('custom_chapter');
    if (chapterSelect && chapterSelect.value === 'custom' && customChapterInput && customChapterInput.value.trim()) {
        formData.set('chapter', customChapterInput.value.trim());
    }

    // Determine if this is create or update
    const isEdit = editId && editId !== 'null';
    const url = isEdit ?
        `<?= site_url('staff/updateQuestion') ?>/${editId}` :
        '<?= site_url('staff/saveDraft') ?>';

    // For edit mode, add method and ensure status is draft
    if (isEdit) {
        formData.append('_method', 'PUT');
    }
    // Always set status to draft for this function
    formData.append('status', 'draft');

    fetch(url, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const message = isEdit ? 'Question changes saved!' : 'Question saved as draft!';
            showNotification(message, 'success');

            // If this was a new draft, we might get an ID back
            if (!isEdit && data.question_id) {
                form.setAttribute('data-edit-id', data.question_id);
            }
        } else {
            showNotification('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while saving the draft.', 'error');
    });
}

// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing dashboard');

    // Show dashboard section by default
    showSection('dashboard');

    // Force load question papers to ensure they're visible
    setTimeout(() => {
        console.log('🔄 Force loading question papers on page load...');
        if (document.getElementById('question-papers-grid')) {
            loadQuestionPapers();
        }
    }, 2000);

    // Add event listeners
    const standardSelect = document.getElementById('standard');
    console.log('Standard select element:', standardSelect);
    if (standardSelect) {
        standardSelect.addEventListener('change', populateSubjects);
        console.log('Event listener added to standard select');
    } else {
        console.log('Standard select element not found');
    }

    const questionTypeSelect = document.getElementById('question_type');
    if (questionTypeSelect) {
        questionTypeSelect.addEventListener('change', handleQuestionTypeChange);
    }

    const questionForm = document.getElementById('questionForm');
    if (questionForm) {
        questionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitQuestion();
        });
    }
});

// Load subjects with question counts
function loadSubjectsWithCounts() {
    const subjectsGrid = document.getElementById('subjects-grid');

    // Show loading
    subjectsGrid.innerHTML = `
        <div class="col-span-full text-center py-8 text-gray-500">
            <i class="fas fa-spinner fa-spin mr-2"></i>Loading subjects...
        </div>
    `;

    fetch('<?= site_url('staff/getSubjectsWithCounts') ?>', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.subjects.length === 0) {
                subjectsGrid.innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <div class="text-gray-400 mb-4">
                            <i class="fas fa-book text-6xl"></i>
                        </div>
                        <h4 class="text-lg font-medium text-gray-600 mb-2">No Questions Created Yet</h4>
                        <p class="text-gray-500 mb-4">Start creating questions to see your subjects here</p>
                        <button onclick="showSection('create-question')" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition duration-200">
                            <i class="fas fa-plus mr-2"></i>Create Your First Question
                        </button>
                    </div>
                `;
                return;
            }

            let html = '';
            data.subjects.forEach(subject => {
                const subjectIcon = getSubjectIcon(subject.subject);
                const subjectColor = getSubjectColor(subject.subject);

                html += `
                    <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition duration-200">
                        <div class="flex items-center mb-4">
                            <i class="${subjectIcon} ${subjectColor} text-2xl mr-3"></i>
                            <h4 class="font-semibold text-gray-800 text-lg">${subject.subject}</h4>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div class="text-center p-2 bg-blue-50 rounded">
                                <div class="text-2xl font-bold text-blue-600">${subject.question_count}</div>
                                <div class="text-xs text-blue-600">Total</div>
                            </div>
                            <div class="text-center p-2 bg-green-50 rounded">
                                <div class="text-2xl font-bold text-green-600">${subject.approved_count}</div>
                                <div class="text-xs text-green-600">Approved</div>
                            </div>
                            <div class="text-center p-2 bg-yellow-50 rounded">
                                <div class="text-2xl font-bold text-yellow-600">${subject.pending_count}</div>
                                <div class="text-xs text-yellow-600">Pending</div>
                            </div>
                            <div class="text-center p-2 bg-red-50 rounded">
                                <div class="text-2xl font-bold text-red-600">${subject.rejected_count}</div>
                                <div class="text-xs text-red-600">Rejected</div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <button onclick="showSubjectQuestions('${subject.subject}')" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                <i class="fas fa-eye mr-2"></i>View Questions
                            </button>
                            <button onclick="createQuestionForSubject('${subject.subject}')" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition duration-200">
                                <i class="fas fa-plus mr-2"></i>Create Question
                            </button>
                        </div>
                    </div>
                `;
            });

            subjectsGrid.innerHTML = html;
        } else {
            subjectsGrid.innerHTML = `
                <div class="col-span-full text-center py-8 text-red-500">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Error loading subjects
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        subjectsGrid.innerHTML = `
            <div class="col-span-full text-center py-8 text-red-500">
                <i class="fas fa-exclamation-triangle mr-2"></i>Error loading subjects
            </div>
        `;
    });
}

// Helper functions for subject display
function getSubjectIcon(subject) {
    const icons = {
        'Mathematics': 'fas fa-calculator',
        'Physics': 'fas fa-atom',
        'Chemistry': 'fas fa-flask',
        'Biology': 'fas fa-dna',
        'Tamil': 'fas fa-language',
        'English': 'fas fa-book-open',
        'Science': 'fas fa-microscope',
        'Social Science': 'fas fa-globe',
        'Computer Science': 'fas fa-laptop-code',
        'Accountancy': 'fas fa-chart-line',
        'Business Studies': 'fas fa-briefcase',
        'Economics': 'fas fa-coins'
    };
    return icons[subject] || 'fas fa-book';
}

function getSubjectColor(subject) {
    const colors = {
        'Mathematics': 'text-blue-600',
        'Physics': 'text-purple-600',
        'Chemistry': 'text-green-600',
        'Biology': 'text-emerald-600',
        'Tamil': 'text-red-600',
        'English': 'text-indigo-600',
        'Science': 'text-teal-600',
        'Social Science': 'text-orange-600',
        'Computer Science': 'text-gray-600',
        'Accountancy': 'text-yellow-600',
        'Business Studies': 'text-pink-600',
        'Economics': 'text-cyan-600'
    };
    return colors[subject] || 'text-gray-600';
}

// Load questions for My Questions section
function loadQuestions() {
    const tableBody = document.getElementById('questions-table-body');
    if (!tableBody) return;

    // Show loading
    tableBody.innerHTML = '<tr><td colspan="9" class="text-center py-4">Loading questions...</td></tr>';

    fetch('<?= site_url('staff/getQuestions') ?>', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Store all questions globally for filtering
            allQuestions = data.questions;
            filteredQuestions = [...allQuestions];

            // Populate subject filter dropdown
            populateSubjectFilter(allQuestions);

            // Update filter count
            updateFilterResultsCount();

            if (data.questions.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="9" class="text-center py-4 text-gray-500">No questions found</td></tr>';
                return;
            }

            displayQuestions(data.questions);
        } else {
            tableBody.innerHTML = '<tr><td colspan="9" class="text-center py-4 text-red-500">Error loading questions</td></tr>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        tableBody.innerHTML = '<tr><td colspan="9" class="text-center py-4 text-red-500">Error loading questions</td></tr>';
    });
}

// Display questions in table
function displayQuestions(questions) {
    const tableBody = document.getElementById('questions-table-body');
    if (!tableBody) return;

    if (questions.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="9" class="text-center py-4 text-gray-500">No questions found</td></tr>';
        return;
    }

    let html = '';
    questions.forEach(question => {
        const statusClass = getStatusClass(question.status);
        const statusText = getStatusText(question.status);
        const questionText = question.question_text.length > 50 ?
                           question.question_text.substring(0, 50) + '...' :
                           question.question_text;

        // Determine available actions based on status
        let actionsHtml = '';

        // Edit button - only for draft and rejected questions
        if (question.status === 'draft' || question.status === 'rejected') {
            actionsHtml += `<button class="text-blue-600 hover:underline mr-2" onclick="editQuestion(${question.id})" title="Edit Question">
                <i class="fas fa-edit mr-1"></i>Edit
            </button>`;
        }

        // Delete button - only for draft and rejected questions
        if (question.status === 'draft' || question.status === 'rejected') {
            actionsHtml += `<button class="text-red-600 hover:underline mr-2" onclick="deleteQuestion(${question.id})" title="Delete Question">
                <i class="fas fa-trash mr-1"></i>Delete
            </button>`;
        }

        // View button - for all questions
        actionsHtml += `<button class="text-gray-600 hover:underline" onclick="viewQuestion(${question.id})" title="View Details">
            <i class="fas fa-eye mr-1"></i>View
        </button>`;

        // If no actions available, show status message
        if (!actionsHtml.trim()) {
            if (question.status === 'pending') {
                actionsHtml = '<span class="text-gray-500 text-sm">Under Review</span>';
            } else if (question.status === 'approved') {
                actionsHtml = '<span class="text-green-600 text-sm"><i class="fas fa-check mr-1"></i>Approved</span>';
            }
        }

        // Format chapter display (simplified - no chapter_name)
        let chapterDisplay = '-';
        if (question.chapter && question.chapter !== 'general') {
            chapterDisplay = question.chapter;
        }

        // Format topic display
        let topicDisplay = question.topic_name || '-';

        html += `
            <tr class="bg-white border-b hover:bg-gray-50">
                <td class="px-6 py-4" title="${question.question_text}">${questionText}</td>
                <td class="px-6 py-4">
                    <span class="font-medium">${question.subject}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm ${chapterDisplay === '-' ? 'text-gray-400' : 'text-gray-700'}" title="${question.chapter || 'No chapter specified'}">${chapterDisplay}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm ${topicDisplay === '-' ? 'text-gray-400' : 'text-gray-700'}" title="${question.topic_name || 'No topic specified'}">${topicDisplay}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm font-medium text-blue-600">Std ${question.standard}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm">${getQuestionTypeText(question.question_type)}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="font-medium text-green-600">${question.marks}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="${statusClass}">${statusText}</span>
                    ${question.admin_feedback ? `<br><small class="text-gray-500 italic">"${question.admin_feedback}"</small>` : ''}
                </td>
                <td class="px-6 py-4">
                    ${actionsHtml}
                </td>
            </tr>
        `;
    });
    tableBody.innerHTML = html;
}

// Helper functions for question display
function getStatusClass(status) {
    switch(status) {
        case 'approved': return 'bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded';
        case 'pending': return 'bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded';
        case 'rejected': return 'bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded';
        case 'draft': return 'bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded';
        default: return 'bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded';
    }
}

function getStatusText(status) {
    switch(status) {
        case 'approved': return 'Approved';
        case 'pending': return 'Pending';
        case 'rejected': return 'Rejected';
        case 'draft': return 'Draft';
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

// Edit question function
function editQuestion(id) {
    // Fetch question details and populate the form
    fetch(`<?= site_url('staff/getQuestionDetails') ?>/${id}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const question = data.question;

            // Switch to create question section
            showSection('create-question');

            // Wait for section to be visible, then populate form
            setTimeout(() => {
                populateEditForm(question);
            }, 200);
        } else {
            showNotification('Error loading question: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error loading question for editing', 'error');
    });
}

// Populate form with question data for editing
function populateEditForm(question) {
    // Set form to edit mode
    const form = document.getElementById('questionForm');
    form.setAttribute('data-edit-id', question.id);

    // Update form title
    const formTitle = document.querySelector('#create-question-section h3');
    if (formTitle) {
        formTitle.textContent = 'Edit Question - Tamil Nadu SSLC/HSC Format';
    }

    // Populate form fields
    document.getElementById('standard').value = question.standard;

    // Trigger subject population and then set subject
    populateSubjects();
    setTimeout(() => {
        document.getElementById('subject').value = question.subject;

        // Trigger chapter population and then set chapter
        populateChapters();
        setTimeout(() => {
            if (question.chapter) {
                document.getElementById('chapter').value = question.chapter;
            }
            if (question.topic_name) {
                document.getElementById('topic_name').value = question.topic_name;
            }
        }, 300);
    }, 500);

    document.getElementById('question_type').value = question.question_type;
    document.getElementById('difficulty').value = question.difficulty;
    document.getElementById('marks').value = question.marks;
    document.getElementById('question_text').value = question.question_text;
    document.getElementById('answer').value = question.answer || '';

    // Handle MCQ options if applicable
    if (question.question_type === 'multiple_choice' && question.options) {
        const options = JSON.parse(question.options);
        document.querySelector('input[name="option_a"]').value = options.option_a || '';
        document.querySelector('input[name="option_b"]').value = options.option_b || '';
        document.querySelector('input[name="option_c"]').value = options.option_c || '';
        document.querySelector('input[name="option_d"]').value = options.option_d || '';

        // Set correct answer
        if (question.correct_answer) {
            document.querySelector(`input[name="correct_answer"][value="${question.correct_answer}"]`).checked = true;
        }
    }

    // Trigger question type change to show/hide appropriate sections
    handleQuestionTypeChange();

    // Update submit button text
    const submitBtn = document.querySelector('#questionForm button[type="submit"]');
    if (submitBtn) {
        submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Update Question';
    }

    // Update draft button text
    const draftBtn = document.querySelector('button[onclick="saveAsDraft()"]');
    if (draftBtn) {
        draftBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Save Changes';
    }
}

// View question function
function viewQuestion(id) {
    fetch(`<?= site_url('staff/getQuestionDetails') ?>/${id}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showQuestionViewModal(data.question);
        } else {
            showNotification('Error loading question: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error loading question details', 'error');
    });
}

// Delete question function
function deleteQuestion(id) {
    showConfirmModal(
        'Delete Question',
        'Are you sure you want to delete this question? This action cannot be undone.',
        () => {
            fetch(`<?= site_url('staff/deleteQuestion') ?>/${id}`, {
                method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Question deleted successfully!', 'success');
                loadQuestions(); // Refresh the questions list
            } else {
                showNotification('Error deleting question: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error deleting question', 'error');
        });
        }
    );
}

// Initialize create question form
function initializeCreateQuestionForm() {
    console.log('Initializing create question form');

    const standardSelect = document.getElementById('standard');
    const subjectSelect = document.getElementById('subject');
    const questionTypeSelect = document.getElementById('question_type');
    const questionForm = document.getElementById('questionForm');

    console.log('Form elements:', {standardSelect, subjectSelect, questionTypeSelect, questionForm});

    // Add event listeners if not already added
    if (standardSelect && !standardSelect.hasAttribute('data-listener-added')) {
        standardSelect.addEventListener('change', populateSubjects);
        standardSelect.setAttribute('data-listener-added', 'true');
        console.log('Standard select listener added');
    }

    if (subjectSelect && !subjectSelect.hasAttribute('data-listener-added')) {
        subjectSelect.addEventListener('change', populateChapters);
        subjectSelect.setAttribute('data-listener-added', 'true');
        console.log('Subject select listener added');
    }

    if (questionTypeSelect && !questionTypeSelect.hasAttribute('data-listener-added')) {
        questionTypeSelect.addEventListener('change', handleQuestionTypeChange);
        questionTypeSelect.setAttribute('data-listener-added', 'true');
        console.log('Question type listener added');
    }

    if (questionForm && !questionForm.hasAttribute('data-listener-added')) {
        questionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitQuestion();
        });
        questionForm.setAttribute('data-listener-added', 'true');
        console.log('Form submit listener added');
    }
}

// Show question view modal
function showQuestionViewModal(question) {
    document.getElementById('view-subject').textContent = question.subject;
    document.getElementById('view-standard').textContent = question.standard;
    document.getElementById('view-chapter').textContent = question.chapter || 'Not specified';
    document.getElementById('view-topic').textContent = question.topic_name || 'Not specified';
    document.getElementById('view-type').textContent = getQuestionTypeText(question.question_type);
    document.getElementById('view-marks').textContent = question.marks;
    document.getElementById('view-question-text').textContent = question.question_text;
    document.getElementById('view-answer').textContent = question.answer || 'No answer provided';

    // Handle status
    const statusClass = getStatusClass(question.status);
    const statusText = getStatusText(question.status);
    document.getElementById('view-status').innerHTML = `<span class="${statusClass}">${statusText}</span>`;

    // Handle MCQ options
    const optionsDiv = document.getElementById('view-options');
    const optionsList = document.getElementById('view-options-list');

    if (question.question_type === 'multiple_choice' && question.options) {
        const options = JSON.parse(question.options);
        let optionsHtml = '';

        ['A', 'B', 'C', 'D'].forEach(letter => {
            if (options[`option_${letter.toLowerCase()}`]) {
                const isCorrect = question.correct_answer === letter;
                optionsHtml += `
                    <div class="flex items-center ${isCorrect ? 'bg-green-50 border border-green-200 rounded p-2' : 'p-2'}">
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs mr-3">${letter}</span>
                        <span class="text-gray-800">${options[`option_${letter.toLowerCase()}`]}</span>
                        ${isCorrect ? '<i class="fas fa-check text-green-600 ml-auto"></i>' : ''}
                    </div>
                `;
            }
        });

        optionsList.innerHTML = optionsHtml;
        optionsDiv.classList.remove('hidden');
    } else {
        optionsDiv.classList.add('hidden');
    }

    // Handle admin feedback
    const feedbackDiv = document.getElementById('view-feedback');
    const feedbackText = document.getElementById('view-feedback-text');

    if (question.admin_feedback) {
        feedbackText.textContent = question.admin_feedback;
        feedbackDiv.classList.remove('hidden');
    } else {
        feedbackDiv.classList.add('hidden');
    }

    // Show modal
    document.getElementById('questionViewModal').classList.remove('hidden');
}

// Hide question view modal
function hideQuestionViewModal() {
    document.getElementById('questionViewModal').classList.add('hidden');
}

// Cancel edit and reset form
function cancelEdit() {
    const form = document.getElementById('questionForm');

    // Reset form
    form.reset();
    form.removeAttribute('data-edit-id');

    // Reset form title
    const formTitle = document.querySelector('#create-question-section h3');
    if (formTitle) {
        formTitle.textContent = 'Create New Question - Tamil Nadu SSLC/HSC Format';
    }

    // Reset button texts
    const submitBtn = document.querySelector('#questionForm button[type="submit"]');
    if (submitBtn) {
        submitBtn.innerHTML = 'Submit for Review';
    }

    const draftBtn = document.querySelector('button[onclick="saveAsDraft()"]');
    if (draftBtn) {
        draftBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Save as Draft';
    }

    // Hide MCQ options and show answer section
    const mcqOptions = document.getElementById('mcq-options');
    const answerSection = document.getElementById('answer-section');
    if (mcqOptions) mcqOptions.classList.add('hidden');
    if (answerSection) answerSection.classList.remove('hidden');

    // Go back to dashboard
    showSection('dashboard');
}

// Show subject questions modal
function showSubjectQuestions(subject) {
    document.getElementById('subject-modal-title').textContent = `${subject} Questions`;
    document.getElementById('subjectQuestionsModal').classList.remove('hidden');

    // Load questions for this subject
    fetch(`<?= site_url('staff/getQuestionsBySubject') ?>/${encodeURIComponent(subject)}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update statistics
            const stats = calculateSubjectStats(data.questions);
            updateSubjectStats(stats);

            // Update questions table
            updateSubjectQuestionsTable(data.questions);
        } else {
            showNotification('Error loading questions: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error loading questions', 'error');
    });
}

// Hide subject questions modal
function hideSubjectQuestionsModal() {
    document.getElementById('subjectQuestionsModal').classList.add('hidden');
}

// Calculate subject statistics
function calculateSubjectStats(questions) {
    return {
        total: questions.length,
        approved: questions.filter(q => q.status === 'approved').length,
        pending: questions.filter(q => q.status === 'pending').length,
        rejected: questions.filter(q => q.status === 'rejected').length,
        draft: questions.filter(q => q.status === 'draft').length
    };
}

// Update subject statistics display
function updateSubjectStats(stats) {
    const statsContainer = document.getElementById('subject-stats');
    statsContainer.innerHTML = `
        <div class="text-center p-4 bg-blue-50 rounded-lg">
            <div class="text-3xl font-bold text-blue-600">${stats.total}</div>
            <div class="text-sm text-blue-600">Total Questions</div>
        </div>
        <div class="text-center p-4 bg-green-50 rounded-lg">
            <div class="text-3xl font-bold text-green-600">${stats.approved}</div>
            <div class="text-sm text-green-600">Approved</div>
        </div>
        <div class="text-center p-4 bg-yellow-50 rounded-lg">
            <div class="text-3xl font-bold text-yellow-600">${stats.pending}</div>
            <div class="text-sm text-yellow-600">Pending</div>
        </div>
        <div class="text-center p-4 bg-red-50 rounded-lg">
            <div class="text-3xl font-bold text-red-600">${stats.rejected}</div>
            <div class="text-sm text-red-600">Rejected</div>
        </div>
    `;
}

// Update subject questions table
function updateSubjectQuestionsTable(questions) {
    const tableBody = document.getElementById('subject-questions-table');

    if (questions.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="9" class="text-center py-8 text-gray-500">No questions found</td></tr>';
        return;
    }

    let html = '';
    questions.forEach(question => {
        const statusClass = getStatusClass(question.status);
        const statusText = getStatusText(question.status);
        const questionText = question.question_text.length > 50 ?
                           question.question_text.substring(0, 50) + '...' :
                           question.question_text;

        // Format chapter display
        let chapterDisplay = '-';
        if (question.chapter || question.chapter_name) {
            if (question.chapter && question.chapter !== 'general') {
                chapterDisplay = question.chapter;
            } else if (question.chapter_name) {
                chapterDisplay = question.chapter_name;
            }
        }

        // Format topic display
        let topicDisplay = question.topic_name || '-';

        // Determine available actions
        let actionsHtml = '';
        if (question.status === 'draft' || question.status === 'rejected') {
            actionsHtml += `<button class="text-blue-600 hover:underline mr-2" onclick="editQuestion(${question.id}); hideSubjectQuestionsModal();" title="Edit">
                <i class="fas fa-edit"></i>
            </button>`;
        }
        actionsHtml += `<button class="text-gray-600 hover:underline" onclick="viewQuestion(${question.id}); hideSubjectQuestionsModal();" title="View">
            <i class="fas fa-eye"></i>
        </button>`;

        html += `
            <tr class="bg-white border-b hover:bg-gray-50">
                <td class="px-6 py-4" title="${question.question_text}">${questionText}</td>
                <td class="px-6 py-4">
                    <span class="text-sm ${chapterDisplay === '-' ? 'text-gray-400' : 'text-gray-700'}" title="${question.chapter_name || question.chapter || 'No chapter specified'}">${chapterDisplay}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm ${topicDisplay === '-' ? 'text-gray-400' : 'text-gray-700'}" title="${question.topic_name || 'No topic specified'}">${topicDisplay}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm font-medium text-blue-600">Std ${question.standard}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm">${getQuestionTypeText(question.question_type)}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="font-medium text-green-600">${question.marks}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="${statusClass}">${statusText}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm text-gray-500">${formatDate(question.created_at)}</span>
                </td>
                <td class="px-6 py-4">${actionsHtml}</td>
            </tr>
        `;
    });

    tableBody.innerHTML = html;
}

// Create question for specific subject
function createQuestionForSubject(subject) {
    showSection('create-question');

    // Pre-select the subject when form is ready
    setTimeout(() => {
        const subjectSelect = document.getElementById('subject');
        if (subjectSelect) {
            // First populate subjects, then select
            const standardSelect = document.getElementById('standard');
            if (standardSelect.value) {
                populateSubjects();
                setTimeout(() => {
                    subjectSelect.value = subject;
                }, 500);
            }
        }
    }, 200);
}

// Format date helper
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-IN', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
}

// Test function
function testSubjects() {
    console.log('Test button clicked');
    const standardSelect = document.getElementById('standard');
    if (standardSelect) {
        standardSelect.value = '10';
        populateSubjects();
    }
}

// Toggle custom subject input
function toggleCustomSubject() {
    const subjectSelect = document.getElementById('subject');
    const customSubjectInput = document.getElementById('custom_subject');

    if (subjectSelect && customSubjectInput) {
        if (subjectSelect.value === 'custom') {
            customSubjectInput.classList.remove('hidden');
            customSubjectInput.required = true;
            customSubjectInput.focus();
        } else {
            customSubjectInput.classList.add('hidden');
            customSubjectInput.required = false;
            customSubjectInput.value = '';
        }
    }
}

// Toggle custom chapter input
function toggleCustomChapter() {
    const chapterSelect = document.getElementById('chapter');
    const customChapterInput = document.getElementById('custom_chapter');

    if (chapterSelect && customChapterInput) {
        if (chapterSelect.value === 'custom') {
            customChapterInput.classList.remove('hidden');
            customChapterInput.focus();
        } else {
            customChapterInput.classList.add('hidden');
            customChapterInput.value = '';
        }
    }
}

// Load detailed reports
function loadDetailedReports() {
    const reportsContent = document.getElementById('reports-content');

    // Show loading
    reportsContent.innerHTML = `
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-spinner fa-spin mr-2"></i>Loading reports...
        </div>
    `;

    fetch('<?= site_url('staff/getDetailedReports') ?>', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayDetailedReports(data.reports);
        } else {
            reportsContent.innerHTML = `
                <div class="text-center py-8 text-red-500">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Error loading reports
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        reportsContent.innerHTML = `
            <div class="text-center py-8 text-red-500">
                <i class="fas fa-exclamation-triangle mr-2"></i>Error loading reports
            </div>
        `;
    });
}

// Display detailed reports
function displayDetailedReports(reports) {
    const reportsContent = document.getElementById('reports-content');

    let html = `
        <!-- Overall Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
                <div class="text-3xl font-bold text-blue-600">${reports.overall.total_questions || 0}</div>
                <div class="text-sm text-blue-600">Total Questions</div>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-lg p-6 text-center">
                <div class="text-3xl font-bold text-green-600">${reports.overall.approved_questions || 0}</div>
                <div class="text-sm text-green-600">Approved</div>
            </div>
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                <div class="text-3xl font-bold text-yellow-600">${reports.overall.pending_questions || 0}</div>
                <div class="text-sm text-yellow-600">Pending</div>
            </div>
            <div class="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
                <div class="text-3xl font-bold text-red-600">${reports.overall.rejected_questions || 0}</div>
                <div class="text-sm text-red-600">Rejected</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Subject-wise Statistics -->
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Subject-wise Breakdown</h4>
                <div class="space-y-3">
    `;

    if (reports.subjects && reports.subjects.length > 0) {
        reports.subjects.forEach(subject => {
            const approvalRate = subject.total_questions > 0 ?
                Math.round((subject.approved / subject.total_questions) * 100) : 0;

            html += `
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                    <div class="flex items-center">
                        <i class="${getSubjectIcon(subject.subject)} ${getSubjectColor(subject.subject)} mr-3"></i>
                        <span class="font-medium">${subject.subject}</span>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-medium">${subject.total_questions} questions</div>
                        <div class="text-xs text-gray-500">${approvalRate}% approved</div>
                    </div>
                </div>
            `;
        });
    } else {
        html += '<div class="text-center text-gray-500 py-4">No subjects data available</div>';
    }

    html += `
                </div>
            </div>

            <!-- Question Types Distribution -->
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Question Types</h4>
                <div class="space-y-3">
    `;

    if (reports.question_types && reports.question_types.length > 0) {
        const totalQuestions = reports.question_types.reduce((sum, type) => sum + parseInt(type.count), 0);

        reports.question_types.forEach(type => {
            const percentage = totalQuestions > 0 ? Math.round((type.count / totalQuestions) * 100) : 0;
            const typeText = getQuestionTypeText(type.question_type);

            html += `
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                    <span class="font-medium">${typeText}</span>
                    <div class="text-right">
                        <div class="text-sm font-medium">${type.count}</div>
                        <div class="text-xs text-gray-500">${percentage}%</div>
                    </div>
                </div>
            `;
        });
    } else {
        html += '<div class="text-center text-gray-500 py-4">No question types data available</div>';
    }

    html += `
                </div>
            </div>
        </div>

        <!-- Monthly Statistics -->
        <div class="mt-8 bg-white border border-gray-200 rounded-lg p-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Monthly Activity (Last 6 Months)</h4>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left">Month</th>
                            <th class="px-4 py-3 text-center">Questions Created</th>
                            <th class="px-4 py-3 text-center">Approved</th>
                            <th class="px-4 py-3 text-center">Approval Rate</th>
                        </tr>
                    </thead>
                    <tbody>
    `;

    if (reports.monthly && reports.monthly.length > 0) {
        reports.monthly.forEach(month => {
            const approvalRate = month.questions_created > 0 ?
                Math.round((month.approved / month.questions_created) * 100) : 0;
            const monthName = new Date(month.month + '-01').toLocaleDateString('en-IN', {
                year: 'numeric',
                month: 'long'
            });

            html += `
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">${monthName}</td>
                    <td class="px-4 py-3 text-center">${month.questions_created}</td>
                    <td class="px-4 py-3 text-center text-green-600">${month.approved}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-1 rounded-full text-xs ${approvalRate >= 80 ? 'bg-green-100 text-green-800' : approvalRate >= 60 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'}">
                            ${approvalRate}%
                        </span>
                    </td>
                </tr>
            `;
        });
    } else {
        html += '<tr><td colspan="4" class="text-center py-4 text-gray-500">No monthly data available</td></tr>';
    }

    html += `
                    </tbody>
                </table>
            </div>
        </div>
    `;

    reportsContent.innerHTML = html;
}

// Load recent activities
function loadRecentActivities() {
    const activitiesList = document.getElementById('recent-activities-list');

    activitiesList.innerHTML = `
        <div class="text-center py-4 text-gray-500">
            <i class="fas fa-spinner fa-spin mr-2"></i>Loading activities...
        </div>
    `;

    fetch('<?= site_url('staff/getRecentActivities') ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayRecentActivities(data.activities);
            } else {
                activitiesList.innerHTML = `
                    <div class="text-center py-4 text-red-500">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Failed to load activities
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading activities:', error);
            activitiesList.innerHTML = `
                <div class="text-center py-4 text-red-500">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Error loading activities
                </div>
            `;
        });
}

// Display recent activities
function displayRecentActivities(activities) {
    const activitiesList = document.getElementById('recent-activities-list');

    if (activities.length === 0) {
        activitiesList.innerHTML = `
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-history text-4xl mb-4"></i>
                <p class="text-lg font-medium">No recent activities</p>
                <p class="text-sm">Start creating questions to see your activities here</p>
            </div>
        `;
        return;
    }

    const activitiesHtml = activities.map(activity => {
        const colorClasses = {
            'gray': 'bg-gray-50 border-gray-200',
            'yellow': 'bg-yellow-50 border-yellow-200',
            'green': 'bg-green-50 border-green-200',
            'red': 'bg-red-50 border-red-200',
            'blue': 'bg-blue-50 border-blue-200'
        };

        const iconColorClasses = {
            'gray': 'text-gray-600 bg-gray-100',
            'yellow': 'text-yellow-600 bg-yellow-100',
            'green': 'text-green-600 bg-green-100',
            'red': 'text-red-600 bg-red-100',
            'blue': 'text-blue-600 bg-blue-100'
        };

        return `
            <div class="flex items-start p-3 ${colorClasses[activity.color]} rounded-lg border">
                <div class="w-8 h-8 ${iconColorClasses[activity.color]} rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                    <i class="${activity.icon} text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800">${activity.message}</p>
                    <p class="text-xs text-gray-500 mt-1">${activity.time_ago}</p>
                    ${activity.feedback ? `<p class="text-xs text-red-600 mt-1 italic">"${activity.feedback}"</p>` : ''}
                    <p class="text-xs text-gray-400 mt-1 truncate">${activity.question_text}</p>
                </div>
            </div>
        `;
    }).join('');

    activitiesList.innerHTML = `<div class="space-y-3">${activitiesHtml}</div>`;
}

// Global variables for filtering
let allQuestions = [];
let filteredQuestions = [];

// Apply filters to questions
function applyFilters() {
    const statusFilter = document.getElementById('filter-status').value;
    const subjectFilter = document.getElementById('filter-subject').value;
    const chapterFilter = document.getElementById('filter-chapter').value;
    const typeFilter = document.getElementById('filter-type').value;
    const topicFilter = document.getElementById('filter-topic').value.toLowerCase();
    const searchFilter = document.getElementById('filter-search').value.toLowerCase();

    filteredQuestions = allQuestions.filter(question => {
        const matchesStatus = !statusFilter || question.status === statusFilter;
        const matchesSubject = !subjectFilter || question.subject === subjectFilter;
        const matchesType = !typeFilter || question.question_type === typeFilter;

        // Chapter filter
        const matchesChapter = !chapterFilter ||
            question.chapter === chapterFilter ||
            question.chapter_name === chapterFilter;

        // Topic filter
        const matchesTopic = !topicFilter ||
            (question.topic_name && question.topic_name.toLowerCase().includes(topicFilter));

        // Search filter (searches across question text, subject, chapter, and topic)
        const matchesSearch = !searchFilter ||
            question.question_text.toLowerCase().includes(searchFilter) ||
            question.subject.toLowerCase().includes(searchFilter) ||
            (question.chapter && question.chapter.toLowerCase().includes(searchFilter)) ||
            (question.chapter_name && question.chapter_name.toLowerCase().includes(searchFilter)) ||
            (question.topic_name && question.topic_name.toLowerCase().includes(searchFilter));

        return matchesStatus && matchesSubject && matchesChapter && matchesType && matchesTopic && matchesSearch;
    });

    displayFilteredQuestions();
    updateFilterResultsCount();
    updateFilterIndicators();
}

// Clear all filters
function clearFilters() {
    document.getElementById('filter-status').value = '';
    document.getElementById('filter-subject').value = '';
    document.getElementById('filter-chapter').value = '';
    document.getElementById('filter-type').value = '';
    document.getElementById('filter-topic').value = '';
    document.getElementById('filter-search').value = '';

    filteredQuestions = [...allQuestions];
    displayFilteredQuestions();
    updateFilterResultsCount();
    updateFilterIndicators();
}

// Update filter results count
function updateFilterResultsCount() {
    const countElement = document.getElementById('filter-results-count');
    if (countElement) {
        countElement.textContent = filteredQuestions.length;
    }
}

// Display filtered questions
function displayFilteredQuestions() {
    const questionsContainer = document.getElementById('questions-table-body');
    if (!questionsContainer) return;

    if (filteredQuestions.length === 0) {
        questionsContainer.innerHTML = `
            <tr>
                <td colspan="9" class="text-center py-8 text-gray-500">
                    <i class="fas fa-search text-2xl mb-2"></i>
                    <p class="font-medium">No questions found</p>
                    <p class="text-sm">Try adjusting your filters or search terms</p>
                </td>
            </tr>
        `;
        return;
    }

    // Use the existing displayQuestions function but with filtered data
    displayQuestions(filteredQuestions);
}

// Populate subject filter dropdown
function populateSubjectFilter(questions) {
    const subjectFilter = document.getElementById('filter-subject');
    if (!subjectFilter) return;

    // Filter out test subjects and get unique subjects
    const subjects = [...new Set(questions
        .filter(q => q.subject && !q.subject.toLowerCase().includes('test'))
        .map(q => q.subject))]
        .sort();

    // Clear existing options except "All Subjects"
    subjectFilter.innerHTML = '<option value="">All Subjects</option>';

    subjects.forEach(subject => {
        const option = document.createElement('option');
        option.value = subject;
        option.textContent = subject;
        subjectFilter.appendChild(option);
    });

    // Also populate chapter filter
    populateChapterFilter(questions);
}

// Populate chapter filter dropdown
function populateChapterFilter(questions) {
    const chapterFilter = document.getElementById('filter-chapter');
    if (!chapterFilter) return;

    // Get unique chapters (both from chapter and chapter_name fields)
    const chapters = new Set();
    questions.forEach(q => {
        if (q.chapter && q.chapter !== 'general') {
            chapters.add(q.chapter);
        }
        if (q.chapter_name) {
            chapters.add(q.chapter_name);
        }
    });

    const sortedChapters = [...chapters].sort();

    // Clear existing options except "All Chapters"
    chapterFilter.innerHTML = '<option value="">All Chapters</option>';

    sortedChapters.forEach(chapter => {
        const option = document.createElement('option');
        option.value = chapter;
        option.textContent = chapter;
        chapterFilter.appendChild(option);
    });
}

// Update filter indicators
function updateFilterIndicators() {
    const indicators = document.getElementById('filter-active-indicators');
    if (!indicators) return;

    const activeFilters = [];

    if (document.getElementById('filter-status').value) activeFilters.push('Status');
    if (document.getElementById('filter-subject').value) activeFilters.push('Subject');
    if (document.getElementById('filter-chapter').value) activeFilters.push('Chapter');
    if (document.getElementById('filter-type').value) activeFilters.push('Type');
    if (document.getElementById('filter-topic').value) activeFilters.push('Topic');
    if (document.getElementById('filter-search').value) activeFilters.push('Search');

    if (activeFilters.length > 0) {
        indicators.innerHTML = `<span class="text-blue-600 text-xs">Filtered by: ${activeFilters.join(', ')}</span>`;
    } else {
        indicators.innerHTML = '';
    }
}

// Notification System
let notifications = [];

// Toggle notifications dropdown
function toggleNotifications() {
    const dropdown = document.getElementById('notifications-dropdown');
    const isVisible = dropdown.style.display !== 'none';

    if (isVisible) {
        dropdown.style.display = 'none';
    } else {
        dropdown.style.display = 'block';
        loadNotifications();
    }

    // Close dropdown when clicking outside
    if (!isVisible) {
        document.addEventListener('click', closeNotificationsOnOutsideClick);
    }
}

// Close notifications when clicking outside
function closeNotificationsOnOutsideClick(event) {
    const dropdown = document.getElementById('notifications-dropdown');
    const button = document.getElementById('notification-btn');

    if (!dropdown.contains(event.target) && !button.contains(event.target)) {
        dropdown.style.display = 'none';
        document.removeEventListener('click', closeNotificationsOnOutsideClick);
    }
}

// Load notifications
function loadNotifications() {
    // Simulate notifications based on question status changes
    const recentNotifications = [
        {
            id: 1,
            type: 'approval',
            message: 'Your Mathematics question has been approved',
            time: '2 minutes ago',
            read: false
        },
        {
            id: 2,
            type: 'rejection',
            message: 'Your Science question needs revision',
            time: '1 hour ago',
            read: false
        },
        {
            id: 3,
            type: 'info',
            message: 'New question submission guidelines available',
            time: '2 hours ago',
            read: true
        }
    ];

    notifications = recentNotifications;
    updateNotificationDisplay();
}

// Update notification display
function updateNotificationDisplay() {
    const countElement = document.getElementById('notification-count');
    const listElement = document.getElementById('notifications-list');

    const unreadCount = notifications.filter(n => !n.read).length;

    // Update count badge
    if (unreadCount > 0) {
        countElement.textContent = unreadCount;
        countElement.style.display = 'flex';
    } else {
        countElement.style.display = 'none';
    }

    // Update notifications list
    if (notifications.length === 0) {
        listElement.innerHTML = `
            <div class="p-4 text-center text-gray-500">
                <i class="fas fa-bell-slash text-2xl mb-2"></i>
                <p>No new notifications</p>
            </div>
        `;
    } else {
        listElement.innerHTML = notifications.map(notification => `
            <div class="p-3 border-b border-gray-100 hover:bg-gray-50 ${notification.read ? 'opacity-60' : ''}" onclick="markAsRead(${notification.id})">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <i class="fas ${getNotificationIcon(notification.type)} text-${getNotificationColor(notification.type)}-500"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-800 ${notification.read ? '' : 'font-medium'}">${notification.message}</p>
                        <p class="text-xs text-gray-500 mt-1">${notification.time}</p>
                    </div>
                    ${!notification.read ? '<div class="w-2 h-2 bg-blue-500 rounded-full"></div>' : ''}
                </div>
            </div>
        `).join('');
    }
}

// Get notification icon based on type
function getNotificationIcon(type) {
    switch (type) {
        case 'approval': return 'fa-check-circle';
        case 'rejection': return 'fa-times-circle';
        case 'info': return 'fa-info-circle';
        default: return 'fa-bell';
    }
}

// Get notification color based on type
function getNotificationColor(type) {
    switch (type) {
        case 'approval': return 'green';
        case 'rejection': return 'red';
        case 'info': return 'blue';
        default: return 'gray';
    }
}

// Mark notification as read
function markAsRead(notificationId) {
    const notification = notifications.find(n => n.id === notificationId);
    if (notification) {
        notification.read = true;
        updateNotificationDisplay();
    }
}

// Mark all notifications as read
function markAllAsRead() {
    notifications.forEach(n => n.read = true);
    updateNotificationDisplay();
}

// Question Papers Management Functions - Following exact pattern as loadQuestions()
function loadQuestionPapers() {
    console.log('🔄 loadQuestionPapers called');

    const gridDiv = document.getElementById('question-papers-grid');
    if (!gridDiv) {
        console.error('❌ question-papers-grid element not found');
        return;
    }

    // Show loading - exactly like questions
    gridDiv.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin mr-2"></i>Loading question papers...</div>';

    console.log('📡 Fetching question papers from API...');
    fetch('<?= site_url('staff/getQuestionPapers') ?>', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        console.log('📡 Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('📊 Question Papers API Response:', data);

        if (data.success) {
            if (data.data && data.data.length > 0) {
                console.log(`✅ Found ${data.data.length} question papers`);
                displayQuestionPapers(data.data);
            } else {
                console.log('⚠️ No question papers found');
                gridDiv.innerHTML = '<div class="text-center py-8 text-gray-500">No question papers found</div>';
            }
        } else {
            gridDiv.innerHTML = '<div class="text-center py-8 text-red-500">Error loading question papers</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        gridDiv.innerHTML = '<div class="text-center py-8 text-red-500">Error loading question papers</div>';
    });
}

// Helper functions for question paper display
function getStatusBadgeClass(status) {
    const classes = {
        'draft': 'bg-gray-100 text-gray-800',
        'pending_review': 'bg-yellow-100 text-yellow-800',
        'approved': 'bg-green-100 text-green-800',
        'rejected': 'bg-red-100 text-red-800',
        'published': 'bg-blue-100 text-blue-800'
    };
    return classes[status] || 'bg-gray-100 text-gray-800';
}

function getStatusIcon(status) {
    const icons = {
        'draft': 'fas fa-edit',
        'pending_review': 'fas fa-clock',
        'approved': 'fas fa-check-circle',
        'rejected': 'fas fa-times-circle',
        'published': 'fas fa-globe'
    };
    return icons[status] || 'fas fa-file';
}

// Load approved questions for dashboard display
function loadDashboardApprovedQuestions() {
    const container = document.getElementById('dashboard-approved-questions');
    if (!container) return;

    fetch('<?= site_url('staff/getQuestions') ?>', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.questions) {
            // Filter only approved questions and limit to 6 for dashboard
            const approvedQuestions = data.questions
                .filter(q => q.status === 'approved')
                .slice(0, 6);

            displayDashboardApprovedQuestions(approvedQuestions);
        } else {
            container.innerHTML = `
                <div class="text-center py-8 col-span-full">
                    <i class="fas fa-exclamation-triangle text-gray-300 text-2xl mb-2"></i>
                    <p class="text-gray-500">No approved questions found</p>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error loading approved questions:', error);
        container.innerHTML = `
            <div class="text-center py-8 col-span-full">
                <i class="fas fa-exclamation-triangle text-red-300 text-2xl mb-2"></i>
                <p class="text-red-500">Error loading approved questions</p>
            </div>
        `;
    });
}

function displayDashboardApprovedQuestions(questions) {
    const container = document.getElementById('dashboard-approved-questions');
    if (!container) return;

    if (questions.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 col-span-full">
                <i class="fas fa-check-circle text-green-300 text-4xl mb-4"></i>
                <h4 class="text-lg font-medium text-gray-600 mb-2">No Approved Questions Yet</h4>
                <p class="text-gray-500 mb-4">Create questions and get them approved to see them here</p>
                <button onclick="showSection('create-question')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i>Create Question
                </button>
            </div>
        `;
        return;
    }

    let html = '';
    questions.forEach(question => {
        const questionText = question.question_text.length > 80
            ? question.question_text.substring(0, 80) + '...'
            : question.question_text;

        html += `
            <div class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <div class="flex items-center mb-2">
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i>Approved
                            </span>
                            <span class="ml-2 px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">
                                ${question.subject}
                            </span>
                        </div>
                        <p class="text-sm text-gray-800 mb-2">${questionText}</p>
                        <div class="flex items-center text-xs text-gray-500 space-x-3">
                            <span><i class="fas fa-layer-group mr-1"></i>Std ${question.standard}</span>
                            <span><i class="fas fa-star mr-1"></i>${question.marks} marks</span>
                            <span><i class="fas fa-tag mr-1"></i>${question.question_type}</span>
                        </div>
                    </div>
                </div>

                <!-- Staff Details -->
                <div class="mt-3 pt-3 border-t border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-user-circle text-gray-400 mr-2"></i>
                            <div>
                                <p class="text-xs font-medium text-gray-700">${question.created_by_name || 'Unknown'}</p>
                                <p class="text-xs text-gray-500">${question.created_by_designation || 'Staff'}</p>
                            </div>
                        </div>
                        <span class="text-xs text-gray-400">${formatDate(question.created_at)}</span>
                    </div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
}

// Load question papers for dashboard display
function loadDashboardQuestionPapers() {
    const container = document.getElementById('dashboard-question-papers');
    if (!container) return;

    fetch('<?= site_url('staff/getQuestionPapers') ?>', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('📊 Dashboard Question Papers Response:', data);

        if (data.success && data.data) {
            // Limit to 6 most recent papers for dashboard
            const recentPapers = data.data.slice(0, 6);
            displayDashboardQuestionPapers(recentPapers);
        } else {
            container.innerHTML = `
                <div class="text-center py-8 col-span-full">
                    <i class="fas fa-file-alt text-gray-300 text-2xl mb-2"></i>
                    <p class="text-gray-500">No question papers found</p>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error loading dashboard question papers:', error);
        container.innerHTML = `
            <div class="text-center py-8 col-span-full">
                <i class="fas fa-exclamation-triangle text-red-300 text-2xl mb-2"></i>
                <p class="text-red-500">Error loading question papers</p>
            </div>
        `;
    });
}

function displayDashboardQuestionPapers(papers) {
    const container = document.getElementById('dashboard-question-papers');
    if (!container) return;

    if (papers.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 col-span-full">
                <i class="fas fa-file-alt text-gray-300 text-4xl mb-4"></i>
                <h4 class="text-lg font-medium text-gray-600 mb-2">No Question Papers Yet</h4>
                <p class="text-gray-500 mb-4">Create your first question paper to get started</p>
                <button onclick="showCreateQuestionPaperModal(this)" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i>Create Question Paper
                </button>
            </div>
        `;
        return;
    }

    let html = '';
    papers.forEach(paper => {
        html += `
            <div class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <h4 class="text-sm font-semibold text-gray-800 mb-1">${paper.title}</h4>
                        <p class="text-xs text-gray-600">${paper.subject} - Std ${paper.standard}</p>
                    </div>
                    <span class="px-2 py-1 text-xs font-medium rounded-full ${getStatusBadgeClass(paper.status)}">
                        <i class="${getStatusIcon(paper.status)} mr-1"></i>${getStatusText(paper.status)}
                    </span>
                </div>

                <div class="space-y-1 mb-3 text-xs text-gray-600">
                    <div class="flex justify-between">
                        <span>Duration:</span>
                        <span>${paper.duration}h</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Marks:</span>
                        <span>${paper.total_marks}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Questions:</span>
                        <span>${paper.question_count || 0}</span>
                    </div>
                </div>

                ${paper.status === 'rejected' && paper.admin_feedback ? `
                    <div class="mb-3 p-2 bg-red-50 border border-red-200 rounded text-xs">
                        <p class="text-red-700 font-medium">Admin Feedback:</p>
                        <p class="text-red-600">${paper.admin_feedback.substring(0, 100)}${paper.admin_feedback.length > 100 ? '...' : ''}</p>
                    </div>
                ` : ''}

                <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                    <span class="text-xs text-gray-500">${formatDate(paper.created_at)}</span>
                    <div class="flex space-x-1">
                        <button onclick="viewQuestionPaper(${paper.id})"
                                class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded hover:bg-blue-200">
                            <i class="fas fa-eye mr-1"></i>View
                        </button>
                        ${paper.can_edit ? `
                            <button onclick="editQuestionPaper(${paper.id})"
                                    class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded hover:bg-green-200">
                                <i class="fas fa-edit mr-1"></i>Edit
                            </button>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
}

// Helper function to get status text
function getStatusText(status) {
    const statusTexts = {
        'draft': 'Draft',
        'pending_review': 'Pending Review',
        'approved': 'Approved',
        'rejected': 'Rejected',
        'published': 'Published'
    };
    return statusTexts[status] || 'Unknown';
}

function displayQuestionPapers(papers) {
    console.log('🎯 displayQuestionPapers called with:', papers);

    const gridDiv = document.getElementById('question-papers-grid');
    if (!gridDiv) {
        console.error('❌ question-papers-grid element not found');
        return;
    }

    console.log(`📊 Displaying ${papers.length} question papers`);

    if (papers.length === 0) {
        gridDiv.innerHTML = `
            <div class="text-center py-12">
                <i class="fas fa-file-alt text-gray-300 text-6xl mb-4"></i>
                <h4 class="text-lg font-medium text-gray-600 mb-2">No Question Papers Yet</h4>
                <p class="text-gray-500 mb-6">Create your first question paper to get started</p>
                <button onclick="showCreateQuestionPaperModal()" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i>Create Question Paper
                </button>
            </div>
        `;
        return;
    }

    let html = '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">';
    papers.forEach(paper => {
        // Determine status color and text
        let statusColor, statusText;
        switch(paper.status) {
            case 'draft':
                statusColor = 'gray';
                statusText = 'Draft';
                break;
            case 'pending_review':
                statusColor = 'yellow';
                statusText = 'Pending Review';
                break;
            case 'approved':
                statusColor = 'green';
                statusText = 'Approved';
                break;
            case 'rejected':
                statusColor = 'red';
                statusText = 'Rejected';
                break;
            case 'published':
                statusColor = 'blue';
                statusText = 'Published';
                break;
            default:
                statusColor = 'gray';
                statusText = 'Unknown';
        }

        // Enhanced creator info with designation
        const creatorInfo = !paper.is_own_paper ?
            `<div class="mt-2 p-2 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-user-circle text-blue-600 mr-2"></i>
                    <div>
                        <p class="text-xs font-medium text-blue-800">${paper.created_by_name}</p>
                        <p class="text-xs text-blue-600">${paper.created_by_designation || 'Staff'}</p>
                    </div>
                </div>
            </div>` :
            `<div class="mt-2 p-2 bg-gray-50 border border-gray-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-user text-gray-600 mr-2"></i>
                    <p class="text-xs text-gray-700">Your Question Paper</p>
                </div>
            </div>`;

        html += `
            <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition duration-200">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <h4 class="text-lg font-semibold text-gray-800 mb-1">${paper.title}</h4>
                        <p class="text-sm text-gray-600">${paper.subject} - Standard ${paper.standard}</p>
                        ${creatorInfo}
                    </div>
                    <span class="px-3 py-1 text-xs font-medium rounded-full ${getStatusBadgeClass(paper.status)}">
                        <i class="${getStatusIcon(paper.status)} mr-1"></i>${statusText}
                    </span>
                </div>

                <div class="space-y-2 mb-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Duration:</span>
                        <span class="font-medium">${paper.duration} hours</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Total Marks:</span>
                        <span class="font-medium">${paper.total_marks}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Questions:</span>
                        <span class="font-medium">${paper.question_count || 0}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Created:</span>
                        <span class="font-medium">${formatDate(paper.created_at)}</span>
                    </div>
                </div>

                ${paper.status === 'rejected' && paper.admin_feedback ? `
                    <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-circle text-red-500 mr-2 mt-1"></i>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-red-800">Admin Feedback:</p>
                                <p class="text-sm text-red-700 mt-1">${paper.admin_feedback}</p>
                                ${paper.reviewed_by_name ? `<p class="text-xs text-red-600 mt-2">Reviewed by: ${paper.reviewed_by_name}</p>` : ''}
                                ${paper.reviewed_at ? `<p class="text-xs text-red-600">Reviewed on: ${formatDate(paper.reviewed_at)}</p>` : ''}
                            </div>
                        </div>
                    </div>
                ` : ''}

                ${paper.status === 'approved' && paper.reviewed_by_name ? `
                    <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-green-800">Approved by: ${paper.reviewed_by_name}</p>
                                ${paper.reviewed_at ? `<p class="text-xs text-green-600">Approved on: ${formatDate(paper.reviewed_at)}</p>` : ''}
                            </div>
                        </div>
                    </div>
                ` : ''}

                <div class="flex gap-2 flex-wrap">
                    <button onclick="viewQuestionPaper(${paper.id})"
                            class="bg-blue-600 text-white py-2 px-3 rounded text-sm hover:bg-blue-700 transition duration-200">
                        <i class="fas fa-eye mr-1"></i>View
                    </button>
                    ${paper.can_edit ? `
                        <button onclick="editQuestionPaper(${paper.id})"
                                class="bg-green-600 text-white py-2 px-3 rounded text-sm hover:bg-green-700 transition duration-200">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </button>
                    ` : ''}
                    ${paper.can_delete ? `
                        <button onclick="deleteQuestionPaper(${paper.id}, '${paper.title.replace(/'/g, "\\'")}')"
                                class="bg-red-600 text-white py-2 px-3 rounded text-sm hover:bg-red-700 transition duration-200">
                            <i class="fas fa-trash mr-1"></i>Delete
                        </button>
                    ` : ''}
                    ${paper.status === 'approved' ? `
                        ${checkStaffDownloadPermission() ? `
                            <button onclick="downloadStaffQuestionPaper(${paper.id})"
                                    class="bg-purple-600 text-white py-2 px-3 rounded text-sm hover:bg-purple-700 transition duration-200">
                                <i class="fas fa-download mr-1"></i>PDF
                            </button>
                            <button onclick="downloadStaffAnswerKey(${paper.id})"
                                    class="bg-orange-600 text-white py-2 px-3 rounded text-sm hover:bg-orange-700 transition duration-200">
                                <i class="fas fa-key mr-1"></i>Key
                            </button>
                        ` : `
                            <button disabled class="bg-gray-400 text-white py-2 px-3 rounded text-sm cursor-not-allowed" title="Download not available for your role">
                                <i class="fas fa-lock mr-1"></i>PDF
                            </button>
                            <button disabled class="bg-gray-400 text-white py-2 px-3 rounded text-sm cursor-not-allowed" title="Download not available for your role">
                                <i class="fas fa-lock mr-1"></i>Key
                            </button>
                        `}
                        ${!paper.is_own_paper ? `
                            <span class="bg-green-100 text-green-800 py-2 px-3 rounded text-sm font-medium">
                                <i class="fas fa-check-circle mr-1"></i>Approved
                            </span>
                        ` : ''}
                    ` : ''}
                </div>
            </div>
        `;
    });

    html += '</div>'; // Close the grid container
    gridDiv.innerHTML = html;
}

function showCreateQuestionPaperModal(buttonElement = null) {
    // Protect button from multiple clicks
    if (buttonElement && !protectButton(buttonElement, 'Opening...')) {
        return; // Already processing
    }

    const modal = document.getElementById('templateSelectionModal');
    if (modal) {
        modal.classList.remove('hidden');

        // Reset any previous selections
        resetTemplateSelection();

        // Restore button after modal opens
        if (buttonElement) {
            setTimeout(() => restoreButton(buttonElement), 500);
        }
    } else {
        console.error('Template selection modal not found!');
        if (buttonElement) restoreButton(buttonElement);
        showNotification('Error opening template selection', 'error');
    }
}

function resetTemplateSelection() {
    // Clear any previous template selections
    window.selectedTemplate = null;

    // Reset template buttons to default state
    const templateButtons = document.querySelectorAll('[onclick*="selectTemplate"]');
    templateButtons.forEach(button => {
        button.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50');
    });
}

function hideTemplateSelectionModal() {
    document.getElementById('templateSelectionModal').classList.add('hidden');
}

// Template Selection and Question Paper Creation


function loadSSLCTemplate() {
    showSubjectModal('sslc');
}

function loadHSC1Template() {
    showSubjectModal('hsc1');
}

function loadHSC2Template() {
    showSubjectModal('hsc2');
}

function loadCustomTemplate() {
    showCustomTemplateForm();
}

// Show custom template form with standard (1-12) and subject input
function showCustomTemplateForm() {
    const modalHTML = `
        <div id="customTemplateModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Custom Template Setup</h3>
                        <p class="text-sm text-gray-600">Select standard and enter subject</p>
                    </div>
                    <button class="text-gray-500 hover:text-gray-700" onclick="closeCustomTemplateModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-6">
                    <form id="customTemplateSetupForm">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Standard *</label>
                            <select id="customStandard" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">Select Standard</option>
                                <option value="1">1st Standard</option>
                                <option value="2">2nd Standard</option>
                                <option value="3">3rd Standard</option>
                                <option value="4">4th Standard</option>
                                <option value="5">5th Standard</option>
                                <option value="6">6th Standard</option>
                                <option value="7">7th Standard</option>
                                <option value="8">8th Standard</option>
                                <option value="9">9th Standard</option>
                                <option value="10">10th Standard</option>
                                <option value="11">11th Standard</option>
                                <option value="12">12th Standard</option>
                            </select>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                            <input type="text" id="customSubject" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                   placeholder="e.g., Tamil, English, Mathematics, Science, Social Science, Hindi, Moral, General Knowledge">
                            <p class="text-xs text-gray-500 mt-1">Common subjects: Tamil, English, Mathematics, Science, Social Science, Hindi, Moral, General Knowledge (GK)</p>
                        </div>

                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="closeCustomTemplateModal()"
                                    class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition duration-200">
                                Cancel
                            </button>
                            <button type="submit"
                                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-200">
                                <i class="fas fa-arrow-right mr-2"></i>Continue
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', modalHTML);

    // Add form submit handler
    document.getElementById('customTemplateSetupForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const standard = document.getElementById('customStandard').value;
        const subject = document.getElementById('customSubject').value.trim();

        if (!standard || !subject) {
            showNotification('Please select standard and enter subject', 'error');
            return;
        }

        // Set up the custom template data
        window.selectedTemplate = {
            type: 'custom',
            subject: subject.toLowerCase().replace(/\s+/g, ''),
            template: getTemplateData('custom'),
            standard: standard
        };

        // Close the modal
        closeCustomTemplateModal();

        // Show the question paper form
        showQuestionPaperForm(subject, 'custom');
    });
}

function closeCustomTemplateModal() {
    const modal = document.getElementById('customTemplateModal');
    if (modal) {
        modal.remove();
    }
}

function showSubjectModal(templateType) {
    const subjects = getSubjectsForTemplate(templateType);

    let modalHTML = `
        <div id="subjectSelectionModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Select Subject</h3>
                        <p class="text-sm text-gray-600 mt-1">Choose the subject for your ${templateType.toUpperCase()} question paper</p>
                    </div>
                    <button class="text-gray-500 hover:text-gray-700" onclick="closeSubjectModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    `;

    subjects.forEach(subject => {
        modalHTML += `
            <div class="border border-gray-200 rounded-lg p-4 hover:border-green-500 hover:bg-green-50 cursor-pointer transition-all"
                 onclick="selectSubjectTemplate('${subject.key}', '${templateType}')">
                <div class="text-center">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <i class="fas ${subject.icon} text-green-600"></i>
                    </div>
                    <h4 class="font-medium text-gray-800">${subject.name}</h4>
                    <p class="text-sm text-gray-600 mt-1">${subject.description}</p>
                </div>
            </div>
        `;
    });

    modalHTML += `
                    </div>
                </div>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

function getSubjectsForTemplate(templateType) {
    const subjects = {
        'sslc': [
            { key: 'mathematics', name: 'Mathematics', icon: 'fas fa-calculator', description: 'Algebra, Geometry, Statistics' },
            { key: 'science', name: 'Science', icon: 'fas fa-flask', description: 'Physics, Chemistry, Biology' },
            { key: 'socialScience', name: 'Social Science', icon: 'fas fa-globe', description: 'History, Geography, Civics' },
            { key: 'tamil', name: 'Tamil', icon: 'fas fa-language', description: 'Literature and Grammar' },
            { key: 'english', name: 'English', icon: 'fas fa-book', description: 'Literature and Grammar' }
        ],
        'hsc1': [
            // Common Subjects
            { key: 'tamil', name: 'Tamil', icon: 'fas fa-language', description: 'Literature and Grammar' },
            { key: 'english', name: 'English', icon: 'fas fa-book', description: 'Literature and Grammar' },

            // Science Group
            { key: 'mathematics', name: 'Mathematics', icon: 'fas fa-calculator', description: 'Advanced Mathematics' },
            { key: 'physics', name: 'Physics', icon: 'fas fa-atom', description: 'Mechanics, Waves, Heat' },
            { key: 'chemistry', name: 'Chemistry', icon: 'fas fa-flask', description: 'Organic, Inorganic' },
            { key: 'biology', name: 'Biology', icon: 'fas fa-dna', description: 'Botany, Zoology' },
            { key: 'computerScience', name: 'Computer Science', icon: 'fas fa-laptop-code', description: 'Programming, Data Structures' },

            // Commerce Group
            { key: 'accountancy', name: 'Accountancy', icon: 'fas fa-calculator', description: 'Financial Accounting, Cost Accounting' },
            { key: 'commerce', name: 'Commerce', icon: 'fas fa-briefcase', description: 'Business Studies, Trade' },
            { key: 'economics', name: 'Economics', icon: 'fas fa-chart-line', description: 'Micro & Macro Economics' },
            { key: 'businessMaths', name: 'Business Mathematics', icon: 'fas fa-chart-bar', description: 'Statistics, Business Maths' },

            // Arts/Humanities Group
            { key: 'history', name: 'History', icon: 'fas fa-landmark', description: 'Ancient, Medieval, Modern History' },
            { key: 'geography', name: 'Geography', icon: 'fas fa-globe-americas', description: 'Physical, Human Geography' },
            { key: 'politicalScience', name: 'Political Science', icon: 'fas fa-university', description: 'Indian Government, Politics' },
            { key: 'sociology', name: 'Sociology', icon: 'fas fa-users', description: 'Social Studies, Society' },
            { key: 'psychology', name: 'Psychology', icon: 'fas fa-brain', description: 'Human Behavior, Mental Processes' },
            { key: 'philosophy', name: 'Philosophy', icon: 'fas fa-lightbulb', description: 'Logic, Ethics, Metaphysics' }
        ],
        'hsc2': [
            // Common Subjects
            { key: 'tamil', name: 'Tamil', icon: 'fas fa-language', description: 'Literature and Grammar' },
            { key: 'english', name: 'English', icon: 'fas fa-book', description: 'Literature and Grammar' },

            // Science Group
            { key: 'mathematics', name: 'Mathematics', icon: 'fas fa-calculator', description: 'Calculus, Algebra, Differential Equations' },
            { key: 'physics', name: 'Physics', icon: 'fas fa-atom', description: 'Electromagnetism, Modern Physics, Optics' },
            { key: 'chemistry', name: 'Chemistry', icon: 'fas fa-flask', description: 'Physical, Organic, Inorganic Chemistry' },
            { key: 'biology', name: 'Biology', icon: 'fas fa-dna', description: 'Genetics, Ecology, Biotechnology' },
            { key: 'computerScience', name: 'Computer Science', icon: 'fas fa-laptop-code', description: 'Advanced Programming, Data Structures' },

            // Commerce Group
            { key: 'accountancy', name: 'Accountancy', icon: 'fas fa-calculator', description: 'Company Accounts, Analysis of Financial Statements' },
            { key: 'commerce', name: 'Commerce', icon: 'fas fa-briefcase', description: 'Business Studies, Entrepreneurship' },
            { key: 'economics', name: 'Economics', icon: 'fas fa-chart-line', description: 'Indian Economic Development' },
            { key: 'businessMaths', name: 'Business Mathematics', icon: 'fas fa-chart-bar', description: 'Applied Statistics, Operations Research' },

            // Arts/Humanities Group
            { key: 'history', name: 'History', icon: 'fas fa-landmark', description: 'Modern World History, Indian History' },
            { key: 'geography', name: 'Geography', icon: 'fas fa-globe-americas', description: 'India - Physical Features, Resources' },
            { key: 'politicalScience', name: 'Political Science', icon: 'fas fa-university', description: 'Contemporary World Politics' },
            { key: 'sociology', name: 'Sociology', icon: 'fas fa-users', description: 'Social Change and Development in India' },
            { key: 'psychology', name: 'Psychology', icon: 'fas fa-brain', description: 'Psychology and Life' },
            { key: 'philosophy', name: 'Philosophy', icon: 'fas fa-lightbulb', description: 'Ethics and Indian Philosophy' },

            // Additional Subjects
            { key: 'homeScience', name: 'Home Science', icon: 'fas fa-home', description: 'Nutrition, Child Development' },
            { key: 'publicAdministration', name: 'Public Administration', icon: 'fas fa-building', description: 'Administrative Theory, Indian Administration' },
            { key: 'anthropology', name: 'Anthropology', icon: 'fas fa-user-friends', description: 'Cultural and Social Anthropology' },
            { key: 'communicativeEnglish', name: 'Communicative English', icon: 'fas fa-comments', description: 'Advanced English Communication' }
        ],
        'custom': [
            // All subjects available for custom templates
            { key: 'mathematics', name: 'Mathematics', icon: 'fas fa-calculator', description: 'All levels of Mathematics' },
            { key: 'physics', name: 'Physics', icon: 'fas fa-atom', description: 'All Physics topics' },
            { key: 'chemistry', name: 'Chemistry', icon: 'fas fa-flask', description: 'All Chemistry topics' },
            { key: 'biology', name: 'Biology', icon: 'fas fa-dna', description: 'All Biology topics' },
            { key: 'computerScience', name: 'Computer Science', icon: 'fas fa-laptop-code', description: 'Programming and Computer Science' },
            { key: 'english', name: 'English', icon: 'fas fa-book', description: 'English Language and Literature' },
            { key: 'tamil', name: 'Tamil', icon: 'fas fa-language', description: 'Tamil Language and Literature' },
            { key: 'science', name: 'Science', icon: 'fas fa-flask', description: 'General Science' },
            { key: 'socialScience', name: 'Social Science', icon: 'fas fa-globe', description: 'History, Geography, Civics' },
            { key: 'accountancy', name: 'Accountancy', icon: 'fas fa-calculator', description: 'Accounting and Finance' },
            { key: 'commerce', name: 'Commerce', icon: 'fas fa-briefcase', description: 'Business and Commerce' },
            { key: 'economics', name: 'Economics', icon: 'fas fa-chart-line', description: 'Economics and Statistics' },
            { key: 'history', name: 'History', icon: 'fas fa-landmark', description: 'Historical Studies' },
            { key: 'geography', name: 'Geography', icon: 'fas fa-globe-americas', description: 'Physical and Human Geography' },
            { key: 'politicalScience', name: 'Political Science', icon: 'fas fa-university', description: 'Government and Politics' }
        ]
    };

    return subjects[templateType] || [];
}

function closeSubjectModal() {
    const modal = document.getElementById('subjectSelectionModal');
    if (modal) {
        modal.remove();
    }
}

function selectSubjectTemplate(subject, templateType) {
    console.log(`🎯 selectSubjectTemplate called with subject: ${subject}, templateType: ${templateType}`);
    closeSubjectModal();
    showNotification(`${subject.charAt(0).toUpperCase() + subject.slice(1)} template selected! Ready to create question paper.`, 'success');

    // Store selected template data
    const template = getTemplateData(templateType, subject);

    // Map template key to database subject name
    const dbSubjectName = getDbSubjectName(subject);

    window.selectedTemplate = {
        subject: subject,
        dbSubject: dbSubjectName,
        type: templateType,
        template: template
    };

    console.log('🎯 window.selectedTemplate set to:', window.selectedTemplate);

    // Store the database subject name for API calls
    window.selectedSubject = dbSubjectName;

    // Show question paper creation form
    showQuestionPaperForm(subject, templateType);

    // Try to auto-load questions if creation mode is already set
    setTimeout(() => {
        autoLoadQuestionsIfReady();
    }, 1000);
}

// Map template keys to database subject names
function getDbSubjectName(templateKey) {
    const subjectMapping = {
        'mathematics': 'Mathematics',
        'science': 'Science',
        'english': 'English',
        'tamil': 'Tamil',
        'socialScience': 'Social Science',
        'physics': 'Physics',
        'chemistry': 'Chemistry',
        'biology': 'Biology',
        'computerScience': 'Computer Science',
        'accountancy': 'Accountancy',
        'commerce': 'Commerce',
        'economics': 'Economics',
        'businessMaths': 'Business Mathematics',
        'history': 'History',
        'geography': 'Geography',
        'politicalScience': 'Political Science',
        'sociology': 'Sociology',
        'psychology': 'Psychology',
        'philosophy': 'Philosophy',
        'homeScience': 'Home Science',
        'publicAdministration': 'Public Administration',
        'anthropology': 'Anthropology',
        'communicativeEnglish': 'Communicative English'
    };

    return subjectMapping[templateKey] || templateKey;
}

function getTemplateData(templateType, subject) {
    const templates = {
        'sslc': {
            'mathematics': {
                name: 'SSLC Mathematics',
                duration: '2.5 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section A', type: 'multiple_choice', totalMarks: 20, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 20 },
                    { name: 'Section B', type: 'short_answer', totalMarks: 30, marksEach: 2, instructions: 'Answer briefly', questionCount: 15 },
                    { name: 'Section C', type: 'long_answer', totalMarks: 50, marksEach: 5, instructions: 'Answer in detail', questionCount: 10 }
                ]
            },
            'science': {
                name: 'SSLC Science',
                duration: '2.5 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section A', type: 'multiple_choice', totalMarks: 24, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 24 },
                    { name: 'Section B', type: 'short_answer', totalMarks: 36, marksEach: 2, instructions: 'Answer briefly', questionCount: 18 },
                    { name: 'Section C', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 }
                ]
            }
        },
        'hsc1': {
            // Common Subjects
            'tamil': {
                name: 'HSC 1 Tamil',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'english': {
                name: 'HSC 1 English',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },

            // Science Group
            'mathematics': {
                name: 'HSC 1 Mathematics',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'physics': {
                name: 'HSC 1 Physics',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'chemistry': {
                name: 'HSC 1 Chemistry',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'biology': {
                name: 'HSC 1 Biology',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'computerScience': {
                name: 'HSC 1 Computer Science',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },

            // Commerce Group
            'accountancy': {
                name: 'HSC 1 Accountancy',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'commerce': {
                name: 'HSC 1 Commerce',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'economics': {
                name: 'HSC 1 Economics',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'businessMaths': {
                name: 'HSC 1 Business Mathematics',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },

            // Arts/Humanities Group
            'history': {
                name: 'HSC 1 History',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'geography': {
                name: 'HSC 1 Geography',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'politicalScience': {
                name: 'HSC 1 Political Science',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'sociology': {
                name: 'HSC 1 Sociology',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'psychology': {
                name: 'HSC 1 Psychology',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'philosophy': {
                name: 'HSC 1 Philosophy',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            }
        },
        'hsc2': {
            // Common Subjects
            'tamil': {
                name: 'HSC 2 Tamil',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'english': {
                name: 'HSC 2 English',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },

            // Science Group
            'mathematics': {
                name: 'HSC 2 Mathematics',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'physics': {
                name: 'HSC 2 Physics',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'chemistry': {
                name: 'HSC 2 Chemistry',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'biology': {
                name: 'HSC 2 Biology',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'computerScience': {
                name: 'HSC 2 Computer Science',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },

            // Commerce Group
            'accountancy': {
                name: 'HSC 2 Accountancy',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'commerce': {
                name: 'HSC 2 Commerce',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'economics': {
                name: 'HSC 2 Economics',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'businessMaths': {
                name: 'HSC 2 Business Mathematics',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },

            // Arts/Humanities Group
            'history': {
                name: 'HSC 2 History',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'geography': {
                name: 'HSC 2 Geography',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'politicalScience': {
                name: 'HSC 2 Political Science',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'sociology': {
                name: 'HSC 2 Sociology',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'psychology': {
                name: 'HSC 2 Psychology',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'philosophy': {
                name: 'HSC 2 Philosophy',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },

            // Additional Subjects
            'homeScience': {
                name: 'HSC 2 Home Science',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'publicAdministration': {
                name: 'HSC 2 Public Administration',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'anthropology': {
                name: 'HSC 2 Anthropology',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            },
            'communicativeEnglish': {
                name: 'HSC 2 Communicative English',
                duration: '3 Hours',
                totalMarks: 100,
                sections: [
                    { name: 'Section 1 - Multiple Choice', type: 'multiple_choice', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                    { name: 'Section 2 - Short Answer', type: 'short_answer', totalMarks: 20, marksEach: 2, instructions: 'Answer briefly', questionCount: 10 },
                    { name: 'Section 3 - Long Answer', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 },
                    { name: 'Section 4 - Additional Questions', type: 'essay', totalMarks: 25, marksEach: 5, instructions: 'Answer comprehensively', questionCount: 5 }
                ]
            }
        }
    };

    return templates[templateType]?.[subject] || {
        name: 'Custom Template',
        duration: '3 Hours',
        totalMarks: 100,
        sections: [
            { name: 'Section A', type: 'multiple_choice', totalMarks: 24, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 24 },
            { name: 'Section B', type: 'short_answer', totalMarks: 36, marksEach: 2, instructions: 'Answer briefly', questionCount: 18 },
            { name: 'Section C', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 }
        ]
    };
}

// Function to show question paper form
function showQuestionPaperForm(template, subject, templateType) {
    const displayTitle = template.name || 'Create Question Paper';

    const formHTML = `
        <div id="question-paper-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl max-w-6xl w-full mx-4 max-h-[90vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">${displayTitle}</h3>
                        <p class="text-sm text-gray-600 mt-1">Fill in the details and select questions for your paper</p>
                    </div>
                    <button class="text-gray-500 hover:text-gray-700" onclick="closeQuestionPaperForm()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-6">
                    <!-- Paper Details Form -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Paper Details</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Paper Title *</label>
                                <input type="text" id="paperTitle" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                       placeholder="e.g., Mid-term Examination - ${subjectName}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Standard</label>
                                <select id="paperStandard" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    <option value="10" ${templateType === 'sslc' ? 'selected' : ''}>10th Standard</option>
                                    <option value="11" ${templateType === 'hsc1' ? 'selected' : ''}>11th Standard</option>
                                    <option value="12" ${templateType === 'hsc2' ? 'selected' : ''}>12th Standard</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                <input type="text" id="paperSubject" value="${subjectName}" readonly
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Duration</label>
                                <input type="text" id="examDuration" value="${template.duration}" readonly
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Total Marks</label>
                                <input type="number" id="totalMarks" value="${template.totalMarks}" readonly
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Academic Year</label>
                                <input type="text" id="academicYear" value="${new Date().getFullYear()}-${new Date().getFullYear() + 1}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Exam Type</label>
                                <select id="examType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    <option value="Mid-term">Mid-term Examination</option>
                                    <option value="Final">Final Examination</option>
                                    <option value="Unit Test">Unit Test</option>
                                    <option value="Practice">Practice Test</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Exam Date</label>
                                <input type="date" id="examDate"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Instructions</label>
                            <textarea id="instructions" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                      placeholder="Enter exam instructions...">1. Read all questions carefully before answering.
2. Answer all questions.
3. Write clearly and legibly.
4. Time allowed: ${template.duration}.</textarea>
                        </div>
                    </div>

                    <!-- Question Selection Sections -->
                    <div id="questionSections">
                        <!-- Sections will be loaded here -->
                    </div>

                    <!-- Paper Statistics -->
                    <div id="paper-stats"></div>

                    <!-- Auto-save Indicator -->
                    <div id="auto-save-indicator" class="hidden text-sm text-green-600 text-center py-2">
                        <i class="fas fa-check-circle mr-1"></i>Draft saved automatically
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-between items-center mt-6 pt-6 border-t border-gray-200">
                        <div class="flex gap-3">
                            <button type="button" onclick="saveDraft()"
                                    class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition duration-200">
                                <i class="fas fa-save mr-2"></i>Save Draft
                            </button>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" onclick="closeQuestionPaperForm()"
                                    class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition duration-200">
                                Cancel
                            </button>
                            <button type="button" onclick="previewPaper()"
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                                <i class="fas fa-eye mr-2"></i>Preview
                            </button>
                            <button type="button" onclick="saveQuestionPaper()"
                                    class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-200">
                                <i class="fas fa-save mr-2"></i>Create Paper
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', formHTML);

    // Load question sections
    loadQuestionSections(template);

    // Add a test button click handler for immediate testing
    setTimeout(() => {
        const debugBtn = document.querySelector('button[onclick="testApiConnection()"]');
        if (debugBtn) {
            console.log('Debug button available for testing');
        }
    }, 1000);
}

function closeQuestionPaperForm() {
    const modal = document.getElementById('questionPaperFormModal');
    if (modal) {
        modal.remove();
    }

    // Disable auto-save when closing form
    disableAutoSave();

    // Reset edit mode if active
    if (editMode) {
        resetEditMode();
    }
}

// Initialize question paper form enhancements
function initializeQuestionPaperForm() {
    // Enable auto-save
    enableAutoSave();

    // Add event listeners for form changes
    const titleInput = document.getElementById('paperTitle');
    const durationInput = document.getElementById('examDuration');
    const instructionsInput = document.getElementById('instructions');

    if (titleInput) {
        titleInput.addEventListener('input', updateQuestionPaperStats);
    }

    if (durationInput) {
        durationInput.addEventListener('change', updateQuestionPaperStats);
    }

    if (instructionsInput) {
        instructionsInput.addEventListener('input', updateQuestionPaperStats);
    }

    // Initial stats update
    setTimeout(updateQuestionPaperStats, 500);
}

function loadQuestionSections(template) {
    const sectionsContainer = document.getElementById('questionSections');
    let sectionsHTML = '';

    template.sections.forEach((section, index) => {
        sectionsHTML += `
            <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800">${section.name}</h4>
                        <p class="text-sm text-gray-600">${section.instructions}</p>
                        <p class="text-xs text-blue-600 mt-1">
                            <i class="fas fa-info-circle mr-1"></i>
                            Need ${section.questionCount || section.questions} questions × ${section.marksEach} mark${section.marksEach > 1 ? 's' : ''} = ${section.totalMarks} marks
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="text-sm text-gray-600">
                            Selected: <span id="selected-count-${index}" class="font-semibold text-blue-600">0</span> / ${section.questionCount || section.questions}
                        </div>
                        <div class="text-sm text-gray-600">
                            Marks: <span id="selected-marks-${index}" class="font-semibold text-green-600">0</span> / ${section.totalMarks}
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="flex gap-2">
                        <button onclick="selectAllQuestions(${index})"
                                class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded hover:bg-green-200">
                            Select All
                        </button>
                        <button onclick="clearAllQuestions(${index})"
                                class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded hover:bg-red-200">
                            Clear All
                        </button>
                        <button onclick="loadQuestionsForSection(${index}, window.selectedSubject || window.selectedTemplate?.dbSubject || '${section.name}', '${section.type}')"
                                class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded hover:bg-blue-200">
                            <i class="fas fa-refresh mr-1"></i>Refresh Questions
                        </button>
                    </div>
                </div>

                <div id="questions-section-${index}" class="space-y-3">
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                        <p>Loading questions...</p>
                    </div>
                </div>
            </div>
        `;
    });

    sectionsContainer.innerHTML = sectionsHTML;

    // Check creation mode and load questions accordingly
    if (selectedCreationMode === 'automatic') {
        // Show automatic generation message
        sectionsContainer.innerHTML = `
            <div class="bg-white border border-gray-200 rounded-lg p-8 mb-6 text-center">
                <div class="flex items-center justify-center mb-4">
                    <i class="fas fa-magic text-blue-600 text-2xl mr-3"></i>
                    <h4 class="text-lg font-semibold text-gray-800">Automatic Question Generation</h4>
                </div>
                <p class="text-gray-600 mb-4">Click the button below to automatically generate questions for all sections</p>
                <button onclick="generateAutomaticQuestions()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200">
                    <i class="fas fa-magic mr-2"></i>Generate Questions Automatically
                </button>
            </div>
        `;
    } else {
        // Manual mode - load questions for each section
        const subject = window.selectedSubject || window.selectedTemplate.dbSubject || window.selectedTemplate.subject;
        console.log('Loading questions for subject:', subject);

        // Ensure we have a creation mode set before loading
        if (!selectedCreationMode) {
            console.log('No creation mode set, waiting for user selection');
            return;
        }

        // Load questions for each section with multiple attempts
        const loadWithRetry = () => {
            let loadedSections = 0;
            const totalSections = template.sections.length;

            template.sections.forEach((section, index) => {
                console.log(`Loading section ${index}: ${section.name} (${section.type})`);

                // Check if container exists before loading
                const container = document.getElementById(`questions-section-${index}`);
                if (container) {
                    loadQuestionsForSection(index, subject, section.type);
                    loadedSections++;
                } else {
                    console.warn(`Container questions-section-${index} not found, retrying...`);
                    // Retry after a short delay
                    setTimeout(() => {
                        const retryContainer = document.getElementById(`questions-section-${index}`);
                        if (retryContainer) {
                            loadQuestionsForSection(index, subject, section.type);
                        }
                    }, 1000);
                }
            });

            console.log(`Attempted to load ${loadedSections}/${totalSections} sections`);
        };

        // Load immediately if DOM is ready, otherwise wait
        if (document.readyState === 'complete') {
            loadWithRetry();
        } else {
            setTimeout(loadWithRetry, 500);
        }
    }
}



function displayQuestionsForSection(sectionIndex, questions, questionType) {
    const container = document.getElementById(`questions-section-${sectionIndex}`);

    if (!questions || questions.length === 0) {
        displayNoQuestionsMessage(sectionIndex, questionType, window.selectedTemplate.subject, 'No questions available for this section.');
        return;
    }

    let questionsHTML = '';
    questions.forEach((question, qIndex) => {
        const questionText = question.question_text.length > 100
            ? question.question_text.substring(0, 100) + '...'
            : question.question_text;

        const difficulty = question.difficulty || 'Medium';
        const marks = question.marks || 1;
        const chapter = question.chapter_name || question.chapter || 'General';

        questionsHTML += `
            <div class="flex items-start space-x-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                <input type="checkbox" id="question-${sectionIndex}-${qIndex}"
                       class="mt-1 h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
                       data-question-id="${question.id}"
                       data-question-text="${questionText.replace(/"/g, '&quot;')}"
                       data-difficulty="${difficulty}"
                       data-marks="${marks}"
                       data-chapter="${chapter}"
                       onchange="updateSelectedQuestions(${sectionIndex})">
                <div class="flex-1">
                    <label for="question-${sectionIndex}-${qIndex}" class="text-sm text-gray-800 cursor-pointer">
                        <strong>Q${qIndex + 1}:</strong> ${questionText}
                    </label>
                    <div class="mt-1 text-xs text-gray-500 space-x-4">
                        <span><i class="fas fa-book mr-1"></i>${chapter}</span>
                        <span><i class="fas fa-signal mr-1"></i>${difficulty}</span>
                        <span><i class="fas fa-star mr-1"></i>${marks} mark${marks > 1 ? 's' : ''}</span>
                        <span><i class="fas fa-tag mr-1"></i>${question.question_type}</span>
                    </div>
                </div>
            </div>
        `;
    });

    container.innerHTML = questionsHTML;
    updateSelectedQuestions(sectionIndex);
}

function displayNoQuestionsMessage(sectionIndex, questionType, subject, message) {
    const container = document.getElementById(`questions-section-${sectionIndex}`);
    container.innerHTML = `
        <div class="text-center py-8">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-3xl mb-3"></i>
            <p class="text-gray-600 mb-2">${message}</p>
            <p class="text-sm text-gray-500 mb-4">You need approved ${questionType.replace('_', ' ')} questions for this section.</p>
            <button type="button" onclick="redirectToQuestionCreation('${subject}', '${questionType}')"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                Create Questions First
            </button>
        </div>
    `;
}









function redirectToQuestionCreation(subject, questionType) {
    closeQuestionPaperForm();
    showNotification(`Redirecting to create ${questionType.replace('_', ' ')} questions for ${subject}`, 'info');

    // Switch to create question section and pre-fill subject
    setTimeout(() => {
        showSection('create-question');
        // Pre-select subject if possible
        const subjectSelect = document.getElementById('subject');
        if (subjectSelect) {
            subjectSelect.value = subject;
        }
    }, 1500);
}

function previewQuestionPaper() {
    const formData = collectFormData();
    if (!validateFormData(formData, true)) { // true = isPreview
        return;
    }

    // Generate preview HTML
    const previewHTML = generatePreviewHTML(formData);

    // Show preview modal
    const previewModal = `
        <div id="previewModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-800">Question Paper Preview</h3>
                    <button class="text-gray-500 hover:text-gray-700" onclick="closePreviewModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-6">
                    ${previewHTML}
                </div>
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end gap-3">
                    <button onclick="closePreviewModal()" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        Close Preview
                    </button>
                    <button onclick="closePreviewModal(); saveQuestionPaper();" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-save mr-2"></i>Save Paper
                    </button>
                </div>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', previewModal);
}

function closePreviewModal() {
    const modal = document.getElementById('previewModal');
    if (modal) {
        modal.remove();
    }
}



// Removed duplicate function - using the correct one below



// Removed duplicate function - using the correct one below

// Template selection function
function selectTemplate(templateType) {
    console.log('selectTemplate called with:', templateType);
    hideTemplateSelectionModal();

    // Show notification based on template type
    switch(templateType) {
        case 'tn-sslc':
            console.log('Loading SSLC template');
            showNotification('Tamil Nadu SSLC template selected! Ready for question paper creation.', 'success');
            loadSSLCTemplate();
            break;
        case 'tn-hsc1':
            console.log('Loading HSC1 template');
            showNotification('Tamil Nadu HSC 1 (Plus One) template selected! Ready for question paper creation.', 'success');
            loadHSC1Template();
            break;
        case 'tn-hsc2':
            console.log('Loading HSC2 template');
            showNotification('Tamil Nadu HSC 2 (Plus Two) template selected! Ready for question paper creation.', 'success');
            loadHSC2Template();
            break;
        case 'custom':
            console.log('Loading custom template');
            showNotification('Custom template selected! You can design your own format.', 'info');
            loadCustomTemplate();
            break;
        default:
            console.error('Invalid template type:', templateType);
            showNotification('Please select a valid template.', 'error');
    }
}






function showQuestionPaperForm(subject, templateType) {
    const template = window.selectedTemplate.template;
    const subjectName = subject ? (subject.charAt(0).toUpperCase() + subject.slice(1).replace(/([A-Z])/g, ' $1')) : 'Unknown Subject';
    const displayTitle = `Create ${templateType.toUpperCase()} Question Paper - ${subjectName}`;

    const modalHTML = `
        <div id="questionPaperFormModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-7xl max-h-[95vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">${displayTitle}</h3>
                        <p class="text-sm text-gray-600">Choose creation mode and configure your question paper</p>
                    </div>
                    <button class="text-gray-500 hover:text-gray-700" onclick="closeQuestionPaperForm()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-6">
                    <!-- Creation Mode Selection -->
                    <div class="mb-8 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6 border border-blue-200">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-cogs text-blue-600 mr-2"></i>Question Selection Mode
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-white rounded-lg border-2 border-gray-200 p-4 cursor-pointer hover:border-blue-500 transition-colors creation-mode-card" onclick="selectCreationMode('automatic')">
                                <div class="flex items-center mb-3">
                                    <input type="radio" name="creationMode" value="automatic" id="automaticMode" class="mr-3 text-blue-600">
                                    <label for="automaticMode" class="text-lg font-medium text-gray-800 cursor-pointer">
                                        <i class="fas fa-magic text-blue-600 mr-2"></i>Automatic Selection
                                    </label>
                                </div>
                                <p class="text-sm text-gray-600 mb-3">System automatically selects questions based on template requirements</p>
                                <div class="text-xs text-green-600 space-y-1">
                                    <div><i class="fas fa-check-circle mr-1"></i>Quick and efficient creation</div>
                                    <div><i class="fas fa-check-circle mr-1"></i>Balanced difficulty distribution</div>
                                    <div><i class="fas fa-check-circle mr-1"></i>Guaranteed mark requirements</div>
                                </div>
                            </div>
                            <div class="bg-white rounded-lg border-2 border-gray-200 p-4 cursor-pointer hover:border-blue-500 transition-colors creation-mode-card" onclick="selectCreationMode('manual')">
                                <div class="flex items-center mb-3">
                                    <input type="radio" name="creationMode" value="manual" id="manualMode" class="mr-3 text-blue-600">
                                    <label for="manualMode" class="text-lg font-medium text-gray-800 cursor-pointer">
                                        <i class="fas fa-hand-pointer text-orange-600 mr-2"></i>Manual Selection
                                    </label>
                                </div>
                                <p class="text-sm text-gray-600 mb-3">Manually choose specific questions for each section</p>
                                <div class="text-xs text-blue-600 space-y-1">
                                    <div><i class="fas fa-check-circle mr-1"></i>Full control over selection</div>
                                    <div><i class="fas fa-check-circle mr-1"></i>Custom question arrangement</div>
                                    <div><i class="fas fa-check-circle mr-1"></i>Personalized paper creation</div>
                                </div>
                            </div>
                        </div>
                        <div id="modeDescription" class="mt-4 p-3 bg-white rounded-lg border border-gray-200 hidden">
                            <div id="modeDescriptionContent"></div>
                        </div>
                    </div>

                    <!-- Paper Details Form -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Paper Details</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Paper Title *</label>
                                <input type="text" id="paperTitle" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                       placeholder="e.g., Mid-term Examination - ${subjectName}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Standard</label>
                                <select id="paperStandard" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" onchange="handleStandardChange()">
                                    ${templateType === 'custom' ? `
                                        <option value="1" ${window.selectedTemplate?.standard == '1' ? 'selected' : ''}>1st Standard</option>
                                        <option value="2" ${window.selectedTemplate?.standard == '2' ? 'selected' : ''}>2nd Standard</option>
                                        <option value="3" ${window.selectedTemplate?.standard == '3' ? 'selected' : ''}>3rd Standard</option>
                                        <option value="4" ${window.selectedTemplate?.standard == '4' ? 'selected' : ''}>4th Standard</option>
                                        <option value="5" ${window.selectedTemplate?.standard == '5' ? 'selected' : ''}>5th Standard</option>
                                        <option value="6" ${window.selectedTemplate?.standard == '6' ? 'selected' : ''}>6th Standard</option>
                                        <option value="7" ${window.selectedTemplate?.standard == '7' ? 'selected' : ''}>7th Standard</option>
                                        <option value="8" ${window.selectedTemplate?.standard == '8' ? 'selected' : ''}>8th Standard</option>
                                        <option value="9" ${window.selectedTemplate?.standard == '9' ? 'selected' : ''}>9th Standard</option>
                                        <option value="10" ${window.selectedTemplate?.standard == '10' ? 'selected' : ''}>10th Standard</option>
                                        <option value="11" ${window.selectedTemplate?.standard == '11' ? 'selected' : ''}>11th Standard</option>
                                        <option value="12" ${window.selectedTemplate?.standard == '12' ? 'selected' : ''}>12th Standard</option>
                                    ` : `
                                        <option value="10" ${templateType === 'sslc' ? 'selected' : ''}>10th Standard</option>
                                        <option value="11" ${templateType === 'hsc1' ? 'selected' : ''}>11th Standard</option>
                                        <option value="12" ${templateType === 'hsc2' ? 'selected' : ''}>12th Standard</option>
                                    `}
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                <input type="text" id="paperSubject" value="${subjectName}" readonly
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Academic Year</label>
                                <input type="text" id="academicYear" value="${new Date().getFullYear()}-${new Date().getFullYear() + 1}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Exam Type</label>
                                <select id="examType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    <option value="Mid-term">Mid-term Examination</option>
                                    <option value="Final">Final Examination</option>
                                    <option value="Unit Test">Unit Test</option>
                                    <option value="Practice">Practice Test</option>
                                    <option value="Mock">Mock Examination</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Exam Date</label>
                                <input type="date" id="examDate"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Duration</label>
                                <input type="text" id="examDuration" value="${template.duration}" readonly
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Total Marks</label>
                                <input type="number" id="totalMarks" value="${template.totalMarks}" readonly
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100">
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Instructions</label>
                            <textarea id="instructions" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                      placeholder="Enter exam instructions...">1. Read all questions carefully before answering.
2. Answer all questions.
3. Write clearly and legibly.
4. Time allowed: ${template.duration}.</textarea>
                        </div>
                    </div>

                    <!-- Question Selection Sections -->
                    <div id="questionSections">
                        ${template.sections.map((section, index) => `
                            <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <h4 class="text-lg font-semibold text-gray-800">${section.name}</h4>
                                        <p class="text-sm text-gray-600">${section.instructions} (${section.marksEach} mark${section.marksEach > 1 ? 's' : ''} each)</p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm text-gray-600">Selected: <span id="selected-count-${index}" class="font-semibold">0</span>/${section.questionCount}</div>
                                        <div class="text-sm text-gray-600">Marks: <span id="selected-marks-${index}" class="font-semibold">0</span>/${section.totalMarks}</div>
                                    </div>
                                </div>

                                <div class="mb-4 flex gap-2">
                                    <button type="button" onclick="loadQuestionsForSection(${index}, '${subject}', '${section.type}')"
                                            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                        <i class="fas fa-search mr-2"></i>Load Questions
                                    </button>
                                    <button type="button" onclick="selectAllQuestions(${index})"
                                            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-200">
                                        <i class="fas fa-check-double mr-2"></i>Select All
                                    </button>
                                    <button type="button" onclick="clearAllQuestions(${index})"
                                            class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition duration-200">
                                        <i class="fas fa-times mr-2"></i>Clear All
                                    </button>
                                </div>

                                <div id="questions-section-${index}" class="space-y-3">
                                    <div class="text-center py-8 text-gray-500">
                                        <i class="fas fa-search text-3xl mb-2"></i>
                                        <p>Click "Load Questions" to see available questions for this section</p>
                                    </div>
                                </div>
                            </div>
                        `).join('')}
                    </div>

                    <!-- Validation Status -->
                    <div id="validationStatus" class="mb-6 hidden">
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <i class="fas fa-exclamation-triangle text-yellow-600 mr-3 mt-1"></i>
                                <div class="flex-1">
                                    <h5 class="font-medium text-yellow-800 mb-2">Paper Validation Issues</h5>
                                    <div id="validationMessages" class="text-sm text-yellow-700 space-y-1"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Completion Status -->
                    <div id="completionStatus" class="mb-6">
                        <div class="bg-white border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h5 class="font-medium text-gray-800">Paper Completion Status</h5>
                                <div id="completionPercentage" class="text-sm font-medium text-gray-600">0%</div>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 mb-3">
                                <div id="completionBar" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                            </div>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                <div class="text-center">
                                    <div id="selectedQuestions" class="font-medium text-gray-800">0</div>
                                    <div class="text-gray-600">Questions</div>
                                </div>
                                <div class="text-center">
                                    <div id="currentMarks" class="font-medium text-gray-800">0</div>
                                    <div class="text-gray-600">Current Marks</div>
                                </div>
                                <div class="text-center">
                                    <div id="targetMarks" class="font-medium text-gray-800">${template.totalMarks}</div>
                                    <div class="text-gray-600">Target Marks</div>
                                </div>
                                <div class="text-center">
                                    <div id="completionSections" class="font-medium text-gray-800">0/${template.sections.length}</div>
                                    <div class="text-gray-600">Sections</div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- Action Buttons -->
                    <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                        <div class="flex items-center space-x-4">
                            <button type="button" onclick="validatePaperUI()" id="validateBtn"
                                    class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition duration-200">
                                <i class="fas fa-check-circle mr-2"></i>Validate Paper
                            </button>
                            <div id="validationResult" class="text-sm hidden">
                                <span id="validationIcon"></span>
                                <span id="validationText"></span>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" onclick="closeQuestionPaperModal()"
                                    class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition duration-200">
                                Cancel
                            </button>
                            <button type="button" onclick="previewPaper()" id="previewBtn" disabled
                                    class="px-6 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed transition duration-200">
                                <i class="fas fa-eye mr-2"></i>Preview
                            </button>
                            <button type="button" onclick="saveDraft()" id="saveDraftBtn" disabled
                                    class="px-6 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed transition duration-200">
                                <i class="fas fa-save mr-2"></i>Save Draft
                            </button>
                            <button type="button" onclick="submitForReview(this)" id="submitBtn" disabled
                                    class="px-6 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed transition duration-200">
                                <i class="fas fa-paper-plane mr-2"></i>Submit for Review
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', modalHTML);

    // Initialize form enhancements
    setTimeout(() => {
        initializeQuestionPaperForm();
        updatePaperCompletionStatus();
    }, 100);
}

function closeQuestionPaperForm() {
    const modal = document.getElementById('questionPaperFormModal');
    if (modal) {
        modal.remove();
    }
}

// Handle standard change for custom templates
function handleStandardChange() {
    const templateType = window.selectedTemplate?.type;
    console.log('🏷️ handleStandardChange called for template type:', templateType);

    // Only handle for custom templates
    if (templateType === 'custom') {
        const standardSelect = document.getElementById('paperStandard');
        if (standardSelect && standardSelect.value) {
            console.log('🏷️ Standard changed to:', standardSelect.value);

            // Update the stored standard
            if (window.selectedTemplate) {
                window.selectedTemplate.standard = standardSelect.value;
            }

            // Clear all existing questions in all sections
            const template = window.selectedTemplate.template;
            if (template && template.sections) {
                template.sections.forEach((section, index) => {
                    const container = document.getElementById(`questions-section-${index}`);
                    if (container) {
                        container.innerHTML = `
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-search text-3xl mb-2"></i>
                                <p>Click "Load Questions" to see available questions for this section</p>
                            </div>
                        `;
                    }
                });
            }

            // Reset paper state
            window.currentPaperState = {
                totalQuestions: 0,
                totalMarks: 0,
                completionPercentage: 0,
                sectionsCompleted: 0
            };

            // Update completion status
            updatePaperCompletionStatus();

            showNotification(`Standard changed to ${standardSelect.value}. Please reload questions for each section.`, 'info');
        }
    }
}

// Question loading and selection functions
function loadQuestionsForSection(sectionIndex, subject, questionType) {
    console.log(`🔄 Loading questions for section ${sectionIndex}:`);
    console.log(`   Subject: ${subject}`);
    console.log(`   Question Type: ${questionType}`);

    const container = document.getElementById(`questions-section-${sectionIndex}`);
    if (!container) {
        console.error(`❌ Container questions-section-${sectionIndex} not found`);
        return;
    }

    // Get the standard from the selected template
    const standard = getStandardFromTemplate();
    console.log(`   Standard: ${standard}`);

    // Show loading state
    container.innerHTML = `
        <div class="text-center py-8">
            <i class="fas fa-spinner fa-spin text-blue-600 text-2xl mb-3"></i>
            <p class="text-gray-600">Loading ${questionType.replace('_', ' ')} questions...</p>
            <p class="text-sm text-gray-500">Subject: ${subject} | Standard: ${standard}</p>
        </div>
    `;

    // Use the existing getQuestionsBySubject endpoint with standard parameter
    const apiUrl = `<?= site_url('staff/getQuestionsBySubject') ?>/${encodeURIComponent(subject)}?standard=${encodeURIComponent(standard)}`;
    console.log(`📡 API URL: ${apiUrl}`);

    fetch(apiUrl, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
    })
    .then(response => {
        console.log(`📡 Response status: ${response.status}`);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('📊 API Response:', data);

        if (data.success) {
            // Use approved_questions if available, otherwise filter from questions
            let approvedQuestions = data.approved_questions || data.questions.filter(q => q.status === 'approved');
            console.log(`📈 Total questions: ${data.questions ? data.questions.length : 0}`);
            console.log(`✅ Approved questions: ${approvedQuestions.length}`);

            // Get section details for mark filtering
            const template = window.selectedTemplate?.template;
            const section = template?.sections[sectionIndex];

            // Filter by question type and marks
            let filteredQuestions = approvedQuestions;
            if (questionType && questionType !== 'all' && questionType !== 'mixed') {
                filteredQuestions = approvedQuestions.filter(q => q.question_type === questionType);
                console.log(`Filtered by type '${questionType}': ${filteredQuestions.length}`);
            }

            // Filter by marks if section has specific mark requirement
            if (section && section.marksEach) {
                filteredQuestions = filteredQuestions.filter(q => parseInt(q.marks) === section.marksEach);
                console.log(`Filtered by marks (${section.marksEach}): ${filteredQuestions.length}`);
            }

            if (filteredQuestions.length > 0) {
                displayQuestionsForSelection(sectionIndex, filteredQuestions, questionType);
                showNotification(`Loaded ${filteredQuestions.length} questions for section`, 'success');
            } else {
                container.innerHTML = `
                    <div class="text-center py-8">
                        <i class="fas fa-exclamation-triangle text-yellow-500 text-3xl mb-3"></i>
                        <p class="text-gray-600 mb-2">No approved ${questionType ? questionType.replace('_', ' ') : ''} questions found for ${subject}</p>
                        <p class="text-sm text-gray-500 mb-4">You need approved questions for this section to create a question paper.</p>
                        <div class="space-y-2">
                            <button type="button" onclick="redirectToQuestionCreation('${subject}', '${questionType}')"
                                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 mr-2">
                                <i class="fas fa-plus mr-2"></i>Create Questions First
                            </button>
                            <button type="button" onclick="loadQuestionsForSection(${sectionIndex}, '${subject}', 'all')"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                <i class="fas fa-refresh mr-2"></i>Show All Question Types
                            </button>
                        </div>
                    </div>
                `;
                showNotification(`No ${questionType} questions found for ${subject}`, 'warning');
            }
        } else {
            container.innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-exclamation-triangle text-yellow-500 text-3xl mb-3"></i>
                    <p class="text-gray-600 mb-2">No questions found for ${subject}</p>
                    <p class="text-sm text-gray-500 mb-4">Create some questions first to use them in question papers.</p>
                    <button type="button" onclick="redirectToQuestionCreation('${subject}', '${questionType}')"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-plus mr-2"></i>Create Questions
                    </button>
                </div>
            `;
            showNotification(`No questions found for ${subject}`, 'error');
        }
    })
    .catch(error => {
        console.error('Error loading questions:', error);
        container.innerHTML = `
            <div class="text-center py-8 text-red-500">
                <i class="fas fa-exclamation-circle text-3xl mb-3"></i>
                <p class="mb-2">Error loading questions. Please try again.</p>
                <button type="button" onclick="loadQuestionsForSection(${sectionIndex}, '${subject}', '${questionType}')"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    <i class="fas fa-retry mr-2"></i>Retry
                </button>
            </div>
        `;
        showNotification('Error loading questions', 'error');
    });
}

function displayQuestionsForSelection(sectionIndex, questions, questionType = 'all') {
    const container = document.getElementById(`questions-section-${sectionIndex}`);
    const template = window.selectedTemplate?.template;
    const section = template?.sections[sectionIndex];

    if (!questions || questions.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-exclamation-triangle text-3xl mb-3"></i>
                <p>No questions available for selection</p>
            </div>
        `;
        return;
    }

    // Check if chapter grouping is enabled for this section
    if (chapterGroupingEnabled[sectionIndex]) {
        displayQuestionsGroupedByChapter(sectionIndex, questions);
        return;
    }

    // Get section requirements
    const requiredQuestions = section?.questionCount || section?.questions || 0;
    const marksEach = section?.marksEach || 0;
    const sectionName = section?.name || `Section ${sectionIndex + 1}`;

    let questionsHTML = `
        <div class="mb-4 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg">
            <div class="flex items-center justify-between mb-3">
                <div class="text-sm text-blue-800">
                    <i class="fas fa-info-circle mr-2"></i>
                    <strong>${sectionName}</strong> - Found ${questions.length} approved question${questions.length > 1 ? 's' : ''}
                    (${marksEach} mark${marksEach > 1 ? 's' : ''} each)
                </div>
                <div class="text-xs text-blue-600">
                    <i class="fas fa-target mr-1"></i>Need ${requiredQuestions} questions
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="text-xs text-gray-600">
                    <span id="selected-count-${sectionIndex}">0</span> / ${requiredQuestions} selected
                </div>
                <div class="flex gap-2">
                    <button onclick="selectRequiredQuestions(${sectionIndex})"
                            class="px-2 py-1 text-xs bg-green-600 text-white rounded hover:bg-green-700">
                        <i class="fas fa-check-double mr-1"></i>Select Required (${requiredQuestions})
                    </button>
                    <button onclick="clearAllQuestions(${sectionIndex})"
                            class="px-2 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700">
                        <i class="fas fa-times mr-1"></i>Clear All
                    </button>
                    <button onclick="toggleChapterGrouping(${sectionIndex})"
                            class="px-2 py-1 text-xs bg-blue-600 text-white rounded hover:bg-blue-700">
                        <i class="fas fa-layer-group mr-1"></i>Group by Chapter
                    </button>
                </div>
            </div>
            <div id="selection-warning-${sectionIndex}" class="mt-2 text-xs text-red-600 hidden">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                <span id="warning-text-${sectionIndex}"></span>
            </div>
        </div>
        <div class="space-y-3 max-h-96 overflow-y-auto">
    `;

    questions.forEach((question, qIndex) => {
        const questionText = question.question_text.length > 120
            ? question.question_text.substring(0, 120) + '...'
            : question.question_text;

        const difficulty = question.difficulty || 'medium';
        const marks = question.marks || 1;
        const chapterNumber = question.chapter || 'Ch-?';
        const chapterName = question.chapter_name || 'General';
        const topic = question.topic_name || 'General Topic';

        // Format chapter display
        const chapterDisplay = chapterNumber && chapterName
            ? `${chapterNumber}: ${chapterName}`
            : chapterName || chapterNumber || 'General';

        // Difficulty color coding
        const difficultyColors = {
            'easy': 'bg-green-100 text-green-800',
            'medium': 'bg-yellow-100 text-yellow-800',
            'hard': 'bg-red-100 text-red-800'
        };

        questionsHTML += `
            <div class="flex items-start space-x-3 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <input type="checkbox" id="question-${sectionIndex}-${qIndex}"
                       class="mt-1 h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded section-${sectionIndex}-checkbox"
                       data-question-id="${question.id}"
                       data-question-text="${questionText.replace(/"/g, '&quot;')}"
                       data-difficulty="${difficulty}"
                       data-marks="${marks}"
                       data-chapter="${chapterDisplay}"
                       data-chapter-number="${chapterNumber}"
                       data-chapter-name="${chapterName}"
                       data-topic="${topic}"
                       data-question-type="${question.question_type}"
                       data-section-index="${sectionIndex}"
                       onchange="handleQuestionSelection(this, ${sectionIndex})">
                <div class="flex-1">
                    <label for="question-${sectionIndex}-${qIndex}" class="text-sm text-gray-800 cursor-pointer">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex items-center space-x-2">
                                <strong class="text-gray-900">Q${qIndex + 1}:</strong>
                                <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-md font-medium">
                                    <i class="fas fa-book-open mr-1"></i>${chapterDisplay}
                                </span>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full ${difficultyColors[difficulty] || difficultyColors.medium}">
                                ${difficulty}
                            </span>
                        </div>
                        <div class="text-gray-700 mb-2">${questionText}</div>
                    </label>
                    <div class="flex flex-wrap gap-2 text-xs text-gray-500">
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded font-medium">
                            <i class="fas fa-star mr-1"></i>${marks} mark${marks > 1 ? 's' : ''}
                        </span>
                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded">
                            <i class="fas fa-hashtag mr-1"></i>${chapterNumber}
                        </span>
                        <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded">
                            <i class="fas fa-tag mr-1"></i>${topic}
                        </span>
                        <span class="bg-gray-100 px-2 py-1 rounded">
                            <i class="fas fa-question-circle mr-1"></i>${question.question_type.replace('_', ' ')}
                        </span>
                    </div>
                </div>
            </div>
        `;
    });

    questionsHTML += '</div>';
    container.innerHTML = questionsHTML;
    updateSelectedQuestions(sectionIndex);
}

function redirectToQuestionCreation(subject, questionType) {
    // Close the question paper form
    closeQuestionPaperForm();

    // Navigate to question creation section
    showSection('questions-section');

    // Show notification with guidance
    showNotification(`Create some ${questionType ? questionType.replace('_', ' ') : ''} questions for ${subject} first, then return to create your question paper.`, 'info');

    // Optionally pre-fill the subject in question creation form
    setTimeout(() => {
        const subjectSelect = document.getElementById('questionSubject');
        if (subjectSelect) {
            subjectSelect.value = subject;
        }

        const typeSelect = document.getElementById('questionType');
        if (typeSelect && questionType && questionType !== 'all') {
            typeSelect.value = questionType;
        }
    }, 500);
}

// Enhanced question selection with limits
function handleQuestionSelection(checkbox, sectionIndex) {
    const template = window.selectedTemplate?.template;
    const section = template?.sections[sectionIndex];
    const maxQuestions = section?.questionCount || section?.questions || 0;

    const selectedCheckboxes = document.querySelectorAll(`.section-${sectionIndex}-checkbox:checked`);
    const currentCount = selectedCheckboxes.length;

    // Update counter
    updateSelectionCounter(sectionIndex, currentCount, maxQuestions);

    // Check if trying to select beyond limit
    if (checkbox.checked && currentCount > maxQuestions) {
        // Uncheck the checkbox and show warning
        checkbox.checked = false;
        showSelectionWarning(sectionIndex, `Maximum ${maxQuestions} questions allowed for this section`);
        return;
    }

    // Hide warning if within limits
    if (currentCount <= maxQuestions) {
        hideSelectionWarning(sectionIndex);
    }

    // Update the global selected questions array
    updateSelectedQuestions(sectionIndex);

    // Update paper statistics
    setTimeout(() => {
        updateQuestionPaperStats();
    }, 100);
}

function updateSelectionCounter(sectionIndex, current, max) {
    const counter = document.getElementById(`selected-count-${sectionIndex}`);
    if (counter) {
        counter.textContent = current;

        // Color coding
        if (current === max) {
            counter.className = 'text-green-600 font-semibold';
        } else if (current > max) {
            counter.className = 'text-red-600 font-semibold';
        } else {
            counter.className = 'text-blue-600';
        }
    }
}

function showSelectionWarning(sectionIndex, message) {
    const warning = document.getElementById(`selection-warning-${sectionIndex}`);
    const warningText = document.getElementById(`warning-text-${sectionIndex}`);

    if (warning && warningText) {
        warningText.textContent = message;
        warning.classList.remove('hidden');

        // Auto-hide after 3 seconds
        setTimeout(() => {
            hideSelectionWarning(sectionIndex);
        }, 3000);
    }

    // Also show notification
    showNotification(message, 'warning');
}

function hideSelectionWarning(sectionIndex) {
    const warning = document.getElementById(`selection-warning-${sectionIndex}`);
    if (warning) {
        warning.classList.add('hidden');
    }
}

function selectAllQuestions(sectionIndex) {
    const template = window.selectedTemplate?.template;
    const section = template?.sections[sectionIndex];
    const maxQuestions = section?.questionCount || section?.questions || 0;

    const checkboxes = document.querySelectorAll(`.section-${sectionIndex}-checkbox`);

    // Select all available checkboxes (not limited)
    checkboxes.forEach(checkbox => {
        checkbox.checked = true;
    });

    // Update the counter
    updateSelectedQuestions(sectionIndex);
}

function selectRequiredQuestions(sectionIndex) {
    const template = window.selectedTemplate?.template;
    const section = template?.sections[sectionIndex];
    const maxQuestions = section?.questionCount || section?.questions || 0;

    const checkboxes = document.querySelectorAll(`.section-${sectionIndex}-checkbox`);

    // First, clear all selections
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });

    // Then select only up to the required limit
    let selectedCount = 0;
    for (let i = 0; i < checkboxes.length && selectedCount < maxQuestions; i++) {
        checkboxes[i].checked = true;
        selectedCount++;
    }

    // Update counter and hide warnings
    updateSelectedQuestions(sectionIndex);
    hideSelectionWarning(sectionIndex);

    // Show success message only if questions were selected
    if (selectedCount > 0) {
        showNotification(`Selected ${selectedCount} questions`, 'success');
    }
}

function clearAllQuestions(sectionIndex) {
    const checkboxes = document.querySelectorAll(`.section-${sectionIndex}-checkbox`);

    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });

    const template = window.selectedTemplate?.template;
    const section = template?.sections[sectionIndex];
    const maxQuestions = section?.questionCount || section?.questions || 0;

    updateSelectedQuestions(sectionIndex);
    hideSelectionWarning(sectionIndex);

    showNotification(`Cleared all selections for ${section?.name || 'section'}`, 'info');

    updateSelectedQuestions(sectionIndex);
}



function updateSelectedQuestions(sectionIndex) {
    const checkboxes = document.querySelectorAll(`.section-${sectionIndex}-checkbox:checked`);
    const countElement = document.getElementById(`selected-count-${sectionIndex}`);
    const marksElement = document.getElementById(`selected-marks-${sectionIndex}`);

    const template = window.selectedTemplate?.template;
    const section = template?.sections[sectionIndex];

    if (!section) {
        return;
    }

    // Calculate total marks for this section
    let sectionMarks = 0;
    checkboxes.forEach(checkbox => {
        const marks = parseInt(checkbox.getAttribute('data-marks')) || section.marksEach || 0;
        sectionMarks += marks;
    });

    // Update section display with color coding
    if (countElement) {
        countElement.textContent = checkboxes.length;

        const maxQuestions = section.questionCount || section.questions || 0;
        if (checkboxes.length === maxQuestions) {
            countElement.className = 'text-green-600 font-semibold';
        } else if (checkboxes.length > maxQuestions) {
            countElement.className = 'text-red-600 font-semibold';
        } else {
            countElement.className = 'text-blue-600';
        }
    }

    if (marksElement) {
        marksElement.textContent = sectionMarks;

        if (sectionMarks === section.totalMarks) {
            marksElement.className = 'font-semibold text-green-600';
        } else if (sectionMarks > section.totalMarks) {
            marksElement.className = 'font-semibold text-red-600';
        } else {
            marksElement.className = 'font-semibold text-blue-600';
        }
    }

    // Update overall paper completion status
    updatePaperCompletionStatus();
}

function updatePaperCompletionStatus() {
    const template = window.selectedTemplate?.template;
    if (!template) return;

    let totalSelectedQuestions = 0;
    let totalCurrentMarks = 0;
    let totalTargetMarks = template.totalMarks || 100;
    let completedSections = 0;
    let totalSections = template.sections.length;

    // Calculate totals across all sections
    template.sections.forEach((section, index) => {
        // Count manually selected questions (checkboxes)
        const checkboxes = document.querySelectorAll(`.section-${index}-checkbox:checked`);
        let sectionQuestions = checkboxes.length;

        // Also count automatically generated questions
        if (window.selectedQuestions && Array.isArray(window.selectedQuestions)) {
            const autoQuestions = window.selectedQuestions.filter(q => q.sectionIndex === index);
            sectionQuestions += autoQuestions.length;
        }

        // Count existing questions in edit mode (green bordered ones)
        const container = document.getElementById(`questions-section-${index}`);
        if (container) {
            const existingQuestions = container.querySelectorAll('.border-green-500');
            sectionQuestions += existingQuestions.length;
        }

        const sectionMarks = sectionQuestions * (section.marksEach || 0);

        totalSelectedQuestions += sectionQuestions;
        totalCurrentMarks += sectionMarks;

        // Check if section is complete
        const requiredQuestions = section.questionCount || section.questions || 0;
        if (sectionQuestions === requiredQuestions) {
            completedSections++;
        }
    });

    // Update completion status display
    const statusElements = {
        questions: document.getElementById('selectedQuestions'),
        currentMarks: document.getElementById('currentMarks'),
        targetMarks: document.getElementById('targetMarks'),
        sections: document.getElementById('completionSections'),
        percentage: document.getElementById('completionPercentage'),
        progressBar: document.getElementById('completionBar')
    };

    if (statusElements.questions) {
        statusElements.questions.textContent = totalSelectedQuestions;
    }

    if (statusElements.currentMarks) {
        statusElements.currentMarks.textContent = totalCurrentMarks;

        // Color coding for current marks
        if (totalCurrentMarks === totalTargetMarks) {
            statusElements.currentMarks.className = 'font-medium text-green-600';
        } else if (totalCurrentMarks > totalTargetMarks) {
            statusElements.currentMarks.className = 'font-medium text-red-600';
        } else {
            statusElements.currentMarks.className = 'font-medium text-blue-600';
        }
    }

    if (statusElements.targetMarks) {
        statusElements.targetMarks.textContent = totalTargetMarks;
    }

    if (statusElements.sections) {
        statusElements.sections.textContent = `${completedSections}/${totalSections}`;

        // Color coding for sections
        if (completedSections === totalSections) {
            statusElements.sections.className = 'font-medium text-green-600';
        } else if (completedSections > 0) {
            statusElements.sections.className = 'font-medium text-blue-600';
        } else {
            statusElements.sections.className = 'font-medium text-gray-800';
        }
    }

    // Calculate completion percentage
    const completionPercentage = totalTargetMarks > 0 ? Math.round((totalCurrentMarks / totalTargetMarks) * 100) : 0;

    if (statusElements.percentage) {
        statusElements.percentage.textContent = `${completionPercentage}%`;

        // Color coding for percentage
        if (completionPercentage === 100) {
            statusElements.percentage.className = 'text-sm font-medium text-green-600';
        } else if (completionPercentage >= 75) {
            statusElements.percentage.className = 'text-sm font-medium text-blue-600';
        } else if (completionPercentage >= 50) {
            statusElements.percentage.className = 'text-sm font-medium text-yellow-600';
        } else {
            statusElements.percentage.className = 'text-sm font-medium text-gray-600';
        }
    }

    // Update progress bar
    if (statusElements.progressBar) {
        statusElements.progressBar.style.width = `${completionPercentage}%`;

        // Change progress bar color based on completion
        if (completionPercentage === 100) {
            statusElements.progressBar.className = 'bg-green-600 h-2 rounded-full transition-all duration-300';
        } else if (completionPercentage >= 75) {
            statusElements.progressBar.className = 'bg-blue-600 h-2 rounded-full transition-all duration-300';
        } else if (completionPercentage >= 50) {
            statusElements.progressBar.className = 'bg-yellow-600 h-2 rounded-full transition-all duration-300';
        } else {
            statusElements.progressBar.className = 'bg-red-600 h-2 rounded-full transition-all duration-300';
        }
    }

    // Show completion message if paper is complete
    const completionMessage = document.getElementById('completion-message');
    if (completionMessage) {
        if (completionPercentage === 100 && completedSections === totalSections) {
            completionMessage.classList.remove('hidden');
        } else {
            completionMessage.classList.add('hidden');
        }
    }

    // Update action buttons based on completion
    updateActionButtons(completionPercentage, totalCurrentMarks === totalTargetMarks, completedSections === totalSections);

    // Store current state for actions
    window.currentPaperState = {
        totalQuestions: totalSelectedQuestions,
        currentMarks: totalCurrentMarks,
        targetMarks: totalTargetMarks,
        completedSections: completedSections,
        totalSections: totalSections,
        completionPercentage: completionPercentage,
        isComplete: totalCurrentMarks === totalTargetMarks && completedSections === totalSections
    };
}

function updateActionButtons(percentage, marksComplete, sectionsComplete) {
    const validateBtn = document.getElementById('validateBtn');
    const previewBtn = document.getElementById('previewBtn');
    const saveDraftBtn = document.getElementById('saveDraftBtn');
    const submitBtn = document.getElementById('submitBtn');

    // Enable/disable buttons based on completion
    if (validateBtn) {
        if (percentage > 0) {
            validateBtn.disabled = false;
            validateBtn.className = 'px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition duration-200';
        } else {
            validateBtn.disabled = true;
            validateBtn.className = 'px-4 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed';
        }
    }

    if (previewBtn) {
        if (percentage >= 50) {
            previewBtn.disabled = false;
            previewBtn.className = 'px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700';
        } else {
            previewBtn.disabled = true;
            previewBtn.className = 'px-4 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed';
        }
    }

    if (saveDraftBtn) {
        if (percentage > 0) {
            saveDraftBtn.disabled = false;
            saveDraftBtn.className = 'px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700';
        } else {
            saveDraftBtn.disabled = true;
            saveDraftBtn.className = 'px-4 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed';
        }
    }

    if (submitBtn) {
        if (marksComplete && sectionsComplete) {
            submitBtn.disabled = false;
            submitBtn.className = 'px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700';
        } else {
            submitBtn.disabled = true;
            submitBtn.className = 'px-4 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed';
        }
    }
}

function updateTotalMarks() {
    // Legacy function - now handled by updatePaperCompletionStatus
    updatePaperCompletionStatus();
}

function redirectToQuestionCreation(subject, questionType) {
    showNotification(`Redirecting to create questions for ${subject} - ${questionType}`, 'info');
    closeQuestionPaperForm();
    setTimeout(() => {
        showSection('create-question');
    }, 1000);
}

function previewQuestionPaper() {
    // Use the main preview function
    previewPaper();
}

// Helper functions for template data extraction


function getSubjectFromTemplate() {
    if (!window.selectedTemplate || !window.selectedTemplate.template) {
        return window.selectedSubject || 'General';
    }

    const templateName = window.selectedTemplate.template.name || '';
    // Extract subject from template name (e.g., "HSC 1 Mathematics" -> "Mathematics")
    const parts = templateName.split(' ');
    if (parts.length >= 3) {
        return parts.slice(2).join(' '); // Join remaining parts for compound subjects
    }

    return window.selectedSubject || 'General';
}

function getTemplateType() {
    if (!window.selectedTemplate) {
        return 'hsc1';
    }
    return window.selectedTemplate.type || 'hsc1';
}

function saveQuestionPaper() {
    const formData = collectFormData();

    if (!validateFormData(formData, false)) {
        return;
    }

    // Show loading state
    showNotification('Creating question paper...', 'info');

    // Prepare data for API
    const apiData = {
        title: formData.title,
        standard: getStandardFromTemplate(),
        subject: getSubjectFromTemplate(),
        duration: parseFloat(formData.duration.replace(' Hours', '')),
        totalMarks: formData.totalMarks,
        academicYear: formData.academicYear,
        examType: formData.examType,
        examDate: formData.examDate,
        instructions: formData.instructions,
        status: 'draft',
        questions: formData.selectedQuestions
    };

    fetch('<?= site_url('staff/createQuestionPaper') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(apiData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Question paper created successfully!', 'success');
            closeQuestionPaperForm();

            // Reload question papers if we're on that section
            if (document.getElementById('question-papers-section') && !document.getElementById('question-papers-section').classList.contains('hidden')) {
                setTimeout(() => {
                    loadQuestionPapers();
                }, 1000);
            }
        } else {
            showNotification(data.message || 'Failed to create question paper', 'error');
        }
    })
    .catch(error => {
        console.error('Error creating question paper:', error);
        showNotification('Error creating question paper', 'error');
    });
}

// Removed duplicate function

function validateFormData(formData, isPreview = false) {
    // Validate title
    if (!formData.title || !formData.title.trim()) {
        showNotification('Please enter a paper title', 'error');
        return false;
    }

    // Validate academic year
    if (!formData.academicYear || !formData.academicYear.trim()) {
        showNotification('Please enter academic year', 'error');
        return false;
    }

    // Validate exam type
    if (!formData.examType || !formData.examType.trim()) {
        showNotification('Please select exam type', 'error');
        return false;
    }

    // Validate exam date
    if (!formData.examDate) {
        showNotification('Please select exam date', 'error');
        return false;
    }

    // Validate questions selection
    if (!formData.selectedQuestions || formData.selectedQuestions.length === 0) {
        showNotification('Please select at least one question', 'error');
        return false;
    }

    // Validate total marks for non-preview
    if (!isPreview && (!formData.totalMarks || formData.totalMarks === 0)) {
        showNotification('Total marks cannot be zero', 'error');
        return false;
    }

    // Validate template selection
    if (!window.selectedTemplate || !window.selectedTemplate.template) {
        showNotification('Please select a template first', 'error');
        return false;
    }

    // Validate section-wise question count
    const template = window.selectedTemplate.template;
    if (template.sections) {
        for (let i = 0; i < template.sections.length; i++) {
            const section = template.sections[i];
            const sectionQuestions = formData.selectedQuestions.filter(q => q.sectionIndex === i);

            if (sectionQuestions.length < section.questionCount) {
                showNotification(`Section ${i + 1} requires ${section.questionCount} questions, but only ${sectionQuestions.length} selected`, 'error');
                return false;
            }
        }
    }

    return true;
}

function getStandardFromTemplate() {
    const templateType = window.selectedTemplate.type;
    console.log('🏷️ getStandardFromTemplate - templateType:', templateType);
    console.log('🏷️ window.selectedTemplate:', window.selectedTemplate);

    switch(templateType) {
        case 'sslc': return '10';
        case 'hsc1': return '11';
        case 'hsc2': return '12';
        case 'custom':
            // For custom templates, get the standard from selectedTemplate or form field
            if (window.selectedTemplate && window.selectedTemplate.standard) {
                console.log('🏷️ Custom template - using stored standard:', window.selectedTemplate.standard);
                return window.selectedTemplate.standard;
            }
            const paperStandardElement = document.getElementById('paperStandard');
            if (paperStandardElement && paperStandardElement.value) {
                console.log('🏷️ Custom template - using form standard:', paperStandardElement.value);
                return paperStandardElement.value;
            }
            console.log('⚠️ Custom template - no standard selected, defaulting to 1');
            return '1';
        default:
            console.log('⚠️ Unknown template type, defaulting to 10');
            return '10';
    }
}

function getSubjectFromTemplate() {
    const subject = window.selectedTemplate.subject;
    const subjectMap = {
        'mathematics': 'Mathematics',
        'science': 'Science',
        'physics': 'Physics',
        'chemistry': 'Chemistry',
        'biology': 'Biology',
        'computerScience': 'Computer Science',
        'tamil': 'Tamil',
        'english': 'English',
        'socialScience': 'Social Science'
    };

    return subjectMap[subject] || 'General';
}

function viewQuestionPaper(paperId) {
    // Show loading notification
    showNotification('Loading question paper...', 'info');

    fetch(`<?= site_url('staff/viewQuestionPaper') ?>/${paperId}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showQuestionPaperViewModal(data.data);
            showNotification('Question paper loaded successfully', 'success');
        } else {
            showNotification(data.message || 'Error loading question paper', 'error');
        }
    })
    .catch(error => {
        console.error('Error viewing question paper:', error);
        showNotification('Error loading question paper. Please try again.', 'error');
    });
}

// Show question paper view modal
function showQuestionPaperViewModal(paper) {
    try {
        // Populate paper details
        document.getElementById('view-paper-title').textContent = paper.title || 'Untitled Paper';
        document.getElementById('view-paper-subject').textContent = paper.subject || '-';
        document.getElementById('view-paper-standard').textContent = paper.standard || '-';
        document.getElementById('view-paper-duration').textContent = paper.duration ? `${paper.duration} minutes` : '-';
        document.getElementById('view-paper-marks').textContent = paper.total_marks || '-';

    // Status with color
    const statusElement = document.getElementById('view-paper-status');
    statusElement.textContent = paper.status ? paper.status.replace('_', ' ').toUpperCase() : '-';
    statusElement.className = 'text-gray-800 bg-gray-50 p-3 rounded-lg';

    // Add status-specific styling
    if (paper.status === 'approved') {
        statusElement.className = 'text-green-800 bg-green-50 p-3 rounded-lg font-semibold';
    } else if (paper.status === 'pending_review') {
        statusElement.className = 'text-yellow-800 bg-yellow-50 p-3 rounded-lg font-semibold';
    } else if (paper.status === 'rejected') {
        statusElement.className = 'text-red-800 bg-red-50 p-3 rounded-lg font-semibold';
    }

    // Show creator info if not own paper
    const creatorInfoDiv = document.getElementById('view-creator-info');
    if (!paper.is_own_paper) {
        document.getElementById('view-paper-creator').textContent = paper.created_by_name || 'Unknown';
        creatorInfoDiv.style.display = 'block';
    } else {
        creatorInfoDiv.style.display = 'none';
    }

    document.getElementById('view-paper-instructions').textContent = paper.instructions || 'No instructions provided';

        // Display questions by sections
        displayQuestionsInViewModal(paper.sections || {});

        // Show modal
        const modal = document.getElementById('questionPaperViewModal');
        if (modal) {
            modal.classList.remove('hidden');
        } else {
            showNotification('Error: Modal not found', 'error');
        }
    } catch (error) {
        console.error('Error in showQuestionPaperViewModal:', error);
        showNotification('Error displaying question paper: ' + error.message, 'error');
    }
}

// Hide question paper view modal
function hideQuestionPaperViewModal() {
    document.getElementById('questionPaperViewModal').classList.add('hidden');
}

// Show edit question paper modal (100% identical to create question paper popup)
function showEditQuestionPaperModal(paperData) {
    console.log('Showing edit question paper modal with:', paperData);

    // Determine template type and subject from existing paper
    const subject = paperData.subject ? paperData.subject.toLowerCase() : 'mathematics';
    const templateType = paperData.standard == '10' ? 'tn-sslc' : 'tn-hsc1';

    // Set up template data (exactly like create)
    window.selectedTemplate = {
        subject: subject,
        templateType: templateType,
        template: getTemplateData(templateType, subject)
    };

    const template = window.selectedTemplate.template;
    const subjectName = subject.charAt(0).toUpperCase() + subject.slice(1);
    const displayTitle = `Edit Question Paper - ${subjectName}`;

    // Create the modal with EXACT same structure as create question paper modal
    const formHTML = `
        <div id="questionPaperFormModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-7xl max-h-[95vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">${displayTitle}</h3>
                        <p class="text-sm text-gray-600 mt-1">Make corrections and submit for admin review</p>
                    </div>
                    <button class="text-gray-500 hover:text-gray-700" onclick="closeQuestionPaperForm()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-6">
                    <!-- Paper Details Form (EXACT same as create) -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Paper Details</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Paper Title *</label>
                                <input type="text" id="paperTitle" required value="${paperData.title || ''}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                       placeholder="e.g., Mid-term Examination - ${subjectName}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Standard</label>
                                <select id="paperStandard" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    <option value="10" ${paperData.standard == '10' ? 'selected' : ''}>10th Standard</option>
                                    <option value="11" ${paperData.standard == '11' ? 'selected' : ''}>11th Standard</option>
                                    <option value="12" ${paperData.standard == '12' ? 'selected' : ''}>12th Standard</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                <input type="text" id="paperSubject" value="${paperData.subject || subjectName}" readonly
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Duration</label>
                                <input type="text" id="examDuration" value="${paperData.duration || template.duration}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Total Marks</label>
                                <input type="number" id="totalMarks" value="${paperData.total_marks || template.totalMarks}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Academic Year</label>
                                <input type="text" id="academicYear" value="${new Date().getFullYear()}-${new Date().getFullYear() + 1}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Exam Type</label>
                                <select id="examType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                    <option value="Mid-term">Mid-term Examination</option>
                                    <option value="Final">Final Examination</option>
                                    <option value="Unit Test">Unit Test</option>
                                    <option value="Practice">Practice Test</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Exam Date</label>
                                <input type="date" id="examDate"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Instructions</label>
                            <textarea id="instructions" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                      placeholder="Enter exam instructions...">${paperData.instructions || '1. Read all questions carefully before answering.\n2. Answer all questions.\n3. Write clearly and legibly.\n4. Time allowed: ' + (paperData.duration || template.duration) + '.'}</textarea>
                        </div>
                    </div>

                    <!-- Question Selection Sections (EXACT same as create) -->
                    <div id="questionSections">
                        <!-- Sections will be loaded here -->
                    </div>

                    <!-- Paper Statistics -->
                    <div id="paper-stats"></div>

                    <!-- Auto-save Indicator -->
                    <div id="auto-save-indicator" class="hidden text-sm text-green-600 text-center py-2">
                        <i class="fas fa-check-circle mr-1"></i>Draft saved automatically
                    </div>

                    <!-- Action Buttons (EXACT same as create) -->
                    <div class="flex justify-between items-center mt-6 pt-6 border-t border-gray-200">
                        <div class="flex gap-3">
                            <button type="button" onclick="saveDraft()"
                                    class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition duration-200">
                                <i class="fas fa-save mr-2"></i>Save Draft
                            </button>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" onclick="closeQuestionPaperForm()"
                                    class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition duration-200">
                                Cancel
                            </button>
                            <button type="button" onclick="previewPaper()"
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                                <i class="fas fa-eye mr-2"></i>Preview
                            </button>
                            <button type="button" onclick="saveEditedQuestionPaper()"
                                    class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-200">
                                <i class="fas fa-save mr-2"></i>Update Paper
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Remove existing modal if any
    const existingModal = document.getElementById('questionPaperFormModal');
    if (existingModal) {
        existingModal.remove();
    }

    // Add modal to page
    document.body.insertAdjacentHTML('beforeend', formHTML);

    // Load question sections with existing questions (EXACT same as create)
    loadQuestionSectionsForEdit(template, paperData);

    showNotification('Question paper loaded for editing. Make corrections and submit for review.', 'success');
}

// Load question sections for edit (100% identical to create but with existing questions)
function loadQuestionSectionsForEdit(template, paperData) {
    console.log('Loading question sections for edit with template:', template);
    console.log('Paper data:', paperData);

    const container = document.getElementById('questionSections');
    if (!container) {
        console.error('Question sections container not found');
        return;
    }

    let sectionsHTML = '';

    template.sections.forEach((section, index) => {
        // Get existing questions for this section
        const existingQuestions = getExistingQuestionsForSection(paperData, section.name);

        sectionsHTML += `
            <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h5 class="text-lg font-semibold text-gray-800">${section.name}</h5>
                        <p class="text-sm text-gray-600">${section.description}</p>
                        <div class="text-xs text-gray-500 mt-1">
                            Questions: ${section.questionCount} | Marks per question: ${section.marksPerQuestion} | Total: ${section.totalMarks} marks
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-medium text-gray-700">
                            Selected: <span id="selected-count-${index}" class="text-green-600">${existingQuestions.length}</span>/${section.questionCount}
                        </div>
                        <div class="text-xs text-gray-500">
                            Marks: <span id="selected-marks-${index}" class="text-green-600">${existingQuestions.length * section.marksPerQuestion}</span>/${section.totalMarks}
                        </div>
                    </div>
                </div>

                <!-- Question Type Filter -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Question Type</label>
                    <select id="question-type-${index}" class="px-3 py-2 border border-gray-300 rounded-lg"
                            onchange="loadQuestionsForSection(${index}, '${paperData.subject || 'Mathematics'}', this.value)">
                        <option value="">All Types</option>
                        <option value="multiple_choice" ${section.questionType === 'multiple_choice' ? 'selected' : ''}>Multiple Choice</option>
                        <option value="short_answer" ${section.questionType === 'short_answer' ? 'selected' : ''}>Short Answer</option>
                        <option value="long_answer" ${section.questionType === 'long_answer' ? 'selected' : ''}>Long Answer</option>
                        <option value="essay" ${section.questionType === 'essay' ? 'selected' : ''}>Essay</option>
                    </select>
                    <button type="button" onclick="loadQuestionsForSection(${index}, '${paperData.subject || 'Mathematics'}', document.getElementById('question-type-${index}').value)"
                            class="ml-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Load Questions
                    </button>
                </div>

                <!-- Questions Container -->
                <div id="questions-section-${index}" class="min-h-[200px] border border-gray-200 rounded-lg p-4 bg-gray-50">
                    <div class="text-center text-gray-500">
                        Click "Load Questions" to see available questions for this section
                    </div>
                </div>
            </div>
        `;
    });

    container.innerHTML = sectionsHTML;

    // Pre-load existing questions for each section
    template.sections.forEach((section, index) => {
        const existingQuestions = getExistingQuestionsForSection(paperData, section.name);
        if (existingQuestions.length > 0) {
            displayExistingQuestionsInSection(index, existingQuestions, section);
        }
    });
}

// Get existing questions for a specific section
function getExistingQuestionsForSection(paperData, sectionName) {
    if (!paperData.sections || !paperData.sections[sectionName]) {
        return [];
    }

    return paperData.sections[sectionName].map(question => ({
        id: question.question_id,
        question_text: question.question_text,
        question_type: question.question_type,
        marks: question.marks,
        difficulty: question.difficulty,
        option_a: question.option_a,
        option_b: question.option_b,
        option_c: question.option_c,
        option_d: question.option_d,
        correct_answer: question.correct_answer,
        selected: true // Mark as already selected
    }));
}

// Display existing questions in section (with X marks for removal)
function displayExistingQuestionsInSection(sectionIndex, questions, section) {
    const container = document.getElementById(`questions-section-${sectionIndex}`);
    if (!container) return;

    let html = '<div class="space-y-3">';

    questions.forEach((question, qIndex) => {
        const isSelected = question.selected;
        html += `
            <div class="p-4 border rounded-lg ${isSelected ? 'border-green-500 bg-green-50' : 'border-gray-200 bg-white'} relative">
                <!-- Remove Button (Red X) for existing questions -->
                ${isSelected ? `
                    <button onclick="removeExistingQuestionFromSection(${sectionIndex}, '${question.id}')"
                            class="absolute top-2 right-2 w-6 h-6 bg-red-500 text-white rounded-full hover:bg-red-600 flex items-center justify-center text-xs"
                            title="Remove this question">
                        <i class="fas fa-times"></i>
                    </button>
                ` : ''}

                <div class="flex items-start ${isSelected ? 'pr-8' : ''}">
                    ${!isSelected ? `
                        <input type="checkbox" id="q-${sectionIndex}-${question.id}"
                               class="mt-1 mr-3 question-checkbox"
                               data-section="${sectionIndex}"
                               data-question-id="${question.id}"
                               data-marks="${section.marksPerQuestion}"
                               onchange="updateQuestionSelection(${sectionIndex})">
                    ` : ''}

                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            ${isSelected ? '<span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded font-semibold">SELECTED</span>' : ''}
                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">
                                ${question.marks || section.marksPerQuestion} mark${(question.marks || section.marksPerQuestion) > 1 ? 's' : ''}
                            </span>
                            <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded">
                                ${question.difficulty || 'medium'}
                            </span>
                            <span class="px-2 py-1 text-xs bg-purple-100 text-purple-800 rounded">
                                ${question.question_type || 'unknown'}
                            </span>
                        </div>

                        <div class="text-gray-800 mb-2">${question.question_text}</div>

                        ${question.question_type === 'multiple_choice' && (question.option_a || question.option_b || question.option_c || question.option_d) ? `
                            <div class="mt-2 space-y-1 text-sm text-gray-600">
                                ${question.option_a ? `<div class="ml-3">A) ${question.option_a}</div>` : ''}
                                ${question.option_b ? `<div class="ml-3">B) ${question.option_b}</div>` : ''}
                                ${question.option_c ? `<div class="ml-3">C) ${question.option_c}</div>` : ''}
                                ${question.option_d ? `<div class="ml-3">D) ${question.option_d}</div>` : ''}
                                ${question.correct_answer ? `<div class="ml-3 font-semibold text-green-600">Correct: ${question.correct_answer}</div>` : ''}
                            </div>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;
    });

    html += '</div>';
    container.innerHTML = html;
}

// Remove existing question from section (Red X functionality)
let removedQuestionsFromSections = [];

function removeExistingQuestionFromSection(sectionIndex, questionId) {
    // Add to removed list
    removedQuestionsFromSections.push(questionId);

    // Find and remove the question element
    const container = document.getElementById(`questions-section-${sectionIndex}`);
    const questionElements = container.querySelectorAll('.border-green-500');

    questionElements.forEach(element => {
        const removeButton = element.querySelector(`button[onclick*="${questionId}"]`);
        if (removeButton) {
            // Animate removal
            element.style.opacity = '0.5';
            element.style.transform = 'scale(0.95)';
            element.style.transition = 'all 0.2s ease';

            setTimeout(() => {
                element.remove();

                // Update counters
                updateSectionCounters(sectionIndex);

                showNotification('Question removed from section. Save changes to apply.', 'info');
            }, 200);
        }
    });
}

// Update section counters after question removal/addition
function updateSectionCounters(sectionIndex) {
    const container = document.getElementById(`questions-section-${sectionIndex}`);
    const selectedQuestions = container.querySelectorAll('.border-green-500').length;

    const countElement = document.getElementById(`selected-count-${sectionIndex}`);
    const marksElement = document.getElementById(`selected-marks-${sectionIndex}`);

    if (countElement) {
        countElement.textContent = selectedQuestions;
    }

    // Calculate marks (assuming each question has same marks in section)
    const template = window.selectedTemplate?.template;
    if (template && template.sections[sectionIndex] && marksElement) {
        const marksPerQuestion = template.sections[sectionIndex].marksPerQuestion;
        marksElement.textContent = selectedQuestions * marksPerQuestion;
    }
}

// Dynamic Update and Submit function for edited question paper
function saveEditedQuestionPaper() {
    console.log('🔄 Starting dynamic save of edited question paper...');
    console.log('Edit mode:', editMode);
    console.log('Current edit paper ID:', currentEditPaperId);

    // Validate we're in edit mode
    if (!editMode || !currentEditPaperId) {
        showNotification('Error: Not in edit mode. Please refresh and try again.', 'error');
        return;
    }

    // Show loading state on button
    const updateButton = document.querySelector('button[onclick="saveEditedQuestionPaper()"]');
    const originalButtonText = updateButton ? updateButton.innerHTML : '';
    console.log('Update button found:', !!updateButton);

    if (updateButton) {
        updateButton.disabled = true;
        updateButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';
    }

    try {
        // Dynamic form data collection with debugging
        console.log('📝 Collecting form data...');

        const formElements = {
            title: document.getElementById('paperTitle'),
            subject: document.getElementById('paperSubject'),
            standard: document.getElementById('paperStandard'),
            duration: document.getElementById('examDuration'),
            totalMarks: document.getElementById('totalMarks'),
            instructions: document.getElementById('instructions'),
            examType: document.getElementById('examType'),
            examDate: document.getElementById('examDate'),
            academicYear: document.getElementById('academicYear')
        };

        // Check if form elements exist
        Object.keys(formElements).forEach(key => {
            console.log(`Form element ${key}:`, !!formElements[key], formElements[key]?.value);
        });

        const title = formElements.title?.value.trim();
        const subject = formElements.subject?.value.trim();
        const standard = formElements.standard?.value;
        const duration = formElements.duration?.value;
        const totalMarks = formElements.totalMarks?.value;
        const instructions = formElements.instructions?.value.trim();
        const examType = formElements.examType?.value;
        const examDate = formElements.examDate?.value;
        const academicYear = formElements.academicYear?.value;

        console.log('Form data collected:', { title, subject, standard, duration, totalMarks });

        // Enhanced validation with specific error messages
        if (!title) {
            showNotification('Paper title is required', 'error');
            restoreButtonState(updateButton, originalButtonText);
            return;
        }
        if (!subject) {
            showNotification('Subject is required', 'error');
            restoreButtonState(updateButton, originalButtonText);
            return;
        }
        if (!standard) {
            showNotification('Standard is required', 'error');
            restoreButtonState(updateButton, originalButtonText);
            return;
        }

    // Collect selected questions from all sections (EXACT same as create)
    const selectedQuestions = [];
    const template = window.selectedTemplate?.template;

    if (template) {
        template.sections.forEach((section, sectionIndex) => {
            const container = document.getElementById(`questions-section-${sectionIndex}`);
            if (container) {
                // Get existing selected questions (green bordered ones)
                const existingQuestions = container.querySelectorAll('.border-green-500');
                existingQuestions.forEach(questionElement => {
                    const questionText = questionElement.querySelector('.text-gray-800').textContent;
                    const marksSpan = questionElement.querySelector('.bg-blue-100');
                    const marks = marksSpan ? parseInt(marksSpan.textContent.match(/\d+/)[0]) : section.marksPerQuestion;

                    // Extract question ID from remove button
                    const removeButton = questionElement.querySelector('button[onclick*="removeExistingQuestionFromSection"]');
                    if (removeButton) {
                        const onclickAttr = removeButton.getAttribute('onclick');
                        const questionId = onclickAttr.match(/'([^']+)'/)[1];

                        selectedQuestions.push({
                            id: questionId,
                            section_name: section.name,
                            marks: marks,
                            question_order: selectedQuestions.length + 1
                        });
                    }
                });

                // Get newly selected questions (checkboxes)
                const checkboxes = container.querySelectorAll('.question-checkbox:checked');
                checkboxes.forEach(checkbox => {
                    selectedQuestions.push({
                        id: checkbox.dataset.questionId,
                        section_name: section.name,
                        marks: parseInt(checkbox.dataset.marks),
                        question_order: selectedQuestions.length + 1
                    });
                });
            }
        });
    }

        // Prepare update data to match backend expectations exactly
        const updateData = {
            title: title,
            subject: subject,
            standard: standard,
            duration: duration || null,
            total_marks: totalMarks || null,
            instructions: instructions || '',
            removed_questions: removedQuestionsFromSections || [],
            new_questions: selectedQuestions.map(q => ({
                id: q.id || q.question_id,
                marks: parseInt(q.marks) || 1,
                section_name: q.section_name || 'General'
            }))
        };

        console.log('📤 Final update data being sent:', updateData);

        console.log('Update data prepared:', updateData);
        showNotification('Saving changes and submitting for admin review...', 'info');

        // Dynamic API call with comprehensive error handling
        fetch(`<?= site_url('staff/updateQuestionPaper') ?>/${currentEditPaperId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify(updateData)
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Update response:', data);

            if (data.success) {
                showNotification('✅ Question paper updated successfully! Submitted for admin review.', 'success');

                // Dynamic success handling
                setTimeout(() => {
                    closeQuestionPaperForm();
                    resetEditMode();
                    loadQuestionPapers(); // Reload the list

                    // Show success summary with timestamp
                    const now = new Date().toLocaleString();
                    showNotification(`📋 Paper "${title}" updated with ${totalQuestionsFound} questions at ${now}`, 'info');
                }, 1500);
            } else {
                showNotification(data.message || 'Error updating question paper', 'error');
                restoreButtonState(updateButton, originalButtonText);
            }
        })
        .catch(error => {
            console.error('Error updating question paper:', error);
            showNotification('Network error occurred. Please check your connection and try again.', 'error');
            restoreButtonState(updateButton, originalButtonText);
        });

    } catch (error) {
        console.error('Error in saveEditedQuestionPaper:', error);
        showNotification('Unexpected error occurred. Please try again.', 'error');
        restoreButtonState(updateButton, originalButtonText);
    }
}

// Helper function to restore button state
function restoreButtonState(button, originalText) {
    if (button) {
        button.disabled = false;
        button.innerHTML = originalText;
    }
}

// Test function to verify update button functionality
function testUpdateButton() {
    console.log('🧪 Testing update button functionality...');
    console.log('Edit mode:', editMode);
    console.log('Current edit paper ID:', currentEditPaperId);
    console.log('Selected template:', window.selectedTemplate);

    const updateButton = document.querySelector('button[onclick="saveEditedQuestionPaper()"]');
    console.log('Update button found:', !!updateButton);

    if (updateButton) {
        console.log('Update button text:', updateButton.textContent);
        console.log('Update button disabled:', updateButton.disabled);
    }

    // Test form elements
    const formElements = ['paperTitle', 'paperSubject', 'paperStandard'];
    formElements.forEach(id => {
        const element = document.getElementById(id);
        console.log(`Form element ${id}:`, !!element, element?.value);
    });

    // Test sections
    if (window.selectedTemplate?.template?.sections) {
        window.selectedTemplate.template.sections.forEach((section, index) => {
            const container = document.getElementById(`questions-section-${index}`);
            console.log(`Section ${index} (${section.name}) container:`, !!container);

            if (container) {
                const existing = container.querySelectorAll('.border-green-500');
                const checkboxes = container.querySelectorAll('.question-checkbox:checked');
                console.log(`  - Existing questions: ${existing.length}`);
                console.log(`  - Checked questions: ${checkboxes.length}`);
            }
        });
    }

    console.log('🧪 Test complete. Check console for details.');
}

// Quick test function to verify API endpoint
function testUpdateAPI() {
    if (!currentEditPaperId) {
        console.log('❌ No paper ID set for testing');
        return;
    }

    const testData = {
        title: 'Test Update',
        subject: 'Mathematics',
        standard: '10',
        duration: 3,
        total_marks: 100,
        instructions: 'Test instructions',
        removed_questions: [],
        new_questions: []
    };

    console.log('🧪 Testing API with data:', testData);

    fetch(`/staff/updateQuestionPaper/${currentEditPaperId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify(testData)
    })
    .then(response => {
        console.log('🧪 API Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('🧪 API Response data:', data);
    })
    .catch(error => {
        console.error('🧪 API Error:', error);
    });
}

// Dynamic update question paper from form (called by preview button in edit mode)
function updateQuestionPaperFromForm() {
    console.log('Dynamically updating question paper from form in edit mode');

    // Show loading notification
    showNotification('Processing update from preview...', 'info');

    try {
        // Use enhanced form data collection
        const formData = collectFormData();

        if (!formData) {
            showNotification('Please fill in all required fields to update', 'error');
            return;
        }

        if (!formData.selectedQuestions || formData.selectedQuestions.length === 0) {
            showNotification('Please select at least one question before updating', 'error');
            return;
        }

    // Collect form data (EXACT same as create question paper)
    const title = document.getElementById('paperTitle').value.trim();
    const subject = document.getElementById('paperSubject').value.trim();
    const standard = document.getElementById('paperStandard').value;
    const duration = document.getElementById('examDuration').value;
    const totalMarks = document.getElementById('totalMarks').value;
    const instructions = document.getElementById('instructions').value.trim();
    const examType = document.getElementById('examType').value;
    const examDate = document.getElementById('examDate').value;
    const academicYear = document.getElementById('academicYear').value;

    // Validation
    if (!title || !subject || !standard) {
        showNotification('Please fill in all required fields (Title, Subject, Standard)', 'error');
        return;
    }

        // Dynamic question collection from all sections
        console.log('📋 Collecting questions from sections...');

        const selectedQuestions = [];
        const template = window.selectedTemplate?.template;

        console.log('Template available:', !!template);
        console.log('Template sections:', template?.sections?.length);

        if (!template || !template.sections) {
            showNotification('Template not found. Please refresh and try again.', 'error');
            restoreButtonState(updateButton, originalButtonText);
            return;
        }

        let totalQuestionsFound = 0;

        template.sections.forEach((section, sectionIndex) => {
            console.log(`Processing section ${sectionIndex}: ${section.name}`);

            const container = document.getElementById(`questions-section-${sectionIndex}`);
            console.log(`Section ${sectionIndex} container found:`, !!container);

            if (container) {
                // Get existing selected questions (green bordered ones that weren't removed)
                const existingQuestions = container.querySelectorAll('.border-green-500');
                console.log(`Section ${sectionIndex} existing questions:`, existingQuestions.length);

                existingQuestions.forEach((questionElement, index) => {
                    console.log(`Processing existing question ${index} in section ${sectionIndex}`);

                    const questionText = questionElement.querySelector('.text-gray-800')?.textContent;
                    const marksSpan = questionElement.querySelector('.bg-blue-100');
                    const marks = marksSpan ? parseInt(marksSpan.textContent.match(/\d+/)?.[0]) : section.marksPerQuestion;

                    // Extract question ID from remove button
                    const removeButton = questionElement.querySelector('button[onclick*="removeExistingQuestionFromSection"]');
                    if (removeButton) {
                        const onclickAttr = removeButton.getAttribute('onclick');
                        const questionIdMatch = onclickAttr.match(/'([^']+)'/);
                        const questionId = questionIdMatch ? questionIdMatch[1] : null;

                        console.log(`Question ID extracted:`, questionId);

                        if (questionId) {
                            selectedQuestions.push({
                                id: questionId,
                                section_name: section.name,
                                marks: marks || section.marksPerQuestion,
                                question_order: selectedQuestions.length + 1
                            });
                            totalQuestionsFound++;
                        }
                    }
                });

                // Get newly selected questions (checkboxes)
                const checkboxes = container.querySelectorAll('.question-checkbox:checked');
                console.log(`Section ${sectionIndex} checked checkboxes:`, checkboxes.length);

                checkboxes.forEach((checkbox, cbIndex) => {
                    console.log(`Processing checkbox ${cbIndex} in section ${sectionIndex}`);
                    console.log(`Checkbox question ID:`, checkbox.dataset.questionId);

                    if (checkbox.dataset.questionId) {
                        selectedQuestions.push({
                            id: checkbox.dataset.questionId,
                            section_name: section.name,
                            marks: parseInt(checkbox.dataset.marks) || section.marksPerQuestion,
                            question_order: selectedQuestions.length + 1
                        });
                        totalQuestionsFound++;
                    }
                });
            }
        });

        // Validate that at least one question is selected
        console.log(`✅ Total questions found: ${totalQuestionsFound}`);
        console.log('Selected questions array:', selectedQuestions);

        if (totalQuestionsFound === 0) {
            showNotification('Please select at least one question for the paper', 'error');
            restoreButtonState(updateButton, originalButtonText);
            return;
        }

        console.log(`🎯 Successfully collected ${totalQuestionsFound} questions dynamically`);

        // Prepare update data to match backend expectations exactly
        const updateData = {
            title: title,
            subject: subject,
            standard: standard,
            duration: duration || null,
            total_marks: totalMarks || null,
            instructions: instructions || '',
            removed_questions: removedQuestionsFromSections || [],
            new_questions: selectedQuestions.map(q => ({
                id: q.id || q.question_id,
                marks: parseInt(q.marks) || 1,
                section_name: q.section_name || 'General'
            }))
        };

        console.log('📤 Final preview update data being sent:', updateData);

        console.log('Update data from preview:', updateData);
        showNotification('Updating question paper from preview...', 'info');

        // Dynamic API call with comprehensive error handling
        fetch(`/staff/updateQuestionPaper/${currentEditPaperId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify(updateData)
        })
        .then(response => {
            console.log('Preview update response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Preview update response:', data);

            if (data.success) {
                showNotification('Question paper updated successfully from preview! Submitted for admin review.', 'success');

                // Close preview modal and refresh
                closePreviewModal();

                // Reset edit mode and close main modal
                setTimeout(() => {
                    closeQuestionPaperForm();
                    resetEditMode();
                    loadQuestionPapers(); // Reload the list

                    // Show success summary
                    showNotification(`Paper updated with ${totalQuestionsFound} questions from preview`, 'info');
                }, 1500);
            } else {
                showNotification(data.message || 'Error updating question paper from preview', 'error');
            }
        })
        .catch(error => {
            console.error('Error updating question paper from preview:', error);
            showNotification('Network error occurred during preview update. Please try again.', 'error');
        });

    } catch (error) {
        console.error('Error in updateQuestionPaperFromForm:', error);
        showNotification('Unexpected error occurred during preview update. Please try again.', 'error');
    }
}

// Load existing questions in edit modal with X marks for removal
function loadExistingQuestionsForEditModal(paperData) {
    const container = document.getElementById('existing-questions-list');

    if (!paperData.sections || Object.keys(paperData.sections).length === 0) {
        container.innerHTML = '<div class="text-center text-gray-500 py-4">No existing questions found</div>';
        return;
    }

    let html = '';
    let questionIndex = 0;

    Object.keys(paperData.sections).forEach(sectionName => {
        const questions = paperData.sections[sectionName];

        // Section header
        html += `
            <div class="mb-3">
                <h6 class="text-sm font-semibold text-gray-600 border-b border-gray-200 pb-1">${sectionName}</h6>
            </div>
        `;

        questions.forEach(question => {
            html += `
                <div class="p-3 border border-gray-200 rounded-lg bg-gray-50 relative" id="edit-existing-question-${questionIndex}">
                    <!-- Remove Button (Red X) -->
                    <button onclick="removeExistingQuestionFromEdit(${questionIndex}, '${question.question_id}')"
                            class="absolute top-2 right-2 w-6 h-6 bg-red-500 text-white rounded-full hover:bg-red-600 flex items-center justify-center text-xs"
                            title="Remove this question">
                        <i class="fas fa-times"></i>
                    </button>

                    <div class="pr-8">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">
                                ${question.marks || 1} mark${(question.marks || 1) > 1 ? 's' : ''}
                            </span>
                            <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded">
                                ${question.difficulty || 'medium'}
                            </span>
                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-800 rounded">
                                ${question.question_type || 'unknown'}
                            </span>
                        </div>

                        <div class="text-gray-700 text-sm mb-2">${question.question_text || 'No question text'}</div>

                        ${question.question_type === 'mcq' && (question.option_a || question.option_b || question.option_c || question.option_d) ? `
                            <div class="mt-2 space-y-1 text-xs text-gray-600">
                                ${question.option_a ? `<div class="ml-3">A) ${question.option_a}</div>` : ''}
                                ${question.option_b ? `<div class="ml-3">B) ${question.option_b}</div>` : ''}
                                ${question.option_c ? `<div class="ml-3">C) ${question.option_c}</div>` : ''}
                                ${question.option_d ? `<div class="ml-3">D) ${question.option_d}</div>` : ''}
                                ${question.correct_answer ? `<div class="ml-3 font-semibold text-green-600">Correct: ${question.correct_answer}</div>` : ''}
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;
            questionIndex++;
        });
    });

    container.innerHTML = html;
}

// Remove existing question from edit modal (Red X functionality)
let removedQuestionIdsFromEdit = [];

function removeExistingQuestionFromEdit(questionIndex, questionId) {
    const questionElement = document.getElementById(`edit-existing-question-${questionIndex}`);
    if (questionElement) {
        // Add to removed list
        removedQuestionIdsFromEdit.push(questionId);

        // Remove from display with animation
        questionElement.style.opacity = '0.5';
        questionElement.style.transform = 'scale(0.95)';
        questionElement.style.transition = 'all 0.2s ease';

        setTimeout(() => {
            questionElement.remove();
            showNotification('Question marked for removal. Save changes to apply.', 'info');
        }, 200);
    }
}

// Show add question modal for editing
let newQuestionsForEdit = [];

function showAddQuestionToEditModal() {
    const modalHtml = `
        <div id="addQuestionToEditModal" class="fixed inset-0 z-60 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[80vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-800">Add Questions to Paper</h3>
                    <button class="text-gray-500 hover:text-gray-700" onclick="closeAddQuestionToEditModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-6">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                        <select id="edit-add-question-subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">Select Subject</option>
                            <option value="Mathematics">Mathematics</option>
                            <option value="Science">Science</option>
                            <option value="English">English</option>
                            <option value="Social Studies">Social Studies</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <button onclick="loadQuestionsForEditModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Load Questions
                        </button>
                    </div>
                    <div id="edit-add-questions-list" class="max-h-96 overflow-y-auto">
                        <div class="text-center text-gray-500">Select a subject and click "Load Questions"</div>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                    <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50" onclick="closeAddQuestionToEditModal()">
                        Cancel
                    </button>
                    <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700" onclick="addSelectedQuestionsToEdit()">
                        Add Selected Questions
                    </button>
                </div>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', modalHtml);
}

function closeAddQuestionToEditModal() {
    const modal = document.getElementById('addQuestionToEditModal');
    if (modal) {
        modal.remove();
    }
}

function loadQuestionsForEditModal() {
    const subject = document.getElementById('edit-add-question-subject').value;
    if (!subject) {
        showNotification('Please select a subject', 'error');
        return;
    }

    const container = document.getElementById('edit-add-questions-list');
    container.innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin mr-2"></i>Loading questions...</div>';

    fetch('/staff/getQuestions', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify({ subject: subject })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data.length > 0) {
            displayQuestionsForEditModal(data.data);
        } else {
            container.innerHTML = '<div class="text-center text-gray-500 py-4">No questions found for this subject</div>';
        }
    })
    .catch(error => {
        console.error('Error loading questions:', error);
        container.innerHTML = '<div class="text-center text-red-500 py-4">Error loading questions</div>';
    });
}

function displayQuestionsForEditModal(questions) {
    const container = document.getElementById('edit-add-questions-list');

    let html = '';
    questions.forEach((question, index) => {
        html += `
            <div class="mb-3 p-3 border border-gray-200 rounded-lg">
                <div class="flex items-start">
                    <input type="checkbox" id="edit-add-q-${question.id}" value="${question.id}"
                           class="mt-1 mr-3 edit-add-question-checkbox"
                           data-question='${JSON.stringify(question)}'>
                    <div class="flex-1">
                        <label for="edit-add-q-${question.id}" class="cursor-pointer">
                            <div class="text-sm text-gray-800 mb-1">${question.question_text}</div>
                            <div class="text-xs text-gray-500">
                                Chapter: ${question.chapter || 'Not specified'} |
                                Type: ${question.question_type || 'Not specified'} |
                                Marks: ${question.marks || 1} |
                                Difficulty: ${question.difficulty || 'Medium'}
                            </div>
                        </label>
                    </div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
}

function addSelectedQuestionsToEdit() {
    const checkboxes = document.querySelectorAll('.edit-add-question-checkbox:checked');
    let addedCount = 0;

    checkboxes.forEach(checkbox => {
        const questionData = JSON.parse(checkbox.dataset.question);

        // Check if question is already in new questions list
        const exists = newQuestionsForEdit.find(q => q.id === questionData.id);
        if (!exists) {
            newQuestionsForEdit.push({
                id: questionData.id,
                question_text: questionData.question_text,
                question_type: questionData.question_type,
                chapter: questionData.chapter,
                marks: questionData.marks || 1,
                difficulty: questionData.difficulty || 'medium',
                section_name: 'General' // Default section
            });
            addedCount++;
        }
    });

    if (addedCount > 0) {
        displayNewQuestionsForEdit();
        showNotification(`Added ${addedCount} question(s) to the paper`, 'success');
    } else {
        showNotification('No new questions selected', 'info');
    }

    closeAddQuestionToEditModal();
}

function displayNewQuestionsForEdit() {
    const container = document.getElementById('new-questions-list');

    if (newQuestionsForEdit.length === 0) {
        container.innerHTML = '<div class="text-center text-gray-500 py-4">No new questions added yet</div>';
        return;
    }

    let html = '';
    newQuestionsForEdit.forEach((question, index) => {
        html += `
            <div class="p-3 border border-green-200 rounded-lg bg-green-50 relative" id="edit-new-question-${index}">
                <!-- Remove Button -->
                <button onclick="removeNewQuestionFromEdit(${index})"
                        class="absolute top-2 right-2 w-6 h-6 bg-red-500 text-white rounded-full hover:bg-red-600 flex items-center justify-center text-xs"
                        title="Remove this new question">
                    <i class="fas fa-times"></i>
                </button>

                <div class="pr-8">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded font-semibold">NEW</span>
                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">
                            ${question.marks} mark${question.marks > 1 ? 's' : ''}
                        </span>
                        <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded">
                            ${question.difficulty}
                        </span>
                    </div>

                    <div class="text-gray-700 text-sm">${question.question_text}</div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
}

function removeNewQuestionFromEdit(index) {
    newQuestionsForEdit.splice(index, 1);
    displayNewQuestionsForEdit();
    showNotification('New question removed', 'info');
}



// Reset edit mode variables
function resetEditMode() {
    editMode = false;
    currentEditPaperId = null;
    editPaperData = null;
    removedQuestionIdsFromEdit = [];
    newQuestionsForEdit = [];
    removedQuestionsFromSections = [];
}

// Populate question paper edit form (replicating create question functionality)
function populateQuestionPaperEditForm(paperData) {
    console.log('Populating question paper edit form with:', paperData);

    // Change the form title to indicate edit mode
    const formTitle = document.querySelector('#create-question-section h3');
    if (formTitle) {
        formTitle.textContent = 'Edit Question Paper - Tamil Nadu SSLC/HSC Format';
    }

    // Create a special edit form for question papers (similar to create question form)
    const createQuestionSection = document.getElementById('create-question-section');
    if (!createQuestionSection) {
        showNotification('Error: Create question section not found', 'error');
        return;
    }

    // Replace the create question form with question paper edit form
    createQuestionSection.innerHTML = `
        <!-- Edit Question Paper Form -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200 mb-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Edit Question Paper - Tamil Nadu SSLC/HSC Format</h3>
                <button onclick="cancelQuestionPaperEdit()" class="text-gray-600 hover:text-gray-800">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Paper Details Form -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Paper Title *</label>
                    <input type="text" id="edit-paper-title" value="${paperData.title || ''}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                    <input type="text" id="edit-paper-subject" value="${paperData.subject || ''}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Standard *</label>
                    <input type="text" id="edit-paper-standard" value="${paperData.standard || ''}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Duration (minutes)</label>
                    <input type="number" id="edit-paper-duration" value="${paperData.duration || ''}" min="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Marks</label>
                    <input type="number" id="edit-paper-total-marks" value="${paperData.total_marks || ''}" min="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Instructions</label>
                <textarea id="edit-paper-instructions" rows="4"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Enter exam instructions...">${paperData.instructions || ''}</textarea>
            </div>

            <!-- Existing Questions Section -->
            <div class="mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="text-lg font-semibold text-gray-800">Current Questions</h4>
                    <span class="text-sm text-gray-600">Click X to remove questions</span>
                </div>
                <div id="existing-questions-list" class="bg-gray-50 p-4 rounded-lg min-h-[100px]">
                    <div class="text-center text-gray-500">Loading existing questions...</div>
                </div>
            </div>

            <!-- Add New Questions Section -->
            <div class="mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="text-lg font-semibold text-gray-800">Add New Questions</h4>
                    <button type="button" onclick="showAddQuestionSelector()"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-plus mr-2"></i>Add Questions
                    </button>
                </div>
                <div id="new-questions-list" class="bg-blue-50 p-4 rounded-lg min-h-[100px]">
                    <div class="text-center text-gray-500">No new questions added yet</div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                <button type="button" onclick="cancelQuestionPaperEdit()"
                        class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                    Cancel
                </button>
                <button type="button" onclick="saveQuestionPaperChanges()"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i>Save Changes
                </button>
            </div>
        </div>
    `;

    // Load existing questions with X marks for removal
    loadExistingQuestionsForEdit(paperData);

    showNotification('Question paper loaded for editing. You can remove existing questions and add new ones.', 'success');
}

// Load existing questions with X marks for removal
function loadExistingQuestionsForEdit(paperData) {
    const container = document.getElementById('existing-questions-list');

    if (!paperData.sections || Object.keys(paperData.sections).length === 0) {
        container.innerHTML = '<div class="text-center text-gray-500">No existing questions found</div>';
        return;
    }

    let html = '';
    let questionIndex = 0;

    Object.keys(paperData.sections).forEach(sectionName => {
        const questions = paperData.sections[sectionName];

        // Section header
        html += `
            <div class="mb-4 mt-6 first:mt-0">
                <h5 class="text-md font-semibold text-gray-700 border-b border-gray-300 pb-2">${sectionName}</h5>
            </div>
        `;

        questions.forEach(question => {
            html += `
                <div class="mb-3 p-4 border border-gray-200 rounded-lg bg-white relative" id="existing-question-${questionIndex}">
                    <!-- Remove Button (X mark) -->
                    <button onclick="removeExistingQuestion(${questionIndex}, '${question.question_id}')"
                            class="absolute top-2 right-2 w-6 h-6 bg-red-500 text-white rounded-full hover:bg-red-600 flex items-center justify-center text-xs">
                        <i class="fas fa-times"></i>
                    </button>

                    <div class="pr-8">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">
                                ${question.marks || 1} mark${(question.marks || 1) > 1 ? 's' : ''}
                            </span>
                            <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded">
                                ${question.difficulty || 'medium'}
                            </span>
                        </div>

                        <div class="text-gray-700 mb-2">${question.question_text || 'No question text'}</div>

                        ${question.question_type === 'mcq' && (question.option_a || question.option_b || question.option_c || question.option_d) ? `
                            <div class="mt-2 space-y-1 text-sm">
                                ${question.option_a ? `<div class="ml-4">A) ${question.option_a}</div>` : ''}
                                ${question.option_b ? `<div class="ml-4">B) ${question.option_b}</div>` : ''}
                                ${question.option_c ? `<div class="ml-4">C) ${question.option_c}</div>` : ''}
                                ${question.option_d ? `<div class="ml-4">D) ${question.option_d}</div>` : ''}
                                ${question.correct_answer ? `<div class="ml-4 font-semibold text-green-600">Correct: ${question.correct_answer}</div>` : ''}
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;
            questionIndex++;
        });
    });

    container.innerHTML = html;
}

// Remove existing question (X mark functionality)
let removedQuestionIds = [];

function removeExistingQuestion(questionIndex, questionId) {
    const questionElement = document.getElementById(`existing-question-${questionIndex}`);
    if (questionElement) {
        // Add to removed list
        removedQuestionIds.push(questionId);

        // Remove from display with animation
        questionElement.style.opacity = '0.5';
        questionElement.style.transform = 'scale(0.95)';

        setTimeout(() => {
            questionElement.remove();
            showNotification('Question removed. Changes will be saved when you click "Save Changes".', 'info');
        }, 200);
    }
}

// Show add question selector (replicating create question functionality)
let newQuestionsToAdd = [];

function showAddQuestionSelector() {
    const modalHtml = `
        <div id="addQuestionSelectorModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[80vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-800">Add Questions to Paper</h3>
                    <button class="text-gray-500 hover:text-gray-700" onclick="closeAddQuestionSelector()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-6">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                        <select id="add-question-subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">Select Subject</option>
                            <option value="Mathematics">Mathematics</option>
                            <option value="Science">Science</option>
                            <option value="English">English</option>
                            <option value="Social Studies">Social Studies</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <button onclick="loadQuestionsForAdding()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Load Questions
                        </button>
                    </div>
                    <div id="add-questions-list" class="max-h-96 overflow-y-auto">
                        <div class="text-center text-gray-500">Select a subject and click "Load Questions"</div>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                    <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50" onclick="closeAddQuestionSelector()">
                        Cancel
                    </button>
                    <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700" onclick="addSelectedQuestions()">
                        Add Selected Questions
                    </button>
                </div>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', modalHtml);
}

function closeAddQuestionSelector() {
    const modal = document.getElementById('addQuestionSelectorModal');
    if (modal) {
        modal.remove();
    }
}

function loadQuestionsForAdding() {
    const subject = document.getElementById('add-question-subject').value;
    if (!subject) {
        showNotification('Please select a subject', 'error');
        return;
    }

    const container = document.getElementById('add-questions-list');
    container.innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin mr-2"></i>Loading questions...</div>';

    fetch('/staff/getQuestions', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify({ subject: subject })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data.length > 0) {
            displayQuestionsForAdding(data.data);
        } else {
            container.innerHTML = '<div class="text-center text-gray-500 py-4">No questions found for this subject</div>';
        }
    })
    .catch(error => {
        console.error('Error loading questions:', error);
        container.innerHTML = '<div class="text-center text-red-500 py-4">Error loading questions</div>';
    });
}

function displayQuestionsForAdding(questions) {
    const container = document.getElementById('add-questions-list');

    let html = '';
    questions.forEach((question, index) => {
        html += `
            <div class="mb-3 p-3 border border-gray-200 rounded-lg">
                <div class="flex items-start">
                    <input type="checkbox" id="add-q-${question.id}" value="${question.id}"
                           class="mt-1 mr-3 add-question-checkbox"
                           data-question='${JSON.stringify(question)}'>
                    <div class="flex-1">
                        <label for="add-q-${question.id}" class="cursor-pointer">
                            <div class="text-sm text-gray-800 mb-1">${question.question_text}</div>
                            <div class="text-xs text-gray-500">
                                Chapter: ${question.chapter || 'Not specified'} |
                                Type: ${question.question_type || 'Not specified'} |
                                Marks: ${question.marks || 1} |
                                Difficulty: ${question.difficulty || 'Medium'}
                            </div>
                        </label>
                    </div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
}

function addSelectedQuestions() {
    const checkboxes = document.querySelectorAll('.add-question-checkbox:checked');
    let addedCount = 0;

    checkboxes.forEach(checkbox => {
        const questionData = JSON.parse(checkbox.dataset.question);

        // Check if question is already in new questions list
        const exists = newQuestionsToAdd.find(q => q.id === questionData.id);
        if (!exists) {
            newQuestionsToAdd.push({
                id: questionData.id,
                question_text: questionData.question_text,
                question_type: questionData.question_type,
                chapter: questionData.chapter,
                marks: questionData.marks || 1,
                difficulty: questionData.difficulty || 'medium',
                section_name: 'General' // Default section
            });
            addedCount++;
        }
    });

    if (addedCount > 0) {
        displayNewQuestionsToAdd();
        showNotification(`Added ${addedCount} question(s) to the paper`, 'success');
    } else {
        showNotification('No new questions selected', 'info');
    }

    closeAddQuestionSelector();
}

function displayNewQuestionsToAdd() {
    const container = document.getElementById('new-questions-list');

    if (newQuestionsToAdd.length === 0) {
        container.innerHTML = '<div class="text-center text-gray-500">No new questions added yet</div>';
        return;
    }

    let html = '';
    newQuestionsToAdd.forEach((question, index) => {
        html += `
            <div class="mb-3 p-4 border border-blue-200 rounded-lg bg-blue-50 relative" id="new-question-${index}">
                <!-- Remove Button -->
                <button onclick="removeNewQuestion(${index})"
                        class="absolute top-2 right-2 w-6 h-6 bg-red-500 text-white rounded-full hover:bg-red-600 flex items-center justify-center text-xs">
                    <i class="fas fa-times"></i>
                </button>

                <div class="pr-8">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded">NEW</span>
                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">
                            ${question.marks} mark${question.marks > 1 ? 's' : ''}
                        </span>
                        <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded">
                            ${question.difficulty}
                        </span>
                    </div>

                    <div class="text-gray-700">${question.question_text}</div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
}

function removeNewQuestion(index) {
    newQuestionsToAdd.splice(index, 1);
    displayNewQuestionsToAdd();
    showNotification('New question removed', 'info');
}

// Cancel question paper edit and return to question papers section
function cancelQuestionPaperEdit() {
    // Reset edit mode
    editMode = false;
    currentEditPaperId = null;
    editPaperData = null;
    removedQuestionIds = [];
    newQuestionsToAdd = [];

    // Return to question papers section
    showSection('question-papers');
    showNotification('Edit cancelled', 'info');
}

// Save question paper changes (replicating create question submission)
function saveQuestionPaperChanges() {
    // Collect form data
    const title = document.getElementById('edit-paper-title').value.trim();
    const subject = document.getElementById('edit-paper-subject').value.trim();
    const standard = document.getElementById('edit-paper-standard').value.trim();
    const duration = document.getElementById('edit-paper-duration').value;
    const totalMarks = document.getElementById('edit-paper-total-marks').value;
    const instructions = document.getElementById('edit-paper-instructions').value.trim();

    // Validation
    if (!title || !subject || !standard) {
        showNotification('Please fill in all required fields (Title, Subject, Standard)', 'error');
        return;
    }

    // Prepare update data
    const updateData = {
        title: title,
        subject: subject,
        standard: standard,
        duration: duration || null,
        total_marks: totalMarks || null,
        instructions: instructions,
        removed_questions: removedQuestionIds,
        new_questions: newQuestionsToAdd
    };

    showNotification('Saving changes...', 'info');

    // Send update request (like create question submission)
    fetch(`/staff/updateQuestionPaper/${currentEditPaperId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify(updateData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Question paper updated successfully! Changes submitted for approval.', 'success');

            // Reset edit mode and return to question papers section
            setTimeout(() => {
                cancelQuestionPaperEdit();
                loadQuestionPapers(); // Reload the list
            }, 1500);
        } else {
            showNotification(data.message || 'Error updating question paper', 'error');
        }
    })
    .catch(error => {
        console.error('Error updating question paper:', error);
        showNotification('Error updating question paper', 'error');
    });
}

// Display questions in view modal
function displayQuestionsInViewModal(sections) {
    const container = document.getElementById('view-paper-questions');

    if (!sections || Object.keys(sections).length === 0) {
        container.innerHTML = '<div class="text-center text-gray-500">No questions found</div>';
        return;
    }

    let html = '';
    let questionNumber = 1;

    Object.keys(sections).forEach(sectionName => {
        const questions = sections[sectionName];

        // Section header
        html += `
            <div class="mb-4 mt-6 first:mt-0">
                <h4 class="text-lg font-semibold text-gray-800 border-b-2 border-blue-500 pb-2">${sectionName}</h4>
            </div>
        `;

        questions.forEach(question => {
            html += `
                <div class="mb-4 p-4 border border-gray-200 rounded-lg bg-white">
                    <div class="flex items-start justify-between mb-2">
                        <div class="flex items-center space-x-2">
                            <span class="font-semibold text-gray-800">${questionNumber}.</span>
                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">
                                ${question.marks} mark${question.marks > 1 ? 's' : ''}
                            </span>
                        </div>
                        <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded">
                            ${question.difficulty || 'medium'}
                        </span>
                    </div>
                    <div class="text-gray-700 mb-2">${question.question_text || 'No question text'}</div>

                    ${question.question_type === 'mcq' && (question.option_a || question.option_b || question.option_c || question.option_d) ? `
                        <div class="mt-3 space-y-1">
                            <div class="text-sm text-gray-600">Options:</div>
                            ${question.option_a ? `<div class="text-sm ml-4">A) ${question.option_a}</div>` : ''}
                            ${question.option_b ? `<div class="text-sm ml-4">B) ${question.option_b}</div>` : ''}
                            ${question.option_c ? `<div class="text-sm ml-4">C) ${question.option_c}</div>` : ''}
                            ${question.option_d ? `<div class="text-sm ml-4">D) ${question.option_d}</div>` : ''}
                            ${question.correct_answer ? `<div class="text-sm ml-4 font-semibold text-green-600">Correct: ${question.correct_answer}</div>` : ''}
                        </div>
                    ` : ''}
                </div>
            `;
            questionNumber++;
        });
    });

    container.innerHTML = html;
}

// Enhanced question paper statistics
function updateQuestionPaperStats() {
    const formData = collectFormData();
    if (!formData || !formData.selectedQuestions) return;

    const statsContainer = document.getElementById('paper-stats');
    if (!statsContainer) return;

    const totalQuestions = formData.selectedQuestions.length;
    const totalMarks = formData.selectedQuestions.reduce((sum, q) => sum + (q.marks || 1), 0);

    // Count by difficulty
    const difficultyCount = {
        easy: 0,
        medium: 0,
        hard: 0
    };

    formData.selectedQuestions.forEach(q => {
        const difficulty = (q.difficulty || 'medium').toLowerCase();
        if (difficultyCount.hasOwnProperty(difficulty)) {
            difficultyCount[difficulty]++;
        }
    });

    // Count by question type
    const typeCount = {};
    formData.selectedQuestions.forEach(q => {
        const type = q.question_type || 'unknown';
        typeCount[type] = (typeCount[type] || 0) + 1;
    });

    const statsHTML = `
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
            <h4 class="text-sm font-semibold text-blue-800 mb-3">Paper Statistics</h4>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                <div class="text-center">
                    <div class="text-lg font-bold text-blue-600">${totalQuestions}</div>
                    <div class="text-blue-700">Questions</div>
                </div>
                <div class="text-center">
                    <div class="text-lg font-bold text-blue-600">${totalMarks}</div>
                    <div class="text-blue-700">Total Marks</div>
                </div>
                <div class="text-center">
                    <div class="text-lg font-bold text-green-600">${difficultyCount.easy}</div>
                    <div class="text-green-700">Easy</div>
                </div>
                <div class="text-center">
                    <div class="text-lg font-bold text-yellow-600">${difficultyCount.medium}</div>
                    <div class="text-yellow-700">Medium</div>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-blue-200">
                <div class="text-xs text-blue-600">
                    Types: ${Object.entries(typeCount).map(([type, count]) => `${type}: ${count}`).join(', ')}
                </div>
            </div>
        </div>
    `;

    statsContainer.innerHTML = statsHTML;
}

// Auto-save draft functionality
let autoSaveTimer = null;

function enableAutoSave() {
    // Clear existing timer
    if (autoSaveTimer) {
        clearTimeout(autoSaveTimer);
    }

    // Set up auto-save every 2 minutes
    autoSaveTimer = setTimeout(() => {
        const formData = collectFormData();
        if (formData && formData.title && formData.selectedQuestions.length > 0) {
            saveDraft(formData, true); // true = silent save
        }
        enableAutoSave(); // Re-enable for next cycle
    }, 120000); // 2 minutes
}

function disableAutoSave() {
    if (autoSaveTimer) {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = null;
    }
}

// Save draft function
function saveDraft(formData = null, silent = false) {
    if (!formData) {
        formData = collectFormData();
    }

    if (!formData) {
        if (!silent) showNotification('Please fill in required fields to save draft', 'warning');
        return;
    }

    if (!silent) showNotification('Saving draft...', 'info');

    const draftData = {
        ...formData,
        status: 'draft',
        is_draft: true
    };

    fetch('<?= site_url('staff/saveQuestionPaperDraft') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(draftData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (!silent) {
                showNotification('Draft saved successfully!', 'success');
            } else {
                // Show subtle indicator for auto-save
                showAutoSaveIndicator();
            }
        } else {
            if (!silent) showNotification(data.message || 'Failed to save draft', 'error');
        }
    })
    .catch(error => {
        console.error('Error saving draft:', error);
        if (!silent) showNotification('Error saving draft', 'error');
    });
}

// Show auto-save indicator
function showAutoSaveIndicator() {
    const indicator = document.getElementById('auto-save-indicator');
    if (indicator) {
        indicator.textContent = 'Draft saved automatically';
        indicator.classList.remove('hidden');
        setTimeout(() => {
            indicator.classList.add('hidden');
        }, 3000);
    }
}

// Delete question paper
function deleteQuestionPaper(paperId, paperTitle) {
    showConfirmModal(
        'Delete Question Paper',
        `Are you sure you want to delete the question paper "${paperTitle}"? This action cannot be undone.`,
        () => {
            fetch(`<?= site_url('staff/deleteQuestionPaper') ?>/${paperId}`, {
                method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Question paper deleted successfully!', 'success');
                loadQuestionPapers(); // Reload the list
            } else {
                showNotification(data.message || 'Error deleting question paper', 'error');
            }
        })
        .catch(error => {
            console.error('Error deleting question paper:', error);
            showNotification('Error deleting question paper', 'error');
        });
        }
    );
}

// Global variables for edit mode
let currentEditPaperId = null;
let editMode = false;
let editPaperData = null;

// Edit question paper - redirect to create question paper popup modal
function editQuestionPaper(paperId) {
    currentEditPaperId = paperId;
    editMode = true;

    showNotification('Loading question paper for editing...', 'info');

    // Fetch question paper data
    fetch(`<?= site_url('staff/getQuestionPaper') ?>/${paperId}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            editPaperData = data.data;

            // Show the create question paper modal with edit mode
            showEditQuestionPaperModal(editPaperData);

        } else {
            showNotification(data.message || 'Error loading question paper for editing', 'error');
        }
    })
    .catch(error => {
        console.error('Error loading question paper for editing:', error);
        showNotification('Error loading question paper for editing', 'error');
    });
}

// Show question paper form for editing (reuses existing create functionality)
function showQuestionPaperFormForEdit(subject, templateType) {
    const template = window.selectedTemplate.template;
    const subjectName = subject ? (subject.charAt(0).toUpperCase() + subject.slice(1).replace(/([A-Z])/g, ' $1')) : 'Unknown Subject';
    const displayTitle = `Edit Question Paper - ${subjectName}`;

    const modalHTML = `
        <div id="questionPaperFormModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-7xl max-h-[95vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">${displayTitle}</h3>
                        <p class="text-sm text-gray-600">Modify your question paper details and questions</p>
                    </div>
                    <button class="text-gray-500 hover:text-gray-700" onclick="closeQuestionPaperForm()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="p-6">
                    <!-- Paper Details Form -->
                    <div class="mb-8 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg p-6 border border-green-200">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-edit text-green-600 mr-2"></i>Edit Paper Details
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Paper Title *</label>
                                <input type="text" id="paperTitle" name="paperTitle" required
                                       value="${editPaperData?.title || ''}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                                <input type="text" id="paperSubject" name="paperSubject" required
                                       value="${editPaperData?.subject || ''}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Standard *</label>
                                <input type="text" id="paperStandard" name="paperStandard" required
                                       value="${editPaperData?.standard || ''}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Duration (minutes)</label>
                                <input type="number" id="paperDuration" name="paperDuration" min="1"
                                       value="${editPaperData?.duration || ''}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Exam Date</label>
                                <input type="date" id="examDate" name="examDate"
                                       value="${editPaperData?.exam_date || ''}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Instructions</label>
                            <textarea id="paperInstructions" name="paperInstructions" rows="4"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                      placeholder="Enter exam instructions...">${editPaperData?.instructions || ''}</textarea>
                        </div>
                    </div>

                    <!-- Question Selection Sections -->
                    <div id="questionSections">
                        <!-- Sections will be loaded here -->
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-gray-200">
                        <button type="button" onclick="closeQuestionPaperForm()"
                                class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition duration-200">
                            Cancel
                        </button>
                        <button type="button" onclick="previewPaper()"
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                            <i class="fas fa-eye mr-2"></i>Preview
                        </button>
                        <button type="button" onclick="updateQuestionPaperFromForm()"
                                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-200">
                            <i class="fas fa-save mr-2"></i>Update Paper
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Remove existing modal if any
    const existingModal = document.getElementById('questionPaperFormModal');
    if (existingModal) {
        existingModal.remove();
    }

    // Add modal to body
    document.body.insertAdjacentHTML('beforeend', modalHTML);

    // Initialize form enhancements for edit mode
    setTimeout(() => {
        initializeQuestionPaperForm();
    }, 100);

    // Load sections with existing questions pre-selected
    loadSectionsForEdit(template);
}

// Load sections for edit mode with existing questions pre-selected
function loadSectionsForEdit(template) {
    const container = document.getElementById('questionSections');

    if (!template || !template.sections) {
        container.innerHTML = '<div class="text-center text-gray-500">No sections available</div>';
        return;
    }

    let sectionsHTML = '';

    template.sections.forEach((section, index) => {
        sectionsHTML += `
            <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800">${section.name}</h4>
                        <p class="text-sm text-gray-600">${section.instructions} (${section.marksEach} mark${section.marksEach > 1 ? 's' : ''} each)</p>
                    </div>
                    <div class="text-right">
                        <div class="text-sm text-gray-600">Selected: <span id="selected-count-${index}" class="font-semibold">0</span>/${section.questionCount}</div>
                        <div class="text-xs text-gray-500">Total: <span id="total-marks-${index}">0</span>/${section.totalMarks} marks</div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="flex gap-4 items-center">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Question Type</label>
                            <select id="question-type-${index}" class="px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                    onchange="loadQuestionsForSection(${index}, '${window.selectedSubject}', this.value)">
                                <option value="">All Types</option>
                                <option value="mcq">Multiple Choice</option>
                                <option value="short_answer">Short Answer</option>
                                <option value="long_answer">Long Answer</option>
                                <option value="essay">Essay</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Load Questions</label>
                            <button onclick="loadQuestionsForSection(${index}, '${window.selectedSubject}', document.getElementById('question-type-${index}').value)"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                                <i class="fas fa-sync mr-1"></i>Load
                            </button>
                        </div>
                    </div>
                </div>

                <div id="questions-section-${index}" class="border border-gray-200 rounded-lg p-4 bg-gray-50 min-h-[200px]">
                    <div class="text-center text-gray-500 py-8">
                        <i class="fas fa-search text-2xl mb-2"></i>
                        <p>Click "Load" to see available questions for this section</p>
                    </div>
                </div>
            </div>
        `;
    });

    container.innerHTML = sectionsHTML;

    // Pre-select existing questions if available
    if (editPaperData && editPaperData.questions) {
        setTimeout(() => {
            preSelectExistingQuestions();
        }, 1000); // Give time for questions to load
    }
}

// Pre-select existing questions in edit mode
function preSelectExistingQuestions() {
    if (!editPaperData || !editPaperData.questions) return;

    editPaperData.questions.forEach(question => {
        const checkbox = document.querySelector(`input[value="${question.question_id}"]`);
        if (checkbox) {
            checkbox.checked = true;
            // Trigger the selection handler to update counters
            const sectionIndex = checkbox.dataset.sectionIndex;
            if (sectionIndex !== undefined) {
                handleQuestionSelection(checkbox, parseInt(sectionIndex));
            }
        }
    });
}

// Update question paper from form (edit mode)
function updateQuestionPaperFromForm() {
    if (!editMode || !currentEditPaperId) {
        showNotification('Error: Not in edit mode', 'error');
        return;
    }

    // Collect form data (reuse existing collectFormData function)
    const formData = collectFormData();
    if (!formData) return;

    // Validate form data
    if (!validateFormData(formData, false)) return;

    // Prepare data for update
    const updateData = new FormData();
    updateData.append('title', formData.paperTitle);
    updateData.append('subject', formData.paperSubject);
    updateData.append('standard', formData.paperStandard);
    updateData.append('duration', formData.paperDuration);
    updateData.append('total_marks', formData.totalMarks);
    updateData.append('instructions', formData.paperInstructions);
    updateData.append('questions', JSON.stringify(formData.selectedQuestions));

    // Show loading
    showNotification('Updating question paper...', 'info');

    // Send update request
    fetch(`/staff/updateQuestionPaper/${currentEditPaperId}`, {
        method: 'PUT',
        body: updateData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Question paper updated successfully!', 'success');
            closeQuestionPaperForm();
            resetEditMode();
            loadQuestionPapers(); // Reload the list
        } else {
            showNotification(data.message || 'Error updating question paper', 'error');
        }
    })
    .catch(error => {
        console.error('Error updating question paper:', error);
        showNotification('Error updating question paper', 'error');
    });
}

// Reset edit mode variables
function resetEditMode() {
    editMode = false;
    currentEditPaperId = null;
    editPaperData = null;
}

// Get template configuration by type
function getTemplateConfig(templateType) {
    switch(templateType) {
        case 'tn-sslc':
            return {
                template: {
                    name: 'Tamil Nadu SSLC',
                    duration: 180,
                    totalMarks: 100,
                    sections: [
                        { name: 'Section A', type: 'mcq', totalMarks: 20, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 20 },
                        { name: 'Section B', type: 'short_answer', totalMarks: 40, marksEach: 2, instructions: 'Answer briefly', questionCount: 20 },
                        { name: 'Section C', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 }
                    ]
                }
            };
        case 'tn-hsc1':
            return {
                template: {
                    name: 'Tamil Nadu HSC 1 (Plus One)',
                    duration: 180,
                    totalMarks: 90,
                    sections: [
                        { name: 'Section A', type: 'mcq', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                        { name: 'Section B', type: 'short_answer', totalMarks: 30, marksEach: 2, instructions: 'Answer briefly', questionCount: 15 },
                        { name: 'Section C', type: 'long_answer', totalMarks: 45, marksEach: 5, instructions: 'Answer in detail', questionCount: 9 }
                    ]
                }
            };
        case 'tn-hsc2':
            return {
                template: {
                    name: 'Tamil Nadu HSC 2 (Plus Two)',
                    duration: 180,
                    totalMarks: 90,
                    sections: [
                        { name: 'Section A', type: 'mcq', totalMarks: 15, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 15 },
                        { name: 'Section B', type: 'short_answer', totalMarks: 30, marksEach: 2, instructions: 'Answer briefly', questionCount: 15 },
                        { name: 'Section C', type: 'long_answer', totalMarks: 45, marksEach: 5, instructions: 'Answer in detail', questionCount: 9 }
                    ]
                }
            };
        default:
            return {
                template: {
                    name: 'Custom Template',
                    duration: 180,
                    totalMarks: 100,
                    sections: [
                        { name: 'Section A', type: 'mcq', totalMarks: 20, marksEach: 1, instructions: 'Choose the correct answer', questionCount: 20 },
                        { name: 'Section B', type: 'short_answer', totalMarks: 40, marksEach: 2, instructions: 'Answer briefly', questionCount: 20 },
                        { name: 'Section C', type: 'long_answer', totalMarks: 40, marksEach: 5, instructions: 'Answer in detail', questionCount: 8 }
                    ]
                }
            };
    }
}

// Enhanced Question Paper Management Functions

// Preview question paper before saving
function previewPaper() {
    console.log('Preview button clicked, editMode:', editMode);

    const formData = collectFormData();
    console.log('Collected form data:', formData);

    if (!formData) {
        showNotification('Please fill in all required fields', 'error');
        return;
    }

    if (!formData.selectedQuestions || formData.selectedQuestions.length === 0) {
        showNotification('Please select at least one question', 'error');
        return;
    }

    console.log('Selected questions for preview:', formData.selectedQuestions);

    // Generate preview HTML
    const previewHTML = generatePreviewHTML(formData.selectedQuestions, formData.template);

    // Show preview modal
    showPreviewModal(previewHTML, formData);
}

// Show preview modal
function showPreviewModal(previewHTML, formData) {
    const modalHTML = `
        <div id="previewModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-6xl max-h-[90vh] overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Question Paper Preview</h3>
                        <p class="text-sm text-gray-600">${formData.title}</p>
                    </div>
                    <button class="text-gray-500 hover:text-gray-700" onclick="closePreviewModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-6">
                    <div class="bg-white border border-gray-300 rounded-lg p-6 max-h-[60vh] overflow-y-auto">
                        ${previewHTML}
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                    <button onclick="closePreviewModal()" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        Close Preview
                    </button>
                    <button onclick="closePreviewModal(); ${editMode ? 'updateQuestionPaperFromForm()' : 'saveQuestionPaper()'};" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-save mr-2"></i>${editMode ? 'Update Paper' : 'Save Paper'}
                    </button>
                </div>
            </div>
        </div>
    `;

    // Remove existing modal if any
    const existingModal = document.getElementById('previewModal');
    if (existingModal) {
        existingModal.remove();
    }

    // Add modal to body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

// Close preview modal
function closePreviewModal() {
    const modal = document.getElementById('previewModal');
    if (modal) {
        modal.remove();
    }
}

// Enhanced question paper validation
function validateQuestionPaperData(formData) {
    const errors = [];

    // Basic validation
    if (!formData.title || formData.title.trim().length < 3) {
        errors.push('Paper title must be at least 3 characters long');
    }

    if (!formData.subject) {
        errors.push('Subject is required');
    }

    if (!formData.duration || formData.duration < 0.5) {
        errors.push('Duration must be at least 30 minutes');
    }

    if (!formData.selectedQuestions || formData.selectedQuestions.length === 0) {
        errors.push('At least one question must be selected');
    }

    // Template-specific validation
    if (formData.template && formData.template.sections) {
        formData.template.sections.forEach((section, index) => {
            const sectionQuestions = formData.selectedQuestions.filter(q => q.sectionIndex === index);

            if (sectionQuestions.length === 0) {
                errors.push(`Section "${section.name}" must have at least one question`);
            }

            if (sectionQuestions.length > section.questionCount) {
                errors.push(`Section "${section.name}" has too many questions (${sectionQuestions.length}/${section.questionCount})`);
            }

            // Check marks distribution
            const totalMarks = sectionQuestions.reduce((sum, q) => sum + (q.marks || section.marksEach), 0);
            if (totalMarks > section.totalMarks) {
                errors.push(`Section "${section.name}" exceeds maximum marks (${totalMarks}/${section.totalMarks})`);
            }
        });
    }

    return errors;
}

// Enhanced notification system
function showEnhancedNotification(message, type = 'info', duration = 5000) {
    const notificationId = 'notification-' + Date.now();
    const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle',
        warning: 'fas fa-exclamation-triangle',
        info: 'fas fa-info-circle'
    };

    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        warning: 'bg-yellow-500',
        info: 'bg-blue-500'
    };

    const notificationHTML = `
        <div id="${notificationId}" class="fixed top-4 right-4 z-50 ${colors[type]} text-white px-6 py-4 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300 max-w-md">
            <div class="flex items-center">
                <i class="${icons[type]} mr-3"></i>
                <span class="flex-1">${message}</span>
                <button onclick="closeNotification('${notificationId}')" class="ml-3 text-white hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', notificationHTML);

    // Animate in
    setTimeout(() => {
        const notification = document.getElementById(notificationId);
        if (notification) {
            notification.classList.remove('translate-x-full');
        }
    }, 100);

    // Auto remove
    setTimeout(() => {
        closeNotification(notificationId);
    }, duration);
}

// Close notification
function closeNotification(notificationId) {
    const notification = document.getElementById(notificationId);
    if (notification) {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }
}

function downloadQuestionPaper(paperId) {
    // Implement download functionality
    window.open(`/staff/downloadQuestionPaper/${paperId}`, '_blank');
}

// Enhanced Question Paper Creation Functions
let selectedCreationMode = null;
let paperValidationStatus = {
    isValid: false,
    issues: [],
    completionPercentage: 0,
    selectedQuestions: 0,
    currentMarks: 0,
    completedSections: 0
};

function selectCreationMode(mode) {
    selectedCreationMode = mode;

    // Update UI
    document.querySelectorAll('.creation-mode-card').forEach(card => {
        card.classList.remove('border-blue-500', 'bg-blue-50');
        card.classList.add('border-gray-200');
    });

    const selectedCard = document.querySelector(`input[value="${mode}"]`).closest('.creation-mode-card');
    selectedCard.classList.add('border-blue-500', 'bg-blue-50');
    selectedCard.classList.remove('border-gray-200');

    // Check the radio button
    document.getElementById(mode + 'Mode').checked = true;

    // Show mode description
    const descriptionDiv = document.getElementById('modeDescription');
    const contentDiv = document.getElementById('modeDescriptionContent');

    if (mode === 'automatic') {
        contentDiv.innerHTML = `
            <div class="flex items-start">
                <i class="fas fa-info-circle text-blue-600 mr-3 mt-1"></i>
                <div>
                    <h6 class="font-medium text-gray-800 mb-1">Automatic Mode Selected</h6>
                    <p class="text-sm text-gray-600">The system will automatically select questions from your approved question bank based on the template requirements. Questions will be distributed evenly across difficulty levels and topics.</p>
                </div>
            </div>
        `;
    } else {
        contentDiv.innerHTML = `
            <div class="flex items-start">
                <i class="fas fa-info-circle text-orange-600 mr-3 mt-1"></i>
                <div>
                    <h6 class="font-medium text-gray-800 mb-1">Manual Mode Selected</h6>
                    <p class="text-sm text-gray-600">You will manually select questions for each section. This gives you full control over which specific questions appear in your paper, but requires more time to complete.</p>
                </div>
            </div>
        `;
    }

    descriptionDiv.classList.remove('hidden');

    // Enable form sections
    enableFormSections();

    // Auto-load questions if template is already selected
    const autoLoaded = autoLoadQuestionsIfReady();
    if (autoLoaded) {
        showNotification(`${mode.charAt(0).toUpperCase() + mode.slice(1)} mode selected! Questions loading...`, 'success');
    } else {
        showNotification(`${mode.charAt(0).toUpperCase() + mode.slice(1)} mode selected!`, 'success');
    }
}

function enableFormSections() {
    // Enable all form inputs
    const formInputs = document.querySelectorAll('#questionPaperFormModal input, #questionPaperFormModal select, #questionPaperFormModal textarea');
    formInputs.forEach(input => {
        if (!input.readOnly) {
            input.disabled = false;
        }
    });
}

function autoLoadQuestionsIfReady() {
    // Check if both template and creation mode are set
    if (window.selectedTemplate && window.selectedTemplate.template && selectedCreationMode) {
        console.log('Both template and creation mode ready, auto-loading questions...');

        // Show loading indicators immediately
        showAutoLoadingMessage();

        // Small delay to ensure DOM is ready, then load questions
        setTimeout(() => {
            loadQuestionSections(window.selectedTemplate.template);
        }, 300);

        return true;
    }
    return false;
}

function validatePaper() {
    if (!selectedCreationMode) {
        showNotification('Please select a creation mode first', 'error');
        return {
            isValid: false,
            issues: ['Creation mode not selected'],
            completionPercentage: 0
        };
    }

    const formData = collectFormData();
    const issues = [];
    const warnings = [];
    let completionPercentage = 0;
    let selectedQuestions = 0;
    let currentMarks = 0;
    let completedSections = 0;

    // Check if form data is available
    if (!formData) {
        issues.push('Form data is not available. Please fill in all required fields.');
        return {
            isValid: false,
            issues: issues,
            warnings: warnings,
            completionPercentage: 0
        };
    }

    // Basic form validation
    if (!formData.title || formData.title.trim() === '') {
        issues.push('Paper title is required');
    }

    if (!formData.examDate) {
        issues.push('Exam date is required');
    }

    // Section validation
    const template = window.selectedTemplate.template;
    template.sections.forEach((section, index) => {
        const sectionQuestions = formData.selectedQuestions.filter(q => q.sectionIndex === index);

        if (sectionQuestions.length === 0) {
            issues.push(`Section "${section.name}" has no questions selected`);
        } else if (sectionQuestions.length < section.questions) {
            issues.push(`Section "${section.name}" needs ${section.questions} questions, only ${sectionQuestions.length} selected`);
        } else {
            completedSections++;
        }

        selectedQuestions += sectionQuestions.length;
        currentMarks += sectionQuestions.reduce((sum, q) => sum + (q.marks || 0), 0);
    });

    // Mark validation
    if (currentMarks !== template.totalMarks) {
        issues.push(`Total marks mismatch: Expected ${template.totalMarks}, got ${currentMarks}`);
    }

    // Calculate completion percentage
    completionPercentage = Math.round((completedSections / template.sections.length) * 100);

    // Update validation status
    paperValidationStatus = {
        isValid: issues.length === 0,
        issues: issues,
        completionPercentage: completionPercentage,
        selectedQuestions: selectedQuestions,
        currentMarks: currentMarks,
        completedSections: completedSections
    };

    updateValidationUI();
    updateCompletionStatus();

    if (paperValidationStatus.isValid) {
        showNotification('Paper validation successful! Ready for submission.', 'success');
        document.getElementById('submitBtn').disabled = false;
    } else {
        showNotification(`Validation failed with ${issues.length} issue(s)`, 'error');
        document.getElementById('submitBtn').disabled = true;
    }
}

function updateValidationUI() {
    const statusDiv = document.getElementById('validationStatus');
    const messagesDiv = document.getElementById('validationMessages');
    const resultDiv = document.getElementById('validationResult');
    const iconSpan = document.getElementById('validationIcon');
    const textSpan = document.getElementById('validationText');

    if (paperValidationStatus.issues.length > 0) {
        statusDiv.classList.remove('hidden');
        messagesDiv.innerHTML = paperValidationStatus.issues.map(issue =>
            `<div class="flex items-center"><i class="fas fa-exclamation-circle mr-2"></i>${issue}</div>`
        ).join('');

        iconSpan.innerHTML = '<i class="fas fa-times-circle text-red-600 mr-2"></i>';
        textSpan.textContent = `${paperValidationStatus.issues.length} issue(s) found`;
        textSpan.className = 'text-red-600 font-medium';
    } else {
        statusDiv.classList.add('hidden');
        iconSpan.innerHTML = '<i class="fas fa-check-circle text-green-600 mr-2"></i>';
        textSpan.textContent = 'Paper is valid and ready';
        textSpan.className = 'text-green-600 font-medium';
    }

    resultDiv.classList.remove('hidden');
}

function updateCompletionStatus() {
    const template = window.selectedTemplate.template;

    document.getElementById('completionPercentage').textContent = paperValidationStatus.completionPercentage + '%';
    document.getElementById('completionBar').style.width = paperValidationStatus.completionPercentage + '%';
    document.getElementById('selectedQuestions').textContent = paperValidationStatus.selectedQuestions;
    document.getElementById('currentMarks').textContent = paperValidationStatus.currentMarks;
    document.getElementById('completionSections').textContent = `${paperValidationStatus.completedSections}/${template.sections.length}`;

    // Update bar color based on completion
    const bar = document.getElementById('completionBar');
    if (paperValidationStatus.completionPercentage === 100) {
        bar.className = 'bg-green-600 h-2 rounded-full transition-all duration-300';
    } else if (paperValidationStatus.completionPercentage >= 50) {
        bar.className = 'bg-yellow-600 h-2 rounded-full transition-all duration-300';
    } else {
        bar.className = 'bg-red-600 h-2 rounded-full transition-all duration-300';
    }
}

// Removed duplicate function

function saveDraftPaperOld() {
    if (!selectedCreationMode) {
        showNotification('Please select a creation mode first', 'error');
        return;
    }

    const formData = collectFormData();

    // Basic validation for draft
    if (!formData.title || formData.title.trim() === '') {
        showNotification('Paper title is required to save draft', 'error');
        return;
    }

    // Show loading
    const btn = document.getElementById('saveDraftBtn');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving Draft...';
    btn.disabled = true;

    // Prepare data for submission
    const paperData = {
        ...formData,
        status: 'draft',
        subject: window.selectedSubject,
        standard: window.selectedTemplate.template.standard || 12
    };

    fetch('<?= site_url('staff/saveQuestionPaperDraft') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(paperData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Question paper draft saved successfully!', 'success');
            closeQuestionPaperForm();
            loadQuestionPapers(); // Refresh the list
        } else {
            showNotification(data.message || 'Failed to save draft', 'error');
        }
    })
    .catch(error => {
        console.error('Save draft error:', error);
        showNotification('Error saving draft', 'error');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

// Removed duplicate function - using the main submitForReview function below

function closeConfirmSubmission() {
    const modal = document.getElementById('confirmSubmissionModal');
    if (modal) {
        modal.remove();
    }
}

function confirmSubmitForReview() {
    const formData = collectFormData();

    // Show loading
    const btn = document.querySelector('#confirmSubmissionModal button[onclick="confirmSubmitForReview()"]');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
    btn.disabled = true;

    // Prepare data for submission
    const paperData = {
        ...formData,
        status: 'pending_review',
        subject: window.selectedSubject,
        standard: window.selectedTemplate.template.standard || 12,
        validationStatus: paperValidationStatus
    };

    fetch('/staff/submitQuestionPaperForReview', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(paperData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Question paper submitted for review successfully!', 'success');
            closeConfirmSubmission();
            closeQuestionPaperForm();
            loadQuestionPapers(); // Refresh the list
        } else {
            showNotification(data.message || 'Failed to submit for review', 'error');
        }
    })
    .catch(error => {
        console.error('Submit for review error:', error);
        showNotification('Error submitting for review', 'error');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

// Utility functions for notifications
function showSuccess(message) {
    showNotification(message, 'success');
}

function showError(message) {
    showNotification(message, 'error');
}

// Helper Functions
function highlightEmptyRequiredFields() {
    const modal = document.getElementById('questionPaperFormModal');
    if (!modal) return;

    const requiredFields = [
        { id: 'paperTitle', name: 'Paper Title' },
        { id: 'examDate', name: 'Exam Date' },
        { id: 'examDuration', name: 'Duration' },
        { id: 'instructions', name: 'Instructions' }
    ];

    requiredFields.forEach(field => {
        const input = modal.querySelector(`#${field.id}`);
        if (input) {
            const value = input.value.trim();
            if (!value) {
                // Add red border to highlight missing field
                input.classList.add('border-red-500', 'border-2');
                input.classList.remove('border-gray-300');

                // Remove highlight after user starts typing
                input.addEventListener('input', function() {
                    input.classList.remove('border-red-500', 'border-2');
                    input.classList.add('border-gray-300');
                }, { once: true });
            }
        }
    });
}

function collectFormData() {
    // Try to get elements from the active question paper form modal
    const modal = document.getElementById('questionPaperFormModal');
    if (!modal) {
        return null;
    }

    const titleInput = modal.querySelector('#paperTitle');
    const durationInput = modal.querySelector('#examDuration');
    const examDateInput = modal.querySelector('#examDate');
    const instructionsInput = modal.querySelector('#instructions');

    if (!titleInput || !durationInput || !examDateInput || !instructionsInput) {
        return null;
    }

    const title = titleInput.value.trim();
    const duration = parseFloat(durationInput.value.replace(' Hours', '')) || 3.0;
    const examDate = examDateInput.value;
    const instructions = instructionsInput.value.trim();

    // Get subject and standard from the selected template or form fields
    let subject = window.selectedSubject || window.selectedTemplate?.dbSubject;
    let standard = window.selectedTemplate?.standard;

    // If not available from template, try to get from form fields
    if (!subject) {
        const subjectInput = modal.querySelector('#paperSubject');
        subject = subjectInput ? subjectInput.value : 'Computer Science'; // fallback
    }

    if (!standard) {
        const standardInput = modal.querySelector('#paperStandard');
        standard = standardInput ? standardInput.value : '12'; // fallback
    }

    // Only validate the essential form fields that user must fill
    if (!title) {
        showNotification('Please enter Paper Title', 'error');
        return null;
    }
    if (!examDate) {
        showNotification('Please select Exam Date', 'error');
        return null;
    }
    if (!instructions) {
        showNotification('Please enter Instructions', 'error');
        return null;
    }

    // Duration should always be available from template, but provide fallback
    if (!duration || duration <= 0) {
        duration = 3.0; // default 3 hours
    }

    // Collect selected questions (including existing ones in edit mode and auto-generated ones)
    let selectedQuestions = [];
    const template = window.selectedTemplate?.template;

    if (template) {
        template.sections.forEach((section, sectionIndex) => {
            const container = document.getElementById(`questions-section-${sectionIndex}`);
            if (container) {
                // In edit mode, also collect existing questions (green bordered ones)
                if (editMode) {
                    const existingQuestions = container.querySelectorAll('.border-green-500');
                    existingQuestions.forEach(questionElement => {
                        const questionText = questionElement.querySelector('.text-gray-800')?.textContent || '';
                        const marksSpan = questionElement.querySelector('.bg-blue-100');
                        const marks = marksSpan ? parseInt(marksSpan.textContent.match(/\d+/)?.[0]) : section.marksPerQuestion;

                        // Extract question ID from remove button
                        const removeButton = questionElement.querySelector('button[onclick*="removeExistingQuestionFromSection"]');
                        if (removeButton) {
                            const onclickAttr = removeButton.getAttribute('onclick');
                            const questionIdMatch = onclickAttr.match(/'([^']+)'/);
                            const questionId = questionIdMatch ? questionIdMatch[1] : null;

                            if (questionId) {
                                selectedQuestions.push({
                                    id: parseInt(questionId),
                                    question_id: parseInt(questionId),
                                    sectionIndex: sectionIndex,
                                    questionIndex: selectedQuestions.length,
                                    question_text: questionText,
                                    marks: marks || section.marksEach,
                                    section_name: section.name,
                                    section_type: section.type
                                });
                            }
                        }
                    });
                }

                // Collect newly selected questions (checkboxes)
                const checkboxes = container.querySelectorAll('input[type="checkbox"]:checked');
                checkboxes.forEach((checkbox, questionIndex) => {
                    selectedQuestions.push({
                        id: parseInt(checkbox.getAttribute('data-question-id')),
                        question_id: parseInt(checkbox.getAttribute('data-question-id')),
                        sectionIndex: sectionIndex,
                        questionIndex: selectedQuestions.length,
                        question_text: checkbox.getAttribute('data-question-text'),
                        marks: parseInt(checkbox.getAttribute('data-marks')) || section.marksEach,
                        difficulty: checkbox.getAttribute('data-difficulty'),
                        chapter: checkbox.getAttribute('data-chapter'),
                        topic: checkbox.getAttribute('data-topic'),
                        question_type: checkbox.getAttribute('data-question-type'),
                        section_name: section.name,
                        section_type: section.type
                    });
                });
            }
        });

        // Also collect automatically generated questions from window.selectedQuestions
        if (window.selectedQuestions && Array.isArray(window.selectedQuestions)) {
            window.selectedQuestions.forEach(question => {
                selectedQuestions.push({
                    id: question.id,
                    question_id: question.id,
                    sectionIndex: question.sectionIndex,
                    questionIndex: selectedQuestions.length,
                    question_text: question.question_text,
                    marks: question.marks || template.sections[question.sectionIndex]?.marksEach || 5,
                    difficulty: question.difficulty,
                    chapter: question.chapter,
                    topic: question.topic,
                    question_type: question.question_type,
                    section_name: template.sections[question.sectionIndex]?.name || 'Section',
                    section_type: template.sections[question.sectionIndex]?.type || 'unknown'
                });
            });
        }
    }

    const state = window.currentPaperState;

    return {
        title: title,
        subject: window.selectedSubject || window.selectedTemplate?.dbSubject,
        standard: document.getElementById('paperStandard')?.value || '12',
        duration: duration,
        totalMarks: state?.targetMarks || template?.totalMarks || 100,
        examDate: examDate,
        instructions: instructions,
        selectedQuestions: selectedQuestions,
        template: template,
        creationMode: selectedCreationMode
    };
}

function generatePreviewHTML(selectedQuestions, template, formData = null) {
    // Try to get form data if not provided
    if (!formData) {
        formData = collectFormData();
    }

    // If still no form data, create a basic one from available data
    if (!formData) {
        const selectedTemplate = window.selectedTemplate;
        formData = {
            title: selectedTemplate?.name || 'Question Paper',
            subject: selectedTemplate?.subject || 'Subject',
            standard: selectedTemplate?.standard || 'Standard',
            duration: template?.duration || '3 Hours',
            totalMarks: template?.totalMarks || '100',
            examDate: new Date().toISOString().split('T')[0],
            instructions: template?.instructions || 'Read all questions carefully before answering.'
        };
    }

    let previewHTML = `
        <div class="max-w-4xl mx-auto bg-white">
            <div class="text-center border-b-2 border-gray-300 pb-4 mb-6">
                <h1 class="text-2xl font-bold text-gray-800">${formData.title}</h1>
                <div class="mt-2 text-sm text-gray-600">
                    <p>Subject: ${formData.subject} | Standard: ${formData.standard} | Duration: ${formData.duration} Hours</p>
                    <p>Total Marks: ${formData.totalMarks} | Date: ${formData.examDate}</p>
                </div>
            </div>

            <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded">
                <h3 class="font-semibold text-gray-800 mb-2">Instructions:</h3>
                <div class="text-sm text-gray-700 whitespace-pre-line">${formData.instructions}</div>
            </div>
    `;

    // Group questions by section
    const questionsBySection = {};
    selectedQuestions.forEach(q => {
        if (!questionsBySection[q.sectionIndex]) {
            questionsBySection[q.sectionIndex] = [];
        }
        questionsBySection[q.sectionIndex].push(q);
    });

    // Generate sections
    template.sections.forEach((section, sectionIndex) => {
        const sectionQuestions = questionsBySection[sectionIndex] || [];

        if (sectionQuestions.length > 0) {
            previewHTML += `
                <div class="mb-8">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                        <h2 class="text-lg font-semibold text-blue-800">${section.name}</h2>
                        <p class="text-sm text-blue-600">${section.instructions} (${section.marksEach} mark${section.marksEach > 1 ? 's' : ''} each)</p>
                        <p class="text-xs text-blue-500 mt-1">${sectionQuestions.length} questions | ${sectionQuestions.length * section.marksEach} marks</p>
                    </div>

                    <div class="space-y-4">
            `;

            sectionQuestions.forEach((question, index) => {
                previewHTML += `
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex items-center space-x-2">
                                <span class="font-semibold text-gray-800">${index + 1}.</span>
                                <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">
                                    ${question.chapter}
                                </span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded">
                                    ${question.marks} mark${question.marks > 1 ? 's' : ''}
                                </span>
                         </div>
                        </div>
                        <div class="text-gray-700 mb-2">${question.question_text}</div>
                        <div class="text-xs text-gray-500">
                            Topic: ${question.topic} | Type: ${question.question_type.replace('_', ' ')}
                        </div>
                    </div>
                `;
            });

            previewHTML += `
                    </div>
                </div>
            `;
        }
    });

    previewHTML += '</div>';

    return previewHTML;
}

function showPreviewModal(previewHTML) {
    const modalHTML = `
        <div id="previewModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-6xl w-full max-h-[90vh] overflow-hidden">
                <div class="flex items-center justify-between p-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-eye text-blue-600 mr-2"></i>
                        Question Paper Preview
                    </h3>
                    <button onclick="closePreviewModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]">
                    ${previewHTML}
                </div>
                <div class="flex justify-end space-x-3 p-4 border-t border-gray-200">
                    <button onclick="closePreviewModal()"
                            class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        Close Preview
                    </button>
                </div>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

function closePreviewModal() {
    const modal = document.getElementById('previewModal');
    if (modal) {
        modal.remove();
    }
}

function printPreview() {
    const previewContent = document.querySelector('#previewModal .overflow-y-auto').innerHTML;
    const printWindow = window.open('', '_blank');

    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Question Paper Preview</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .bg-blue-50 { background-color: #eff6ff; }
                .border { border: 1px solid #d1d5db; }
                .rounded-lg { border-radius: 8px; }
                .p-4 { padding: 16px; }
                .mb-4 { margin-bottom: 16px; }
                .text-lg { font-size: 18px; }
                .font-semibold { font-weight: 600; }
                .text-sm { font-size: 14px; }
                .text-xs { font-size: 12px; }
                .space-y-4 > * + * { margin-top: 16px; }
                @media print {
                    body { margin: 0; }
                    .no-print { display: none; }
                }
            </style>
        </head>
        <body>
            ${previewContent}
        </body>
        </html>
    `);

    printWindow.document.close();
    printWindow.print();
}

function closeQuestionPaperModal() {
    const modal = document.getElementById('questionPaperFormModal');
    if (modal) {
        modal.remove();
    }

    // Clear any stored state
    window.selectedTemplate = null;
    window.selectedSubject = null;
    window.currentPaperState = null;
    window.currentPaperId = null;
}



// Add visual loading indicators
function showSectionLoading(sectionIndex) {
    const container = document.getElementById(`questions-section-${sectionIndex}`);
    if (container) {
        container.innerHTML = `
            <div class="text-center py-8">
                <div class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-800 rounded-lg">
                    <i class="fas fa-spinner fa-spin mr-2"></i>
                    Loading questions automatically...
                </div>
            </div>
        `;
    }
}

function showAutoLoadingMessage() {
    const template = window.selectedTemplate?.template;
    if (template && template.sections) {
        template.sections.forEach((section, index) => {
            showSectionLoading(index);
        });
    }
}

// Action Button Functions
function validatePaperUI() {
    const state = window.currentPaperState;

    if (!state) {
        showNotification('Please select some questions first', 'warning');
        return;
    }

    const validationResult = document.getElementById('validationResult');
    const validationIcon = document.getElementById('validationIcon');
    const validationText = document.getElementById('validationText');

    let issues = [];
    let warnings = [];

    // Check if paper is complete
    if (state.currentMarks !== state.targetMarks) {
        if (state.currentMarks < state.targetMarks) {
            issues.push(`Missing ${state.targetMarks - state.currentMarks} marks`);
        } else {
            issues.push(`Exceeds target by ${state.currentMarks - state.targetMarks} marks`);
        }
    }

    // Check if all sections are complete
    if (state.completedSections !== state.totalSections) {
        issues.push(`${state.totalSections - state.completedSections} section(s) incomplete`);
    }

    // Check individual sections
    const template = window.selectedTemplate?.template;
    if (template) {
        template.sections.forEach((section, index) => {
            // Count manually selected questions (checkboxes)
            const checkboxes = document.querySelectorAll(`.section-${index}-checkbox:checked`);
            let sectionQuestions = checkboxes.length;

            // Also count automatically generated questions
            if (window.selectedQuestions && Array.isArray(window.selectedQuestions)) {
                const autoQuestions = window.selectedQuestions.filter(q => q.sectionIndex === index);
                sectionQuestions += autoQuestions.length;
            }

            // Count existing questions in edit mode (green bordered ones)
            const container = document.getElementById(`questions-section-${index}`);
            if (container) {
                const existingQuestions = container.querySelectorAll('.border-green-500');
                sectionQuestions += existingQuestions.length;
            }

            const requiredQuestions = section.questionCount || section.questions || 0;

            if (sectionQuestions < requiredQuestions) {
                warnings.push(`${section.name}: Need ${requiredQuestions - sectionQuestions} more questions`);
            } else if (sectionQuestions > requiredQuestions) {
                warnings.push(`${section.name}: ${sectionQuestions - requiredQuestions} extra questions selected`);
            }
        });
    }

    // Display validation results
    if (validationResult) {
        validationResult.classList.remove('hidden');

        if (issues.length === 0 && warnings.length === 0) {
            validationIcon.innerHTML = '<i class="fas fa-check-circle text-green-600"></i>';
            validationText.innerHTML = '<span class="text-green-600">Paper is valid and ready for submission!</span>';
            showNotification('Paper validation successful!', 'success');
        } else if (issues.length > 0) {
            validationIcon.innerHTML = '<i class="fas fa-exclamation-triangle text-red-600"></i>';
            validationText.innerHTML = `<span class="text-red-600">Issues: ${issues.join(', ')}</span>`;
            showNotification('Paper has validation issues', 'error');
        } else {
            validationIcon.innerHTML = '<i class="fas fa-info-circle text-yellow-600"></i>';
            validationText.innerHTML = `<span class="text-yellow-600">Warnings: ${warnings.join(', ')}</span>`;
            showNotification('Paper has warnings but can be submitted', 'warning');
        }
    }
}

function previewPaper() {
    // First validate that paper details are filled
    const formData = collectFormData();

    if (!formData) {
        // Highlight empty required fields
        highlightEmptyRequiredFields();
        return;
    }

    const state = window.currentPaperState;

    if (!state || state.completionPercentage < 50) {
        showNotification('Complete at least 50% of the paper to preview', 'warning');
        return;
    }

    // Use the selected questions from formData (includes auto-generated questions)
    const selectedQuestions = formData.selectedQuestions || [];
    const template = window.selectedTemplate?.template;

    if (selectedQuestions.length === 0) {
        showNotification('Please select at least one question to preview', 'error');
        return;
    }

    // Generate preview HTML
    const previewHTML = generatePreviewHTML(selectedQuestions, template, formData);

    // Show preview modal
    showPreviewModal(previewHTML);
}

function saveDraft() {
    const state = window.currentPaperState;

    if (!state || state.totalQuestions === 0) {
        showNotification('Please select some questions before saving', 'warning');
        return;
    }

    // Collect form data
    const formData = collectFormData();

    if (!formData) {
        showNotification('Please fill in the paper details', 'error');
        return;
    }

    // Show loading
    showNotification('Saving draft...', 'info');

    // Send to server
    fetch('<?= site_url('staff/saveQuestionPaperDraft') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Draft saved successfully!', 'success');
            // Store paper ID for future reference
            window.currentPaperId = data.paper_id;
        } else {
            showNotification('Error saving draft: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error saving draft:', error);
        showNotification('Network error while saving draft', 'error');
    });
}

function submitForReview(buttonElement = null) {
    console.log('submitForReview called', buttonElement);

    // Debug: Show current state
    console.log('Debug info:', {
        selectedTemplate: window.selectedTemplate,
        selectedSubject: window.selectedSubject,
        currentPaperState: window.currentPaperState,
        modalExists: !!document.getElementById('questionPaperFormModal')
    });

    // Protect button from multiple clicks
    if (buttonElement && !protectButton(buttonElement, 'Submitting...')) {
        console.log('Button already processing, returning');
        return; // Already processing
    }

    // Collect form data first (most important check)
    const formData = collectFormData();
    console.log('Form data collected:', formData);

    if (!formData) {
        console.log('No form data, returning');
        showNotification('Please fill in all paper details', 'error');
        if (buttonElement) restoreButton(buttonElement);
        return;
    }

    // Check if we have selected questions
    if (!formData.selectedQuestions || formData.selectedQuestions.length === 0) {
        showNotification('Please select questions before submitting', 'error');
        if (buttonElement) restoreButton(buttonElement);
        return;
    }

    // Check paper state (but be more lenient)
    const state = window.currentPaperState;
    console.log('Current paper state:', state);

    // If state exists, check completion, but don't be too strict
    if (state && state.completionPercentage < 80) {
        showNotification('Please complete at least 80% of the paper before submitting', 'warning');
        if (buttonElement) restoreButton(buttonElement);
        return;
    }

    // Confirm submission with proper UI
    showConfirmModal(
        'Submit for Review',
        'Are you sure you want to submit this paper for review? You cannot modify it after submission.',
        () => {
            console.log('Confirmation accepted, submitting for review');
            console.log('Final form data being submitted:', formData);

            // Show loading
            showNotification('Submitting for review...', 'info');

            // Send to server
            console.log('Making fetch request to:', '<?= site_url('staff/submitQuestionPaperForReview') ?>');
            fetch('<?= site_url('staff/submitQuestionPaperForReview') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify(formData)
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Response received:', data);
                if (buttonElement) restoreButton(buttonElement);

                if (data.success) {
                    showNotification('Paper submitted for review successfully!', 'success');
                    // Close modal and refresh
                    closeQuestionPaperModal();
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    showNotification('Error submitting paper: ' + (data.message || 'Unknown error'), 'error');
                }
            })
            .catch(error => {
                console.error('Error submitting paper:', error);
                if (buttonElement) restoreButton(buttonElement);
                showNotification('Network error while submitting paper: ' + error.message, 'error');
            });
        }
    );
}

// Debug function for testing submit functionality
function testSubmitForReview() {
    console.log('Testing submit for review...');

    // Get form data
    const formData = collectFormData();
    console.log('Test form data:', formData);

    if (!formData) {
        console.log('No form data available');
        return;
    }

    // Test the API call directly
    fetch('<?= site_url('staff/submitQuestionPaperForReview') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(formData)
    })
    .then(response => {
        console.log('Test response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Test response data:', data);
    })
    .catch(error => {
        console.error('Test error:', error);
    });
}

// Chapter grouping functionality
let chapterGroupingEnabled = {};

function toggleChapterGrouping(sectionIndex) {
    chapterGroupingEnabled[sectionIndex] = !chapterGroupingEnabled[sectionIndex];

    // Get current questions for this section
    const container = document.getElementById(`questions-section-${sectionIndex}`);
    if (!container) return;

    // Re-display questions with/without grouping
    const subject = window.selectedSubject || window.selectedTemplate?.dbSubject;
    const template = window.selectedTemplate?.template;
    const section = template?.sections[sectionIndex];

    if (subject && section) {
        loadQuestionsForSection(sectionIndex, subject, section.type);
    }

    const isGrouped = chapterGroupingEnabled[sectionIndex];
    showNotification(
        `Chapter grouping ${isGrouped ? 'enabled' : 'disabled'} for section`,
        'info'
    );
}

function displayQuestionsGroupedByChapter(sectionIndex, questions) {
    // Group questions by chapter
    const questionsByChapter = {};
    questions.forEach(question => {
        const chapterNumber = question.chapter || 'Ch-?';
        const chapterName = question.chapter_name || 'General';
        const chapterKey = `${chapterNumber}: ${chapterName}`;

        if (!questionsByChapter[chapterKey]) {
            questionsByChapter[chapterKey] = [];
        }
        questionsByChapter[chapterKey].push(question);
    });

    const container = document.getElementById(`questions-section-${sectionIndex}`);
    const template = window.selectedTemplate?.template;
    const section = template?.sections[sectionIndex];
    const requiredQuestions = section?.questionCount || section?.questions || 0;
    const marksEach = section?.marksEach || 0;
    const sectionName = section?.name || `Section ${sectionIndex + 1}`;

    let questionsHTML = `
        <div class="mb-4 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg">
            <div class="flex items-center justify-between mb-3">
                <div class="text-sm text-blue-800">
                    <i class="fas fa-layer-group mr-2"></i>
                    <strong>${sectionName}</strong> - ${questions.length} questions grouped by chapter
                    (${marksEach} mark${marksEach > 1 ? 's' : ''} each)
                </div>
                <div class="text-xs text-blue-600">
                    <i class="fas fa-target mr-1"></i>Need ${requiredQuestions} questions
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="text-xs text-gray-600">
                    <span id="selected-count-${sectionIndex}">0</span> / ${requiredQuestions} selected
                </div>
                <div class="flex gap-2">
                    <button onclick="selectRequiredQuestions(${sectionIndex})"
                            class="px-2 py-1 text-xs bg-green-600 text-white rounded hover:bg-green-700">
                        <i class="fas fa-check-double mr-1"></i>Select Required (${requiredQuestions})
                    </button>
                    <button onclick="clearAllQuestions(${sectionIndex})"
                            class="px-2 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700">
                        <i class="fas fa-times mr-1"></i>Clear All
                    </button>
                    <button onclick="toggleChapterGrouping(${sectionIndex})"
                            class="px-2 py-1 text-xs bg-orange-600 text-white rounded hover:bg-orange-700">
                        <i class="fas fa-list mr-1"></i>List View
                    </button>
                </div>
            </div>
            <div id="selection-warning-${sectionIndex}" class="mt-2 text-xs text-red-600 hidden">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                <span id="warning-text-${sectionIndex}"></span>
            </div>
        </div>
        <div class="space-y-4 max-h-96 overflow-y-auto">
    `;

    // Display questions grouped by chapter
    Object.keys(questionsByChapter).forEach(chapterKey => {
        const chapterQuestions = questionsByChapter[chapterKey];

        questionsHTML += `
            <div class="border border-gray-300 rounded-lg overflow-hidden">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-300">
                    <h4 class="font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-book-open text-blue-600 mr-2"></i>
                        ${chapterKey}
                        <span class="ml-2 px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded">
                            ${chapterQuestions.length} question${chapterQuestions.length > 1 ? 's' : ''}
                        </span>
                    </h4>
                </div>
                <div class="p-3 space-y-3">
        `;

        chapterQuestions.forEach((question, qIndex) => {
            const questionText = question.question_text.length > 120
                ? question.question_text.substring(0, 120) + '...'
                : question.question_text;

            const difficulty = question.difficulty || 'medium';
            const marks = question.marks || 1;
            const topic = question.topic_name || 'General Topic';

            const difficultyColors = {
                'easy': 'bg-green-100 text-green-800',
                'medium': 'bg-yellow-100 text-yellow-800',
                'hard': 'bg-red-100 text-red-800'
            };

            const globalIndex = questions.findIndex(q => q.id === question.id);

            questionsHTML += `
                <div class="flex items-start space-x-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                    <input type="checkbox" id="question-${sectionIndex}-${globalIndex}"
                           class="mt-1 h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded section-${sectionIndex}-checkbox"
                           data-question-id="${question.id}"
                           data-question-text="${questionText.replace(/"/g, '&quot;')}"
                           data-difficulty="${difficulty}"
                           data-marks="${marks}"
                           data-chapter="${chapterKey}"
                           data-topic="${topic}"
                           data-question-type="${question.question_type}"
                           data-section-index="${sectionIndex}"
                           onchange="handleQuestionSelection(this, ${sectionIndex})">
                    <div class="flex-1">
                        <label for="question-${sectionIndex}-${globalIndex}" class="text-sm text-gray-800 cursor-pointer">
                            <div class="flex items-start justify-between mb-2">
                                <strong class="text-gray-900">Q${globalIndex + 1}:</strong>
                                <span class="px-2 py-1 text-xs rounded-full ${difficultyColors[difficulty] || difficultyColors.medium}">
                                    ${difficulty}
                                </span>
                            </div>
                            <div class="text-gray-700 mb-2">${questionText}</div>
                        </label>
                        <div class="flex flex-wrap gap-2 text-xs text-gray-500">
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded font-medium">
                                <i class="fas fa-star mr-1"></i>${marks} mark${marks > 1 ? 's' : ''}
                            </span>
                            <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded">
                                <i class="fas fa-tag mr-1"></i>${topic}
                            </span>
                            <span class="bg-gray-100 px-2 py-1 rounded">
                                <i class="fas fa-question-circle mr-1"></i>${question.question_type.replace('_', ' ')}
                            </span>
                        </div>
                    </div>
                </div>
            `;
        });

        questionsHTML += `
                </div>
            </div>
        `;
    });

    questionsHTML += '</div>';
    container.innerHTML = questionsHTML;
    updateSelectedQuestions(sectionIndex);
}

// Automatic Question Selection Functions
function generateAutomaticQuestions() {
    if (selectedCreationMode !== 'automatic') {
        return;
    }

    const template = window.selectedTemplate.template;
    const subject = window.selectedSubject;

    // Get the standard from the selected template using the same logic as manual loading
    const standard = getStandardFromTemplate();
    console.log(`🎯 Automatic generation - Standard: ${standard}, Subject: ${subject}`);
    console.log('📋 Template sections:', template.sections.map(s => `${s.name} (${s.type})`));
    console.log('🔍 Section 4 details:', template.sections[3]);
    console.log('🏷️ Template type:', window.selectedTemplate.type);
    console.log('🏷️ Template name:', window.selectedTemplate.template.name);
    console.log('🔍 Full selectedTemplate object:', window.selectedTemplate);

    showNotification('Generating questions automatically...', 'info');

    fetch('<?= site_url('staff/generateAutomaticQuestions') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            subject: subject,
            template: template,
            standard: standard
        })
    })
    .then(response => response.json())
    .then(data => {
        console.log('📥 Backend Response:', data);
        if (data.questions) {
            console.log('📊 Questions by section:', data.questions.reduce((acc, q) => {
                acc[q.sectionIndex] = (acc[q.sectionIndex] || 0) + 1;
                return acc;
            }, {}));
        }

        if (data.success) {
            window.selectedQuestions = data.questions;
            displayAutomaticQuestions(data.questions);
            updatePaperCompletionStatus(); // Update completion status
            validatePaperUI(); // Auto-validate after generation

            // Show detailed feedback about question generation
            if (data.summary) {
                const summary = data.summary;
                if (summary.isComplete) {
                    showNotification(`Questions generated successfully! Found ${summary.totalFound}/${summary.totalExpected} questions.`, 'success');
                } else {
                    const incompleteSections = summary.sections.filter(s => !s.complete);
                    const sectionNames = incompleteSections.map(s => `${s.name} (${s.found}/${s.expected})`).join(', ');
                    showNotification(`Partial generation: ${summary.totalFound}/${summary.totalExpected} questions found. Incomplete sections: ${sectionNames}`, 'warning');
                }
            } else {
                showNotification('Questions generated successfully!', 'success');
            }
        } else {
            showNotification(data.message || 'Failed to generate questions automatically', 'error');
        }
    })
    .catch(error => {
        console.error('Automatic generation error:', error);
        showNotification('Error generating questions automatically', 'error');
    });
}

function displayAutomaticQuestions(questions) {
    const template = window.selectedTemplate.template;
    const container = document.getElementById('questionSections');

    console.log('🎨 Displaying automatic questions:', questions);
    console.log('📋 Template sections:', template.sections.length);

    container.innerHTML = '';

    template.sections.forEach((section, sectionIndex) => {
        const sectionQuestions = questions.filter(q => q.sectionIndex === sectionIndex);
        console.log(`📊 Section ${sectionIndex} (${section.type}): ${sectionQuestions.length} questions found`);

        if (sectionIndex === 3) {
            console.log('🎯 Section 4 detailed analysis:');
            console.log('   All questions:', questions.map(q => ({ id: q.id, sectionIndex: q.sectionIndex, type: q.question_type })));
            console.log('   Section 4 questions:', sectionQuestions);
        }

        const sectionDiv = document.createElement('div');
        sectionDiv.className = 'bg-white rounded-xl shadow-sm border border-gray-200 mb-6';

        sectionDiv.innerHTML = `
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800">${section.name}</h4>
                        <p class="text-sm text-gray-600">${sectionQuestions.length} questions × ${section.marksEach} marks = ${sectionQuestions.length * section.marksEach} marks</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full">
                            <i class="fas fa-magic mr-1"></i>Auto-Generated
                        </span>
                        <button onclick="regenerateSection(${sectionIndex})" class="text-indigo-600 hover:text-indigo-800 text-sm">
                            <i class="fas fa-refresh mr-1"></i>Regenerate
                        </button>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    ${sectionQuestions.map((question, qIndex) => `
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center mb-2">
                                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full mr-2">
                                            Q${qIndex + 1}
                                        </span>
                                        <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full mr-2">
                                            ${question.difficulty}
                                        </span>
                                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">
                                            ${question.marks} marks
                                        </span>
                                    </div>
                                    <p class="text-gray-800 text-sm mb-2">${question.question_text}</p>
                                    <div class="text-xs text-gray-500">
                                        ${question.chapter_name} • ${question.topic_name}
                                    </div>
                                </div>
                                <button onclick="replaceQuestion(${sectionIndex}, ${qIndex})" class="text-gray-400 hover:text-gray-600 ml-4">
                                    <i class="fas fa-exchange-alt"></i>
                                </button>
                            </div>
                        </div>
                    `).join('')}
                </div>
                ${sectionQuestions.length === 0 ? `
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-exclamation-circle text-2xl mb-2"></i>
                        <p class="mb-4">No questions available for this section</p>
                        <button onclick="loadQuestionsManually(${sectionIndex})"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                            <i class="fas fa-search mr-2"></i>Load Questions Manually
                        </button>
                    </div>
                ` : ''}
            </div>
        `;

        container.appendChild(sectionDiv);
    });
}

function regenerateSection(sectionIndex) {
    const template = window.selectedTemplate.template;
    const section = template.sections[sectionIndex];
    const subject = window.selectedSubject;

    showNotification(`Regenerating questions for ${section.name}...`, 'info');

    fetch('<?= site_url('staff/regenerateSection') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            subject: subject,
            section: section,
            sectionIndex: sectionIndex,
            standard: getStandardFromTemplate(),
            excludeQuestions: window.selectedQuestions.map(q => q.id)
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Replace questions for this section
            window.selectedQuestions = window.selectedQuestions.filter(q => q.sectionIndex !== sectionIndex);
            window.selectedQuestions.push(...data.questions);

            displayAutomaticQuestions(window.selectedQuestions);
            validatePaperUI();
            showNotification(`${section.name} questions regenerated!`, 'success');
        } else {
            showNotification(data.message || 'Failed to regenerate section', 'error');
        }
    })
    .catch(error => {
        console.error('Regenerate section error:', error);
        showNotification('Error regenerating section', 'error');
    });
}

// Load questions manually for a specific section
function loadQuestionsManually(sectionIndex) {
    const template = window.selectedTemplate.template;
    const section = template.sections[sectionIndex];
    const subject = encodeURIComponent(window.selectedSubject);
    const standard = getStandardFromTemplate();

    if (!section) {
        showNotification('Section not found', 'error');
        return;
    }

    showNotification(`Loading ${section.type} questions manually...`, 'info');

    // Use the same endpoint as manual question loading (same format as loadQuestionsForSection)
    const url = `<?= site_url('staff/getQuestionsBySubject') ?>/${encodeURIComponent(subject)}?standard=${encodeURIComponent(standard)}`;

    fetch(url)
    .then(response => response.json())
    .then(data => {
        if (data.success && data.questions && data.questions.length > 0) {
            // Filter questions by the section type
            const filteredQuestions = data.questions.filter(q => q.question_type === section.type);

            if (filteredQuestions.length > 0) {
                // Show manual selection interface for this section
                showManualSelectionForSection(sectionIndex, filteredQuestions, section);
            } else {
                showNotification(`No ${section.type} questions found for manual selection`, 'warning');
            }
        } else {
            showNotification(`No questions found for manual selection`, 'warning');
        }
    })
    .catch(error => {
        console.error('Manual loading error:', error);
        showNotification('Error loading questions manually', 'error');
    });
}

// Show manual selection interface for a specific section
function showManualSelectionForSection(sectionIndex, availableQuestions, section) {
    const template = window.selectedTemplate.template;
    const container = document.getElementById('questionSections');

    // Find the section div
    const sectionDivs = container.children;
    if (sectionIndex < sectionDivs.length) {
        const sectionDiv = sectionDivs[sectionIndex];
        const contentDiv = sectionDiv.querySelector('.p-6');

        if (contentDiv) {
            const questionsNeeded = section.questionCount || section.questions || 5;

            contentDiv.innerHTML = `
                <div class="mb-4">
                    <p class="text-sm text-gray-600 mb-3">
                        Select ${questionsNeeded} questions for this section (${section.marksEach} marks each)
                    </p>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm font-medium text-gray-700">
                            Available Questions: ${availableQuestions.length}
                        </span>
                        <span id="selected-count-${sectionIndex}" class="text-sm font-medium text-blue-600">
                            Selected: 0/${questionsNeeded}
                        </span>
                    </div>
                </div>
                <div class="space-y-3 max-h-96 overflow-y-auto" id="manual-questions-${sectionIndex}">
                    ${availableQuestions.map((question, qIndex) => `
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200 hover:border-blue-300 transition-colors">
                            <div class="flex items-start">
                                <input type="checkbox"
                                       id="manual-q-${sectionIndex}-${qIndex}"
                                       class="mt-1 mr-3 h-4 w-4 text-blue-600 rounded border-gray-300"
                                       onchange="updateManualSelection(${sectionIndex}, ${qIndex}, this.checked)"
                                       data-question-id="${question.id}">
                                <div class="flex-1">
                                    <div class="flex items-center mb-2">
                                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full mr-2">
                                            Q${qIndex + 1}
                                        </span>
                                        <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full mr-2">
                                            ${question.difficulty}
                                        </span>
                                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">
                                            ${question.marks} marks
                                        </span>
                                    </div>
                                    <p class="text-gray-800 text-sm mb-2">${question.question_text}</p>
                                    <div class="text-xs text-gray-500">
                                        ${question.chapter_name} • ${question.topic_name}
                                    </div>
                                </div>
                            </div>
                        </div>
                    `).join('')}
                </div>
                <div class="mt-4 flex justify-between items-center">
                    <button onclick="cancelManualSelection(${sectionIndex})"
                            class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition duration-200">
                        Cancel
                    </button>
                    <button onclick="confirmManualSelection(${sectionIndex})"
                            id="confirm-manual-${sectionIndex}"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-200 opacity-50 cursor-not-allowed"
                            disabled>
                        Confirm Selection
                    </button>
                </div>
            `;

            // Store available questions for this section
            window[`manualQuestions_${sectionIndex}`] = availableQuestions;
            window[`selectedManualQuestions_${sectionIndex}`] = [];

            showNotification(`Manual selection interface loaded for ${section.name}`, 'success');
        }
    }
}

// Update manual selection for a section
function updateManualSelection(sectionIndex, questionIndex, isSelected) {
    const template = window.selectedTemplate.template;
    const section = template.sections[sectionIndex];
    const questionsNeeded = section.questionCount || section.questions || 5;

    if (!window[`selectedManualQuestions_${sectionIndex}`]) {
        window[`selectedManualQuestions_${sectionIndex}`] = [];
    }

    const selectedQuestions = window[`selectedManualQuestions_${sectionIndex}`];
    const availableQuestions = window[`manualQuestions_${sectionIndex}`];
    const question = availableQuestions[questionIndex];

    if (isSelected) {
        if (selectedQuestions.length >= questionsNeeded) {
            // Uncheck the checkbox
            document.getElementById(`manual-q-${sectionIndex}-${questionIndex}`).checked = false;
            showNotification(`Maximum ${questionsNeeded} questions allowed for this section`, 'warning');
            return;
        }

        // Add question with section info
        const questionWithSection = {
            ...question,
            sectionIndex: sectionIndex,
            questionIndex: questionIndex
        };
        selectedQuestions.push(questionWithSection);
    } else {
        // Remove question
        const index = selectedQuestions.findIndex(q => q.questionIndex === questionIndex);
        if (index > -1) {
            selectedQuestions.splice(index, 1);
        }
    }

    // Update counter
    const counterElement = document.getElementById(`selected-count-${sectionIndex}`);
    if (counterElement) {
        counterElement.textContent = `Selected: ${selectedQuestions.length}/${questionsNeeded}`;
    }

    // Enable/disable confirm button
    const confirmButton = document.getElementById(`confirm-manual-${sectionIndex}`);
    if (confirmButton) {
        if (selectedQuestions.length === questionsNeeded) {
            confirmButton.disabled = false;
            confirmButton.classList.remove('opacity-50', 'cursor-not-allowed');
        } else {
            confirmButton.disabled = true;
            confirmButton.classList.add('opacity-50', 'cursor-not-allowed');
        }
    }
}

// Confirm manual selection for a section
function confirmManualSelection(sectionIndex) {
    const selectedQuestions = window[`selectedManualQuestions_${sectionIndex}`];

    if (!selectedQuestions || selectedQuestions.length === 0) {
        showNotification('No questions selected', 'warning');
        return;
    }

    // Add selected questions to the main questions array
    if (!window.selectedQuestions) {
        window.selectedQuestions = [];
    }

    // Remove any existing questions for this section
    window.selectedQuestions = window.selectedQuestions.filter(q => q.sectionIndex !== sectionIndex);

    // Add new questions
    window.selectedQuestions.push(...selectedQuestions);

    // Refresh the display
    displayAutomaticQuestions(window.selectedQuestions);
    validatePaperUI();

    const template = window.selectedTemplate.template;
    const section = template.sections[sectionIndex];
    showNotification(`${selectedQuestions.length} questions added to ${section.name}`, 'success');
}

// Cancel manual selection for a section
function cancelManualSelection(sectionIndex) {
    // Clear stored data
    delete window[`manualQuestions_${sectionIndex}`];
    delete window[`selectedManualQuestions_${sectionIndex}`];

    // Refresh the display to show the empty section again
    displayAutomaticQuestions(window.selectedQuestions || []);

    showNotification('Manual selection cancelled', 'info');
}

// Permission Denied Modal System
function showPermissionDeniedModal(title, message, allowedRoles = []) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50';

    const rolesList = allowedRoles.length > 0
        ? `<div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
             <h4 class="text-sm font-semibold text-blue-800 mb-2">Authorized Roles:</h4>
             <ul class="text-sm text-blue-700 space-y-1">
               ${allowedRoles.map(role => `<li class="flex items-center"><i class="fas fa-check-circle text-blue-600 mr-2"></i>${role}</li>`).join('')}
             </ul>
           </div>`
        : '';

    modal.innerHTML = `
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
            <div class="px-6 py-4 border-b border-gray-200 bg-red-50">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-shield-alt text-red-600 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-semibold text-red-800">${title}</h3>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4">
                <p class="text-gray-700 mb-3">${message}</p>
                ${rolesList}
                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-yellow-600 mt-0.5 mr-2"></i>
                        <p class="text-sm text-yellow-800">
                            <strong>Need access?</strong> Contact your administrator to update your role permissions.
                        </p>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                <button id="closePermissionModal" class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition duration-200">
                    <i class="fas fa-times mr-2"></i>Close
                </button>
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    // Add event listeners
    const closeBtn = modal.querySelector('#closePermissionModal');
    closeBtn.onclick = () => {
        document.body.removeChild(modal);
    };

    // Close on backdrop click
    modal.onclick = (e) => {
        if (e.target === modal) {
            document.body.removeChild(modal);
        }
    };

    // Close on Escape key
    const handleEscape = (e) => {
        if (e.key === 'Escape') {
            document.body.removeChild(modal);
            document.removeEventListener('keydown', handleEscape);
        }
    };
    document.addEventListener('keydown', handleEscape);
}

// Confirmation Modal System
function showConfirmModal(title, message, onConfirm, onCancel = null) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50';
    modal.innerHTML = `
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">${title}</h3>
            </div>
            <div class="px-6 py-4">
                <p class="text-gray-600">${message}</p>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                <button id="cancelBtn" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition duration-200">
                    Cancel
                </button>
                <button id="confirmBtn" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition duration-200">
                    Confirm
                </button>
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    // Add event listeners
    const confirmBtn = modal.querySelector('#confirmBtn');
    const cancelBtn = modal.querySelector('#cancelBtn');

    confirmBtn.onclick = () => {
        document.body.removeChild(modal);
        if (onConfirm) onConfirm();
    };

    cancelBtn.onclick = () => {
        document.body.removeChild(modal);
        if (onCancel) onCancel();
    };

    // Close on backdrop click
    modal.onclick = (e) => {
        if (e.target === modal) {
            document.body.removeChild(modal);
            if (onCancel) onCancel();
        }
    };
}

function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm transition-all duration-300 transform translate-x-full`;

    // Set colors based on type
    const colors = {
        success: 'bg-green-500 text-white',
        error: 'bg-red-500 text-white',
        info: 'bg-blue-500 text-white',
        warning: 'bg-yellow-500 text-black'
    };

    notification.className += ` ${colors[type] || colors.info}`;

    // Set content
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} mr-2"></i>
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;

    // Add to page
    document.body.appendChild(notification);

    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);

    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 300);
    }, 5000);
}

// Template card hover effects
document.addEventListener('DOMContentLoaded', function() {
    // Add template card styling
    const style = document.createElement('style');
    style.textContent = `
        .template-card {
            transition: all 0.3s ease;
        }
        .template-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .template-card:hover .template-icon {
            transform: scale(1.1);
        }
        .template-icon {
            transition: transform 0.3s ease;
        }
    `;
    document.head.appendChild(style);
});

// Toggle sidebar for mobile
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('show');
}

// Toggle notifications dropdown
function toggleNotifications() {
    const dropdown = document.getElementById('notifications-dropdown');
    const isVisible = dropdown.style.display === 'block';
    dropdown.style.display = isVisible ? 'none' : 'block';
}

// Mark all notifications as read
function markAllAsRead() {
    console.log('Marking all notifications as read');
    // Implementation for marking notifications as read
    document.getElementById('notification-count').style.display = 'none';
    toggleNotifications();
}

// Load notifications
function loadNotifications() {
    // Implementation for loading notifications
    console.log('Loading notifications...');
}

// Initialize dashboard on page load
document.addEventListener('DOMContentLoaded', function() {
    showSection('dashboard');

    // Load initial notifications
    setTimeout(() => {
        loadNotifications();
    }, 1000);

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        const notificationBtn = document.getElementById('notificationBtn');
        const notificationDropdown = document.getElementById('notifications-dropdown');
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userMenu = document.getElementById('userMenu');

        // Close notifications dropdown
        if (!notificationBtn.contains(event.target) && !notificationDropdown.contains(event.target)) {
            notificationDropdown.style.display = 'none';
        }

        // Close user menu
        if (!userMenuBtn.contains(event.target) && !userMenu.contains(event.target)) {
            userMenu.classList.add('hidden');
        }
    });

// Duplicate functions removed - using enhanced versions above

// Staff Approved Question Papers Functions
function loadStaffApprovedQuestionPapers(page = 1) {
    const subjectFilter = document.getElementById('staff-approved-paper-filter').value;
    const standardFilter = document.getElementById('staff-approved-standard-filter').value;
    const listContainer = document.getElementById('staff-approved-papers-list');

    // Show loading
    listContainer.innerHTML = `
        <div class="text-center py-8">
            <i class="fas fa-spinner fa-spin text-3xl text-gray-400 mb-4"></i>
            <p class="text-gray-500">Loading approved question papers...</p>
        </div>
    `;

    fetch(`<?= site_url('staff/getApprovedQuestionPapers') ?>?page=${page}&subject=${subjectFilter}&standard=${standardFilter}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayStaffApprovedQuestionPapers(data.papers || []);
        } else {
            listContainer.innerHTML = `
                <div class="text-center py-12">
                    <i class="fas fa-exclamation-triangle text-6xl text-yellow-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">Error Loading Papers</h3>
                    <p class="text-gray-500">${data.message || 'Unable to load approved question papers.'}</p>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error loading approved papers:', error);
        listContainer.innerHTML = `
            <div class="text-center py-12">
                <i class="fas fa-exclamation-triangle text-6xl text-red-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Connection Error</h3>
                <p class="text-gray-500">Unable to connect to server. Please try again.</p>
            </div>
        `;
    });
}

function displayStaffApprovedQuestionPapers(papers) {
    const listContainer = document.getElementById('staff-approved-papers-list');

    if (!papers || papers.length === 0) {
        listContainer.innerHTML = `
            <div class="text-center py-12">
                <i class="fas fa-file-alt text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No Approved Papers Found</h3>
                <p class="text-gray-500">No approved question papers match the current filter criteria.</p>
            </div>
        `;
        return;
    }

    let html = '<div class="space-y-4">';

    papers.forEach(paper => {
        const canDownload = checkStaffDownloadPermission();

        html += `
            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center mb-3">
                            <h4 class="text-lg font-semibold text-gray-800 mr-3">${paper.title}</h4>
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                                <i class="fas fa-check-circle mr-1"></i>Approved
                            </span>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                            <div>
                                <span class="text-sm font-medium text-gray-500">Subject:</span>
                                <p class="text-gray-800">${paper.subject}</p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-500">Standard:</span>
                                <p class="text-gray-800">${paper.standard}</p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-500">Template:</span>
                                <p class="text-gray-800">${paper.template}</p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-500">Questions:</span>
                                <p class="text-gray-800">${paper.questions_count || 0}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 text-sm">
                            <div>
                                <span class="font-medium text-gray-500">Created:</span>
                                <p class="text-gray-700">${formatDate(paper.created_at)}</p>
                            </div>
                            <div>
                                <span class="font-medium text-gray-500">Updated:</span>
                                <p class="text-gray-700">${formatDate(paper.updated_at)}</p>
                            </div>
                            <div>
                                <span class="font-medium text-gray-500">Reviewed:</span>
                                <p class="text-gray-700">${formatDate(paper.reviewed_at)}</p>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg p-4 border border-gray-200">
                            <h5 class="font-medium text-gray-700 mb-2">Created by:</h5>
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-green-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">${paper.staff_name}</p>
                                    <p class="text-sm text-gray-600">${paper.staff_email}</p>
                                    <p class="text-sm text-gray-500">${paper.staff_designation}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col space-y-2 ml-4">
                        <button onclick="viewStaffApprovedQuestionPaper(${paper.id})" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                            <i class="fas fa-eye mr-2"></i>View Details
                        </button>

                        ${canDownload ? `
                            <button onclick="downloadStaffApprovedQuestionPaper(${paper.id})" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm">
                                <i class="fas fa-download mr-2"></i>Download PDF
                            </button>
                            <button onclick="downloadStaffApprovedAnswerKey(${paper.id})" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors text-sm">
                                <i class="fas fa-key mr-2"></i>Answer Key
                            </button>
                        ` : `
                            <button disabled class="px-4 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed text-sm" title="Download not available for your role">
                                <i class="fas fa-lock mr-2"></i>Download PDF
                            </button>
                            <button disabled class="px-4 py-2 bg-gray-400 text-white rounded-lg cursor-not-allowed text-sm" title="Download not available for your role">
                                <i class="fas fa-lock mr-2"></i>Answer Key
                            </button>
                        `}
                    </div>
                </div>
            </div>
        `;
    });

    html += '</div>';
    listContainer.innerHTML = html;
}

// Function moved to top of script section

function loadStaffApprovedQuestionPapersCount() {
    fetch('<?= site_url('staff/getApprovedQuestionPapersCount') ?>', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const countElement = document.getElementById('approved-papers-count-staff');
            if (countElement) {
                if (data.count > 0) {
                    countElement.textContent = data.count;
                    countElement.classList.remove('hidden');
                } else {
                    countElement.classList.add('hidden');
                }
            }
        }
    })
    .catch(error => {
        console.error('Error loading approved papers count:', error);
    });
}

function loadSubjectsForStaffFilter() {
    fetch('<?= site_url('staff/getAllSubjects') ?>', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const subjectFilter = document.getElementById('staff-approved-paper-filter');
            if (subjectFilter) {
                // Clear existing options except "All Subjects"
                subjectFilter.innerHTML = '<option value="all">All Subjects</option>';

                // Add subjects from database
                data.subjects.forEach(subject => {
                    const option = document.createElement('option');
                    option.value = subject;
                    option.textContent = subject;
                    subjectFilter.appendChild(option);
                });
            }
        }
    })
    .catch(error => {
        console.error('Error loading subjects:', error);
    });
}

function viewStaffApprovedQuestionPaper(paperId) {
    // Reuse existing modal functionality
    viewQuestionPaper(paperId);
}

function downloadStaffApprovedQuestionPaper(paperId) {
    if (!checkStaffDownloadPermission()) {
        showNotification('You do not have permission to download question papers. Only Admin, HOD, Principal, and Teachers can download.', 'error');
        return;
    }

    // Show loading notification
    showNotification('Preparing download...', 'info');

    // Create download link
    const downloadUrl = `<?= site_url('staff/downloadApprovedQuestionPaper') ?>/${paperId}`;
    const a = document.createElement('a');
    a.href = downloadUrl;
    a.download = `approved_question_paper_${paperId}.pdf`;
    a.style.display = 'none';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);

    showNotification('Download started successfully!', 'success');
}

function downloadStaffApprovedAnswerKey(paperId) {
    if (!checkStaffDownloadPermission()) {
        showNotification('You do not have permission to download answer keys. Only Admin, HOD, Principal, and Teachers can download.', 'error');
        return;
    }

    // Show loading notification
    showNotification('Preparing answer key download...', 'info');

    // Create download link
    const downloadUrl = `<?= site_url('staff/downloadApprovedAnswerKey') ?>/${paperId}`;
    const a = document.createElement('a');
    a.href = downloadUrl;
    a.download = `approved_answer_key_${paperId}.pdf`;
    a.style.display = 'none';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);

    showNotification('Answer key download started successfully!', 'success');
}

});

// Toggle user menu
function toggleUserMenu() {
    const menu = document.getElementById('userMenu');
    const isVisible = menu.style.display !== 'none' && !menu.classList.contains('hidden');

    if (isVisible) {
        menu.classList.add('hidden');
    } else {
        menu.classList.remove('hidden');
        // Close notifications dropdown if open
        document.getElementById('notifications-dropdown').style.display = 'none';
    }
}
</script>

</body>
</html>