<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiDocsTest extends TestCase
{
    public function test_docs_page_loads_the_served_spec(): void
    {
        $this->get('/docs')
            ->assertOk()
            ->assertSee('/openapi.yaml', false)
            ->assertSee('SwaggerUIBundle', false);
    }

    public function test_openapi_spec_is_served_from_docs(): void
    {
        $response = $this->get('/openapi.yaml');

        $response->assertOk();
        $this->assertStringStartsWith('application/yaml', (string) $response->headers->get('content-type'));

        $body = $response->baseResponse->getFile()->getContent();

        $this->assertIsString($body);
        $this->assertStringStartsWith('openapi: 3.0.3', $body);
        $this->assertSame(file_get_contents(base_path('docs/openapi.yaml')), $body);
    }
}
