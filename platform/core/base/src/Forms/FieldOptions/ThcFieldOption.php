<?php

namespace Botble\Base\Forms\FieldOptions;

class ThcFieldOption extends TextFieldOption
{
    public static function make(): static
    {
        return parent::make()
            ->label('THC')
            ->placeholder('THC');
    }
}
