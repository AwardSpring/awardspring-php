<?php

namespace Awardspring\Types;

enum DonorDetailV1GivingStatus: string
{
    case Recurring = "Recurring";
    case New_ = "New";
    case Lapsed = "Lapsed";
}
