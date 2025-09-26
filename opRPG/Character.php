<?php

class Character
{
    public function __construct(
        public string $name, public string $role)
    {

    }
    public function displayInfo()
    {
        return $this->name . " " . $this->role;
    }
    public function getName()
    {
        return ucfirst($this->name);
    }

    public function getRole()
    {
        return ucfirst($this->role);
    }
}









