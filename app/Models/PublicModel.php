<?php

namespace App\Models;

use App\Models\Concerns\HasPublicIdentifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

abstract class PublicModel extends Model
{
    use HasFactory, HasPublicIdentifier;

    protected $hidden = ['id'];
}
