<?php namespace App;
enum Status:string {case Review='moderation';case Live='published';case Rejected='declined';
function label(){return match($this){self::Review=>'На проверке',self::Live=>'Опубликовано',self::Rejected=>'Отклонено'};}
function next(){return match($this){self::Review=>[self::Live,self::Rejected],self::Live=>[self::Rejected],self::Rejected=>[]};}}
