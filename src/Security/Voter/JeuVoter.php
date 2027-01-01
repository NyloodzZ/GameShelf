<?php

namespace App\Security\Voter;

use App\Entity\Jeu;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

final class JeuVoter extends Voter
{
    public const IS_CREATOR = 'jeu.is_creator';

    // Ce Voter ne répond que pour cette question, posée à propos d'un jeu
    protected function supports(string $attribute, mixed $subject): bool
    {
        return $attribute === self::IS_CREATOR && $subject instanceof Jeu;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        if (!$user instanceof UserInterface) {
            $vote?->addReason('Il faut être connecté.');

            return false;
        }

        return $subject->getCreatedBy() === $user;
    }
}
