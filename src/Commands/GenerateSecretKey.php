<?php

declare(strict_types=1);

namespace Pteroca\PterodactylAddon\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Pterodactyl\Facades\Extensions;

final class GenerateSecretKey extends Command
{
    protected $signature = 'pteroca:generate-secret-key {--force : Replace the existing key without asking}';

    protected $description = 'Generate the secret key for single sign-on from PteroCA';

    public function handle(): int
    {
        $settings = Extensions::settings('pteroca');
        if ((string) $settings->get('sso_secret', '') !== '' && ! $this->option('force')
            && ! $this->confirm('A secret key already exists. Single sign-on stops working until PteroCA gets the new one. Replace it?')) {
            return self::FAILURE;
        }

        $key = Str::random(64);
        $settings->setSecret('sso_secret', $key);

        $this->info(sprintf('Secret key generated successfully: %s', $key));
        $this->info('Copy the key and paste it in the PteroCA Panel settings.');

        return self::SUCCESS;
    }
}
