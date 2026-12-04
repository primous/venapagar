@include('errors.layout', [
    'code' => '500',
    'title' => 'Error interno del servidor',
    'message' => 'Algo ha fallado de nuestro lado. Inténtalo de nuevo en unos momentos.',
])
