<?php

declare(strict_types=1);

namespace Lits\Config;

use Lits\Config;
use Lits\Exception\InvalidConfigException;

final class LibAnswersConfig extends Config
{
    public string $host = '';
    public string $clientId = '';
    public string $clientSecret = '';
    public int $dataset_id = 0;
    public string $owner_email = '';

    /** @var list<ButtonConfig> */
    public array $buttons = [];

    public ?string $cache = null;

    /** @throws InvalidConfigException */
    public function test(): void
    {
        $this->testClient();

        if ($this->dataset_id === 0) {
            throw new InvalidConfigException(
                'The dataset_id must be specified',
            );
        }

        if ($this->owner_email === '') {
            throw new InvalidConfigException(
                'The owner_email must be specified',
            );
        }

        if ($this->buttons === []) {
            throw new InvalidConfigException(
                'At least one button must be specified',
            );
        }
    }

    /** @throws InvalidConfigException */
    private function testClient(): void
    {
        if ($this->host === '') {
            throw new InvalidConfigException(
                'The host must be specified',
            );
        }

        if ($this->clientId === '') {
            throw new InvalidConfigException(
                'The clientId must be specified',
            );
        }

        if ($this->clientSecret === '') {
            throw new InvalidConfigException(
                'The clientSecret must be specified',
            );
        }
    }
}
