<?php


class Vehicle {

    protected ?string $type = null;
    private ?string $brand = null;
    private ?int $maxSpeed = null;
    private ?string $color = null;

    public function __construct(string $brand, int $maxSpeed, string $color, string $type)
    {
        $this->brand = $brand;
        $this->maxSpeed = $maxSpeed;
        $this->color = $color;
        $this->type = $type;
    }

    /**
     * Get the value of brand
     */ 
    public function getBrand()
    {
        return $this->brand;
    }

    /**
     * Set the value of brand
     *
     * @return  self
     */ 
    public function setBrand($brand)
    {
        $this->brand = $brand;

        return $this;
    }

    /**
     * Get the value of maxSpeed
     */ 
    public function getMaxSpeed()
    {
        return $this->maxSpeed;
    }

    /**
     * Set the value of maxSpeed
     *
     * @return  self
     */ 
    public function setMaxSpeed($maxSpeed)
    {
        $this->maxSpeed = $maxSpeed;

        return $this;
    }

    /**
     * Get the value of color
     */ 
    public function getColor()
    {
        return $this->color;
    }

    /**
     * Set the value of color
     *
     * @return  self
     */ 
    public function setColor($color)
    {
        $this->color = $color;

        return $this;
    }

    public function Advance()
    {
        return "La " . $this->brand . " " . $this->color . " avance <br> ";
    }

    public function Stop()
    {
        return "La " . $this->brand . " " . $this->color . " est à l'arrêt <br> ";
    }

    public function getDescription()
    {
        return '- Cette ' . $this->type . " est une " . $this->brand . " et va à " . $this->maxSpeed .
        ' km/h max et porte la couleur ' . $this->color . ' <br> ';
    }
}


$firstVehicle = new Vehicle("Tesla", 250, "red", "voiture");
$secondVehicle = new Vehicle("BMW", 240, "black", "voiture");
$thirdVehicle = new Vehicle("Mercedes", 260, "white", "voiture");
$fourthVehicle = new Vehicle("Audi", 230, "grey", "voiture");
$fifthVehicle = new Vehicle("Peugeot", 200, "blue", "voiture");
$sixthVehicle = new Vehicle("Renault", 190, "green", "voiture");

echo "<br><strong>Description des véhicules :</strong><br>";
echo $firstVehicle->getDescription();
echo $secondVehicle->getDescription();
echo $thirdVehicle->getDescription();
echo $fourthVehicle->getDescription();
echo $sixthVehicle->getDescription();

echo "<br><strong>Actions des véhicules :</strong><br>";
echo $firstVehicle->Advance();
echo $firstVehicle->Stop();
echo $secondVehicle->Advance();
echo $thirdVehicle->Stop();