<?php

namespace App\Enums;

enum ApplicationEventType: string
{
    case Submission = 'submission';
    case Reply = 'reply';
    case FollowUp = 'follow_up';
    case Email = 'email';
    case Offer = 'offer';
    case Rejection = 'rejection';
    case Note = 'note';
}
