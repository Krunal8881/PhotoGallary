<?php
require_once "config/database.php";

class Admin {

    public function login($username, $password) {
        global $conn;

        $password = md5($password);

        $stmt = $conn->prepare("SELECT id,username,password FROM admin WHERE username=? AND password=?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}