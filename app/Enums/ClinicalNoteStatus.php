<?php

namespace App\Enums;

enum ClinicalNoteStatus: string
{
    case Draft = 'draft';
    case Signed = 'signed';
    case Amended = 'amended';
    case Cancelled = 'cancelled';
}
