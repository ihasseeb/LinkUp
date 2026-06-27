<?php
/**
 * Direct WebSocket Server
 * Run this with: php websocket-server.php
 */

use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;
use App\Libraries\WebSocket;

// Load CodeIgniter Framework
require_once(__DIR__ . '/vendor/autoload.php');
require_once(__DIR__ . '/app/Config/Constants.php');

// Define necessary constants
if (!defined('FCPATH')) {
    define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
}
if (!defined('APPPATH')) {
    define('APPPATH', __DIR__ . '/app' . DIRECTORY_SEPARATOR);
}
if (!defined('BASEPATH')) {
    define('BASEPATH', __DIR__ . '/system' . DIRECTORY_SEPARATOR);
}

$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new WebSocket()
        )
    ),
    8080
);

echo "╔═══════════════════════════════════════════════════════════╗\n";
echo "║          LinkUp WebSocket Server - Running v1.0          ║\n";
echo "╠═══════════════════════════════════════════════════════════╣\n";
echo "║  Port: 8080                                               ║\n";
echo "║  Status: ACTIVE                                           ║\n";
echo "║                                                           ║\n";
echo "║  Server is listening for connections...                  ║\n";
echo "║  Press Ctrl+C to stop                                    ║\n";
echo "╚═══════════════════════════════════════════════════════════╝\n\n";

// Run the server
$server->run();
?>
