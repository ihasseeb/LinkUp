
<div class="chat-container">
    <!-- Sidebar with Users List -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3 class="sidebar-title">
               <span style="font-size: 0.9em; opacity: 0.7; display: block; font-weight: normal; margin-bottom: 5px;">Welcome</span>
               <?= ucfirst($firstName) . ' ' . ucfirst($lastName) ?>
            </h3>
            <div style="font-size: 0.8rem; color: #00b894; margin-bottom: 15px;">● Online</div>
            <div class="search-box">
                <input type="text" class="search-input" id="searchUsers" placeholder="Search users...">
            </div>
        </div>
        <ul class="users-list" id="onlineUsers">
            <?php if(!empty($allUsers)): ?>
                <?php foreach($allUsers as $user): ?>
                    <li id="user-<?= $user['id'] ?>" class="user-item" onclick="selectUser({
                        user_id: '<?= $user['id'] ?>',
                        firstName: '<?= $user['firstName'] ?>',
                        lastName: '<?= $user['lastName'] ?>'
                    })">
                        <div class="user-avatar"><?= strtoupper($user['firstName'][0]) ?></div>
                        <div class="user-info">
                            <div class="user-name"><?= $user['firstName'] . ' ' . $user['lastName'] ?></div>
                            <div class="user-status offline" id="status-<?= $user['id'] ?>">○ Offline</div>
                        </div>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>

    <!-- Main Chat Area -->
    <div class="chat-main">
        <!-- Chat Header -->
        <div class="chat-header">
            <div class="chat-header-left">
                <div class="chat-header-avatar" id="selectedUserAvatar">👤</div>
                <div class="chat-header-info">
                    <h2 id="selectedUserName">Select a User</h2>
                    <div class="chat-header-status" id="selectedUserStatus">No conversation</div>
                </div>
            </div>
            <div class="chat-header-actions">
                <button class="action-btn primary" id="callVideo" title="Start Video Call">
                    <i class="fas fa-video"></i>
                </button>
            </div>
        </div>

        <!-- Messages Area -->
        <div class="messages-container" id="chatMessages">
            <div style="display: flex; justify-content: center; align-items: center; height: 100%; color: var(--text-secondary);">
                <p>Select a user to start chatting</p>
            </div>
        </div>

        <!-- Input Area -->
        <div class="chat-input-area">
            <div class="input-group">
                <input type="text" class="message-input" id="userMessage" placeholder="Type your message...">
                <button type="button" class="send-btn" id="sendBtn" title="Send Message">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Video Call Modal -->
<div class="modal fade" id="popupModal" tabindex="-1" aria-labelledby="popupModal" aria-hidden="true" data-bs-backdrop="false" data-bs-keyboard="false">
    <div class="modal-dialog modal-fullscreen modal-dialog-centered">
        <div class="modal-content" style="background: var(--dark-bg); border: none;">
            <div class="modal-header" style="border-bottom: 1px solid var(--border-color);">
                <h5 class="modal-title" style="color: var(--text-primary);">Video Call</h5>
                <button id="modalClose" type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div id="modalBody" class="modal-body" style="position: relative; padding: 0; background: var(--darker-bg);">
                <video id="remoteVideoStream" width="100%" height="100%" autoplay playsinline style="position: absolute; width: 100%; height: 100%; object-fit: cover;"></video>
                <video id="localVideoStream" width="200px" height="150px" autoplay playsinline muted style="position: absolute; bottom: 20px; right: 20px; border-radius: 12px; border: 2px solid var(--border-color); background: var(--secondary-bg);"></video>
            </div>
            
            <div class="modal-footer" style="border-top: 1px solid var(--border-color);">
                <button id="endCallBtn" type="button" class="btn" style="background: var(--danger-color); color: white;">
                    <i class="fas fa-phone-slash"></i> End Call
                </button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= base_url('js/mdb.min.js') ?>"></script>

<script type="text/javascript">
    // ========== GLOBAL VARIABLES ==========
    const current_user_id = '<?= $user_id ?>';
    const current_firstName = '<?= $firstName ?>';
    const current_lastName = '<?= $lastName ?>';
    const domain = '<?= DOMAIN ?>';

    let selectedUserId = null;
    let selectedUserName = null;
    let userConnections = {}; // MOVED HERE - must be declared before use
    let popupModal = null; // Will be initialized in $(document).ready)

    // ========== INITIALIZE ON DOCUMENT READY ==========
    $(document).ready(function() {
        // Now it's safe to use bootstrap
        popupModal = new bootstrap.Modal(document.getElementById('popupModal'));
        
        scrollToBottomChat();
        
        // Ensure conn is accessible
        if(typeof window.conn === 'undefined' && typeof conn !== 'undefined') {
            window.conn = conn;
        }

        // ===== VIDEO CALL LOGIC (INSIDE READY) =====
        document.getElementById('callVideo').addEventListener('click', function() {
            if (!selectedUserId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Select a User',
                    text: 'Please select a user to video call.',
                    background: '#1a1a2e',
                    color: '#fff'
                });
                return;
            }
            
            console.log('📞 Starting video call with:', selectedUserId);
            createOffer();
            
            // Show modal
            if (popupModal) {
                setTimeout(function() {
                    popupModal.show();
                    console.log('✓ Video modal shown');
                }, 100);
            }
        });

        document.getElementById('endCallBtn').addEventListener('click', function() {
            if (popupModal) {
                popupModal.hide();
            }
        });

        // ===== SEARCH USERS FILTER (INSIDE READY) =====
        document.getElementById('searchUsers').addEventListener('keyup', function() {
            let searchValue = this.value.toLowerCase();
            let users = document.querySelectorAll('.user-item');

            users.forEach(function(user) {
                let userName = user.querySelector('.user-name').textContent.toLowerCase();
                if (userName.includes(searchValue)) {
                    user.style.display = 'flex';
                } else {
                    user.style.display = 'none';
                }
            });
        });
    });

    function scrollToBottomChat() {
        const chatMessages = document.getElementById('chatMessages');
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Add message to chat view
    function addMessageToChatView(message, user_firstName=null, user_lastName=null) {
        const chatMessages = document.getElementById('chatMessages');
        const current = new Date();
        const time = current.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

        // Remove placeholder if present
        if (chatMessages.innerHTML.includes('Select a user')) {
            chatMessages.innerHTML = '';
        }

        const messageDiv = document.createElement('div');
        messageDiv.className = user_firstName ? 'message received' : 'message sent';
        
        if (user_firstName) {
            messageDiv.innerHTML = `
                <div>
                    <div class="message-bubble">${message}</div>
                    <div class="message-time">${user_firstName} ${user_lastName} • ${time}</div>
                </div>
            `;
        } else {
            messageDiv.innerHTML = `
                <div class="message-bubble">${message}</div>
                <div class="message-time">You • ${time}</div>
            `;
        }
        
        chatMessages.appendChild(messageDiv);
        scrollToBottomChat();
    }

    // Add online user to list
    function addOnlineUser(user) {
        console.log("addOnlineUser called with:", user);
        
        // Don't try to update status for the current user (only others in the list)
        if (user && user.user_id && user.user_id != current_user_id) {
            userConnections[user.user_id] = user.conn_resource_id;

            const statusElement = document.getElementById('status-' + user.user_id);
            console.log("Looking for element with ID: status-" + user.user_id);
            console.log("Element found:", statusElement);
            
            if (statusElement) {
                statusElement.className = 'user-status online';
                statusElement.innerHTML = '● Online';
                console.log("✓ User " + user.user_id + " marked as Online");
            } else {
                console.warn("❌ Element not found for user " + user.user_id + " (user not in sidebar)");
            }
        } else {
            console.log("ℹ️ Skipping current user: " + user.user_id);
        }
    }

    function setOffline(user) {
        console.log("setOffline called with:", user);
        
        let targetUserId = null;
        for (const [uid, connId] of Object.entries(userConnections)) {
            if (connId == user.resource_id) {
                targetUserId = uid;
                break;
            }
        }

        console.log("Target user ID for offline:", targetUserId);

        if (targetUserId) {
            const statusElement = document.getElementById('status-' + targetUserId);
            if (statusElement) {
                statusElement.className = 'user-status offline';
                statusElement.innerHTML = '○ Offline';
                console.log("✓ User " + targetUserId + " marked as Offline");
            }
            delete userConnections[targetUserId];
        } else {
            console.warn("❌ Could not find user for resource ID:", user.resource_id);
        }
    }

    // Select user for chat
    function selectUser(user) {
        selectedUserId = user.user_id;
        selectedUserName = `${user.firstName} ${user.lastName}`;
        
        // Update header
        document.getElementById('selectedUserAvatar').textContent = user.firstName.charAt(0).toUpperCase();
        document.getElementById('selectedUserName').textContent = selectedUserName;
        
        // Header Status
        const currentStatus = document.getElementById('status-' + user.user_id).classList.contains('online') ? '● Online' : '○ Offline';
        document.getElementById('selectedUserStatus').textContent = currentStatus;
        
        // Clear messages
        const chatMessages = document.getElementById('chatMessages');
        chatMessages.innerHTML = '';
        
        // Active Class
        document.querySelectorAll('.user-item').forEach(item => item.classList.remove('active'));
        const activeItem = document.getElementById('user-' + user.user_id);
        if(activeItem) activeItem.classList.add('active');
    }

    // Send Message Logic (Updated)
    document.getElementById('sendBtn').addEventListener('click', function() {
        const messageInput = document.getElementById('userMessage');
        const msg = messageInput.value.trim();
        
        if (!selectedUserId) {
             Swal.fire({
                icon: 'warning',
                title: 'Select a User',
                text: 'Please choose a user to start chatting.',
                background: '#1a1a2e',
                color: '#fff'
            });
            return;
        }

        if (msg) {
             // Access conn globally
             var ws = window.conn || conn; 
             
             if (ws && ws.readyState === WebSocket.OPEN) {
                ws.send(JSON.stringify({
                    user_id: selectedUserId,
                    message: msg,
                    firstName: current_firstName,
                    lastName: current_lastName,
                    from_user_id: current_user_id
                }));
                
                addMessageToChatView(msg, null, null);
                messageInput.value = '';
            } else {
                 Swal.fire({
                    icon: 'error',
                    title: 'Connection Lost',
                    text: 'Please refresh the page to reconnect.',
                    background: '#1a1a2e',
                    color: '#fff'
                });
            }
        }
    });


</script>

<script>
    // WebSocket and WebRTC scripts
</script>

<script src="<?= base_url('js/websocket.js') ?>"></script>
<script src="<?= base_url('js/webrtc.js') ?>"></script>
