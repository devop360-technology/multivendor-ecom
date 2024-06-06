<?php

namespace Botble\Base\Forms\FieldOptions;

class CbgFieldOption extends TextFieldOption
{
    public static function make(): static
    {
        return parent::make()
            ->label('CBD')
            ->placeholder('CBD');
    }
}
