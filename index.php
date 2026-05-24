<?php


// CLASSE BASE (padre): contiene solo il continente
class Continent
{
    public $nameContinent;

    public function __construct($continent)
    {
        // $this indica "l'oggetto che sto costruendo"
        $this->nameContinent = $continent;
    }
}

//il paese
class Country extends Continent
{
    public $nameCountry;

    public function __construct($continent, $country)
    {
        // richiama il costruttore per inizializzare
        parent::__construct($continent);
        $this->nameCountry = $country;
    }
}

// la regione
class Region extends Country
{
    public $nameRegion;

    public function __construct($continent, $country, $region)
    {
        parent::__construct($continent, $country);
        $this->nameRegion = $region;
    }
}

//la provincia
class Province extends Region
{
    public $nameProvince;

    public function __construct($continent, $country, $region, $province)
    {
        parent::__construct($continent, $country, $region);
        $this->nameProvince = $province;
    }
}

// la città
class City extends Province
{
    public $nameCity;

    public function __construct($continent, $country, $region, $province, $city)
    {
        parent::__construct($continent, $country, $region, $province);
        $this->nameCity = $city;
    }
}

//Strada
class Street extends City
{
    public $nameStreet;


    public function __construct($continent, $country, $region, $province, $city, $street) {


        parent::__construct($continent, $country, $region, $province, $city);
        $this->nameStreet = $street;
    }

    // Metodo richiesto: stampa la frase completa
    public function getMyCurrentLocation(){

        echo "Mi trovo in "
            . $this->nameContinent . ", "
            . $this->nameCountry . ", "
            . $this->nameRegion . ", "
            . $this->nameProvince . ", "
            . $this->nameCity . ", "
            . $this->nameStreet;
    }
}

//  ISTANZA     Oggetto
// new -> crea l'oggetto e passa tutti i dati al costruttore
$myLocation = new Street(
    "Europa",
    "Italia",
    "Puglia",
    "Ba",
    "Bari",
    "Strada San Giorgio Martire 2D"
);

// CHIAMATA METODO (stampa output)
$myLocation->getMyCurrentLocation();