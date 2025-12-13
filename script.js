document.addEventListener('DOMContentLoaded', function() {
    // Handle form submission
    const appointmentForm = document.getElementById('appointmentForm');
    
    if (appointmentForm) {
        appointmentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                service: document.getElementById('service').value,
                date: document.getElementById('date').value,
                time: document.getElementById('time').value,
                notes: document.getElementById('notes').value
            };
            
            // Send data to server
            createAppointment(formData)
                .then(response => {
                    alert('Appointment booked successfully!');
                    appointmentForm.reset();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('There was an error booking your appointment. Please try again.');
                });
        });
    }

    // Check if user is logged in
    const userInfo = document.getElementById('userInfo');
    if (userInfo.style.display === 'block') {
        // Show admin dashboard if user is logged in
        const adminDashboard = document.getElementById('admin-dashboard');
        if (adminDashboard) {
            adminDashboard.style.display = 'block';
            fetchUsers();
        }
    }

    // Check if user is admin (check session first)
    if (sessionStorage.getItem('isAdmin') === 'true') {
        const adminNav = document.getElementById('adminNav');
        if (adminNav) {
            adminNav.style.display = 'block';
        }
    }

    // Handle registration form submission
    const registrationForm = document.getElementById('registrationForm');
    const registrationModal = document.getElementById('registerModal');

    if (registrationForm && registrationModal) {
        registrationForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Create FormData object to handle all form fields
            const formData = new FormData(registrationForm);
            const data = {
                fullname: formData.get('fullname'),
                username: formData.get('username'),
                email: formData.get('email'),
                password: formData.get('password')
            };

            // Basic client-side validation
            const errors = [];
            
            if (!data.fullname) {
                errors.push('Full name is required');
            }
            
            if (!data.username) {
                errors.push('Username is required');
            }
            
            if (!data.email) {
                errors.push('Email is required');
            } else if (!data.email.includes('@')) {
                errors.push('Please enter a valid email address');
            }
            
            if (!data.password) {
                errors.push('Password is required');
            } else if (data.password.length < 6) {
                errors.push('Password must be at least 6 characters long');
            }

            if (errors.length > 0) {
                // Create an error popup
                const popup = document.createElement('div');
                popup.className = 'success-popup';
                popup.innerHTML = `
                    <div class="popup-content">
                        <h3>Registration Failed</h3>
                        <p>${errors.join('<br>')}</p>
                        <button onclick="this.parentElement.parentElement.style.display='none'">OK</button>
                    </div>
                `;
                document.body.appendChild(popup);
                return;
            }

            try {
                const response = await fetch('register.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    // Create a success popup
                    const popup = document.createElement('div');
                    popup.className = 'success-popup';
                    popup.innerHTML = `
                        <div class="popup-content">
                            <h3>Registration Complete!</h3>
                            <p>Username: ${result.user.username}<br>Email: ${result.user.email}</p>
                            <button onclick="this.parentElement.parentElement.style.display='none'">OK</button>
                        </div>
                    `;
                    document.body.appendChild(popup);

                    // Close registration modal after 2 seconds
                    setTimeout(() => {
                        registrationModal.style.display = 'none';
                        registrationForm.reset();
                    }, 2000);
                } else {
                    // Create error popup
                    const popup = document.createElement('div');
                    popup.className = 'success-popup';
                    popup.innerHTML = `
                        <div class="popup-content">
                            <h3>Registration Failed</h3>
                            <p>${result.errors ? result.errors.join('<br>') : 'An error occurred during registration'}</p>
                            <button onclick="this.parentElement.parentElement.style.display='none'">OK</button>
                        </div>
                    `;
                    document.body.appendChild(popup);
                }
            } catch (error) {
                console.error('Error:', error);
                // Create error popup
                const popup = document.createElement('div');
                popup.className = 'success-popup';
                popup.innerHTML = `
                    <div class="popup-content">
                        <h3>Registration Failed</h3>
                        <p>An error occurred during registration. Please try again.</p>
                        <button onclick="this.parentElement.parentElement.style.display='none'">OK</button>
                    </div>
                `;
                document.body.appendChild(popup);
            }
        });
    }

    // Handle login form submission
    const loginForm = document.getElementById('loginForm'); 
    const loginModal = document.getElementById('loginModal'); 
    const loginLink = document.getElementById('loginLink'); 
    const registerLink = document.getElementById('registerLink'); 
    const userNameDisplay = document.getElementById('userNameDisplay'); 

    if (loginForm && loginModal && loginLink && registerLink && userNameDisplay) {
        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = {
                username: document.getElementById('loginUsername').value,
                password: document.getElementById('loginPassword').value
            };

            try {
                const response = await fetch('login.php', {
                    method: 'POST',
                    body: new FormData(loginForm)
                });
                const result = await response.json();

                if (result.success) {
                    // Store login status
                    localStorage.setItem('isLoggedIn', 'true');
                    localStorage.setItem('username', result.user.username);
                    
                    // Check if user is admin
                    const isAdmin = result.user.isAdmin;
                    if (isAdmin) {
                        localStorage.setItem('isAdmin', 'true');
                        // Redirect admin users to admin dashboard
                        if (result.redirect) {
                            window.location.href = result.redirect;
                            return;
                        }
                    }

                    // Update UI for regular users
                    document.getElementById('loginBtn').style.display = 'none';
                    document.getElementById('registerBtn').style.display = 'none';
                    document.getElementById('loginModal').style.display = 'none';
                    document.body.classList.remove('modal-open');
                    document.getElementById('userInfo').style.display = 'inline-block';
                    document.getElementById('usernameDisplay').textContent = result.user.username;

                    // Show success message
                    const popup = document.createElement('div');
                    popup.className = 'success-popup';
                    popup.innerHTML = `
                        <div class="popup-content">
                            <h3>Success!</h3>
                            <p>${result.message}</p>
                            <button onclick="this.parentElement.parentElement.style.display='none'">OK</button>
                        </div>
                    `;
                    document.body.appendChild(popup);
                    
                    // Close login modal
                    loginModal.style.display = 'none';
                    loginForm.reset();
                } else {
                    // Show error message
                    const popup = document.createElement('div');
                    popup.className = 'error-popup';
                    popup.innerHTML = `
                        <div class="popup-content">
                            <h3>Error!</h3>
                            <p>${result.message}</p>
                            <button onclick="this.parentElement.parentElement.style.display='none'">OK</button>
                        </div>
                    `;
                    document.body.appendChild(popup);
                }
            } catch (error) {
                console.error('Error:', error);
                // Show error message
                const popup = document.createElement('div');
                popup.className = 'error-popup';
                popup.innerHTML = `
                    <div class="popup-content">
                        <h3>Error!</h3>
                        <p>An error occurred during login. Please try again.</p>
                        <button onclick="this.parentElement.parentElement.style.display='none'">OK</button>
                    </div>
                `;
                document.body.appendChild(popup);
            }
        });
    }

    // Handle appointment booking
    const appointmentFormBooking = document.getElementById('appointmentForm');
    if (appointmentFormBooking) {
        appointmentFormBooking.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(appointmentFormBooking);
            const data = Object.fromEntries(formData.entries());
            
            // Validate form data
            if (!data.name || !data.email || !data.phone || !data.service || !data.date || !data.time) {
                showError('All fields are required');
                console.log('Form validation failed:', data);
                return;
            }
            
            try {
                // Show loading state
                const submitButton = appointmentFormBooking.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.textContent = 'Submitting...';
                }
                
                // Send appointment data to server
                const response = await fetch('book-appointment.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // Show success alert
                    const successAlert = document.createElement('div');
                    successAlert.className = 'success-alert';
                    successAlert.innerHTML = `
                        <div class="alert-content">
                            <h3>Success!</h3>
                            <p>Your appointment has been successfully booked!</p>
                            <p>Appointment ID: ${result.appointmentId}</p>
                            <p>Name: ${result.debug.name}</p>
                            <p>Service: ${result.debug.service}</p>
                            <p>Date: ${result.debug.date}</p>
                            <p>Time: ${result.debug.time}</p>
                            <button onclick="this.parentElement.parentElement.style.display='none'">OK</button>
                        </div>
                    `;
                    document.body.appendChild(successAlert);
                    
                    // Reset form
                    appointmentFormBooking.reset();
                    
                    // Close modal if it's in one
                    const modal = document.querySelector('.modal');
                    if (modal) {
                        modal.style.display = 'none';
                    }
                } else {
                    // Show error alert
                    const errorAlert = document.createElement('div');
                    errorAlert.className = 'error-alert';
                    errorAlert.innerHTML = `
                        <div class="alert-content">
                            <h3>Error!</h3>
                            <p>${result.message}</p>
                            ${result.errors ? `
                                <h4>Detailed Errors:</h4>
                                <ul>
                                    ${result.errors.map(err => `<li>${err}</li>`).join('')}
                                </ul>
                            ` : ''}
                            <button onclick="this.parentElement.parentElement.style.display='none'">OK</button>
                        </div>
                    `;
                    document.body.appendChild(errorAlert);
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Error booking appointment. Please try again.');
            } finally {
                // Re-enable submit button
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.textContent = 'Submit';
                }
            }
        });
    }

    // Initialize date picker with business hours constraints
    const dateInput = document.getElementById('date');
    if (dateInput) {
        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);
        
        // Set min date to tomorrow (assuming no same-day appointments)
        dateInput.min = tomorrow.toISOString().split('T')[0];
        
        // Set max date to 3 months from now
        const maxDate = new Date(today);
        maxDate.setMonth(maxDate.getMonth() + 3);
        dateInput.max = maxDate.toISOString().split('T')[0];
        
        // Disable Sundays
        dateInput.addEventListener('input', function() {
            const selectedDate = new Date(this.value);
            if (selectedDate.getDay() === 0) { // Sunday
                alert('We are closed on Sundays. Please select another day.');
                this.value = '';
            }
        });
    }
    
    // Initialize time input based on selected date
    const timeInput = document.getElementById('time');
    if (timeInput && dateInput) {
        dateInput.addEventListener('change', function() {
            const selectedDate = new Date(this.value);
            const isSaturday = selectedDate.getDay() === 6;
            
            // Set min and max times based on business hours
            timeInput.min = isSaturday ? '09:00' : '10:00';
            timeInput.max = isSaturday ? '17:00' : '19:00';
        });
    }

    // Initialize UI elements
    const loginBtn = document.getElementById('loginBtn');
    const registerBtn = document.getElementById('registerBtn');
    const logoutBtn = document.getElementById('logoutBtn');
    const appointmentBtn = document.getElementById('appointmentBtn');
    const makeAppointmentBtn = document.getElementById('makeAppointmentBtn');

    // Check login status and update UI
    checkLoginStatus();

    // Appointment button click handler
    if (appointmentBtn) {
        appointmentBtn.addEventListener('click', () => {
            if (!isLoggedIn()) {
                // Show login modal if not logged in
                const loginModal = document.getElementById('loginModal');
                if (loginModal) {
                    loginModal.style.display = 'block';
                    document.body.classList.add('modal-open');
                }
            } else {
                // Show appointment modal if logged in
                const appointmentModal = document.getElementById('appointmentModal');
                if (appointmentModal) {
                    appointmentModal.style.display = 'block';
                    document.body.classList.add('modal-open');
                }
            }
        });
    }

    if (makeAppointmentBtn) {
        makeAppointmentBtn.addEventListener('click', () => {
            if (!isLoggedIn()) {
                // Show login modal if not logged in
                const loginModal = document.getElementById('loginModal');
                if (loginModal) {
                    loginModal.style.display = 'block';
                    document.body.classList.add('modal-open');
                }
            } else {
                // Show appointment modal if logged in
                const appointmentModal = document.getElementById('appointmentModal');
                if (appointmentModal) {
                    appointmentModal.style.display = 'block';
                    document.body.classList.add('modal-open');
                }
            }
        });
    }

    // Function to check login status
    function isLoggedIn() {
        return localStorage.getItem('isLoggedIn') === 'true';
    }

    // Helper functions for showing messages
    function showError(message) {
        const popup = document.createElement('div');
        popup.className = 'error-popup';
        popup.innerHTML = `
            <div class="popup-content">
                <h3>Error!</h3>
                <p>${message}</p>
                <button onclick="this.parentElement.parentElement.style.display='none'">OK</button>
            </div>
        `;
        document.body.appendChild(popup);
    }

    function showSuccess(message) {
        const popup = document.createElement('div');
        popup.className = 'success-popup';
        popup.innerHTML = `
            <div class="popup-content">
                <h3>Success!</h3>
                <p>${message}</p>
                <button onclick="this.parentElement.parentElement.style.display='none'">OK</button>
            </div>
        `;
        document.body.appendChild(popup);
    }

    // API functions for CRUD operations
    const API_URL = 'http://your-server-address/api'; // Replace with your actual API endpoint

    async function createAppointment(appointmentData) {
        const response = await fetch(`${API_URL}/appointments`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(appointmentData),
        });
        
        if (!response.ok) {
            throw new Error('Failed to create appointment');
        }
        
        return response.json();
    }

    async function getAppointments() {
        const response = await fetch(`${API_URL}/appointments`);
        
        if (!response.ok) {
            throw new Error('Failed to fetch appointments');
        }
        
        return response.json();
    }

    async function updateAppointment(id, updatedData) {
        const response = await fetch(`${API_URL}/appointments/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(updatedData),
        });
        
        if (!response.ok) {
            throw new Error('Failed to update appointment');
        }
        
        return response.json();
    }

    async function deleteAppointment(id) {
        const response = await fetch(`${API_URL}/appointments/${id}`, {
            method: 'DELETE',
        });
        
        if (!response.ok) {
            throw new Error('Failed to delete appointment');
        }
        
        return response.json();
    }

    // Function to fetch users
    function fetchUsers() {
        fetch('get_users.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const usersBody = document.getElementById('usersBody');
                    if (usersBody) {
                        usersBody.innerHTML = '';
                        data.users.forEach(user => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${user.id}</td>
                                <td>${user.username}</td>
                                <td>${user.email}</td>
                                <td>${user.created_at}</td>
                            `;
                            usersBody.appendChild(row);
                        });
                    }
                } else {
                    console.error('Error fetching users:', data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }

    // Login AJAX
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        
        const response = await fetch('login.php', {
          method: 'POST',
          body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
          // Hide login and register buttons
          document.getElementById('loginBtn').style.display = 'none';
          document.getElementById('registerBtn').style.display = 'none';
          // Hide login modal
          document.getElementById('loginModal').style.display = 'none';
          document.body.classList.remove('modal-open');
          // Show username and logout
          document.getElementById('userInfo').style.display = 'inline-block';
          document.getElementById('usernameDisplay').textContent = result.username;
        } else {
          alert(result.message);
        }
      });
      
      // Logout button event
      document.getElementById('logoutBtn').addEventListener('click', async () => {
        // Call logout.php to destroy session (you need to create it)
        await fetch('logout.php');
        // Show login/register buttons
        document.getElementById('loginBtn').style.display = 'inline-block';
        document.getElementById('registerBtn').style.display = 'inline-block';
        // Hide user info
        document.getElementById('userInfo').style.display = 'none';
        document.getElementById('usernameDisplay').textContent = '';
      });
});