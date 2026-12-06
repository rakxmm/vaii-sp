<?php

namespace App\Models;

use Framework\Core\IIdentity;
use Framework\Core\Model;

/**
 * Class User
 * A registered user (table `users`). Logged-in user is stored in the session as this object.
 *
 * @package App\Models
 */
class User extends Model implements IIdentity
{
    public ?int $id = null;
    public ?string $username = null;
    public ?string $password = null;
    public ?string $role = 'user';

    public function getName(): string
    {
        return $this->username;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
