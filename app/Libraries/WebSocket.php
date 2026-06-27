<?php

namespace App\Libraries;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

use \App\Models\ConnectionModel;
use \App\Models\UsersModel;


class WebSocket implements MessageComponentInterface {
    protected $clients = array();
	protected $userModel;
	protected $connModel;
	protected $userConnections = array(); // Map user_id to connection resource ID
	
	function __construct() {
		// Defer model initialization until first use
		$this->userModel = null;
		$this->connModel = null;
    }
	
	private function initializeModels() {
		if ($this->userModel === null) {
			$this->userModel = new UsersModel();
		}
		if ($this->connModel === null) {
			$this->connModel = new ConnectionModel();
		}
	}
	
    public function onOpen(ConnectionInterface $conn) {
		$this->initializeModels();
		$this->clients[$conn->resourceId] = $conn;
		
		$queryString = $conn->httpRequest->getUri()->getQuery();
        parse_str($queryString, $query);
		
		file_put_contents("webSocketErrors.txt", date('Y-m-d H:i:s') . " - onOpen: Resource ID = {$conn->resourceId}, Query = " . json_encode($query) . "\n", FILE_APPEND);
		
		if(!empty($query['user_id'])){
			$user = $this->userModel->where('id', $query['user_id'])->first();
			
			if($user) {
				file_put_contents("webSocketErrors.txt", date('Y-m-d H:i:s') . " - User found: " . json_encode($user) . "\n", FILE_APPEND);
				
				// Delete any old connections for this user (cleanup stale connections)
				$this->connModel->where('user_id', $user['id'])->delete();
				
				$newConn = [
					'conn_resource_id' => $conn->resourceId,
					'user_id' => $user['id'],
					'user_firstName' => $user['firstName'],
					'user_lastName' => $user['lastName'],
					'gender' => 'Male'
				];
				
				// Add Connected user to Connection table
				$this->connModel->insert($newConn);
				
				// Map user_id to connection resource ID
				$this->userConnections[$user['id']] = $conn->resourceId;
				
				// Get all currently connected users (online users only)
				$onlineUsers = $this->connModel->findAll();
				
				file_put_contents("webSocketErrors.txt", date('Y-m-d H:i:s') . " - Broadcasting online users: " . json_encode($onlineUsers) . "\n", FILE_APPEND);
				
				// Broadcast online users to all clients
				foreach ($this->clients as $client) {
					$client->send(json_encode(['online' => $onlineUsers]));
				}
			} else {
				file_put_contents("webSocketErrors.txt", date('Y-m-d H:i:s') . " - User NOT found with ID: {$query['user_id']}\n", FILE_APPEND);
			}
		} else {
			file_put_contents("webSocketErrors.txt", date('Y-m-d H:i:s') . " - No user_id in query\n", FILE_APPEND);
		}
		
		
    }

    public function onMessage(ConnectionInterface $from, $msg) {
		$data = json_decode($msg, true);
		
		file_put_contents("webSocketErrors.txt", date('Y-m-d H:i:s') . " - onMessage: " . json_encode($data) . "\n", FILE_APPEND);
		
		// Route messages and WebRTC signals to specific user
		if(isset($data['user_id'])) {
			// Find the connection for the target user (works for both messages AND WebRTC)
			$targetUserId = $data['user_id'];
			
			file_put_contents("webSocketErrors.txt", date('Y-m-d H:i:s') . " - Routing to user_id: $targetUserId (Type: " . ($data['message'] ? 'message' : $data['type'] ?? 'unknown') . ")\n", FILE_APPEND);
			
			// Get the MOST RECENT connection for the target user (in case they reconnected)
			$targetConn = $this->connModel
				->where('user_id', $targetUserId)
				->orderBy('id', 'DESC')
				->first();
			
			file_put_contents("webSocketErrors.txt", date('Y-m-d H:i:s') . " - Target connection: " . json_encode($targetConn) . "\n", FILE_APPEND);
			
			if($targetConn) {
				$targetResourceId = $targetConn['conn_resource_id'];
				
				file_put_contents("webSocketErrors.txt", date('Y-m-d H:i:s') . " - Routing to resource ID: $targetResourceId\n", FILE_APPEND);
				
				// Send to the target client
				if(isset($this->clients[$targetResourceId])) {
					file_put_contents("webSocketErrors.txt", date('Y-m-d H:i:s') . " - ✓ Packet sent to user $targetUserId\n", FILE_APPEND);
					$this->clients[$targetResourceId]->send($msg);
				} else {
					file_put_contents("webSocketErrors.txt", date('Y-m-d H:i:s') . " - ❌ Resource ID $targetResourceId not in clients list\n", FILE_APPEND);
				}
			} else {
				file_put_contents("webSocketErrors.txt", date('Y-m-d H:i:s') . " - ❌ No connection found for user $targetUserId\n", FILE_APPEND);
			}
		} else {
			// Fallback: broadcast to all if no user_id (should not happen with new code)
			file_put_contents("webSocketErrors.txt", date('Y-m-d H:i:s') . " - ⚠️  Broadcasting to all (no user_id): " . json_encode($data) . "\n", FILE_APPEND);
			foreach ($this->clients as $client) {
				if ($from != $client) {
					$client->send($msg);
				}
			}
		}
    }

    public function onClose(ConnectionInterface $conn) {
		// Get the user_id for this connection before deleting
		$disconnectedUser = $this->connModel->where('conn_resource_id', $conn->resourceId)->first();
		
		// Delete disconnected user from Connection Table
		$this->connModel->where('conn_resource_id', $conn->resourceId)->delete();
		
		// Remove from user connections map
		if($disconnectedUser) {
			unset($this->userConnections[$disconnectedUser['user_id']]);
		}
		
		$offlineUser = [
			'offline' => [
				'resource_id' => $conn->resourceId,
			]
		];
		
		foreach ($this->clients as $client) {
			$client->send(json_encode($offlineUser));
		}
		
		// Remove from clients array
		unset($this->clients[$conn->resourceId]);
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
		file_put_contents("webSocketErrors.txt", "An error has occurred: {$e->getMessage()}\n");
		
		// Delete disconnected user from Connection Table
		$this->connModel->where('conn_resource_id', $conn->resourceId)->delete();
		
        $conn->close();
    }
}