<?php
require_once "app/models/User.php";

class UserController extends Controller {
    public function index() {
        $userModel = new User();
        $users = $userModel->getUsers();
        $this->view("user", ["users" => $users]);
    }
}
