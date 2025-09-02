<?php

namespace app\model;

use app\database\Connect;

class User extends Model
{
    protected string $table = 'users';

    public function insert(array $data): bool
    {
        try {
            $connect = Connect::connect();
            $prepare = $connect->prepare("INSERT INTO {$this->table} (firstName, lastName, email, avatar) values (:firstName, :lastName, :email, :avatar)");

            return $prepare->execute($data);
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public function hasUser(string $field, mixed $value): bool
    {
        return (bool)$this->where($field, $value);
    }
}