<?php

namespace Botble\Base\Forms\FieldOptions;

class FlowerTimeFieldOption extends TextFieldOption
{
    public static function make(): static
    {
        return parent::make()
            ->label('Flower Time')
            ->placeholder('Flower Time');
    }
}
