<?php

class UserRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }


    public function emailExists(string $email): bool
    {
        $sql = "SELECT EXISTS (
            select 1 
            from users.users
            where email = :email)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute(["email" => $email]);
        return $stmt->fetchColumn();
    }

    public function create(array $data): array
    {
        $sql = "INSERT INTO users.users (name, email, password)
         VALUES(:name, :email, :password)
        RETURNING id, name, email";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "name" => $data["name"],
            "email" => $data["email"],
            "password" => $data["password"],
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByEmail(string $email): array|false
    {
        $sql = "select *
        from users.users u
        where lower(u.email) = lower(:email)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute(["email" => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): array|false
    {
        $sql = "select * 
        from users.users
        where id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute(["id" => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUsers(): array|false
    {
        $sql = "select id,name, email, role,age,country
                from users.users
                ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete(int $id)
    {
        $sql = "delete 
        from users.users
        where  id= :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute(["id" => $id]);

        return $stmt->rowCount();
    }
}
