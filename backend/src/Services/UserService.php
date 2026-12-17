<?php

class UserService
{
    private UserRepository $repository;

    public function __construct(UserRepository $repository)
    {
        $this->repository = $repository;
    }

    public function createUser(array $data): array|false
    {
        $isEmail = $this->repository->emailExists($data['email']);

        if ($isEmail === true) {
            return false;
        }

        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

        return $this->repository->create($data);
    }

    public function autorization(array $data): array|false
    {
        $user = $this->repository->findByEmail($data['email']);

        if ($user === false) {
            return false;
        }

        if (!password_verify($data['password'], $user['password'])) {
            return false;
        }

        return $user;
    }

    public function getUserById(int $id)
    {
        return $this->repository->findById($id);
    }

    public function deleteUserByid(int $id)
    {
        $user = $this->repository->findById($id);

        if ($user === false) {
            return false;
        }

        return $this->repository->delete($id);
    }

    public function getAllUsers()
    {
        return $this->repository->getUsers();
    }

}