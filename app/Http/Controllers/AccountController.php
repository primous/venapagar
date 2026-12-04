<?php

namespace App\Http\Controllers;

use App\Actions\GenerateInvoicePdfAction;
use App\Enums\UserRole;
use App\Http\Requests\RegisterRequest;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\User;
use App\Models\WinterPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AccountController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $orders = Order::query()
            ->with(['items', 'invoice'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $subscriptions = WinterPlan::query()
            ->with('product')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('pages.account', [
            'orders' => $orders,
            'subscriptions' => $subscriptions,
        ]);
    }

    public function loginForm(): View
    {
        return view('pages.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            '_hp_website' => ['nullable', 'max:0'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Las credenciales no son correctas.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended('/cuenta');
    }

    public function registerForm(): View
    {
        return view('pages.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => UserRole::Customer,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/cuenta')->with('status', 'Bienvenido a VenaPagar.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function downloadInvoice(Invoice $invoice, GenerateInvoicePdfAction $pdfAction): Response
    {
        Gate::authorize('view', $invoice);

        return $pdfAction->download($invoice);
    }

    public function downloadPublicInvoice(string $uuid, GenerateInvoicePdfAction $pdfAction): Response
    {
        $invoice = Invoice::query()->where('uuid', $uuid)->firstOrFail();

        return $pdfAction->download($invoice);
    }
}
