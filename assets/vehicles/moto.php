<?php

class Moto extends Vehicle {

    private ?string $guidon = null;
    private ?string $comodo = null;
    
    public function __construct(string $brand, int $maxSpeed, string $color, string $type, string $guidon, string $comodo)
    {
        parent::__construct($brand, $maxSpeed, $color, $type);
        $this->guidon = $guidon;
        $this->comodo = $comodo;
    }

    public function getGuidon()
    {
        return $this->guidon;
    }
    
    public function getComodo()
    {
        return $this->comodo;
    }

    public function setGuidon($guidon)
    {
        $this->guidon = $guidon;

        return $this;
    }

    public function setComodo($comodo)
    {
        $this->comodo = $comodo;

        return $this;
    }
    
    public function getDescription()
    {
        return parent::getDescription() . " elle a un guidon " . $this->guidon . " et un comodo " . $this->comodo . " <br> ";
    }
}

$firstMoto = new Moto("Honda", 200, "red", "moto", "long", "large");
$secondMoto = new Moto("Yamaha", 290, "black", "moto", "short", "small");
$thirdMoto = new Moto("Suzuki", 280, "white", "moto", "medium", "medium");
$fourthMoto = new Moto("Kawasaki", 220, "grey", "moto", "long", "large");
$fifthMoto = new Moto("Ducati", 230, "blue", "moto", "short", "small");
$sixthMoto = new Moto("Harley-Davidson", 240, "green", "moto", "medium", "medium");

echo "<br><strong>Description des motos :</strong><br>";
echo $firstMoto->getDescription();
echo $secondMoto->getDescription();
echo $thirdMoto->getDescription();
echo $fourthMoto->getDescription();