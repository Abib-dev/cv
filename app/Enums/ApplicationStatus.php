<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case ToSend = 'to_send';
    case Sent = 'sent';
    case Interviewing = 'interviewing';
    case Offer = 'offer';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Withdrawn = 'withdrawn';
    case NoResponse = 'no_response';
}
