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
    protected static ?array $fillable = ['bottleId', 'date', 'taste', 'food'];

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
