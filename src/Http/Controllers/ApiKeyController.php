<?php

declare(strict_types=1);

namespace Pteroca\PterodactylAddon\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Pterodactyl\Contracts\Api\CreatesAccountApiKeys;
use Pterodactyl\Models\ApiKey;
use Pterodactyl\Models\User;

final class ApiKeyController
{
    public function store(Request $request, User $user, CreatesAccountApiKeys $keys): JsonResponse
    {
        $token = $keys->create($user, $request->input('description'), $request->input('allowed_ips', []));
        $key = $token->accessToken;

        return new JsonResponse([
            'object' => ApiKey::RESOURCE_NAME,
            'attributes' => [
                'identifier' => $key->identifier,
                'description' => $key->memo,
                'allowed_ips' => $key->allowed_ips,
                'last_used_at' => null,
                'created_at' => $key->created_at?->toAtomString(),
            ],
            'meta' => ['secret_token' => $token->plainTextToken],
        ]);
    }

    public function delete(User $user, string $identifier): Response
    {
        $user->apiKeys()
            ->where('key_type', ApiKey::TYPE_ACCOUNT)
            ->where('identifier', $identifier)
            ->firstOrFail()
            ->delete();

        return new Response('', Response::HTTP_NO_CONTENT);
    }
}
