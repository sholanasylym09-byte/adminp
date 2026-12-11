<?php namespace App;
enum Tariff:string {case Color='highlight';case Top='top';case Vip='vip';
function plan(){return config('plans.'.$this->value);}}
