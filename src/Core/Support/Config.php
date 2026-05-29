<?php

namespace Core\Support;

final class Config
{
    public static function database(): array
    {
        return [
            'connection' => Env::get("DB_CONNECTION"),
            'host' => Env::get("DB_HOST"),
            'port' => Env::get("DB_PORT"),
            'dbname' => Env::get("DB_DATABASE"),
            'username' => Env::get("DB_USERNAME"),
            'password' => Env::get("DB_PASSWORD"),
            'charset' => Env::get("DB_CHARSET"),
        ];
    }
}