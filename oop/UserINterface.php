<?php

namespace oop;

interface UserInterface // extends ProfileInterface, CompanyInterface
{
    /**
     * Returns user data including profile and company information.
     * 
     * @return array
     */
    public function getUser();

    /**
     * Returns authentication status and role.
     * 
     * @return array
     */
    static public function getAuth();

    /**
     * Returns profile information.
     * 
     * @return array
     */
    public function getProfile();
}
