<?php
class User extends Model
{
    protected string $table = 'users';
    protected array $fillable = ['name', 'email', 'password', 'role', 'avatar', 'is_active', 'last_login'];

    public function findByEmail(string $email): array|false
    {
        return Database::fetch("SELECT * FROM users WHERE email = :email AND is_active = 1 LIMIT 1", ['email' => $email]);
    }

    public function updateLastLogin(int $id): void
    {
        Database::execute("UPDATE users SET last_login = :now WHERE id = :id", ['now' => date('Y-m-d H:i:s'), 'id' => $id]);
    }
}
