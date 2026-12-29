<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base target="_blank">
    <title>@yield('title')</title>
    <meta name="description" content="Loja online multi-categoria.">
    <meta name="theme-color" content="#0d5c63">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@600;700;800&family=IBM+Plex+Mono:wght@500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('siteAssets/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('siteAssets/css/style.css') }}">
</head>

<body>
    <a class="skip-link" href="#main"></a>

    @include('layouts.site.navbar')
    @include('layouts.site.header')

    <main id="main">
        @yield('content')
    </main>

    @include('layouts.site.footer')

    <button class="back-top" id="backTop" type="button" aria-label="Back to top">
        <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 19V5M6 11l6-6 6 6"></path>
        </svg>
    </button>

    <div class="toast-wrap" id="toastWrap" aria-live="polite" aria-atomic="true"></div>

    <script src="{{ asset('siteAssets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('siteAssets/js/main.js') }}"></script>
      <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Guardam-se os elementos do formulário que controlam a entrega.
            const deliveryType = document.getElementById('delivery_type');
            const addressWrap = document.getElementById('delivery-address');
            const address = document.getElementById('address');

            // O processo para quando esta página não tiver os campos de endereço.
            if (!deliveryType || !addressWrap || !address) {
                return;
            }

            // O endereço só é obrigatório quando a opção de entrega estiver selecionada.
            function updateAddress() {
                const requiresAddress = deliveryType.value === 'delivery';
                addressWrap.hidden = !requiresAddress;
                address.required = requiresAddress;
            }

            deliveryType.addEventListener('change', updateAddress);
            updateAddress();
        });
    </script>
</body>

</html>