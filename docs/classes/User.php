<?php

declare(strict_types=1);

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function createUser(
        string $username,
        string $email,
        string $password,
        string $passwordAgain
    ): void {

        // kontrola shody hesel
        if ($password !== $passwordAgain) {
            throw new Exception("Passwords don't match!");
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            "INSERT INTO users (username, email, password, created_at)
             VALUES (:username, :email, :password, NOW())"
        );

        $stmt->execute([
            'username' => $username,
            'email'    => $email,
            'password' => $hashedPassword
        ]);
    }

    public function loginUser(string $email, string $password): array
    {
        $stmt = $this->db->prepare(
            "SELECT id, username, password FROM users WHERE email = :email"
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // jednotná chybová hláška
        $errorMessage = "Invalid email or password";

        if (!$user) {
            // falešná verifikace → ochrana proti timing attack
            password_verify($password, password_hash('dummy', PASSWORD_DEFAULT));
            throw new Exception($errorMessage);
        }

        if (!password_verify($password, $user['password'])) {
            throw new Exception($errorMessage);
        }

        return $user;
    }
}
