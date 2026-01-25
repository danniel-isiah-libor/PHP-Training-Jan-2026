
<?php

namespace oop;

trait UserTrait
{
    /**
     * Returns authentication status and role.
     * 
     * @return array
     */
    static public function getAuth()
    {
        return [
            'status' => 'authenticated',
            'role' => 'user'
        ];
    }
}
