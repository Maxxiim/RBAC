<?php

use Couchbase\Role;

class RoleMiddleware
{
    private $service;
    public function __construct($service)
    {
        $this->service = $service;
    }

    public function isAdmin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $user = $this->service->getUserById($_SESSION['user_id']);

        return ($user['role'] ?? null) === 'admin';
    }
}