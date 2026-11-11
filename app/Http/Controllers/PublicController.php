<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;


class PublicController extends Controller{

    public $arr=[
        ['name'=>'Montecarlo','Lunghezza'=>'3.3Km','Tempo'=>'1.10s','Foto'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPKXeAdE40LDpBwh3F6eMoWS2rOXmMoRVrWw&s'],
        ['name'=>'Spa-Francoshamp','Lunghezza'=>'7.2Km','Tempo'=>'1.42s','Foto'=>'https://1000cuorimotori.it/wp-content/uploads/2025/07/spa-francorchamps-e1753257264398.jpeg'],
        ['name'=>'Monza','Lunghezza'=>'5.1Km','Tempo'=>'1.20s','Foto'=>'https://1000cuorimotori.it/wp-content/uploads/2025/09/240831_R16_ITALIA_DP_FG0O6713_337ccae9-9345-4205-bdb4-b8837fc9c26b-scaled-e1756892147409.jpg'],
    ];

    function GetHome(){
        return view('Home');
    }

    function GetArticles(){
        return view('Circuiti',['circuito'=>$this->arr]);
    }

    function GetDetail($name){
    foreach($this->arr as $circuito){
        if($name==$circuito['name']){
           return view('circuitodetail',['circuito'=>$circuito]); 
        }
    }
    }
}