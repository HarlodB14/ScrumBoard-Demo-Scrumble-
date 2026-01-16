<?php

namespace App\Enums;

enum Status: string
{
    //
    case TODO = 'TODO';
    case DOING = 'DOING';
    case DONE = 'DONE';
    case ONHOLD = 'ONHOLD';

}
