<?php

namespace oop;

interface UserInterface
{
  public function getUser();

  static public function getAuth();

  public function getProfile();
}
