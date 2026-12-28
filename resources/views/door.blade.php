@if (isset($code) || \Atendwa\HarbourTheme\Theme::PICTURE_ON_LOGIN)
    <div class="sk-scene" aria-hidden="true">
        @include('filament-theme-harbour::scene', ['code' => $code ?? null])
    </div>
@endif
