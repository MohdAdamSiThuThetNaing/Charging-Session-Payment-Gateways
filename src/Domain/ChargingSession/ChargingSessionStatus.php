<?php

namespace Eosvolt\Domain\ChargingSession;

enum ChargingSessionStatus: string
{
    case CHARGING;
    case FINISHED;
    case FAILED = 'FAILED'; // if fail 
}