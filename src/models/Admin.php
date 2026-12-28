<?php

namespace App\Models;

class Admin extends User {
    public array $roles = ['ROLE_ADMIN'];

    public function __construct(string $email, string $pass, array $roles) {
        parent::__construct($email, $pass);
        $this->roles = $roles;
    }
}