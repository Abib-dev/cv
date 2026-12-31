<?php

namespace App\Enums;

enum CompanyContactChannelType: string
{
    case Email = 'email';
    case Phone = 'phone';
    case Website = 'website';
    case Other = 'other';
}
