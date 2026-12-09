<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Note
 * A tasting note written about one bottle (table `notes`, bottle 1:N notes).
 *
 * @package App\Models
 */
class Note extends Model
{
    // The bottle (bottleId) is set separately in the controller, because it must be checked against the DB
    protected static ?array $fillable = ['date', 'taste', 'food'];

    public ?int $id = null;
    public ?int $bottleId = null;
    public ?string $date = null;
    public ?string $taste = null;
    public ?string $food = null;

    public function getBottle(): ?Bottle
    {
        return $this->getOneRelated(Bottle::class);
    }
}
