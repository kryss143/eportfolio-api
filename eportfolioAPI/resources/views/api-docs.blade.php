<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ePortfolio API — Reference</title>
    <link rel="stylesheet" href="{{ asset('vendor/swagger-ui/swagger-ui.css') }}">
    <style>
        body { margin: 0; background: #fafafa; }
        .fallback { max-width: 40rem; margin: 4rem auto; padding: 0 1.5rem; font: 16px/1.6 system-ui, sans-serif; color: #111827; }
        .fallback a { color: #4f39f6; }
        .fallback a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div id="fallback" class="fallback">
        <h1>ePortfolio API</h1>
        <p>The interactive reference needs JavaScript and the local Swagger UI bundle.</p>
        <p>
            <a href="/openapi.yaml">Open the raw OpenAPI spec</a> ·
            <a href="https://github.com/kryss143/eportfolio-api/blob/main/eportfolioAPI/docs/api.md">Read the API guide</a>
        </p>
    </div>

    <div id="swagger-ui" hidden></div>

    <script src="{{ asset('vendor/swagger-ui/swagger-ui-bundle.js') }}" defer></script>
    <script>
        window.addEventListener('load', function () {
            if (window.SwaggerUIBundle) {
                document.getElementById('fallback').hidden = true;
                document.getElementById('swagger-ui').hidden = false;
                window.SwaggerUIBundle({
                    url: '/openapi.yaml',
                    dom_id: '#swagger-ui',
                    deepLinking: true,
                });
            }
        });
    </script>
</body>
</html>
