<?php

namespace App\Http\Controllers;

use App\Actions\CreateStockAlertAction;
use App\Actions\SubmitContactAction;
use App\Actions\SubmitStoveAdviceAction;
use App\Actions\SubscribeNewsletterAction;
use App\Actions\SubscribeWinterPlanAction;
use App\Enums\Universe;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\StoreNewsletterRequest;
use App\Http\Requests\StoreStockAlertRequest;
use App\Http\Requests\StoreStoveAdviceRequest;
use App\Http\Requests\StoreWinterPlanRequest;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServicePageController extends Controller
{
    public function winterPlanForm(): View
    {
        $fuelProducts = Product::query()
            ->forUniverse(Universe::Lena)
            ->active()
            ->whereHas('category', fn ($q) => $q->whereIn('slug', ['lena', 'pellets', 'briquetas']))
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();

        return view('pages.plan-invierno', [
            'fuelProducts' => $fuelProducts,
        ]);
    }

    public function storeWinterPlan(StoreWinterPlanRequest $request, SubscribeWinterPlanAction $action): RedirectResponse
    {
        $action->execute($request->validated(), auth()->id());

        return back()->with('status', 'Tu Plan Invierno ha sido registrado. Te avisaremos antes de cada entrega.');
    }

    public function stoveAdviceForm(): View
    {
        return view('pages.stove-advice');
    }

    public function storeStoveAdvice(StoreStoveAdviceRequest $request, SubmitStoveAdviceAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return back()->with('status', 'Hemos recibido tu solicitud de asesoramiento. Te responderemos muy pronto.');
    }

    public function contactForm(): View
    {
        return view('pages.contact');
    }

    public function storeContact(StoreContactRequest $request, SubmitContactAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return back()->with('status', 'Mensaje enviado correctamente. Gracias por escribirnos.');
    }

    public function faq(): View
    {
        return view('pages.faq', [
            'faqs' => Faq::query()
                ->active()
                ->where(fn ($q) => $q->whereNull('universe')->orWhere('universe', \App\Support\CurrentUniverse::get()->value))
                ->get(),
        ]);
    }

    public function page(string $slug): View
    {
        $page = Page::query()->published()->where('slug', $slug)->firstOrFail();

        return view('pages.legal', [
            'page' => $page,
        ]);
    }

    public function storeNewsletter(StoreNewsletterRequest $request, SubscribeNewsletterAction $action): RedirectResponse
    {
        $data = $request->validated();
        $action->execute($data['email'], $data['universe'] ?? 'lena');

        return back()->with('status', 'Suscripción a la newsletter confirmada.');
    }

    public function storeStockAlert(StoreStockAlertRequest $request, CreateStockAlertAction $action): RedirectResponse
    {
        $data = $request->validated();
        $action->execute(
            (int) $data['product_id'],
            isset($data['product_option_id']) ? (int) $data['product_option_id'] : null,
            $data['email']
        );

        return back()->with('status', 'Te avisaremos por correo en cuanto vuelva a estar disponible.');
    }
}
