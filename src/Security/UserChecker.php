<?php

namespace App\Security;

use App\Entity\User;
use App\Repository\FlagRepository;
use App\Security\UserBannedException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserCheckerInterface;

class UserChecker implements UserCheckerInterface
{
    public function __construct(
        private FlagRepository $flagRepository
    ) {}

    public function checkPreAuth(UserInterface $user): void {}

    public function checkPostAuth(UserInterface $user): void
    {
        if (!$user instanceof User) {
            return;
        }

        $allFlags = [];
        $flagTypes = [1, 2, 3, 4];

        foreach ($flagTypes as $typeId) {
            $result = $this->flagRepository->findActiveUserTypeFlag($user, $typeId);
            if (!empty($result)) {
                $allFlags = array_merge($allFlags, $result);
            }
        }

        if (!empty($allFlags)) {
            $reasons = array_map(fn($flag) => $flag->getReason(), $allFlags);
            throw new UserBannedException(implode(', ', $reasons));
        }
    }
}
