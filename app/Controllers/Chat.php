<?php
namespace App\Controllers;

use App\Models\UsersModel;

class Chat extends BaseController {
	
	
    public function index(){
        $userModel = new UsersModel();
        
        // Fetch all users except currentUser
        $allUsers = $userModel->where('id !=', $this->session->get('id'))->findAll();

		$data = [
			'user_id' => $this->session->get('id'),
			'firstName' => $this->session->get('firstName'),
			'lastName' => $this->session->get('lastName'),
            'allUsers' => $allUsers
		];
		
		$this->showView('chatView', $data);
    }
	
}