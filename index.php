<?php

// Selfwork PHP OOP 2
// Utilizza i principi di OOP ed Ereditarieta' per creare una struttura a classi come la seguente:
// +-|Continent
// +-----------|Country
// +--------------------|Region
// +---------------------------|Province
// +------------------------------------|City
// +------------------------------------------|Street

// Ogni classe avra' un attributo public del tipo:
// $nameContinent:
// $nameCountry;
// $nameRegion;
// $nameProvince;
// $nameCity;
// $nameStreet;

// La prima classe genitore avra' la seguente struttura:
// class Continent
// {
//   public $nameContinent;
  
//   public function __construct($continent)
//   {
//     $this->nameContinent = $continent;
//   }
  
// }

// Istanzia un nuovo oggetto $myLocation, per poi richiamare un metodo chiamato getMyCurrentLocation() che stampi a schermo la seguente frase: “Mi trovo in Europa, Italia, Puglia, Ba, Bari, Strada San Giorgio Martire 2D“


class Continent
{

public $nameContinent;

public function __construct($continent){

$this->nameContinent = $continent;

}

}

//PHP l’ereditarietà si fa con extends e per richiamare il costruttore del padre si usa parent::__construct
//Classi oggetti attributi e metodi -* + soluzioni riusabili con incapsulamento e poliformismo
//astrazione per oop-> concetto per come uso l'oggetto( implementata su classi derivate o dette d'implementazione; servono all'appunto;);
//tutti gli oggetti dalla classe ne han derivando ,metodi per cui sfruttano le [getter e setter]; 
// metodi e funzioni evitan ad usarli; gerarchia 
// ereditarietà: prop e metodi ereditarietabili anche estendersi funzionalità;
// riuso del codice quindi, 
// metodi e parametri nel poliformismo van a classi astratte le varie interfaccie; 
// principi//  per i dati e processi
// ARGOMENTO: classi figlie, ereditarieta' e richiamo del costruttore padre


//per paese;


//COUNTRY CLASSE FIGLIA DI CONTINENT
class Country extends Continent{
    public $nameCountry;
    public function __construct($continent,$country){
          // Qui richiamo il costruttore della classe
    parent::__construct($continent);
     // Qui salvo il valore della classe
            $this->nameCountry = $country;
    }
}

//per regione;

class Region extends Country{

public $nameProvincie;
public function __construct($continent, $country, $region, $provice){
    

parent::__construct($continent,$country,$region);

$this->nameProvince= province;

}
}

//Citta'

class City extends Province{
public $nameCity;
public function __construct($continent,$country,$region,$province,$city,$street){
    parent:: __construct($continent,$country,$region,$province);
    $this->nameCity = $city;
}
}



//Ultima classe di Strada definibile x funzione

class Street extends City{

public $nameStreet;
//accesso da qualunque punto con public / modifica accetto agli attributi d'oggetto; inserisco il costruttore x i param.formali;ogni creo->nuovo->come un'incrementatore;d'oggetto
public function __construct($continent, $country,$region,$city,$street){

parent:: __construct($continent,$country,$region,$provice,$city,$street);

//x assegnazioni uso $this_istanze 
$this->nameStreet = $street;
}


//METODO AGGIUNGERE DA TRACCIA

public function getMyCurrentLocation(){


//stampo stringa con i param. formali;
echo "Mi trovo in "
   . $this->nameContinent . ", "
            . $this->nameCountry . ", "
            . $this->nameRegion . ", "
            . $this->nameProvince . ", "
            . $this->nameCity . ", "
            . $this->nameStreet;


}
}

//ISTANZA

$myLocation = newStreet( "Europa" , "Italia", "Puglia", "Ba", "Bari", "Strada San Giorgio Martire 2D" );

//CHIAMATA METODO

    $myLocation->getMyCurrentLocation();

