<?php

namespace Formaku\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OfferVersion extends Model
{
    use AppendOnly;

    public $timestamps = false;

    protected $table = 'formaku_offer_versions';

    protected $guarded = [];

    protected $casts = ['number' => 'integer', 'sent_at' => 'datetime'];

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function decision(): HasOne
    {
        return $this->hasOne(OfferDecision::class);
    }
}
