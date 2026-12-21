<?php

declare(strict_types=1);

namespace Staccato\Tests\Fixtures;

use Staccato\Event\SiteBuiltEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * Listens to SiteBuiltEvent the way an application does, as an autoconfigured service.
 */
#[AsEventListener]
final class SiteBuiltRecorder
{
    /** @var list<string> */
    public array $buildDirectories = [];

    public function __invoke(SiteBuiltEvent $event): void
    {
        $this->buildDirectories[] = $event->buildDirectory;
    }
}
