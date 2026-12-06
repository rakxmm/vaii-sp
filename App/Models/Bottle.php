<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Bottle
 * A bottle in the user's collection (table `bottles`).
 *
 * @package App\Models
 */
class Bottle extends Model
{
    public const CATEGORIES = ['Červené víno', 'Biele víno', 'Ružové víno', 'Whisky', 'Rum', 'Ostatné'];

    // Rating is set separately in the controller, because an empty value means "not rated" (NULL).
    // The owner (userId) is never taken from the form.
    protected static ?array $fillable = ['name', 'producer', 'category', 'country', 'vintage', 'quantity', 'location'];

    public ?int $id = null;
    public ?int $userId = null;
    public ?string $name = null;
    public ?string $producer = null;
    public ?string $category = null;
    public ?string $country = null;
    public ?int $vintage = null;
    public ?int $quantity = null;
    public ?string $location = null;
    public ?int $rating = null;
}
