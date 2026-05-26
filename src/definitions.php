<?php

declare(strict_types=1);

use Lits\Config\LibAnswersConfig;
use Lits\Framework;
use Lits\Settings;
use Lits\Springshare\LibAnswers;
use Psr\Cache\CacheItemPoolInterface as CacheItemPool;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Cache\Adapter\FilesystemAdapter;

return function (Framework $framework): void {
    $framework->addDefinition(
        LibAnswers::class,
        function (
            Settings $settings,
            CacheItemPool $cache,
        ): LibAnswers {
            assert($settings['libanswers'] instanceof LibAnswersConfig);

            $settings['libanswers']->test();

            return new LibAnswers(
                $settings['libanswers']->host,
                $settings['libanswers']->clientId,
                $settings['libanswers']->clientSecret,
                $cache,
            );
        },
    );

    $framework->addDefinition(
        CacheItemPool::class,
        function (Settings $settings): CacheItemPool {
            assert($settings['libanswers'] instanceof LibAnswersConfig);

            if (!is_null($settings['libanswers']->cache)) {
                return new FilesystemAdapter(
                    'libanswers',
                    0,
                    $settings['libanswers']->cache,
                );
            }

            return new ArrayAdapter();
        },
    );
};
