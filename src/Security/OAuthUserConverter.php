<?php

namespace App\Security;

use App\Entity\User;
use League\Bundle\OAuth2ServerBundle\Converter\UserConverterInterface;
use League\Bundle\OAuth2ServerBundle\Entity\User as OAuthUserEntity;
use League\OAuth2\Server\Entities\UserEntityInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class OAuthUserConverter implements UserConverterInterface
{
    /**
     * Converts a Symfony User to a League OAuth2 User Entity.
     * This ensures the Access Token contains the correct User ID.
     *
     * @param UserInterface $user
     * @return UserEntityInterface
     */
    public function toLeague(UserInterface $user): UserEntityInterface
    {
        // Create a new generic UserEntity required by the library
        $userEntity = new OAuthUserEntity();

        // Check if it is our specific User class to access the UUID safely
        if ($user instanceof User) {
            // We cast the UUID object to string
            $userEntity->setIdentifier((string) $user->getId());
        } else {
            // Fallback (e.g. for tests or in-memory users)
            $userEntity->setIdentifier($user->getUserIdentifier());
        }

        return $userEntity;
    }
}
