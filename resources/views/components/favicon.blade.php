@if (\App\Support\SiteSettings::favicon())
    <link rel="icon" href="{{ asset(\App\Support\SiteSettings::iconPath('favicon.ico')) }}" type="image/x-icon" sizes="16x16 32x32 48x48 64x64">
    <link rel="icon" href="{{ asset(\App\Support\SiteSettings::iconPath('icons/icon-192.png')) }}" type="image/png" sizes="192x192">
    <link rel="apple-touch-icon" href="{{ asset(\App\Support\SiteSettings::iconPath('icons/apple-touch-icon.png')) }}" sizes="180x180">
@endif
