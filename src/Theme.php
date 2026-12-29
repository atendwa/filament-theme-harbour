<?php

declare(strict_types=1);

namespace Atendwa\HarbourTheme;

final class Theme
{
    public const string ID = 'harbour';

    public const string NAME = 'Harbour';

    public const string PACKAGE = 'atendwa/filament-theme-harbour';

    public const string DESCRIPTION = 'A deep frame around soft, rounded cards';

    public const string SWATCH = 'linear-gradient(#0c3f4a 6px, #edf4f5 0)';

    public const float HUE = 205;

    public const float STRENGTH = .095;

    /**
     * Whether the login page has the picture of the error pages behind it. One that stands beside the form is only for errors.
     */
    public const bool PICTURE_ON_LOGIN = true;
}
