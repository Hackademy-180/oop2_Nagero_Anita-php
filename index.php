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

public_function__construct($continent){

$this->nameContinent = $continent;

}

}
//Classi oggetti attributi e metodi -* + soluzioni riusabili con incapsulamento e poliformismo
//astrazione per oop-> concetto per come uso l'oggetto( implementata su classi derivate o dette d'implementazione; servono all'appunto;);
//tutti gli oggetti dalla classe ne han derivando ,metodi per cui sfruttano le [getter e setter]; 
// metodi e funzioni evitan ad usarli; gerarchia 
// ereditarietà: prop e metodi ereditarietabili anche estendersi funzionalità;
// riuso del codice quindi, 
// metodi e parametri nel poliformismo van a classi astratte le varie interfaccie; 
// principi//  per i dati e processi

class Country extends Continent{
    public $nameCountry;
    public function __construct($continent,$country){
        parent::__construct($continent);
        $this->nameCountry = $country;
    }
}



class Region extends Country