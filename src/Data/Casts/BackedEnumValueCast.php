<?php

namespace Splicewire\Beam\Calendars\Data\Casts;

use BackedEnum;
use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\Creation\CreationContext;
use Spatie\LaravelData\Support\DataProperty;

/**
 * Projects a backed enum down to its scalar `value` for a string/int DTO property.
 * Lets a Data DTO carry an enum-cast model attribute (e.g. CellStatus) as a plain
 * string in the API envelope without the DTO depending on the enum type.
 */
class BackedEnumValueCast implements Cast
{
    public function cast(DataProperty $property, mixed $value, array $properties, CreationContext $context): mixed
    {
        if ($value instanceof BackedEnum) {
            return $value->value;
        }

        return $value;
    }
}
