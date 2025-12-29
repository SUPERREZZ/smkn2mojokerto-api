<?php

namespace App\Enums;

enum Role: string
{
    case ADMIN     = 'admin';
    case STAFF     = 'staff';
    case GURU      = 'guru';
    case ORANG_TUA = 'orang_tua';
}