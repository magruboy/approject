<?php
namespace App\Models;

class User {
    use LoginCredentials;

    public function __construct(string $email, string $pass) {
        $this->email = $email;
        $this->password = $pass;
    }

    public function __toString() : string {
        return $this->email;
    }
}
