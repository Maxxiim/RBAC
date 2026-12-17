<?php

class UserController
{
    private UserService $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    private function isValidateEmail($email): bool|string
    {
        if (!is_string($email)) {
            return "The email must be a string";
        }

        $email = trim($email);

        if ($email === '') {
            return "The email must not be empty ";
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return "Invalid email format";
        }

        return true;
    }

    private function isValidName($name): bool|string
    {

        if (!is_string($name)) {
            return "The name must be a string";
        }

        $name = trim($name);

        if ($name === '') {
            return "The name must doesn`t be empty";
        }

        if (
            mb_strlen($name, "UTF-8") < 2 ||
            mb_strlen($name, "UTF-8") > 50
        ) {
            return "The name must have a length between 2 and 50 characters";
        }

        return true;
    }

    private function isValidPassword($password): bool|string
    {
        if (!is_string($password)) {
            return "The password must be a string";
        }

        if (mb_strlen($password, "UTF-8") < 5 ||
            mb_strlen($password, "UTF-8") > 50) {
            return "The password must have a length between 5 and 50 characters";
        }

        return true;
    }

    public function getAllUsers()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "GET") {
            http_response_code(405);
            header("Allow: GET");
            json_encode([
                "status" => 'error',
                "message" => "Method Not Allowed"
            ]);
            return;
        }

        header('Content-Type: application/json; charset=utf-8');

        $data = $this->service->getAllUsers();


        http_response_code(200);

        echo json_encode([
            'status' => "success",
            'data' => $data,
        ], JSON_UNESCAPED_UNICODE);

    }

    public function getUser(int $id)
    {
        if ($_SERVER["REQUEST_METHOD"] !== "GET") {
            http_response_code(405);
            header("Allow: GET");
            echo json_encode([
                "status" => "error",
                "message" => "Method Not Allowed"]);
            return;
        }

        header('Content-Type: application/json; charset=utf-8');

        $user = $this->service->getUserById($id);

        if ($user === false) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "User not found"
            ]);
            return;
        }

        http_response_code(200);

        echo json_encode([
            "status" => "success",
            "data" => $user,
        ], JSON_UNESCAPED_UNICODE);
    }

    public function deleteUser(int $id)
    {
        if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {
            http_response_code(405);
            header("Allow: DELETE");
            echo json_encode([
                "status" => "error",
                "message" => "Method Not Allowed"]);
            return;
        }

        header('Content-Type: application/json; charset=utf-8');

        if ($id === (int)$_SESSION["user_id"]) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "You can't delete yourself",
            ]);
            return;
        }

        $user = $this->service->deleteUserByid($id);

        if ($user === false || $user === 0) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "User not found"
            ]);
            return;
        }

        http_response_code(200);

        echo json_encode([
            "status" => "success",
            "message" => "User deleted",
        ]);

        return;

    }

    public function authCheck()
    {
        if ($_SERVER['REQUEST_METHOD'] !== "GET") {
            http_response_code(405);
            header('Allow: GET');
            echo json_encode([
                "status" => "error",
                "message" => "Method is not allowed"
            ]);
            return;
        }

        header('Content-Type: application/json; charset=utf-8');

        session_start();

        if (isset($_SESSION["user_id"])) {
            http_response_code(200);
            echo json_encode([
                'authenticated' => true
            ]);
            return;
        } else {
            http_response_code(200);
            echo json_encode([
                'authenticated' => false
            ]);
            return;
        }
    }

    public function logout()
    {
        if ($_SERVER['REQUEST_METHOD'] !== "POST") {
            http_response_code(405);
            header('Allow: POST');
            echo json_encode([
                "status" => "error",
                "message" => "Method is not allowed"
            ]);
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $receivedToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if (
            !isset($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $receivedToken)
        ) {
            http_response_code(403);
            echo json_encode([
                "status" => "error",
                'message' => 'Invalid CSRF token',
            ]);
            return;
        }

        header('Content-Type: application/json; charset=utf-8');

        session_unset();
        session_destroy();

        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => '/',
//            'domain' => 'localhost',
            'secure' => false,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        http_response_code(200);

        echo json_encode([
            "status" => "success",
            "message" => "Logged out"
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

    public function profile()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "GET") {
            http_response_code(405);
            header('Allow: GET');
            echo json_encode([
                "status" => "error",
                "message" => 'Method is not allowed']);
            return;
        }
        header('Content-Type: application/json; charset=utf-8');

        $user = $this->service->getUserById($_SESSION["user_id"]);

        if ($user === false) {
            http_response_code(404);

            echo json_encode([
                "status" => "error",
                "message" => "User not found"
            ]);

            return;
        }

        http_response_code(200);

        echo json_encode([
            "status" => "success",
            "data" => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ],
            'csrf_token' => $_SESSION["csrf_token"] ?? null,
        ], JSON_UNESCAPED_UNICODE);
    }

    public function login(): void
    {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header("Allow:POST");
            echo json_encode([
                'status' => 'error',
                'message' => "Methos is not allowed"]);
            return;
        }

        header("Content-Type: application/json; charset=utf-8");
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);


        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => 'Invalid JSON']);
            return;
        }

        if (empty($data['email']) || empty($data['password'])) {
            http_response_code(400);
            echo json_encode([
                'status' => "error",
                "message" => 'Missing email or password'
            ]);
            return;
        }

        if (!is_string($data['email']) || !is_string($data['password'])) {
            http_response_code(400);
            echo json_encode([
                'status' => "error",
                "message" => 'Field "email" and "password" must be a string'
            ]);
            return;
        }

        if (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
            http_response_code(400);
            echo json_encode([
                'status' => "error",
                "message" => 'Invalid email format'
            ]);
            return;
        }

        $user = $this->service->autorization($data);

        if ($user === false) {
            http_response_code(401);
            echo json_encode([
                "status" => "error",
                "message" => "Неверный логин или пароль"
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        session_set_cookie_params([
            'httponly' => true,
            'secure' => false,
            'samesite' => 'lax',
        ]);

        session_start();
        session_regenerate_id(true);


        error_log(print_r($user, true));

        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        $_SESSION["user_id"] = $user['id'];
        $_SESSION["user_role"] = $user['role'];

        error_log(print_r($_SESSION, true));

        http_response_code(200);

        echo json_encode([
            "status" => "success",
            "message" => "Авторизация успешна",
            "data" => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ],
            'csrf_token' => $_SESSION['csrf_token'],
        ], JSON_UNESCAPED_UNICODE);
    }

    public function store(): void
    {

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            header("Allow:POST");
            echo json_encode([
                'status' => 'error',
                "message" => "Method is not allowed"
            ]);
            return;
        }

        header("Content-type: application/json; charset=utf-8");
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Invalid JSON"
            ]);
            return;
        }

        if (!isset($data['name'], $data['email'], $data['password'])) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Missing required fields",
            ]);
            return;
        }

        $nameValidation = $this->isValidName($data['name']);

        if ($nameValidation !== true) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => $nameValidation]);
            return;
        }

        $emailValidation = $this->isValidateEmail($data['email']);

        if ($emailValidation !== true) {
            http_response_code(400);
            echo json_encode([
                "status" => 'error',
                "message" => $emailValidation
            ]);
            return;
        }

        $passwordValidation = $this->isValidPassword($data['password']);

        if ($passwordValidation !== true) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => $passwordValidation
            ]);
            return;
        }

        try {

            $user = $this->service->createUser($data);

            if ($user === false) {
                http_response_code(409);
                echo json_encode([
                    "status" => "error",
                    "message" => "Пользователь с таким email уже существует"
                ]);
                return;
            }

            http_response_code(201);

            echo json_encode([
                "status" => 'success',
                "data" => [
                    "id" => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email']
                ],
                "message" => "User created",
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23505') {
                http_response_code(409);
                echo json_encode([
                    "status" => "error",
                    'message' => "Email already exists"
                ]);
            } else {
                error_log($e->getMessage());
                http_response_code(500);
                echo json_encode([
                    "status" => "error",
                    "message" => "Internal server error"
                ]);
            }
        }

    }
}
