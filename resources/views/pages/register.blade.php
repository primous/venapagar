<x-layout.app title="Crear cuenta — VenaPagar" description="Regístrate en VenaPagar para gestionar pedidos, facturas y entregas.">
    <x-layout.section bg="surface">
        <x-layout.container>
            <div class="max-w-md mx-auto rounded-[var(--radius-card)] border border-line bg-bg p-6 sm:p-8 space-y-6">
                <div>
                    <h1 class="heading-section text-ink">Crear cuenta</h1>
                    <p class="text-sm text-muted mt-1">Gestiona tus pedidos, facturas PDF y entregas programadas.</p>
                </div>

                <form action="{{ url('/registro') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="text" name="_hp_website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                    <x-ui.field name="name" label="Nombre y apellidos" required />
                    <x-ui.field name="email" label="Correo electrónico" type="email" required />
                    <x-ui.field name="phone" label="Teléfono" type="tel" />
                    <x-ui.field name="password" label="Contraseña" type="password" hint="Mínimo 8 caracteres." required />
                    <x-ui.field name="password_confirmation" label="Repetir contraseña" type="password" required />
                    <x-ui.button type="submit" variant="primary" size="lg" :full-width="true">Registrarme</x-ui.button>
                </form>

                <p class="text-sm text-muted text-center pt-2 border-t border-line/50">
                    ¿Ya tienes cuenta?
                    <a href="{{ url('/entrar') }}" class="font-semibold text-primary hover:text-primary-hover">Iniciar sesión</a>
                </p>
            </div>
        </x-layout.container>
    </x-layout.section>
</x-layout.app>
