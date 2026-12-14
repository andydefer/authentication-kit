<?php

declare(strict_types=1);

namespace AndyDefer\AuthenticationKit\Mail\Contracts\Repositories;

use AndyDefer\AuthenticationKit\Enums\ErrorType;

/**
 * Interface for authentication log repository.
 *
 * Provides methods for logging authentication events including
 * registration, login, logout, email updates, and two-factor
 * authentication flows.
 */
interface LogRepositoryInterface
{
    /**
     * Log a successful registration event.
     *
     * @param  int|string  $authId  The ID of the authenticated user/entity
     * @param  string  $modelClass  The class name of the authenticatable model
     * @param  bool  $withToken  Whether a token was generated during registration
     */
    public function logRegistrationSuccess(
        int|string $authId,
        string $modelClass,
        bool $withToken,
    ): void;

    /**
     * Log a failed registration event.
     *
     * @param  string  $modelClass  The class name of the authenticatable model
     * @param  string  $error  The error message
     * @param  ErrorType  $errorType  The type of error that occurred
     */
    public function logRegistrationFailure(
        string $modelClass,
        string $error,
        ErrorType $errorType,
    ): void;

    /**
     * Log a successful login event.
     *
     * @param  int|string  $authId  The ID of the authenticated user/entity
     * @param  string  $modelClass  The class name of the authenticatable model
     * @param  string  $email  The email used for login
     */
    public function loginSuccess(
        int|string $authId,
        string $modelClass,
        string $email,
    ): void;

    /**
     * Log a failed login event.
     *
     * @param  string  $modelClass  The class name of the authenticatable model
     * @param  string  $email  The email used for login attempt
     * @param  string  $error  The error message
     * @param  ErrorType  $errorType  The type of error that occurred
     */
    public function loginFailure(
        string $modelClass,
        string $email,
        string $error,
        ErrorType $errorType,
    ): void;

    /**
     * Log a successful logout event.
     *
     * @param  int|string  $authId  The ID of the authenticated user/entity
     * @param  string  $modelClass  The class name of the authenticatable model
     * @param  string  $email  The email of the user who logged out
     */
    public function logoutSuccess(
        int|string $authId,
        string $modelClass,
        string $email,
    ): void;

    /**
     * Log a failed logout event.
     *
     * @param  string  $modelClass  The class name of the authenticatable model
     * @param  string  $email  The email of the user who attempted to logout
     * @param  string  $error  The error message
     * @param  ErrorType  $errorType  The type of error that occurred
     */
    public function logoutFailure(
        string $modelClass,
        string $email,
        string $error,
        ErrorType $errorType,
    ): void;

    /**
     * Log a successful password reset link sent event.
     *
     * @param  string  $email  The email address where the reset link was sent
     * @param  bool  $success  Whether the reset link was sent successfully
     * @param  string|null  $error  The error message if failed
     * @param  ErrorType|null  $errorType  The type of error if failed
     */
    public function logPasswordResetLinkSent(
        string $email,
        bool $success,
        ?string $error = null,
        ?ErrorType $errorType = null,
    ): void;

    /**
     * Log a successful password reset event.
     *
     * @param  string  $email  The email address whose password was reset
     */
    public function logPasswordResetSuccess(
        string $email,
    ): void;

    /**
     * Log a failed password reset event.
     *
     * @param  string  $email  The email address that failed to reset password
     * @param  string  $error  The error message
     * @param  ErrorType  $errorType  The type of error that occurred
     */
    public function logPasswordResetFailure(
        string $email,
        string $error,
        ErrorType $errorType,
    ): void;

    /**
     * Log a successful email verification event.
     *
     * @param  string  $email  The email address verified
     * @param  string  $modelClass  The class name of the authenticatable model
     * @param  bool  $alreadyVerified  Whether the email was already verified
     */
    public function logVerificationSuccess(
        string $email,
        string $modelClass,
        bool $alreadyVerified = false,
    ): void;

    /**
     * Log a failed email verification event.
     *
     * @param  string  $email  The email address that failed verification
     * @param  string  $modelClass  The class name of the authenticatable model
     * @param  string  $error  The error message
     * @param  ErrorType  $errorType  The type of error that occurred
     */
    public function logVerificationFailure(
        string $email,
        string $modelClass,
        string $error,
        ErrorType $errorType,
    ): void;

    /**
     * Log a successful email update event.
     *
     * @param  int|string  $authId  The ID of the authenticated user/entity
     * @param  string  $modelClass  The class name of the authenticatable model
     * @param  string  $newEmail  The new email address
     */
    public function logEmailUpdateSuccess(
        int|string $authId,
        string $modelClass,
        string $newEmail,
    ): void;

    /**
     * Log a failed email update event.
     *
     * @param  int|string  $authId  The ID of the authenticated user/entity
     * @param  string  $modelClass  The class name of the authenticatable model
     * @param  string  $error  The error message
     * @param  ErrorType  $errorType  The type of error that occurred
     */
    public function logEmailUpdateFailure(
        int|string $authId,
        string $modelClass,
        string $error,
        ErrorType $errorType,
    ): void;

    /**
     * Log a two-factor OTP sent event.
     *
     * @param  int|string  $authId  The ID of the authenticated user/entity
     * @param  string  $modelClass  The class name of the authenticatable model
     * @param  string  $purpose  The sensitive action purpose that required 2FA
     * @param  bool  $success  Whether the OTP was sent successfully
     */
    public function logTwoFactorSent(
        int|string $authId,
        string $modelClass,
        string $purpose,
        bool $success,
    ): void;

    /**
     * Log a two-factor OTP verified event.
     *
     * @param  int|string  $authId  The ID of the authenticated user/entity
     * @param  string  $modelClass  The class name of the authenticatable model
     * @param  string  $purpose  The sensitive action purpose that required 2FA
     * @param  bool  $success  Whether the OTP was verified successfully
     */
    public function logTwoFactorVerified(
        int|string $authId,
        string $modelClass,
        string $purpose,
        bool $success,
    ): void;
}
