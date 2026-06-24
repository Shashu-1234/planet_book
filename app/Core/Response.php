<?php

namespace App\Core;

final class Response
{
    public static function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    public static function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = [['type' => $type, 'message' => $message]];
    }
}
