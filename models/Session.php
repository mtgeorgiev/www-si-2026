<?php

namespace models;

class Session {

    public static function isLoggedIn(): bool {
        return isset($_SESSION['user_id']);
    }

    public static function storeUserInSession(string $userId): void {
        $_SESSION['user_id'] = $userId;
    }

    public static function getCurrentUserId(): ?string {
        return $_SESSION['user_id'] ?? null;
    }

    public static function closeSession(): void {
        unset($_SESSION['user_id']);
    }
}
