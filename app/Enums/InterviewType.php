<?php

namespace App\Enums;

enum InterviewType: string
{
    case Phone = 'phone';
    case Hr = 'hr';
    case TechnicalTest = 'technical_test';
    case Manager = 'manager';
    case Final = 'final';
    case Other = 'other';
}
