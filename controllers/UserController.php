<?php
require_once __DIR__ . '/../classes/User.php';

class UserController
{
    private $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function login($email, $password)
    {
        $row = $this->user->findByEmailAndPassword($email, md5($password));
        if ($row) {
            // set session variables (init.php starts session)
            $_SESSION['user'] = $email;
            $_SESSION['U_ID'] = $row['U_ID'];
            return ['success' => true, 'message' => 'Login successful!'];
        }
        return ['success' => false, 'message' => 'Invalid email or password!'];
    }

    public function register($post)
    {
        $name = trim($post['name'] ?? '');
        $phone = trim($post['phone'] ?? '');
        $email = trim($post['email'] ?? '');
        $address = trim($post['address'] ?? '');
        $password_raw = $post['password'] ?? '';
        $password = md5($password_raw);

        if ($this->user->existsByEmailOrPhone($email, $phone)) {
            return ['success' => false, 'message' => '⚠️ User already registered with this email or phone!'];
        }

        $data = [
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'address' => $address,
            'password' => $password,
        ];

        if ($this->user->create($data)) {
            return ['success' => true, 'message' => 'registered'];
        }
        return ['success' => false, 'message' => '❌ Error creating user'];
    }
}
