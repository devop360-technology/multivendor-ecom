<?php

namespace Botble\Ecommerce\Http\Controllers;

use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Botble\Base\Supports\Breadcrumb;
use Botble\Ecommerce\Forms\ProductStrainsForm;
use Botble\Ecommerce\Http\Requests\ProductStrainsRequest;
use Botble\Ecommerce\Models\ProductStrains;
use Botble\Ecommerce\Tables\ProductStrainsTable;
use Exception;
use Illuminate\Http\Request;

class ProductStrainsController extends BaseController
{
    protected function breadcrumb(): Breadcrumb
    {
        return parent::breadcrumb()
            ->add(trans('Product Strains'), route('strains.index'));
    }

    public function index(ProductStrainsTable $dataTable)
    {
        $this->pageTitle(trans('Product Strains'));

        return $dataTable->renderTable();
    }

    public function create()
    {
        $this->pageTitle(trans('Strains Create'));

        return ProductStrainsForm::create()->renderForm();
    }

    public function store(ProductStrainsRequest $request)
    {
        $strains = ProductStrains::query()->create($request->input());

        if ($request->has('categories')) {
            $strains->categories()->sync((array) $request->input('categories', []));
        }

        event(new CreatedContentEvent(BRAND_MODULE_SCREEN_NAME, $request, $strains));

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('strains.index'))
            ->setNextUrl(route('strains.edit', $strains->id))
            ->withCreatedSuccessMessage();
    }

    public function edit(ProductStrains $strains)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $strains->name]));

        return ProductStrainsForm::createFromModel($strains)->renderForm();
    }

    public function update(ProductStrains $strains, ProductStrainsRequest $request)
    {
        $strains->fill($request->input());
        $strains->save();

        if ($request->has('categories')) {
            $strains->categories()->sync((array) $request->input('categories', []));
        }

        event(new UpdatedContentEvent(BRAND_MODULE_SCREEN_NAME, $request, $strains));

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('strains.index'))
            ->withUpdatedSuccessMessage();
    }

    public function destroy(ProductStrains $strains, Request $request)
    {
        try {
            $strains->delete();

            event(new DeletedContentEvent(BRAND_MODULE_SCREEN_NAME, $request, $strains));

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
