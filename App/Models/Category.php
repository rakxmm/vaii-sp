<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Category
 * A drink category (table `categories`, category 1:N bottles).
 *
 * @package App\Models
 */
class Category extends Model
{
    protected static ?array $fillable = ['name', 'description'];

    public ?int $id = null;
    public ?string $name = null;
    public ?string $description = null;
}
