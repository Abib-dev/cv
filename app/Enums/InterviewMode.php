<?php

namespace App\Enums;

enum InterviewMode: string
{
    case InPerson = 'in_person';
    case Video = 'video';
    case Phone = 'phone';
    case Online = 'online';
}
