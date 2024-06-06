<?php

namespace Botble\Ecommerce\Forms;

use Botble\Base\Facades\Assets;
use Botble\Base\Facades\Html;
use Botble\Base\Forms\FieldOptions\DescriptionFieldOption;
use Botble\Base\Forms\FieldOptions\NameFieldOption;
use Botble\Base\Forms\FieldOptions\OnOffFieldOption;
use Botble\Base\Forms\FieldOptions\StatusFieldOption;
use Botble\Base\Forms\Fields\OnOffField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextareaField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Base\Forms\FormAbstract;
use Botble\Ecommerce\Http\Requests\ProductEffectsRequest;
use Botble\Ecommerce\Models\ProductEffects;

class ProductEffectsForm extends FormAbstract
{
    public function setup(): void
    {
        Assets::addStylesDirectly('vendor/core/plugins/ecommerce/css/ecommerce.css')
            ->addScriptsDirectly('vendor/core/plugins/ecommerce/js/edit-product-collection.js');

        $this
            ->setupModel(new ProductEffects())
            ->setValidatorClass(ProductEffectsRequest::class)
            ->add('name', TextField::class, NameFieldOption::make()->toArray())
            // ->add('slug', 'text', [
            //     'label' => trans('core/base::forms.slug'),
            //     'required' => true,
            //     'attr' => [
            //         'data-counter' => 120,
            //     ],
            // ])
            ->add('description', TextareaField::class, DescriptionFieldOption::make()->toArray())
            ->add('status', SelectField::class, StatusFieldOption::make()->toArray())
            // ->add(
            //     'is_featured',
            //     OnOffField::class,
            //     OnOffFieldOption::make()
            //         ->label(trans('core/base::forms.is_featured'))
            //         ->defaultValue(false)
            //         ->toArray()
            // )
            // ->add('image', 'mediaImage')
            ->setBreakFieldPoint('status');
    }
}
