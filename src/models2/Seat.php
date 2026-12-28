<?php
namespace App\Models2;

use InvalidArgumentException;

class Seat {
    public string $num;
    public string $row;
    public bool $reserved;

    public int $price;

    public function __construct(string $loc, int $price)
    {
        if(!str_contains($loc, ":")) throw new InvalidArgumentException("Wrong seat location format");
        $this->num = $loc;
        $this->row = explode(":", $loc)[0];
        $this->price = $price;
    }
}