{{-- Payment acceptance marks: small white tiles, brand colours kept inside each mark. --}}
@props(['compact' => false])

<div {{ $attributes }}>
    @unless ($compact)
        <h3 class="text-sm font-bold uppercase tracking-wide text-white mb-4">Métodos de pago</h3>
    @endunless

    <ul class="flex flex-wrap items-center gap-2 {{ $compact ? 'justify-center' : '' }}" aria-label="Métodos de pago aceptados">
        <li class="{{ $compact ? 'rounded-[5px] border border-line/60 overflow-hidden' : '' }}">
            <span class="sr-only">Visa</span>
            <svg viewBox="0 0 48 30" class="w-12 h-[30px] block" aria-hidden="true">
                <rect width="48" height="30" rx="5" fill="#fff" />
                <text x="24" y="20" text-anchor="middle" font-family="Montserrat Variable, Arial, sans-serif" font-size="12.5" font-style="italic" font-weight="900" fill="#1A1F71" letter-spacing="-0.4">VISA</text>
            </svg>
        </li>
        <li class="{{ $compact ? 'rounded-[5px] border border-line/60 overflow-hidden' : '' }}">
            <span class="sr-only">Mastercard</span>
            <svg viewBox="0 0 48 30" class="w-12 h-[30px] block" aria-hidden="true">
                <rect width="48" height="30" rx="5" fill="#fff" />
                <circle cx="19.5" cy="15" r="8" fill="#EB001B" />
                <circle cx="28.5" cy="15" r="8" fill="#F79E1B" />
                <path d="M24 8.4a8 8 0 0 1 0 13.2 8 8 0 0 1 0-13.2Z" fill="#FF5F00" />
            </svg>
        </li>
        <li class="{{ $compact ? 'rounded-[5px] border border-line/60 overflow-hidden' : '' }}">
            <span class="sr-only">PayPal</span>
            <svg viewBox="0 0 48 30" class="w-12 h-[30px] block" aria-hidden="true">
                <rect width="48" height="30" rx="5" fill="#fff" />
                <text x="24" y="19" text-anchor="middle" font-family="Montserrat Variable, Arial, sans-serif" font-size="10.5" font-style="italic" font-weight="800" letter-spacing="-0.3"><tspan fill="#003087">Pay</tspan><tspan fill="#009CDE">Pal</tspan></text>
            </svg>
        </li>
        <li class="{{ $compact ? 'rounded-[5px] border border-[#2E77BC] overflow-hidden' : '' }}">
            <span class="sr-only">American Express</span>
            <svg viewBox="0 0 48 30" class="w-12 h-[30px] block" aria-hidden="true">
                <rect width="48" height="30" rx="5" fill="#2E77BC" />
                <text x="24" y="18.5" text-anchor="middle" font-family="Montserrat Variable, Arial, sans-serif" font-size="9.5" font-weight="900" fill="#fff" letter-spacing="0.3">AMEX</text>
            </svg>
        </li>
    </ul>

    @unless ($compact)
        <p class="mt-3 text-sm text-white/70">y más</p>
    @endunless
</div>
