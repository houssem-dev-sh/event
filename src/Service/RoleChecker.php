<?php

namespace App\Service;

use Symfony\Bundle\SecurityBundle\Security;
use App\Entity\User;

class RoleChecker
{
    public function __construct(private Security $security) {}
    public function getUser(): ?User
    {
        $user = $this->security->getUser();

        return $user instanceof User ? $user : null;
    }
    public function isAdmin(): bool
    {
        return $this->hasRole('ADMIN');
    }

     public function hasRole(string $roleName): bool
    {
        $user = $this->getUser();

        if (!$user) {
            return false;
        }

        return $user->getRole()->getName() === $roleName;
    }
}
