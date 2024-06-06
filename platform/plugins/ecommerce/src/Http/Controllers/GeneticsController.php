<?php

namespace Botble\Ecommerce\Http\Controllers;

use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Botble\Base\Supports\Breadcrumb;
use Botble\Ecommerce\Forms\GeneticsForm;
use Botble\Ecommerce\Http\Requests\GeneticsRequest;
use Botble\Ecommerce\Models\Genetics;
use Botble\Ecommerce\Tables\GeneticsTable;
use Exception;
use Illuminate\Http\Request;

class GeneticsController extends BaseController
{
    protected function breadcrumb(): Breadcrumb
    {
        return parent::breadcrumb()
            ->add(trans('Genetics'), route('genetics.index'));
    }

    public function index(GeneticsTable $dataTable)
    {
        $this->pageTitle(trans('Genetics'));

        return $dataTable->renderTable();
    }

    public function create()
    {
        $this->pageTitle(trans('Genetics Create'));

        return GeneticsForm::create()->renderForm();
    }

    public function store(GeneticsRequest $request)
    {
        $genetics = Genetics::query()->create($request->input());

        if ($request->has('categories')) {
            $genetics->categories()->sync((array) $request->input('categories', []));
        }

        event(new CreatedContentEvent(BRAND_MODULE_SCREEN_NAME, $request, $genetics));

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('genetics.index'))
            ->setNextUrl(route('genetics.edit', $genetics->id))
            ->withCreatedSuccessMessage();
    }

    public function edit(Genetics $genetics)
    {
        $this->pageTitle(trans('core/base::forms.edit_item', ['name' => $genetics->name]));

        return GeneticsForm::createFromModel($genetics)->renderForm();
    }

    public function update(Genetics $genetics, GeneticsRequest $request)
    {
        $genetics->fill($request->input());
        $genetics->save();

        if ($request->has('categories')) {
            $genetics->categories()->sync((array) $request->input('categories', []));
        }

        event(new UpdatedContentEvent(BRAND_MODULE_SCREEN_NAME, $request, $genetics));

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('genetics.index'))
            ->withUpdatedSuccessMessage();
    }

    public function destroy(Genetics $genetics, Request $request)
    {
        try {
            $genetics->delete();

            event(new DeletedContentEvent(BRAND_MODULE_SCREEN_NAME, $request, $genetics));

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
