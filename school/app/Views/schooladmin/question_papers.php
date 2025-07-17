<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Question Papers - School Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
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
    </style>
</head>
<body class="bg-gray-50">
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 w-64 bg-white shadow-lg z-40">
        <!-- Logo -->
        <div class="flex items-center justify-center h-16 px-4 gradient-bg">
            <h1 class="text-xl font-bold text-white">School Admin</h1>
        </div>

        <!-- Navigation -->
        <nav class="mt-8 px-4 space-y-2">
            <a href="<?= site_url('schooladmin/dashboard') ?>" class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium hover:bg-gray-100">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-tachometer-alt text-blue-600 text-sm"></i>
                </div>
                <span>Dashboard</span>
            </a>

            <a href="<?= site_url('schooladmin/dashboard') ?>#questions" class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium hover:bg-gray-100">
                <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-clipboard-question text-yellow-600 text-sm"></i>
                </div>
                <span>Question Review</span>
            </a>

            <a href="<?= site_url('schooladmin/question-papers') ?>" class="nav-item flex items-center px-4 py-3 text-white bg-indigo-600 rounded-lg font-medium">
                <div class="w-8 h-8 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-file-alt text-white text-sm"></i>
                </div>
                <span>Question Papers</span>
            </a>

            <a href="<?= site_url('schooladmin/dashboard') ?>#staff" class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium hover:bg-gray-100">
                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-chalkboard-teacher text-green-600 text-sm"></i>
                </div>
                <span>Staff Management</span>
            </a>

            <a href="<?= site_url('schooladmin/dashboard') ?>#subscription" class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium hover:bg-gray-100">
                <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-credit-card text-orange-600 text-sm"></i>
                </div>
                <span>Subscription</span>
            </a>

            <a href="<?= site_url('schooladmin/settings') ?>" class="nav-item flex items-center px-4 py-3 text-gray-700 rounded-lg font-medium hover:bg-gray-100">
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-cog text-purple-600 text-sm"></i>
                </div>
                <span>Settings</span>
            </a>
        </nav>

        <!-- User Profile Section -->
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 gradient-bg rounded-full flex items-center justify-center">
                    <span class="text-white font-bold text-sm">A</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate"><?= isset($school_name) ? esc($school_name) : 'Admin User' ?></p>
                    <p class="text-xs text-gray-500 truncate">School Administrator</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="ml-64 min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30">
            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center">
                            <i class="fas fa-school text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 id="page-title" class="text-2xl font-bold text-gray-800">Question Papers</h1>
                            <p id="page-subtitle" class="text-sm text-gray-600 mt-1">
                                <?= isset($school_name) ? esc($school_name) : 'School' ?> - Create and manage question papers
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Create New Paper
                    </button>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-6">
            <div class="animate-fade-in">
                <!-- Welcome Banner -->
                <div class="gradient-bg rounded-xl p-6 mb-8 text-white relative overflow-hidden">
                    <div class="absolute inset-0 bg-black opacity-10"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <div>
                                <h1 class="text-2xl font-bold mb-2">Question Papers Management</h1>
                                <p class="text-white text-opacity-90">Create professional question papers for <?= isset($school_name) ? esc($school_name) : 'your school' ?></p>
                            </div>
                            <div class="hidden md:block">
                                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-file-alt text-2xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Papers</p>
                                <p class="text-3xl font-bold text-gray-800">12</p>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-full">
                                <i class="fas fa-file-alt text-2xl text-blue-600"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Published</p>
                                <p class="text-3xl font-bold text-gray-800">8</p>
                            </div>
                            <div class="bg-green-100 p-3 rounded-full">
                                <i class="fas fa-check-circle text-2xl text-green-600"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Draft</p>
                                <p class="text-3xl font-bold text-gray-800">3</p>
                            </div>
                            <div class="bg-yellow-100 p-3 rounded-full">
                                <i class="fas fa-edit text-2xl text-yellow-600"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Templates</p>
                                <p class="text-3xl font-bold text-gray-800">5</p>
                            </div>
                            <div class="bg-purple-100 p-3 rounded-full">
                                <i class="fas fa-layer-group text-2xl text-purple-600"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Question Paper Templates -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Question Paper Templates</h3>
                        <p class="text-sm text-gray-600 mt-1">Choose from pre-designed templates to create question papers quickly</p>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Tamil Nadu SSLC Template -->
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-indigo-400 hover:bg-indigo-50 transition-all cursor-pointer template-card" onclick="selectTemplate('tn-sslc')">
                                <div class="text-center">
                                    <div class="w-16 h-16 bg-indigo-100 rounded-lg flex items-center justify-center mx-auto mb-4 template-icon">
                                        <i class="fas fa-graduation-cap text-indigo-600 text-2xl"></i>
                                    </div>
                                    <h4 class="text-lg font-semibold text-gray-800 mb-2">Tamil Nadu SSLC</h4>
                                    <p class="text-sm text-gray-600 mb-4">Official TN Board Class 10 format with subject-specific marking schemes</p>
                                    <div class="flex items-center justify-center space-x-4 text-xs text-gray-500 mb-4">
                                        <span><i class="fas fa-clock mr-1"></i>2.5 Hours</span>
                                        <span><i class="fas fa-star mr-1"></i>100 Marks</span>
                                    </div>
                                    <div class="space-y-2 text-xs text-gray-600">
                                        <div class="text-center mb-2 font-medium">Subject Options:</div>
                                        <div class="flex justify-between">
                                            <span>Mathematics:</span>
                                            <span>100 Marks</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Science:</span>
                                            <span>100 Marks</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Social Science:</span>
                                            <span>100 Marks</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Tamil/English:</span>
                                            <span>100 Marks</span>
                                        </div>
                                    </div>
                                    <button class="mt-4 w-full bg-indigo-600 text-white py-2 px-4 rounded-lg hover:bg-indigo-700 transition-colors">
                                        Use SSLC Template
                                    </button>
                                </div>
                            </div>

                            <!-- Tamil Nadu HSC Template -->
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-green-400 hover:bg-green-50 transition-all cursor-pointer template-card" onclick="selectTemplate('tn-hsc')">
                                <div class="text-center">
                                    <div class="w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-4 template-icon">
                                        <i class="fas fa-university text-green-600 text-2xl"></i>
                                    </div>
                                    <h4 class="text-lg font-semibold text-gray-800 mb-2">Tamil Nadu HSC</h4>
                                    <p class="text-sm text-gray-600 mb-4">Plus One & Plus Two format with group-specific and common subjects</p>
                                    <div class="flex items-center justify-center space-x-4 text-xs text-gray-500 mb-4">
                                        <span><i class="fas fa-clock mr-1"></i>3 Hours</span>
                                        <span><i class="fas fa-star mr-1"></i>100 Marks</span>
                                    </div>
                                    <div class="space-y-2 text-xs text-gray-600">
                                        <div class="text-center mb-2 font-medium">Available Groups:</div>
                                        <div class="flex justify-between">
                                            <span>Common:</span>
                                            <span>Tamil, English</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Science:</span>
                                            <span>Phy, Che, Bio, Math</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Commerce:</span>
                                            <span>Acc, Com, Eco, B.Math</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Arts:</span>
                                            <span>His, Geo, Pol.Sci, Eco</span>
                                        </div>
                                    </div>
                                    <button class="mt-4 w-full bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">
                                        Use HSC Template
                                    </button>
                                </div>
                            </div>

                            <!-- Custom Template -->
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-purple-400 hover:bg-purple-50 transition-all cursor-pointer template-card" onclick="selectTemplate('custom')">
                                <div class="text-center">
                                    <div class="w-16 h-16 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-4 template-icon">
                                        <i class="fas fa-cog text-purple-600 text-2xl"></i>
                                    </div>
                                    <h4 class="text-lg font-semibold text-gray-800 mb-2">Custom Template</h4>
                                    <p class="text-sm text-gray-600 mb-4">Create your own template with custom sections, timing, and marking scheme</p>
                                    <div class="flex items-center justify-center space-x-4 text-xs text-gray-500 mb-4">
                                        <span><i class="fas fa-cog mr-1"></i>Customizable</span>
                                        <span><i class="fas fa-palette mr-1"></i>Flexible</span>
                                    </div>
                                    <div class="space-y-2 text-xs text-gray-600">
                                        <div class="flex justify-between">
                                            <span>Duration:</span>
                                            <span>Your Choice</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Sections:</span>
                                            <span>Custom</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Marks:</span>
                                            <span>Flexible</span>
                                        </div>
                                    </div>
                                    <button class="mt-4 w-full bg-purple-600 text-white py-2 px-4 rounded-lg hover:bg-purple-700 transition-colors">
                                        Create Custom
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Question Papers -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Recent Question Papers</h3>
                                <p class="text-sm text-gray-600 mt-1">View and manage your created question papers</p>
                            </div>
                            <div class="flex space-x-2">
                                <select class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option>All Papers</option>
                                    <option>Published</option>
                                    <option>Draft</option>
                                    <option>Archived</option>
                                </select>
                                <button class="px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">
                                    <i class="fas fa-filter mr-1"></i>Filter
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-file-alt text-2xl text-gray-400"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Question Papers Yet</h3>
                            <p class="text-gray-500 mb-6">Start by selecting a template above to create your first question paper.</p>
                            <button onclick="selectTemplate('custom')" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>Create First Paper
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        console.log('Question Papers module loaded and ready for development');

        // Basic initialization
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Question Papers page initialized');
        });

        // Template Selection Functions
        function selectTemplate(templateType) {
            console.log('Selected template:', templateType);

            // Show notification based on template type
            switch(templateType) {
                case 'tn-sslc':
                    showNotification('Tamil Nadu SSLC template selected! Ready for question paper creation.', 'success');
                    loadSSLCTemplate();
                    break;
                case 'tn-hsc':
                    showNotification('Tamil Nadu HSC template selected! Ready for question paper creation.', 'success');
                    loadHSCTemplate();
                    break;
                case 'custom':
                    showNotification('Custom template selected! You can design your own format.', 'info');
                    loadCustomTemplate();
                    break;
                default:
                    showNotification('Please select a valid template.', 'error');
            }
        }

        function loadSSLCTemplate() {
            console.log('Loading SSLC Template...');

            // Subject-specific templates for Tamil Nadu SSLC
            const sslcTemplates = {
                mathematics: {
                    duration: '2.5 Hours',
                    totalMarks: 100,
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 14, marksEach: 1, totalMarks: 14, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 10, marksEach: 2, totalMarks: 20, instruction: 'Answer any 10 questions' },
                        { name: 'Part III', type: 'Short Answer II', questions: 10, marksEach: 5, totalMarks: 50, instruction: 'Answer any 10 questions' },
                        { name: 'Part IV', type: 'Essay Type', questions: 4, marksEach: 8, totalMarks: 32, instruction: 'Answer all questions' }
                    ]
                },
                science: {
                    duration: '2.5 Hours',
                    totalMarks: 100,
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 12, marksEach: 1, totalMarks: 12, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 12, marksEach: 2, totalMarks: 24, instruction: 'Answer any 7 questions' },
                        { name: 'Part III', type: 'Short Answer II', questions: 12, marksEach: 4, totalMarks: 48, instruction: 'Answer any 7 questions' },
                        { name: 'Part IV', type: 'Long Answer', questions: 4, marksEach: 7, totalMarks: 28, instruction: 'Answer all questions' }
                    ]
                },
                socialScience: {
                    duration: '2.5 Hours',
                    totalMarks: 100,
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 12, marksEach: 1, totalMarks: 12, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 12, marksEach: 2, totalMarks: 24, instruction: 'Answer any 7 questions' },
                        { name: 'Part III', type: 'Short Answer II', questions: 12, marksEach: 4, totalMarks: 48, instruction: 'Answer any 7 questions' },
                        { name: 'Part IV', type: 'Essay Type', questions: 4, marksEach: 7, totalMarks: 28, instruction: 'Answer all questions' }
                    ]
                },
                tamil: {
                    duration: '2.5 Hours',
                    totalMarks: 100,
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer', questions: 10, marksEach: 2, totalMarks: 20, instruction: 'Answer any 10 questions' },
                        { name: 'Part III', type: 'Paragraph', questions: 8, marksEach: 5, totalMarks: 40, instruction: 'Answer any 8 questions' },
                        { name: 'Part IV', type: 'Essay/Creative', questions: 3, marksEach: 10, totalMarks: 30, instruction: 'Answer all questions' }
                    ]
                },
                english: {
                    duration: '2.5 Hours',
                    totalMarks: 100,
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer', questions: 10, marksEach: 2, totalMarks: 20, instruction: 'Answer any 10 questions' },
                        { name: 'Part III', type: 'Paragraph', questions: 8, marksEach: 5, totalMarks: 40, instruction: 'Answer any 8 questions' },
                        { name: 'Part IV', type: 'Essay/Letter', questions: 3, marksEach: 10, totalMarks: 30, instruction: 'Answer all questions' }
                    ]
                }
            };

            // Here you would typically show a subject selection modal
            console.log('SSLC Templates by Subject:', sslcTemplates);
            showSubjectSelectionModal('sslc', sslcTemplates);
        }

        function loadHSCTemplate() {
            console.log('Loading HSC Template...');

            // Complete subject-specific templates for Tamil Nadu HSC (Plus One & Plus Two)
            // Based on different group combinations available
            const hscTemplates = {
                // Science Stream Subjects
                mathematics: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Science',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 20, marksEach: 1, totalMarks: 20, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer', questions: 7, marksEach: 2, totalMarks: 14, instruction: 'Answer any 7 questions out of 10' },
                        { name: 'Part III', type: 'Short Answer', questions: 7, marksEach: 3, totalMarks: 21, instruction: 'Answer any 7 questions out of 10' },
                        { name: 'Part IV', type: 'Long Answer', questions: 7, marksEach: 5, totalMarks: 35, instruction: 'Answer any 7 questions out of 10' },
                        { name: 'Part V', type: 'Long Answer', questions: 2, marksEach: 10, totalMarks: 20, instruction: 'Answer any 2 questions out of 3' }
                    ]
                },
                physics: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Science',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                chemistry: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Science',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                biology: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Science',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                statistics: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Science/Arts',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                computerScience: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Science/Commerce/Vocational',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                biochemistry: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Science',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                // Commerce Stream Subjects
                accountancy: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Commerce/Vocational',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                commerce: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Commerce/Vocational',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                economics: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Commerce/Arts',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                businessMaths: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Commerce',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 20, marksEach: 1, totalMarks: 20, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer', questions: 7, marksEach: 2, totalMarks: 14, instruction: 'Answer any 7 questions out of 10' },
                        { name: 'Part III', type: 'Short Answer', questions: 7, marksEach: 3, totalMarks: 21, instruction: 'Answer any 7 questions out of 10' },
                        { name: 'Part IV', type: 'Long Answer', questions: 7, marksEach: 5, totalMarks: 35, instruction: 'Answer any 7 questions out of 10' },
                        { name: 'Part V', type: 'Long Answer', questions: 2, marksEach: 10, totalMarks: 20, instruction: 'Answer any 2 questions out of 3' }
                    ]
                },
                communicativeEnglish: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Commerce/Arts',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer', questions: 10, marksEach: 2, totalMarks: 20, instruction: 'Answer any 10 questions' },
                        { name: 'Part III', type: 'Paragraph', questions: 8, marksEach: 5, totalMarks: 40, instruction: 'Answer any 8 questions' },
                        { name: 'Part IV', type: 'Essay/Letter', questions: 3, marksEach: 10, totalMarks: 30, instruction: 'Answer all questions' }
                    ]
                },
                // Arts & Humanities Stream Subjects
                history: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Arts/Commerce',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                geography: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Arts',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                politicalScience: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Arts',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                advancedTamil: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Arts',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer', questions: 10, marksEach: 2, totalMarks: 20, instruction: 'Answer any 10 questions' },
                        { name: 'Part III', type: 'Paragraph', questions: 8, marksEach: 5, totalMarks: 40, instruction: 'Answer any 8 questions' },
                        { name: 'Part IV', type: 'Essay/Creative', questions: 3, marksEach: 10, totalMarks: 30, instruction: 'Answer all questions' }
                    ]
                },
                // Vocational Stream Subjects
                homeScience: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Vocational',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                basicMechanicalEngineering: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Vocational',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                computerTechnology: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Vocational',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                nursing: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Vocational',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                textileAndDressDesigning: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Vocational',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                officeManagementAndSecretaryship: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Vocational',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer I', questions: 9, marksEach: 2, totalMarks: 18, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part III', type: 'Short Answer II', questions: 9, marksEach: 3, totalMarks: 27, instruction: 'Answer any 9 questions out of 12' },
                        { name: 'Part IV', type: 'Long Answer', questions: 5, marksEach: 5, totalMarks: 25, instruction: 'Answer any 5 questions out of 7' },
                        { name: 'Part V', type: 'Long Answer', questions: 3, marksEach: 7, totalMarks: 21, instruction: 'Answer any 3 questions out of 4' }
                    ]
                },
                // Common/Compulsory Subjects (for all groups)
                tamil: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Common/Compulsory',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer', questions: 10, marksEach: 2, totalMarks: 20, instruction: 'Answer any 10 questions' },
                        { name: 'Part III', type: 'Paragraph', questions: 8, marksEach: 5, totalMarks: 40, instruction: 'Answer any 8 questions' },
                        { name: 'Part IV', type: 'Essay/Creative', questions: 3, marksEach: 10, totalMarks: 30, instruction: 'Answer all questions' }
                    ]
                },
                english: {
                    duration: '3 Hours',
                    totalMarks: 100,
                    group: 'Common/Compulsory',
                    sections: [
                        { name: 'Part I', type: 'Multiple Choice', questions: 15, marksEach: 1, totalMarks: 15, instruction: 'Choose the correct answer' },
                        { name: 'Part II', type: 'Short Answer', questions: 10, marksEach: 2, totalMarks: 20, instruction: 'Answer any 10 questions' },
                        { name: 'Part III', type: 'Paragraph', questions: 8, marksEach: 5, totalMarks: 40, instruction: 'Answer any 8 questions' },
                        { name: 'Part IV', type: 'Essay/Letter', questions: 3, marksEach: 10, totalMarks: 30, instruction: 'Answer all questions' }
                    ]
                }
            };

            // Here you would typically show a subject selection modal
            console.log('HSC Templates by Subject:', hscTemplates);
            showSubjectSelectionModal('hsc', hscTemplates);
        }

        function loadCustomTemplate() {
            console.log('Loading Custom Template...');
            // For custom template, user can define their own specifications
            const customSpecs = {
                duration: 'User Defined',
                totalMarks: 'User Defined',
                sections: 'User Defined'
            };

            // Here you would typically open a modal or redirect to creation form
            console.log('Custom Template Specs:', customSpecs);
        }

        // Subject Selection Modal
        function showSubjectSelectionModal(templateType, templates) {
            // Group subjects by category for HSC
            const groupedSubjects = {};
            if (templateType === 'hsc') {
                Object.keys(templates).forEach(subject => {
                    const group = templates[subject].group || 'Other';
                    if (!groupedSubjects[group]) {
                        groupedSubjects[group] = [];
                    }
                    groupedSubjects[group].push(subject);
                });
            } else {
                groupedSubjects['All Subjects'] = Object.keys(templates);
            }

            let modalHTML = `
                <div id="subjectModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                    <div class="bg-white rounded-xl shadow-2xl w-full max-w-6xl max-h-[90vh] overflow-y-auto">
                        <div class="px-6 py-4 border-b border-gray-200 gradient-bg text-white">
                            <h3 class="text-xl font-bold">Select Subject for ${templateType.toUpperCase()} Template</h3>
                            <p class="text-white text-opacity-90 text-sm">Choose the subject to see specific question paper format</p>
                        </div>
                        <div class="p-6">
            `;

            // Create tabs for different groups (HSC only)
            if (templateType === 'hsc') {
                modalHTML += `
                    <div class="mb-6">
                        <div class="flex flex-wrap gap-2 border-b border-gray-200">
                `;

                Object.keys(groupedSubjects).forEach((group, index) => {
                    const isActive = index === 0 ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700';
                    modalHTML += `
                        <button class="px-4 py-2 border-b-2 font-medium text-sm ${isActive}" onclick="showGroupTab('${group}', this)">
                            ${group} Group
                        </button>
                    `;
                });

                modalHTML += `
                        </div>
                    </div>
                `;
            }

            // Create subject cards for each group
            Object.keys(groupedSubjects).forEach((group, groupIndex) => {
                const isVisible = groupIndex === 0 ? '' : 'hidden';
                modalHTML += `
                    <div id="group-${group}" class="group-content ${isVisible}">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                `;

                groupedSubjects[group].forEach(subject => {
                    const template = templates[subject];
                    const subjectName = subject.charAt(0).toUpperCase() + subject.slice(1).replace(/([A-Z])/g, ' $1');
                    const groupBadgeColor = getGroupBadgeColor(template.group);

                    modalHTML += `
                        <div class="border border-gray-300 rounded-lg p-4 hover:border-indigo-500 hover:bg-indigo-50 cursor-pointer transition-all" onclick="selectSubjectTemplate('${subject}', '${templateType}')">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-semibold text-gray-800">${subjectName}</h4>
                                ${template.group ? `<span class="px-2 py-1 text-xs rounded-full ${groupBadgeColor}">${template.group}</span>` : ''}
                            </div>
                            <div class="text-sm text-gray-600 space-y-1 mb-3">
                                <p><strong>Duration:</strong> ${template.duration}</p>
                                <p><strong>Total Marks:</strong> ${template.totalMarks}</p>
                                <p><strong>Sections:</strong> ${template.sections.length}</p>
                            </div>
                            <div class="space-y-1 text-xs text-gray-500 mb-3">
                    `;

                    template.sections.forEach(section => {
                        modalHTML += `<div class="flex justify-between"><span>${section.name}:</span><span>${section.totalMarks} marks</span></div>`;
                    });

                    modalHTML += `
                            </div>
                            <button class="w-full bg-indigo-600 text-white py-2 px-3 rounded text-sm hover:bg-indigo-700 transition-colors">
                                Select ${subjectName}
                            </button>
                        </div>
                    `;
                });

                modalHTML += `
                        </div>
                    </div>
                `;
            });

            modalHTML += `
                            <div class="mt-6 text-center">
                                <button onclick="closeSubjectModal()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            document.body.insertAdjacentHTML('beforeend', modalHTML);
        }

        function getGroupBadgeColor(group) {
            switch(group) {
                case 'Science': return 'bg-green-100 text-green-800';
                case 'Commerce': return 'bg-blue-100 text-blue-800';
                case 'Arts': return 'bg-purple-100 text-purple-800';
                case 'Vocational': return 'bg-orange-100 text-orange-800';
                case 'Common/Compulsory': return 'bg-red-100 text-red-800';
                case 'Language': return 'bg-yellow-100 text-yellow-800';
                case 'Science/Arts': return 'bg-emerald-100 text-emerald-800';
                case 'Science/Commerce': return 'bg-teal-100 text-teal-800';
                case 'Commerce/Arts': return 'bg-indigo-100 text-indigo-800';
                case 'Arts/Commerce': return 'bg-violet-100 text-violet-800';
                case 'Commerce/Vocational': return 'bg-cyan-100 text-cyan-800';
                case 'Science/Commerce/Vocational': return 'bg-pink-100 text-pink-800';
                default: return 'bg-gray-100 text-gray-800';
            }
        }

        function showGroupTab(groupName, tabElement) {
            // Hide all group contents
            document.querySelectorAll('.group-content').forEach(content => {
                content.classList.add('hidden');
            });

            // Show selected group content
            document.getElementById(`group-${groupName}`).classList.remove('hidden');

            // Update tab styles
            document.querySelectorAll('#subjectModal button[onclick*="showGroupTab"]').forEach(tab => {
                tab.classList.remove('border-indigo-500', 'text-indigo-600');
                tab.classList.add('border-transparent', 'text-gray-500');
            });

            tabElement.classList.remove('border-transparent', 'text-gray-500');
            tabElement.classList.add('border-indigo-500', 'text-indigo-600');
        }

        function selectSubjectTemplate(subject, templateType) {
            console.log(`Selected ${subject} template for ${templateType}`);
            closeSubjectModal();
            showNotification(`${subject.charAt(0).toUpperCase() + subject.slice(1)} template selected! Ready to create question paper.`, 'success');

            // Here you would typically proceed to the question paper creation form
            // with the selected subject template specifications
        }

        function closeSubjectModal() {
            const modal = document.getElementById('subjectModal');
            if (modal) {
                modal.remove();
            }
        }

        // Notification function
        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm transform transition-all duration-300 translate-x-full`;

            // Set colors based on type
            switch(type) {
                case 'success':
                    notification.className += ' bg-green-500 text-white';
                    break;
                case 'error':
                    notification.className += ' bg-red-500 text-white';
                    break;
                case 'info':
                    notification.className += ' bg-blue-500 text-white';
                    break;
                default:
                    notification.className += ' bg-gray-500 text-white';
            }

            notification.innerHTML = `
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium">${message}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-3 text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;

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

        // Handle navigation to dashboard sections
        document.addEventListener('DOMContentLoaded', function() {
            // Add click handlers for navigation links that go to dashboard sections
            const navLinks = document.querySelectorAll('a[href*="#"]');
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    if (href.includes('schooladmin/dashboard#')) {
                        // Let the browser handle the navigation normally
                        // The dashboard will handle the hash section switching
                        return true;
                    }
                });
            });
        });
    </script>
</body>
</html>
