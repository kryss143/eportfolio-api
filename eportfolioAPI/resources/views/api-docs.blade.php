<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ePortfolio API — Reference</title>
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">
    <style>
        body { margin: 0; background: #fafafa; }
        .fallback { max-width: 40rem; margin: 4rem auto; padding: 0 1.5rem; font: 16px/1.6 system-ui, sans-serif; color: #111827; }
        .fallback a { color: #2563eb; }
    </style>
</head>
<body>
    <div id="swagger-ui"></div>

    <div id="fallback" class="fallback" hidden>
        <h1>ePortfolio API</h1>
        <p>The interactive reference needs the Swagger UI bundle from unpkg.com, which could not be loaded.</p>
        <p>
            <a href="/openapi.yaml">Open the raw OpenAPI spec</a> ·
            <a href="https://github.com/kryss143/eportfolio-api/blob/main/eportfolioAPI/docs/api.md">Read the API guide</a>
        </p>
    </div>

    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
    <script>
        window.addEventListener('load', function () {
            if (window.SwaggerUIBundle) {
                window.SwaggerUIBundle({
                    url: '/openapi.yaml',
                    dom_id: '#swagger-ui',
                    deepLinking: true,
                });
            } else {
                document.getElementById('fallback').hidden = false;
            }
        });
    </script>
</body>
</html>
