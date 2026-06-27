<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta http-equiv="x-ua-compatible" content="ie=edge" />
        <title>LinkUp - Real-time Chat & Video Calls</title>
        
        <!-- Favicon -->
        <link rel="icon" href="<?= base_url('img/mdb-favicon.ico') ?>" type="image/x-icon" />
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
        
        <!-- Google Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;500;600;700&display=swap" />
        
        <!-- Modern Theme CSS -->
        <link rel="stylesheet" href="<?= base_url('css/modern-theme.css') ?>" />
    </head>
    <body>
        <script src="<?= base_url('js/jquery.js') ?>"></script>

        <?php $uri = service('uri'); if($uri->getSegment(1) == 'chat'): ?>
        <!-- Chat Header -->
        <div style="background: var(--card-bg); border-bottom: 1px solid var(--border-color); padding: 12px 20px; display: flex; justify-content: space-between; align-items: center;">
            <h6 style="color: var(--text-primary); margin: 0; font-weight: 600;">💬 LinkUp</h6>
            <button id="logoutBtn" style="background: var(--danger-color); border: none; color: white; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 600;">
                <i class="fas fa-sign-out-alt" style="margin-right: 6px;"></i> Logout
            </button>
        </div>

        <script>
            document.getElementById('logoutBtn').addEventListener('click', function(){
                window.location.replace("<?= site_url('logout') ?>");
            });
        </script>
        <?php endif; ?>