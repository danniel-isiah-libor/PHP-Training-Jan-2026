<?php

require_once './Profile.php';

class User extends Profile
{
    public function getUser()
    {
        $profile = $this->getProfile();
        $company = $this->getCompany();

        return [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'profile' => $profile,
            'company' => $company
        ];
    }
}
