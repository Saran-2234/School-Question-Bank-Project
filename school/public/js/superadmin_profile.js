// Superadmin Profile Popup Functions

// Open profile popup
function openProfilePopup() {
    const popup = document.getElementById('superadmin-profile-popup');
    if (popup) {
        popup.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        // Load profile data
        loadProfileData();

        // Add animation
        setTimeout(() => {
            const card = popup.querySelector('.transform');
            if (card) {
                card.classList.add('scale-100');
                card.classList.remove('scale-95');
            }
        }, 10);
    }
}

// Close profile popup
function closeProfilePopup() {
    const popup = document.getElementById('superadmin-profile-popup');
    if (popup) {
        const card = popup.querySelector('.transform');
        if (card) {
            card.classList.add('scale-95');
            card.classList.remove('scale-100');
        }
        
        setTimeout(() => {
            popup.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }, 150);
    }
}

// Open change password modal
function openChangePasswordModal() {
    closeProfilePopup(); // Close profile popup first
    
    setTimeout(() => {
        const modal = document.getElementById('change-password-modal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Clear form
            document.getElementById('change-password-form').reset();
            document.getElementById('password-change-message').classList.add('hidden');
        }
    }, 200);
}

// Close change password modal
function closeChangePasswordModal() {
    const modal = document.getElementById('change-password-modal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        
        // Clear form
        document.getElementById('change-password-form').reset();
        document.getElementById('password-change-message').classList.add('hidden');
    }
}

// Password visibility toggle function
function togglePasswordVisibility(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Password validation functions
function validatePasswordRequirements(password) {
    const requirements = {
        length: password.length >= 8,
        uppercase: /[A-Z]/.test(password),
        lowercase: /[a-z]/.test(password),
        number: /\d/.test(password),
        special: /[@$!%*?&]/.test(password)
    };

    return requirements;
}

function updatePasswordRequirementUI(requirements) {
    const reqElements = {
        length: document.getElementById('req-length'),
        uppercase: document.getElementById('req-uppercase'),
        lowercase: document.getElementById('req-lowercase'),
        number: document.getElementById('req-number'),
        special: document.getElementById('req-special')
    };

    Object.keys(requirements).forEach(key => {
        const element = reqElements[key];
        const icon = element.querySelector('i');

        if (requirements[key]) {
            icon.classList.remove('fa-times', 'text-red-500');
            icon.classList.add('fa-check', 'text-green-500');
            element.classList.add('text-green-600');
            element.classList.remove('text-gray-600');
        } else {
            icon.classList.remove('fa-check', 'text-green-500');
            icon.classList.add('fa-times', 'text-red-500');
            element.classList.add('text-gray-600');
            element.classList.remove('text-green-600');
        }
    });
}

function validateNewPassword() {
    const password = document.getElementById('new_password').value;
    const requirementsDiv = document.getElementById('password-requirements');

    if (password.length > 0) {
        requirementsDiv.classList.remove('hidden');
        const requirements = validatePasswordRequirements(password);
        updatePasswordRequirementUI(requirements);
    } else {
        requirementsDiv.classList.add('hidden');
    }

    // Also validate password match if confirm password has value
    validatePasswordMatch();
}

function validatePasswordMatch() {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const messageDiv = document.getElementById('password-match-message');

    if (confirmPassword.length > 0) {
        messageDiv.classList.remove('hidden');

        if (newPassword === confirmPassword) {
            messageDiv.textContent = 'Passwords match';
            messageDiv.className = 'mt-1 text-xs text-green-600';
        } else {
            messageDiv.textContent = 'Passwords do not match';
            messageDiv.className = 'mt-1 text-xs text-red-600';
        }
    } else {
        messageDiv.classList.add('hidden');
    }
}

// Handle change password form submission
function handleChangePasswordSubmit(event) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const messageDiv = document.getElementById('password-change-message');

    // Validate password requirements
    const newPassword = formData.get('new_password');
    const confirmPassword = formData.get('confirm_password');
    const requirements = validatePasswordRequirements(newPassword);

    // Check if all requirements are met
    const allRequirementsMet = Object.values(requirements).every(req => req);

    if (!allRequirementsMet) {
        showPasswordMessage('Please ensure all password requirements are met', 'error');
        return;
    }

    if (newPassword !== confirmPassword) {
        showPasswordMessage('Passwords do not match', 'error');
        return;
    }
    
    // Show loading state
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';
    submitBtn.disabled = true;
    
    // Clear previous messages
    messageDiv.classList.add('hidden');
    
    // Submit form
    fetch('/index.php/superadmin/changePassword', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showPasswordMessage('Password updated successfully!', 'success');
            setTimeout(() => {
                closeChangePasswordModal();
            }, 2000);
        } else {
            showPasswordMessage(data.message || 'Failed to update password', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showPasswordMessage('Network error occurred. Please try again.', 'error');
    })
    .finally(() => {
        // Reset button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

// Show password change message
function showPasswordMessage(message, type) {
    const messageDiv = document.getElementById('password-change-message');
    const alertClass = type === 'error' ? 'bg-red-100 text-red-800 border-red-200' : 'bg-green-100 text-green-800 border-green-200';
    
    messageDiv.innerHTML = `
        <div class="p-3 rounded border ${alertClass}">
            <div class="flex items-center">
                <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle'} mr-2"></i>
                ${message}
            </div>
        </div>
    `;
    messageDiv.classList.remove('hidden');
}

// Initialize profile popup functionality
function initializeProfilePopup() {
    // Add click handlers to SA icons
    const saIcons = document.querySelectorAll('.gradient-bg');
    saIcons.forEach(icon => {
        if (icon.querySelector('span')?.textContent.trim() === 'SA') {
            icon.style.cursor = 'pointer';
            icon.addEventListener('click', openProfilePopup);
        }
    });
    
    // Add click handler to profile section in sidebar
    const profileSection = document.querySelector('.border-t.border-gray-200.flex-shrink-0');
    if (profileSection) {
        profileSection.style.cursor = 'pointer';
        profileSection.addEventListener('click', openProfilePopup);
        
        // Add hover effect
        profileSection.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#f9fafb';
        });
        
        profileSection.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    }
    
    // Add form submit handler
    const changePasswordForm = document.getElementById('change-password-form');
    if (changePasswordForm) {
        changePasswordForm.addEventListener('submit', handleChangePasswordSubmit);
    }
    
    // Close popup on escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            if (!document.getElementById('change-password-modal').classList.contains('hidden')) {
                closeChangePasswordModal();
            } else if (!document.getElementById('superadmin-profile-popup').classList.contains('hidden')) {
                closeProfilePopup();
            }
        }
    });
}

// Load profile data from server
function loadProfileData() {
    console.log('Loading profile data...');
    fetch('/index.php/superadmin/getProfile', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        return response.json();
    })
    .then(data => {
        console.log('Profile data received:', data);
        if (data.success) {
            const profile = data.profile;

            // Update profile information
            document.getElementById('profile-name').textContent = profile.name;
            document.getElementById('profile-email').textContent = profile.email;
            document.getElementById('profile-role-detail').textContent = profile.role;
            document.getElementById('profile-status-text').textContent = profile.status;

            // Update statistics
            document.getElementById('profile-last-login').textContent = profile.last_login;
            document.getElementById('profile-created').textContent = profile.account_created;
            document.getElementById('profile-schools').textContent = profile.schools_managed;
            document.getElementById('profile-sessions').textContent = profile.total_sessions;

            // Update additional activity stats
            document.getElementById('profile-today-activity').textContent = profile.today_activity || 0;
            document.getElementById('profile-week-activity').textContent = profile.week_activity || 0;
            document.getElementById('profile-recent-actions').textContent = profile.recent_actions || 0;
        } else {
            console.error('Failed to load profile:', data.message);
            // Show error in UI
            document.getElementById('profile-email').textContent = 'Error: ' + data.message;
        }
    })
    .catch(error => {
        console.error('Error loading profile:', error);
        // Show fallback data
        showFallbackProfileData();
    });
}

// Show fallback profile data when API fails
function showFallbackProfileData() {
    document.getElementById('profile-name').textContent = 'Super Administrator';
    document.getElementById('profile-email').textContent = 'superadmin@gmail.com';
    document.getElementById('profile-role-detail').textContent = 'Super Administrator';
    document.getElementById('profile-status-text').textContent = 'Active';

    // Fallback statistics
    document.getElementById('profile-last-login').textContent = 'Recently';
    document.getElementById('profile-created').textContent = 'Jan 15, 2024';
    document.getElementById('profile-schools').textContent = 'Loading...';
    document.getElementById('profile-sessions').textContent = 'Loading...';

    // Fallback activity stats
    document.getElementById('profile-today-activity').textContent = '-';
    document.getElementById('profile-week-activity').textContent = '-';
    document.getElementById('profile-recent-actions').textContent = '-';
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeProfilePopup();
});
