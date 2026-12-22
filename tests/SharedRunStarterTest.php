<?php

namespace PierreMiniggio\GithubActionRunStarterAndArtifactDownloaderTest;

use PHPUnit\Framework\TestCase;
use PierreMiniggio\GithubActionRunCreator\GithubActionRunCreator;
use PierreMiniggio\GithubActionRunsLister\GithubActionRunsLister;
use PierreMiniggio\GithubActionRunStarter\GithubActionRunStarter;
use PierreMiniggio\GithubActionRunStarterAndArtifactDownloader\GithubActionRunStarterAndArtifactDownloaderException;
use PierreMiniggio\GithubActionRunStarterAndArtifactDownloader\MostRecentRunFinder;
use PierreMiniggio\GithubActionRunStarterAndArtifactDownloader\Service\ActionRunStarter;

/**
 * The "start and locate" logic lives once, in pierreminiggio/github-action-run-starter: these classes only adapt it.
 */
class SharedRunStarterTest extends TestCase
{

    public function testTheOldFinderIsTheSharedFinder(): void
    {
        self::assertInstanceOf(\PierreMiniggio\GithubActionRunStarter\MostRecentRunFinder::class, new MostRecentRunFinder());
    }

    public function testTheServiceIsTheSharedStarter(): void
    {
        $starter = new ActionRunStarter(
            $this->createMock(GithubActionRunsLister::class),
            $this->createMock(GithubActionRunCreator::class),
            new MostRecentRunFinder()
        );

        self::assertInstanceOf(GithubActionRunStarter::class, $starter);
    }

    public function testFailuresKeepBeingReportedWithThePackagesOwnException(): void
    {
        $lister = $this->createMock(GithubActionRunsLister::class);
        $lister->method('list')->willThrowException(new \RuntimeException('lister down'));
        $starter = new ActionRunStarter($lister, $this->createMock(GithubActionRunCreator::class), new MostRecentRunFinder());

        $this->expectException(GithubActionRunStarterAndArtifactDownloaderException::class);
        $this->expectExceptionMessage('RuntimeException : lister down');

        $starter->startAndLocateRun('token', 'owner', 'repo', 'wf.yml');
    }
}
