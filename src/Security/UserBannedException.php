<?php

namespace App\Security;

use Symfony\Component\Security\Core\Exception\AuthenticationException;

class UserBannedException extends AuthenticationException
{
    public function __construct(private string $reason)
    {
        parent::__construct('User is banned');
    }

    public function getReason(): string
    {
        return $this->reason;
    }
}
