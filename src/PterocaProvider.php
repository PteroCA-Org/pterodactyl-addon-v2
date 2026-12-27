<?php

declare(strict_types=1);

namespace Pteroca\PterodactylAddon;

use Pteroca\PterodactylAddon\Commands\GenerateSecretKey;
use Pterodactyl\Extensions\ExtensionProvider;
use Pterodactyl\Services\Extensions\ExtensionSettingDefinition;
use Pterodactyl\Services\Extensions\ExtensionSettingsDefinition;

final class PterocaProvider extends ExtensionProvider
{
    public function boot(): void
    {
        $this->registerSettings(new ExtensionSettingsDefinition($this->settings(), [
            ExtensionSettingDefinition::make('sso_secret', 'sso_secret', '', ['sometimes', 'nullable', 'string', 'min:32'])
                ->label('SSO secret')
                ->help('Paste the same value into the Pterodactyl settings of PteroCA.')
                ->secret(),
        ]));

        $this->registerCommands([GenerateSecretKey::class]);
        $this->registerApplicationApiRoutes($this->extensionPath('routes', 'application.php'));
        $this->registerRootRoutes($this->extensionPath('routes', 'root.php'), 'pteroca');
    }
}
