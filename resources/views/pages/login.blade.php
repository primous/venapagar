<x-layout.app title="Iniciar sesión — VenaPagar" description="Accede a tu cuenta VenaPagar para consultar tus pedidos y facturas.">
    <x-layout.section bg="surface">
        <x-layout.container>
            <div class="max-w-md mx-auto rounded-[var(--radius-card)] border border-line bg-bg p-6 sm:p-8 space-y-6">
                <div>
                    <h1 class="heading-section text-ink">Entrar en tu cuenta</h1>
                    <p class="text-sm text-muted mt-1">Accede a tus pedidos, facturas PDF y entregas del Plan Invierno.</p>
                </div>

                <form action="{{ url('/entrar') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="text" name="_hp_website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                    <x-ui.field name="email" label="Correo electrónico" type="email" required />
                    <x-ui.field name="password" label="Contraseña" type="password" required />
                    <label class="inline-flex items-center gap-2 text-sm text-ink cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="accent-primary">
                        <span>Mantener sesión iniciada</span>
                    </label>
                    <x-ui.button type="submit" variant="primary" size="lg" :full-width="true">Iniciar sesión</x-ui.button>
                </form>

                <p class="text-sm text-muted text-center pt-2 border-t border-line/50">
                    ¿Aún no tienes cuenta?
                    <a href="{{ url('/registro') }}" class="font-semibold text-primary hover:text-primary-hover">Crear cuenta</a>
                </p>
            </div>
        </x-layout.container>
    </x-layout.section>
</x-layout.app>
