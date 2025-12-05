<?php

namespace App\Helpers;

class Session {
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            // Secure session params
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            // ini_set('session.cookie_secure', 1); // Enable if HTTPS is set up
            
            session_start();
        }
    }

    public static function set($key, $value) {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null) {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function forget($key) {
        self::start();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    public static function destroy() {
        self::start();
        session_destroy();
        $_SESSION = [];
    }
    
    // Flash messages (read once then delete)
    public static function flash($key, $value) {
        self::set('flash_' . $key, $value);
    }

    public static function getFlash($key) {
        $value = self::get('flash_' . $key);
        self::forget('flash_' . $key);
        return $value;
    }
    
    public static function has($key) {
        self::start();
        return isset($_SESSION[$key]);
    }
}
