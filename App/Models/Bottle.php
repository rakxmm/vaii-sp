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
    // Rating and category are set separately in the controller: an empty rating means "not rated" (NULL)
    // and the category must be checked against the DB. The owner (userId) is never taken from the form.
    protected static ?array $fillable = ['name', 'producer', 'country', 'vintage', 'quantity', 'location'];

    public ?int $id = null;
    public ?int $userId = null;
    public ?string $name = null;
    public ?string $producer = null;
    public ?int $categoryId = null;
    public ?string $country = null;
    public ?int $vintage = null;
    public ?int $quantity = null;
    public ?string $location = null;
    public ?int $rating = null;
    // File name of the uploaded photo in public/uploads, null when the bottle has no photo
    public ?string $photo = null;

    public function getCategory(): ?Category
    {
        return $this->getOneRelated(Category::class);
    }
}
