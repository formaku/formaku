<?php

namespace Formaku\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Offer extends Model
{
    protected $table = 'formaku_offers';

    protected $guarded = [];

    protected $attributes = ['version' => 1];

    protected $casts = ['version' => 'integer', 'draft' => 'array'];

    public function record(): BelongsTo
    {
        return $this->belongsTo(Record::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(OfferVersion::class);
    }

    public function currentVersion(): BelongsTo
    {
        return $this->belongsTo(OfferVersion::class, 'current_version_id');
    }
}
