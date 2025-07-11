
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuestionBank Pro - SaaS Question Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .feature-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .tech-badge {
            transition: all 0.3s ease;
        }

        .tech-badge:hover {
            transform: scale(1.05);
        }
    </style>
</head>

<body class="bg-gray-50">
     <!-- logout message -->
      <?php if (session()->getFlashdata('message')) : ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4 text-center">
        <?= session()->getFlashdata('message') ?>
    </div>
<?php endif; ?>

    <!-- Navigation -->
    <nav class="bg-white shadow-lg fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <i class="fas fa-graduation-cap text-3xl text-indigo-600 mr-3"></i>
                    <span class="text-2xl font-bold text-gray-800">QuestionBank Pro</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#features" class="text-gray-600 hover:text-indigo-600 transition duration-300">Features</a>
                    <a href="#technology" class="text-gray-600 hover:text-indigo-600 transition duration-300">Technology</a>
                    <a href="#pricing" class="text-gray-600 hover:text-indigo-600 transition duration-300">Pricing</a>
                    <a href="#contact" class="text-gray-600 hover:text-indigo-600 transition duration-300">Contact</a>
                </div>
                <div class="flex space-x-4">
                    <!-- <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition duration-300"> -->
                       <div class="relative inline-block text-left">
  <button id="loginToggle"
          class="inline-flex justify-center w-full rounded-md bg-indigo-600 text-white px-4 py-2 text-sm font-medium hover:bg-indigo-700">
    Login
    <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none"
         viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
    </svg>
  </button>

  <div id="loginMenu"
       class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded shadow-lg z-50">
    <a href="<?= site_url('login/superadmin') ?>"
       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">SuperAdmin Login</a>
    <a href="<?= site_url('login/schooladmin') ?>"
       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">SchoolAdmin Login</a>
  </div>
</div>

<script>
  document.addEventListener('click', function (event) {
    const toggle = document.getElementById('loginToggle');
    const menu = document.getElementById('loginMenu');

    if (toggle.contains(event.target)) {
      menu.classList.toggle('hidden');
    } else {
      menu.classList.add('hidden');
    }
  });
</script>


                    </button>
                    <button data-register-modal class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition duration-300">
    Register
</button>
                </div>
            </div>
        </div>
    </nav>
    <!-- Hero Section -->
    <section class="gradient-bg text-white pt-24 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-5xl md:text-6xl font-bold mb-6">
                    Streamline Your Question Bank Management
                </h1>
                <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto opacity-90">
                    A comprehensive SaaS platform for educational institutions to create, manage, and organize
                    question banks with multi-tenant architecture and role-based access control.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button onclick="window.location.href='<?= base_url('register') ?>'" 
        class="bg-white text-indigo-600 px-8 py-4 rounded-lg text-lg font-semibold hover:bg-gray-100 transition duration-300">
    <i class="fas fa-play mr-2"></i>Start Free Trial
</button>
                    <button class="border-2 border-white text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-white hover:text-indigo-600 transition duration-300">
                        <i class="fas fa-info-circle mr-2"></i>Learn More
                    </button>
                </div>
            </div>
        </div>
    </section>
    <!-- Key Benefits -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Why Choose QuestionBank Pro?</h2>
                <p class="text-xl text-gray-600">Built specifically for educational institutions with security and
                    scalability in mind</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-building text-2xl text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Multi-Tenant Architecture</h3>
                    <p class="text-gray-600">Each school operates independently with complete data isolation and
                        customized settings.</p>
                </div>
                <div class="text-center p-6">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shield-alt text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Role-Based Security</h3>
                    <p class="text-gray-600">Granular permissions for Super Admins, School Admins, and staff with
                        audit logging.</p>
                </div>
                <div class="text-center p-6">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-question-circle text-2xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Comprehensive Question Management</h3>
                    <p class="text-gray-600">Support for MCQs and descriptive questions with subject categorization
                        and difficulty levels.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Features Section -->
    <section id="features" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Powerful Features</h2>
                <p class="text-xl text-gray-600">Everything you need to manage your institution's question banks
                    effectively</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="feature-card bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-users text-2xl text-indigo-600 mr-3"></i>
                        <h3 class="text-xl font-semibold">User & Role Management</h3>
                    </div>
                    <p class="text-gray-600">Dynamic permission assignment with easy user onboarding for schools and
                        staff members.</p>
                </div>
                <div class="feature-card bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-book text-2xl text-green-600 mr-3"></i>
                        <h3 class="text-xl font-semibold">Subject Management</h3>
                    </div>
                    <p class="text-gray-600">Create and organize subjects within each school's scope with hierarchical
                        categorization.</p>
                </div>
                <div class="feature-card bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-history text-2xl text-purple-600 mr-3"></i>
                        <h3 class="text-xl font-semibold">Audit Logging</h3>
                    </div>
                    <p class="text-gray-600">Complete tracking of user actions including create, update, and delete
                        operations for accountability.</p>
                </div>
                <div class="feature-card bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-credit-card text-2xl text-blue-600 mr-3"></i>
                        <h3 class="text-xl font-semibold">Subscription Management</h3>
                    </div>
                    <p class="text-gray-600">Flexible trial and paid subscription system with automatic access control
                        based on subscription status.</p>
                </div>
                <div class="feature-card bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-lock text-2xl text-red-600 mr-3"></i>
                        <h3 class="text-xl font-semibold">Secure Authentication</h3>
                    </div>
                    <p class="text-gray-600">Robust login system with session management and middleware-based access
                        control.</p>
                </div>
                <div class="feature-card bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-chart-line text-2xl text-orange-600 mr-3"></i>
                        <h3 class="text-xl font-semibold">Scalable Architecture</h3>
                    </div>
                    <p class="text-gray-600">Built on CodeIgniter 4 with MySQL for high performance and scalability
                        across multiple institutions.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- User Roles Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">User Roles & Permissions</h2>
                <p class="text-xl text-gray-600">Designed exclusively for internal academic content management</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-8 rounded-xl">
                    <div class="text-center">
                        <i class="fas fa-crown text-4xl mb-4"></i>
                        <h3 class="text-2xl font-bold mb-4">Super Admin</h3>
                        <ul class="text-left space-y-2">
                            <li><i class="fas fa-check mr-2"></i>Manages all schools</li>
                            <li><i class="fas fa-check mr-2"></i>Global role management</li>
                            <li><i class="fas fa-check mr-2"></i>System settings control</li>
                            <li><i class="fas fa-check mr-2"></i>Subscription oversight</li>
                        </ul>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-8 rounded-xl">
                    <div class="text-center">
                        <i class="fas fa-user-tie text-4xl mb-4"></i>
                        <h3 class="text-2xl font-bold mb-4">School Admin</h3>
                        <ul class="text-left space-y-2">
                            <li><i class="fas fa-check mr-2"></i>Manages school staff</li>
                            <li><i class="fas fa-check mr-2"></i>Academic data oversight</li>
                            <li><i class="fas fa-check mr-2"></i>Subject management</li>
                            <li><i class="fas fa-check mr-2"></i>School-level reporting</li>
                        </ul>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-8 rounded-xl">
                    <div class="text-center">
                        <i class="fas fa-chalkboard-teacher text-4xl mb-4"></i>
                        <h3 class="text-2xl font-bold mb-4">Staff/Faculty</h3>
                        <ul class="text-left space-y-2">
                            <li><i class="fas fa-check mr-2"></i>Add & manage questions</li>
                            <li><i class="fas fa-check mr-2"></i>Subject content creation</li>
                            <li><i class="fas fa-check mr-2"></i>Question categorization</li>
                            <li><i class="fas fa-check mr-2"></i>Content collaboration</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="text-center mt-8 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                <p class="text-yellow-800 font-semibold">
                    <i class="fas fa-info-circle mr-2"></i>
                    Note: This platform is designed exclusively for internal academic content management. No student
                    access is provided.
                </p>
            </div>
        </div>
    </section>
    <!-- Technology Stack -->
    <section id="technology" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Built with Modern Technology</h2>
                <p class="text-xl text-gray-600">Reliable, secure, and scalable technology stack</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="tech-badge bg-white p-6 rounded-xl shadow-md text-center">
                    <i class="fab fa-php text-4xl text-purple-600 mb-3"></i>
                    <h4 class="font-semibold">PHP</h4>
                    <p class="text-sm text-gray-600">CodeIgniter 4</p>
                </div>
                <div class="tech-badge bg-white p-6 rounded-xl shadow-md text-center">
                    <i class="fas fa-database text-4xl text-blue-600 mb-3"></i>
                    <h4 class="font-semibold">MySQL</h4>
                    <p class="text-sm text-gray-600">Database</p>
                </div>
                <div class="tech-badge bg-white p-6 rounded-xl shadow-md text-center">
                    <i class="fab fa-bootstrap text-4xl text-purple-500 mb-3"></i>
                    <h4 class="font-semibold">Bootstrap</h4>
                    <p class="text-sm text-gray-600">Frontend</p>
                </div>
                <div class="tech-badge bg-white p-6 rounded-xl shadow-md text-center">
                    <i class="fab fa-git-alt text-4xl text-orange-600 mb-3"></i>
                    <h4 class="font-semibold">Git</h4>
                    <p class="text-sm text-gray-600">Version Control</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Pricing Section -->
    <section id="pricing" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Simple, Transparent Pricing</h2>
                <p class="text-xl text-gray-600">Start with a free trial, upgrade when you're ready</p>
            </div>
            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <div class="bg-gray-50 p-8 rounded-xl border-2 border-gray-200">
                    <div class="text-center">
                        <h3 class="text-2xl font-bold mb-4">Free Trial</h3>
                        <div class="text-4xl font-bold text-gray-800 mb-2">$0</div>
                        <p class="text-gray-600 mb-6">30 days free trial</p>
                        <ul class="text-left space-y-3 mb-8">
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Up to 50 questions</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>5 subjects maximum</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Basic user roles</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Email support</li>
                        </ul>
                        <button onclick="window.location.href='<?= base_url('register') ?>'" 
        class="w-full bg-gray-600 text-white py-3 rounded-lg hover:bg-gray-700 transition duration-300">
    Start Free Trial
</button>
                    </div>
                </div>
                <div class="bg-indigo-50 p-8 rounded-xl border-2 border-indigo-500 relative">
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                        <span class="bg-indigo-500 text-white px-4 py-1 rounded-full text-sm font-semibold">Most Popular</span>
                    </div>
                    <div class="text-center">
                        <h3 class="text-2xl font-bold mb-4">Professional</h3>
                        <div class="text-4xl font-bold text-indigo-600 mb-2">$49</div>
                        <p class="text-gray-600 mb-6">per school/month</p>
                        <ul class="text-left space-y-3 mb-8">
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Unlimited questions</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Unlimited subjects</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Full role management</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Audit logging</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Priority support</li>
                        </ul>
                        <button class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition duration-300">
                            Get Started
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CTA Section -->
    <section class="gradient-bg text-white py-16">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold mb-6">Ready to Transform Your Question Bank Management?</h2>
            <p class="text-xl mb-8 opacity-90">Join educational institutions worldwide who trust QuestionBank Pro for
                their academic content management needs.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button onclick="window.location.href='<?= base_url('register') ?>'" 
        class="bg-white text-indigo-600 px-8 py-4 rounded-lg text-lg font-semibold hover:bg-gray-100 transition duration-300">
    <i class="fas fa-rocket mr-2"></i>Start Your Free Trial
</button>
                <button class="border-2 border-white text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-white hover:text-indigo-600 transition duration-300">
                    <i class="fas fa-calendar mr-2"></i>Schedule Demo
                </button>
            </div>
        </div>
    </section>
    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-graduation-cap text-2xl text-indigo-400 mr-2"></i>
                        <span class="text-xl font-bold">QuestionBank Pro</span>
                    </div>
                    <p class="text-gray-400">Streamlining question bank management for educational institutions
                        worldwide.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Product</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition duration-300">Features</a></li>
                        <li><a href="#" class="hover:text-white transition duration-300">Pricing</a></li>
                        <li><a href="#" class="hover:text-white transition duration-300">Security</a></li>
                        <li><a href="#" class="hover:text-white transition duration-300">API</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition duration-300">Documentation</a></li>
                        <li><a href="#" class="hover:text-white transition duration-300">Help Center</a></li>
                        <li><a href="#" class="hover:text-white transition duration-300">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white transition duration-300">Status</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Connect</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <i class="fab fa-linkedin text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <i class="fab fa-github text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 QuestionBank Pro. All rights reserved. Built with CodeIgniter 4.</p>
            </div>
        </div>
    </footer>
        <!-- Registration Modal -->
<div id="registrationModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black bg-opacity-50">
    <div class="w-full max-w-2xl bg-white rounded-xl shadow-lg overflow-hidden max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-xl font-bold text-indigo-800">Register Your School</h2>
            <button id="closeModalBtn" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Modal Content - iframe loading your existing registration page -->
        <div class="h-[80vh]">
            <iframe id="registrationIframe" src="<?= base_url('register') ?>" class="w-full h-full border-0"></iframe>
        </div>
    </div>
</div>
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        // Add scroll effect to navigation
        window.addEventListener('scroll', function () {
            const nav = document.querySelector('nav');
            if (window.scrollY > 100) {
                nav.classList.add('bg-white/95', 'backdrop-blur-sm');
            } else {
                nav.classList.remove('bg-white/95', 'backdrop-blur-sm');
            }
        });
        // Button click handlers
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function () {
                if (this.textContent.includes('Schedule Demo')) {
                    alert('Demo scheduling would open calendar booking system!');
                } else if (this.textContent.includes('Get Started')) {
                    alert('Subscription signup would redirect to payment page!');
                } else if (this.textContent.includes('Learn More')) {
                    document.querySelector('#features').scrollIntoView({ behavior: 'smooth' });
                }
            });
        });


        // Modal functionality
const modal = document.getElementById('registrationModal');
const openModalBtns = document.querySelectorAll('[data-register-modal]');
const closeModalBtn = document.getElementById('closeModalBtn');
const registrationIframe = document.getElementById('registrationIframe');

// Open modal when any register button is clicked
openModalBtns.forEach(btn => {
    btn.addEventListener('click', function() {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Prevent scrolling
        // Reset iframe source to ensure fresh form
        registrationIframe.src = registrationIframe.src;
    });
});

// Close modal when X button is clicked
closeModalBtn.addEventListener('click', function() {
    modal.classList.add('hidden');
    document.body.style.overflow = ''; // Re-enable scrolling
});

// Close modal when clicking outside the modal content
modal.addEventListener('click', function(e) {
    if (e.target === modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = ''; // Re-enable scrolling
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
        modal.classList.add('hidden');
        document.body.style.overflow = ''; // Re-enable scrolling
    }
});

// Listen for messages from the iframe (optional - for closing modal after successful registration)
window.addEventListener('message', function(e) {
    if (e.data === 'registrationSuccess') {
        modal.classList.add('hidden');
        document.body.style.overflow = ''; // Re-enable scrolling
    }
});
    </script>
</body>
</html>