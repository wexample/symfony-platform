<?php

declare(strict_types=1);

namespace Wexample\SymfonyPlatform\Tests\Unit\Service;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Wexample\SymfonyPlatform\Entity\Configuration;
use Wexample\SymfonyPlatform\Service\ConfigurationHydrator;

class ConfigurationHydratorTest extends TestCase
{
    private const string RECORD = '/data/configuration/0196f3a2-7c1e-7b4d-9a52-3f6d1c8e2b70.yml';

    public function testARecordIsIdentifiedByItsFileName(): void
    {
        $configuration = new Configuration(self::RECORD);

        self::assertSame('0196f3a2-7c1e-7b4d-9a52-3f6d1c8e2b70', (string) $configuration->getId());
        self::assertSame(self::RECORD, $configuration->getPath());
    }

    public function testAFileNotNamedByAnIdentityIsRefused(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Configuration('/data/configuration/menu.yml');
    }

    public function testWhatIsHydratedIsDumpedBackAsItWas(): void
    {
        $hydrator = new ConfigurationHydrator();
        $values = [
            ConfigurationHydrator::KEY_KEY => 'ui.menu.collapsed',
            ConfigurationHydrator::KEY_VALUE => ['left' => true, 'width' => 240],
            ConfigurationHydrator::KEY_PRELOAD => true,
        ];

        $configuration = $hydrator->hydrate(new Configuration(self::RECORD), $values);

        self::assertSame('ui.menu.collapsed', $configuration->getKey());
        self::assertSame($values, $hydrator->dump($configuration));
    }

    public function testWhatARecordDoesNotSayIsEmptyRatherThanMissing(): void
    {
        $hydrator = new ConfigurationHydrator();

        self::assertSame(
            [
                ConfigurationHydrator::KEY_KEY => '',
                ConfigurationHydrator::KEY_VALUE => null,
                ConfigurationHydrator::KEY_PRELOAD => false,
            ],
            $hydrator->dump($hydrator->hydrate(new Configuration(self::RECORD), []))
        );
    }

    public function testPreloadIsReadAsAFlag(): void
    {
        $hydrator = new ConfigurationHydrator();

        self::assertTrue($hydrator->hydrate(new Configuration(self::RECORD), [ConfigurationHydrator::KEY_PRELOAD => 1])->isPreload());
        self::assertFalse($hydrator->hydrate(new Configuration(self::RECORD), [ConfigurationHydrator::KEY_PRELOAD => 0])->isPreload());
    }
}
