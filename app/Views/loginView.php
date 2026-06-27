<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">LinkUp</div>
            <h1 class="auth-title">Welcome Back</h1>
            <p class="auth-subtitle">Real-time Chat & Video Calls</p>
        </div>

        <div id="authContent">
            <!-- LOGIN TAB -->
            <div id="loginTab" class="auth-tab active">
                <div class="auth-tabs">
                    <button class="tab-button active" onclick="switchTab('login')">Login</button>
                    <button class="tab-button" onclick="switchTab('register')">Register</button>
                </div>

                <form method="POST" id="loginForm">
                    <?= csrf_field() ?>
                    
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" id="loginEmail" class="form-input" placeholder="you@example.com" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" id="loginPassword" class="form-input" placeholder="Enter your password" required>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                        <div class="checkbox-group">
                            <input type="checkbox" id="rememberMe" class="checkbox-input">
                            <label for="rememberMe" class="checkbox-label">Remember me</label>
                        </div>
                        <a href="#" class="forgot-link">Forgot password?</a>
                    </div>

                    <button type="submit" class="submit-btn">Sign In</button>
                </form>
            </div>

            <!-- REGISTER TAB -->
            <div id="registerTab" class="auth-tab" style="display: none;">
                <div class="auth-tabs">
                    <button class="tab-button" onclick="switchTab('login')">Login</button>
                    <button class="tab-button active" onclick="switchTab('register')">Register</button>
                </div>

                <form method="POST" id="registerForm">
                    <?= csrf_field() ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">First Name</label>
                            <input type="text" id="registerFirstName" class="form-input" placeholder="John" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Last Name</label>
                            <input type="text" id="registerLastName" class="form-input" placeholder="Doe" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" id="registerEmail" class="form-input" placeholder="you@example.com" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" id="registerPassword" class="form-input" placeholder="Min 8 characters" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" id="registerRepeatPassword" class="form-input" placeholder="Confirm your password" required>
                    </div>

                    <div class="checkbox-group" style="margin-bottom: 25px;">
                        <input type="checkbox" id="registerCheck" class="checkbox-input" required>
                        <label for="registerCheck" class="checkbox-label">I agree to the Terms & Conditions</label>
                    </div>

                    <button type="submit" class="submit-btn">Create Account</button>
                </form>
            </div>
        </div>

        <div class="auth-footer" style="margin-top: 20px;">
            Secure & encrypted • Real-time communication
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal top fade" id="popupModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-mdb-backdrop="false" data-mdb-keyboard="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="errorTitle">Error</h5>
      </div>
      <div id="errorMessage" class="modal-body"></div>
    </div>
  </div>
</div>

<script>
    const ajaxSignin = "<?= base_url('ajax/handleSignin') ?>";
    const ajaxRegister = "<?= base_url('ajax/handleRegister') ?>";
    const chatLocation = "<?= site_url('chat') ?>";

    function switchTab(tab) {
        if (tab === 'login') {
            document.getElementById('loginTab').style.display = 'block';
            document.getElementById('registerTab').style.display = 'none';
        } else {
            document.getElementById('loginTab').style.display = 'none';
            document.getElementById('registerTab').style.display = 'block';
        }
    }

    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('loginEmail').value;
        const password = document.getElementById('loginPassword').value;
        
        ajaxRequest(ajaxSignin, {
            email: email,
            password: password
        });
    });

    document.getElementById('registerForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const firstName = document.getElementById('registerFirstName').value;
        const lastName = document.getElementById('registerLastName').value;
        const email = document.getElementById('registerEmail').value;
        const password = document.getElementById('registerPassword').value;
        const confirmPassword = document.getElementById('registerRepeatPassword').value;
        
        if (password !== confirmPassword) {
            showErrorModal('Register', 'Passwords do not match!');
            return;
        }

        ajaxRequest(ajaxRegister, {
            firstName: firstName,
            lastName: lastName,
            email: email,
            password: password
        });
    });

    function ajaxRequest(url, data) {
        $.ajax({
            method: 'POST',
            url: url,
            headers: {'<?= csrf_header() ?>': '<?= csrf_hash() ?>'},
            data: data,
            success: function(response) {
                if (!response.error) {
                    if (response.method == 'register') {
                         
                         // Professional Success Alert
                         Swal.fire({
                             icon: 'success',
                             title: 'Welcome Aboard!',
                             text: 'Your account has been created successfully. Please login to continue.',
                             confirmButtonColor: '#4e54c8',
                             background: '#1a1a2e',
                             color: '#fff'
                         }).then((result) => {
                             switchTab('login');
                             document.getElementById('registerForm').reset();
                         });

                    } else {
                         // Login Success
                         const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 1000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.addEventListener('mouseenter', Swal.stopTimer)
                                toast.addEventListener('mouseleave', Swal.resumeTimer)
                            }
                        })

                        Toast.fire({
                            icon: 'success',
                            title: 'Signed in successfully'
                        }).then(() => {
                             window.location.replace(chatLocation);
                        });
                    }
                } else if (response.method == 'login') {
                    showErrorModal('Login Failed', response.error);
                } else if (response.method == 'register') {
                    showErrorModal('Registration Failed', response.error);
                }
            }
        });
    }

    function showErrorModal(title, message) {
        Swal.fire({
            icon: 'error',
            title: title,
            text: message,
            confirmButtonColor: '#ff4b5c',
            background: '#1a1a2e',
            color: '#fff'
        });
    }
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- MDB -->
<script type="text/javascript" src="<?= base_url('js/mdb.min.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('js/login.js') ?>"></script>