<?php

declare(strict_types=1);

namespace LoginSystem;

/**
 * Pure validation and session helpers used by the login/register pages.
 */
final class AuthValidator
{
    public const MIN_PASSWORD_LENGTH = 8;

    public const ERR_USERNAME_EMPTY = "Please enter a username.";
    public const ERR_USERNAME_CHARS =
        "Username can only contain letters, numbers and symbols like '@', '_', or '-'.";
    public const ERR_EMAIL_EMPTY = "Please enter an email address";
    public const ERR_EMAIL_INVALID = "Please enter a valid email address.";
    public const ERR_PASSWORD_EMPTY = "Please enter a password.";
    public const ERR_PASSWORD_SHORT = "Password must contain at least 8 or more characters.";
    public const ERR_LOGIN_EMPTY = "Please enter your username or an email id.";
    public const ERR_LOGIN_PASSWORD_EMPTY = "Please enter your password.";

    /**
     * @return array{value: string, error: string}
     */
    public static function validateUsername(?string $input): array
    {
        $username = trim((string) $input);
        if ($username === '' || $username === '0') {
            return ['value' => '', 'error' => self::ERR_USERNAME_EMPTY];
        }
        if (!ctype_alnum(str_replace(["@", "-", "_"], "", $username))) {
            return ['value' => $username, 'error' => self::ERR_USERNAME_CHARS];
        }
        return ['value' => $username, 'error' => ''];
    }

    /**
     * @return array{value: string, error: string}
     */
    public static function validateEmail(?string $input): array
    {
        $raw = (string) $input;
        $trimmed = trim($raw);
        if ($trimmed === '' || $trimmed === '0') {
            return ['value' => '', 'error' => self::ERR_EMAIL_EMPTY];
        }
        $email = (string) filter_var($raw, FILTER_SANITIZE_EMAIL);
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return ['value' => $email, 'error' => self::ERR_EMAIL_INVALID];
        }
        return ['value' => $email, 'error' => ''];
    }

    /**
     * @return array{value: string, error: string}
     */
    public static function validatePassword(?string $input): array
    {
        $password = trim((string) $input);
        if ($password === '' || $password === '0') {
            return ['value' => '', 'error' => self::ERR_PASSWORD_EMPTY];
        }
        if (strlen($password) < self::MIN_PASSWORD_LENGTH) {
            return ['value' => $password, 'error' => self::ERR_PASSWORD_SHORT];
        }
        return ['value' => $password, 'error' => ''];
    }

    /**
     * @return array{user_login: string, user_password: string,
     *               user_login_err: string, user_password_err: string}
     */
    public static function validateLoginInput(?string $userLogin, ?string $userPassword): array
    {
        $login = trim((string) $userLogin);
        $password = trim((string) $userPassword);
        $loginEmpty = $login === '' || $login === '0';
        $passwordEmpty = $password === '' || $password === '0';

        return [
            'user_login' => $loginEmpty ? '' : $login,
            'user_password' => $passwordEmpty ? '' : $password,
            'user_login_err' => $loginEmpty ? self::ERR_LOGIN_EMPTY : '',
            'user_password_err' => $passwordEmpty ? self::ERR_LOGIN_PASSWORD_EMPTY : '',
        ];
    }

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * @param array<array-key, mixed> $session
     */
    public static function isLoggedIn(array $session): bool
    {
        return isset($session["loggedin"]) && $session["loggedin"] === true;
    }
}
