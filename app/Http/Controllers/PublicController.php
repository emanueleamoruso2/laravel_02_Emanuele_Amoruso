<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;


class PublicController extends Controller{
public $persone=[['id'=>1,'nome'=>'Marco','Cognome'=>'Sabbato','Eta'=>23],
['id'=>2,'nome'=>'Luca','Cognome'=>'Pezone','Eta'=>33],
['id'=>3,'nome'=>'Gianmarco','Cognome'=>'Gattuso','Eta'=>43],
];
    function Home(){
    return view('Home');
}
    function GetPeople(){
        return view('AboutUs',['people'=>$this->persone]);
    }

    function Dettaglio($id){
        foreach($this->persone as $persona){
            if($id==$persona['id']){
                return view('Persone.detail',['people'=>$persona]);
            }
        }
    }
}