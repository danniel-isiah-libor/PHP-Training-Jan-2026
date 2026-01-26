<?php

namespace oop;

require_once __DIR__ . '/Profile.php';
require_once __DIR__ . '/UserInterface.php';
require_once __DIR__ . '/UserTrait.php';

use oop\UserInterface;
use oop\Profile;
use oop\UserTrait;

class User extends Profile implements UserInterface
{
    use UserTrait;

    const USER_ROLE = 'user';

    /**
     *  Returns user data including profile and company information.
     * 
     * @return array
     */
    public function getUser()
    {
        $profile = $this->getProfile();
        $company = $this->getCompany();

        $auth = self::getAuth();

        return [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'profile' => $profile,
            'company' => $company,
            'auth' => $auth
        ];
    }

    static public function getAuth()
    {
        // overriding trait method
    }

    /**
     * Returns profile information.
     * 
     * @return array
     */
    public function getProfile()
    {
        return [
            'address' => '456 Elm St',
            'phone' => '555-5678'
        ];
    }
}
