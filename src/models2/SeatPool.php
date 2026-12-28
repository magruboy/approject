<?php
namespace App\Models2;

use RuntimeException;

class SeatPool {
    /**
     * # Seat internal storage
     * 
     * - holds seats
     * - ordered by number
     * 
     * @var array<string,Seat> $seats
     */
    private array $seats;


    public function __construct(array $seatList = [])
    {
        $this->seats = $seatList;
    }

    public function reserve(string $seat): Seat {
        $s = $this->seats[$seat];
        if($s->reserved) throw new RuntimeException("Seat already reserved");
        $s->reserved = true;
        return $s;
    }
}