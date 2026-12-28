<?php
namespace App\Models; // ldle slozky



class Client extends User {
    // promenne tridy (members)
    public string $name;
    public string $surname;
    public \DateTime $bdate;

    public function __toString() : string {
        return parent::__toString() . ": $this->name $this->surname";
    }

    // constructor
    public function __construct(string $fullName, string $email, string $pass, \DateTime $bd = null) {
        parent::__construct($email, $pass);
        [$this->name, $this->surname] = explode(" ", $fullName);
        $this->bdate = $bd;
    }

    // funkce tridy (methods)

    public function reserve(int $seat, object $reg): object {
        return $reg->reserve($seat);
    }
}

