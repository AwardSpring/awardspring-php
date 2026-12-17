<?php

namespace Awardspring\Types;

enum DonorV1GivingStatus: string
{
    case Recurring = "Recurring";
    case New_ = "New";
    case Lapsed = "Lapsed";
}
