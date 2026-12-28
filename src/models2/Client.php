<?php
namespace App\Models2;

class Client {
    public string $id;
    public string $name;
    public string $surname;
    public string $tel;

    public string $email;
    private string $pass;


    public function __construct(string $id, string $email, string $pass, string $fullName = "", string $tel = "") {
        $this->id = $id;
        $this->email = $email;
        $this->$pass = $pass;

        [$this->name, $this->surname] = explode(" ", $fullName ?? "anon anon");

        $this->tel = $tel;
    }

    public function reserveSeat(string $seat, SeatPool $seats): Seat {
        return $seats->reserve($seat);
    }

}


$pepa = new Client("abcd", "pepa@pepa.pepa", "pepapass", "Pepa Kliment");

$seats = new SeatPool([
    "12:A" => new Seat("12:A", 120000)
]);

$pepa->reserveSeat($_POST["seat"], $seats);
