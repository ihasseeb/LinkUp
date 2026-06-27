<?php
// WebSocket Server Wrapper
// This script redirects to the CodeIgniter 4 integrated server controller.
// This ensures the Database and Models are loaded correctly.

$cmd = "php public/index.php server/index";
echo "═══════════════════════════════════════════════════════════\n";
echo "   Starting LinkUp WebSocket Server (via CI4)   \n";
echo "═══════════════════════════════════════════════════════════\n";
echo "Executing: $cmd\n\n";

// Execute the proper command
passthru($cmd);
?>
