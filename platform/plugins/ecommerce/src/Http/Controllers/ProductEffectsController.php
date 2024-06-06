<?php

namespace Botble\Ecommerce\Http\Controllers;

use Botble\Base\Events\BeforeEditContentEvent;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Botble\Base\Supports\Breadcrumb;
use Botble\Ecommerce\Forms\ProductEffectsForm;
use Botble\Ecommerce\Http\Requests\ProductEffectsRequest;
use Botble\Ecommerce\Models\ProductEffects;
use Botble\Ecommerce\Tables\ProductEffectsTable;
use Exception;
use Illuminate\Http\Request;

class ProductEffectsController extends BaseController
{
    protected function breadcrumb(): Breadcrumb
    {
        return parent::breadcrumb()
            ->add(trans('Product Effects'), route('effects.index'));
    }

    public function index(ProductEffectsTable $table)
    {
        $this->pageTitle(trans('Product Effects'));

        return $table->renderTable();
    }

    public function create()
    {
        $this->pageTitle(trans('plugins/ecommerce::effects.create'));

        return ProductEffectsForm::create()->renderForm();
    }

    public function store(ProductEffectsRequest $request)
    {
        $productLabel = ProductEffects::query()->create($request->input());

        event(new CreatedContentEvent(PRODUCT_LABEL_MODULE_SCREEN_NAME, $request, $productLabel));

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('effects.index'))
            ->setNextUrl(route('effects.edit', $productLabel->id))
            ->withCreatedSuccessMessage();
    }

    public function edit(int|string $id, Request $request)
    {
        $productLabel = ProductEffects::query()->findOrFail($id);

        event(new BeforeEditContentEvent($request, $productLabel));

        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $productLabel->name]));

        return ProductEffectsForm::createFromModel($productLabel)->renderForm();
    }

    public function update(int|string $id, ProductEffectsRequest $request)
    {
        $productLabel = ProductEffects::query()->findOrFail($id);

        $productLabel->fill($request->input());
        $productLabel->save();

        event(new UpdatedContentEvent(PRODUCT_LABEL_MODULE_SCREEN_NAME, $request, $productLabel));

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('effects.index'))
            ->withUpdatedSuccessMessage();
    }

    public function destroy(int|string $id, Request $request)
    {
        try {
            $productLabel = ProductEffects::query()->findOrFail($id);

            $productLabel->delete();

            event(new DeletedContentEvent(PRODUCT_LABEL_MODULE_SCREEN_NAME, $request, $productLabel));

            return $this
                ->httpResponse()
                ->setMessage(trans('core/base::notices.delete_success_message'));
        } catch (Exception $exception) {
            return $this
                ->httpResponse()
                ->setError()
                ->setMessage($exception->getMessage());
        }
    }
}
