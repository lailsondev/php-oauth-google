<?php

namespace app\model;

use app\database\Connect;
use stdClass;

abstract class Model
{
    protected string $table;

    public function where(string $field, mixed $value): stdClass|null|false
    {
        try {
            $connect = Connect::connect();
            $prepare = $connect->prepare("SELECT * FROM $this->table WHERE $field = :value");
            $prepare->execute([
                ':value' => $value
            ]);

            $result = $prepare->fetchObject();

            return $result !== false ? $result : null;
        } catch (\Throwable $th) {
            error_log($th->getMessage());
            return false;
        }
    }
}