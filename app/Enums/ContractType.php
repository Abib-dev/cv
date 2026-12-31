<?php

namespace App\Enums;

enum ContractType: string
{
    case Apprenticeship = 'apprenticeship';
    case Internship = 'internship';
    case FixedTerm = 'fixed_term';
    case Permanent = 'permanent';
    case Temporary = 'temporary';
    case Other = 'other';
}
