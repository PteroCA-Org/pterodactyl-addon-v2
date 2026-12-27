<?php

declare(strict_types=1);

namespace Pteroca\PterodactylAddon\Http\Controllers;

use Illuminate\Http\JsonResponse;

final class VersionController
{
    public function __invoke(): JsonResponse
    {
        $manifest = json_decode((string) file_get_contents(dirname(__DIR__, 3).'/extension.json'), true);

        return new JsonResponse([
            'version' => $manifest['version'] ?? null,
            'panel_version' => config('app.version'),
        ]);
    }
}
