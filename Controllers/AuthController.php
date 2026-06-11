<?php

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function login() {
        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $old = ['email' => $email];

            // Validasi
            if (empty($email)) $errors['email'] = 'Email wajib diisi.';
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Format email tidak valid.';
            if (empty($password)) $errors['password'] = 'Password wajib diisi.';

            if (empty($errors)) {
                $user = $this->userModel->findByEmail($email);
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user'] = [
                        'id'   => $user['id'],
                        'nama' => $user['nama'],
                        'email'=> $user['email'],
                    ];
                    header('Location: ' . BASE_URL . '?page=dashboard');
                    exit;
                } else {
                    $errors['general'] = 'Email atau password salah.';
                }
            }
        }

        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function register() {
        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama     = trim($_POST['nama'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm_password'] ?? '';
            $old = ['nama' => $nama, 'email' => $email];

        
            if (empty($nama)) $errors['nama'] = 'Nama wajib diisi.';
            if (empty($email)) $errors['email'] = 'Email wajib diisi.';
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Format email tidak valid.';
            elseif ($this->userModel->emailExists($email)) $errors['email'] = 'Email sudah terdaftar.';
            if (empty($password)) $errors['password'] = 'Password wajib diisi.';
            elseif (strlen($password) < 6) $errors['password'] = 'Password minimal 6 karakter.';
            if ($password !== $confirm) $errors['confirm_password'] = 'Konfirmasi password tidak cocok.';

            if (empty($errors)) {
                $this->userModel->create($nama, $email, $password);
                $_SESSION['success'] = 'Registrasi berhasil! Silakan login.';
                header('Location: ' . BASE_URL . '?page=login');
                exit;
            }
        }

        require_once __DIR__ . '/../Views/auth/register.php';
    }

    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . '?page=login');
        exit;
    }
}
