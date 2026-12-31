<?php

namespace App\Enums;

enum AttachmentType: string
{
    case CoverLetter = 'cover_letter';
    case Email = 'email';
    case Other = 'other';
}
