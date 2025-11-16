    <!DOCTYPE html>
    <html>

    <head>
        <httpProtocol>
            <customHeaders>
                <add name="Access-Control-Allow-Headers"
                    value="Origin, Authorization, X-Requested-With, Content-Type, Accept" />
                <add name="Access-Control-Allow-Methods" value="POST,GET,OPTIONS,PUT,DELETE" />
            </customHeaders>
        </httpProtocol>

        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Big Store</title>
        {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href=" {{ mix('css/app.css') }}" rel="stylesheet"> --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body>
        <div id="app">

        </div>
        <script type="module" src="{{ Vite::asset('resources/js/app.js') }}"></script>
        {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
        </script> --}}

        {{-- <script src="{{ mix('js/bootstrap.js') }}"></script> --}}
        {{-- <script src="{{ mix('js/app.js') }}"></script> --}}
    </body>

    </html>
