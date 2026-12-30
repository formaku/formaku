<?php

namespace Formaku\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfferDecision extends Model
{
    use AppendOnly;

    public const ACCEPTED = 'accepted';

    public const REJECTED = 'rejected';

    public $timestamps = false;

    protected $table = 'formaku_offer_decisions';

    protected $guarded = [];

    protected $casts = ['decided_at' => 'datetime'];

    public function version(): BelongsTo
    {
        return $this->belongsTo(OfferVersion::class, 'offer_version_id');
    }
}
