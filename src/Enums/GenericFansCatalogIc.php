<?php

namespace DeptOfScrapyardRobotics\Actuators\GenericFans\Enums;

enum GenericFansCatalogIc: string
{
    case GENERIC_DIGITAL_FAN = 'generic-digital-fan';
    case GENERIC_CONTROLLABLE_FAN = 'generic-controllable-fan';
    case GENERIC_TACHOMETER = 'generic-tachometer';

    /**
     * @return list<string>
     */
    public static function slugs(): array
    {
        return array_map(
            static fn (self $case): string => $case->value,
            self::cases(),
        );
    }
}
