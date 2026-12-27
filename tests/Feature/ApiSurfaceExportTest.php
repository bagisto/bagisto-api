<?php

namespace Webkul\BagistoApi\Tests\Feature;

use ApiPlatform\OpenApi\Factory\OpenApiFactoryInterface;
use ApiPlatform\OpenApi\Model\Components;
use ApiPlatform\OpenApi\Model\Info;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\PathItem;
use ApiPlatform\OpenApi\Model\Paths;
use ApiPlatform\OpenApi\Model\Response;
use ApiPlatform\OpenApi\Model\Tag;
use ApiPlatform\OpenApi\OpenApi;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Webkul\BagistoApi\OpenApi\ApiSurfaces;
use Webkul\BagistoApi\OpenApi\SplitOpenApiFactory;
use Webkul\BagistoApi\Services\OpenApiSerializer;
use Webkul\BagistoApi\Tests\BagistoApiTest;

class ApiSurfaceExportTest extends BagistoApiTest
{
    /**
     * The directory the export of a test is written to.
     */
    private string $exportPath = '';

    /**
     * Serve a document that holds one path of the storefront, of the admin API and of a third surface.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->exportPath = sys_get_temp_dir().'/bagisto-api-surface-export-'.uniqid();

        $this->app->instance(OpenApiFactoryInterface::class, new SplitOpenApiFactory($this->documentOfThreeSurfaces()));
    }

    /**
     * Forget the registered surface and remove the export.
     */
    protected function tearDown(): void
    {
        ApiSurfaces::flushRegistered();

        File::deleteDirectory($this->exportPath);

        parent::tearDown();
    }

    // ========================================================================
    // Split Documents
    // ========================================================================

    /**
     * Test a registered surface has a document of its own and stays out of the storefront document.
     */
    public function test_a_registered_surface_has_its_own_document(): void
    {
        ApiSurfaces::register('kiosk', '/api/kiosk', 'Kiosk API', 'The till API.');

        $shop = $this->document('shop');
        $kiosk = $this->document('kiosk');

        expect(array_keys($shop['paths']))->toContain('/widgets');
        expect(array_filter(array_keys($shop['paths']), fn (string $path) => str_contains($path, 'tills')))->toBe([]);
        expect(array_keys($shop['components']['schemas']))->not->toContain('KioskTill');

        expect(array_keys($kiosk['paths']))->toBe(['/tills']);
        expect(array_keys($kiosk['components']['schemas']))->toBe(['KioskTill']);
        expect(array_column($kiosk['tags'], 'name'))->toBe(['Kiosk Tills']);
        expect($kiosk['servers'][0]['url'])->toEndWith('/api/kiosk');
        expect($kiosk['info']['description'])->toBe('The till API.');

        expect(array_keys($this->document('admin')['paths']))->toBe(['/gadgets']);
    }

    /**
     * Test the name and the prefix of the API's own surfaces cannot be registered.
     */
    public function test_the_apis_own_surfaces_cannot_be_registered(): void
    {
        foreach ([['shop', '/api/kiosk'], ['kiosk', '/api/shop'], ['kiosk', '/api/admin/kiosk'], ['Kiosk API', '/api/kiosk']] as [$name, $prefix]) {
            expect(fn () => ApiSurfaces::register($name, $prefix, 'Kiosk API'))
                ->toThrow(\InvalidArgumentException::class);
        }

        expect(ApiSurfaces::registered())->toBe([]);
    }

    // ========================================================================
    // Schema Export
    // ========================================================================

    /**
     * Test the export writes a document for a registered surface beside the storefront and admin documents.
     */
    public function test_the_export_writes_a_document_for_a_registered_surface(): void
    {
        ApiSurfaces::register('kiosk', '/api/kiosk', 'Kiosk API');

        $status = Artisan::call('bagisto-api-platform:export-schema', [
            '--transport' => 'rest',
            '--path' => $this->exportPath,
        ]);

        expect($status)->toBe(0, Artisan::output());

        foreach (['shop', 'admin', 'kiosk'] as $surface) {
            $this->assertFileExists($this->exportPath."/openapi-{$surface}.json");
        }

        $kiosk = json_decode((string) file_get_contents($this->exportPath.'/openapi-kiosk.json'), true);

        expect($kiosk['info']['title'])->toBe('Kiosk API');
        expect($kiosk['servers'][0]['url'])->toBe('{url}/api/kiosk');
        expect(array_keys($kiosk['paths']))->toBe(['/tills']);

        $shop = json_decode((string) file_get_contents($this->exportPath.'/openapi-shop.json'), true);

        expect(array_keys($shop['paths']))->not->toContain('/kiosk/tills');
    }

    /**
     * Test the export still writes the two documents of the API when no surface is registered.
     */
    public function test_the_export_writes_two_documents_without_a_registered_surface(): void
    {
        $status = Artisan::call('bagisto-api-platform:export-schema', [
            '--transport' => 'rest',
            '--path' => $this->exportPath,
        ]);

        expect($status)->toBe(0, Artisan::output());
        expect(array_map('basename', glob($this->exportPath.'/*.json') ?: []))->toBe(['openapi-admin.json', 'openapi-shop.json']);
    }

    /**
     * The document of one surface as the split factory builds it.
     *
     * @return array<string, mixed>
     */
    protected function document(string $surface): array
    {
        return OpenApiSerializer::toArray($this->app->make(OpenApiFactoryInterface::class)(['endpoint' => $surface]));
    }

    /**
     * A factory whose document holds one read of a widget, a gadget and a till, each with a schema of its own.
     */
    protected function documentOfThreeSurfaces(): OpenApiFactoryInterface
    {
        return new class implements OpenApiFactoryInterface
        {
            /**
             * Build the document every surface is split from.
             */
            public function __invoke(array $context = []): OpenApi
            {
                $paths = new Paths;

                $schemas = [];

                foreach ([
                    '/api/shop/widgets' => ['Widget', 'Widgets'],
                    '/api/admin/gadgets' => ['AdminGadget', 'Admin Gadgets'],
                    '/api/kiosk/tills' => ['KioskTill', 'Kiosk Tills'],
                ] as $path => [$schema, $tag]) {
                    $schemas[$schema] = new \ArrayObject([
                        'type' => 'object',
                        'properties' => ['id' => ['type' => 'integer']],
                    ]);

                    $paths->addPath($path, (new PathItem)->withGet(new Operation(
                        operationId: 'get'.$schema,
                        tags: [$tag],
                        responses: [
                            '200' => new Response('The records.', new \ArrayObject([
                                'application/json' => ['schema' => ['$ref' => '#/components/schemas/'.$schema]],
                            ])),
                        ],
                        summary: 'List '.$tag,
                        parameters: [],
                    )));
                }

                return new OpenApi(
                    new Info('Test API', '1.0.0'),
                    [],
                    $paths,
                    new Components(new \ArrayObject($schemas)),
                    [],
                    [new Tag('Widgets'), new Tag('Admin Gadgets'), new Tag('Kiosk Tills')],
                );
            }
        };
    }
}
