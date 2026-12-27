<?php

declare(strict_types=1);

namespace Pteroca\PterodactylAddon\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Pteroca\PterodactylAddon\Services\TokenVerifier;
use Pterodactyl\Contracts\Users\CompletesLogins;
use Pterodactyl\Models\User;

final class AuthorizeController
{
    public function __invoke(Request $request, TokenVerifier $tokens, CompletesLogins $logins): JsonResponse|RedirectResponse
    {
        $userId = $tokens->userId($request->input('pteroca_sso_token'));
        if ($userId === null) {
            return new JsonResponse(['error' => 'Invalid token'], 401);
        }

        $user = User::query()->find($userId);
        if ($user === null) {
            return new JsonResponse(['error' => 'User not found'], 404);
        }

        if ($user->use_totp) {
            return new JsonResponse(['error' => 'Cannot login with 2FA enabled'], 403);
        }

        $logins->establish($user);

        return redirect()->to($this->safePath($request->input('pteroca_sso_redirect')));
    }

    /** Only same-origin relative paths are allowed as the target. */
    private function safePath(mixed $path): string
    {
        return is_string($path) && preg_match('#^/(?![/\\\\])[^\\\\\r\n]*$#', $path) === 1 ? $path : '/';
    }
}
