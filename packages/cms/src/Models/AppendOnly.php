<?php

namespace Formaku\Cms\Models;

use LogicException;

/** Refuses to change or delete a saved model. Query builder writes bypass this check. */
trait AppendOnly
{
    protected static function bootAppendOnly(): void
    {
        $refuse = static fn () => throw new LogicException(class_basename(static::class).' cannot be changed after it is saved.');
        static::updating($refuse);
        static::deleting($refuse);
    }
}
