<?php

declare(strict_types=1);

namespace LoginSystem\Tests\Unit;

use LoginSystem\AuthValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class AuthValidatorTest extends TestCase
{
    /** @return array<string, array{?string}> */
    public static function emptyInputs(): array
    {
        return [
            'null' => [null],
            'empty' => [''],
            'whitespace' => ["   \t\n"],
            'zero string' => ['0'],
        ];
    }

    #[DataProvider('emptyInputs')]
    public function testUsernameRequired(?string $input): void
    {
        $result = AuthValidator::validateUsername($input);
        self::assertSame(AuthValidator::ERR_USERNAME_EMPTY, $result['error']);
        self::assertSame('', $result['value']);
    }

    /** @return array<string, array{string}> */
    public static function validUsernames(): array
    {
        return [
            'alnum' => ['john123'],
            'with symbols' => ['john_doe-1@x'],
        ];
    }

    #[DataProvider('validUsernames')]
    public function testValidUsername(string $input): void
    {
        $result = AuthValidator::validateUsername("  $input  ");
        self::assertSame('', $result['error']);
        self::assertSame($input, $result['value']);
    }

    /** @return array<string, array{string}> */
    public static function invalidUsernames(): array
    {
        return [
            'space inside' => ['john doe'],
            'dot' => ['john.doe'],
            'sql injection' => ["admin' OR '1'='1"],
            'html' => ['<script>'],
            'only symbols' => ['@-_'],
        ];
    }

    #[DataProvider('invalidUsernames')]
    public function testInvalidUsernameCharacters(string $input): void
    {
        self::assertSame(
            AuthValidator::ERR_USERNAME_CHARS,
            AuthValidator::validateUsername($input)['error']
        );
    }

    #[DataProvider('emptyInputs')]
    public function testEmailRequired(?string $input): void
    {
        self::assertSame(AuthValidator::ERR_EMAIL_EMPTY, AuthValidator::validateEmail($input)['error']);
    }

    public function testValidEmail(): void
    {
        $result = AuthValidator::validateEmail('user@example.com');
        self::assertSame('', $result['error']);
        self::assertSame('user@example.com', $result['value']);
    }

    public function testEmailIsSanitized(): void
    {
        $result = AuthValidator::validateEmail(' user()@example.com ');
        self::assertSame('', $result['error']);
        self::assertSame('user@example.com', $result['value']);
    }

    /** @return array<string, array{string}> */
    public static function invalidEmails(): array
    {
        return [
            'no at' => ['userexample.com'],
            'no domain' => ['user@'],
            'double at' => ['user@@example.com'],
        ];
    }

    #[DataProvider('invalidEmails')]
    public function testInvalidEmail(string $input): void
    {
        self::assertSame(AuthValidator::ERR_EMAIL_INVALID, AuthValidator::validateEmail($input)['error']);
    }

    #[DataProvider('emptyInputs')]
    public function testPasswordRequired(?string $input): void
    {
        self::assertSame(AuthValidator::ERR_PASSWORD_EMPTY, AuthValidator::validatePassword($input)['error']);
    }

    public function testPasswordTooShort(): void
    {
        self::assertSame(AuthValidator::ERR_PASSWORD_SHORT, AuthValidator::validatePassword('1234567')['error']);
    }

    public function testPasswordLengthIsMeasuredAfterTrim(): void
    {
        self::assertSame(AuthValidator::ERR_PASSWORD_SHORT, AuthValidator::validatePassword('  1234567  ')['error']);
    }

    public function testPasswordMinimumLengthAccepted(): void
    {
        $result = AuthValidator::validatePassword('12345678');
        self::assertSame('', $result['error']);
        self::assertSame('12345678', $result['value']);
    }

    public function testLoginInputBothEmpty(): void
    {
        $result = AuthValidator::validateLoginInput('', ' ');
        self::assertSame(AuthValidator::ERR_LOGIN_EMPTY, $result['user_login_err']);
        self::assertSame(AuthValidator::ERR_LOGIN_PASSWORD_EMPTY, $result['user_password_err']);
    }

    public function testLoginInputValid(): void
    {
        $result = AuthValidator::validateLoginInput(' john ', ' secret123 ');
        self::assertSame('', $result['user_login_err']);
        self::assertSame('', $result['user_password_err']);
        self::assertSame('john', $result['user_login']);
        self::assertSame('secret123', $result['user_password']);
    }

    public function testLoginInputMissingPasswordOnly(): void
    {
        $result = AuthValidator::validateLoginInput('john@example.com', null);
        self::assertSame('', $result['user_login_err']);
        self::assertSame(AuthValidator::ERR_LOGIN_PASSWORD_EMPTY, $result['user_password_err']);
    }

    public function testHashAndVerifyPassword(): void
    {
        $hash = AuthValidator::hashPassword('secret123');
        self::assertNotSame('secret123', $hash);
        self::assertTrue(AuthValidator::verifyPassword('secret123', $hash));
        self::assertFalse(AuthValidator::verifyPassword('wrong-pass', $hash));
    }

    public function testHashIsSalted(): void
    {
        self::assertNotSame(AuthValidator::hashPassword('secret123'), AuthValidator::hashPassword('secret123'));
    }

    public function testVerifyPasswordAgainstSeedHash(): void
    {
        // Hash format used in registered.sql (bcrypt)
        $hash = password_hash('password', PASSWORD_BCRYPT);
        self::assertTrue(AuthValidator::verifyPassword('password', $hash));
    }

    /** @return array<string, array{array<string, mixed>, bool}> */
    public static function sessions(): array
    {
        return [
            'empty session' => [[], false],
            'logged in' => [['loggedin' => true], true],
            'false flag' => [['loggedin' => false], false],
            'truthy string is rejected' => [['loggedin' => '1'], false],
            'truthy int is rejected' => [['loggedin' => 1], false],
        ];
    }

    /** @param array<string, mixed> $session */
    #[DataProvider('sessions')]
    public function testIsLoggedIn(array $session, bool $expected): void
    {
        self::assertSame($expected, AuthValidator::isLoggedIn($session));
    }
}
