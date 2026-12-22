<?php

namespace PierreMiniggio\GithubActionRunStarterAndArtifactDownloader;

use PierreMiniggio\GithubActionArtifactDownloader\GithubActionArtifactDownloader;
use PierreMiniggio\GithubActionRunArtifactsLister\GithubActionRunArtifactsLister;
use PierreMiniggio\GithubActionRunCreator\GithubActionRunCreator;
use PierreMiniggio\GithubActionRunDeleter\GithubActionRunDeleter;
use PierreMiniggio\GithubActionRunDetailer\GithubActionRunDetailer;
use PierreMiniggio\GithubActionRunsLister\GithubActionRunsLister;
use PierreMiniggio\GithubActionRunStarter\GithubActionRunner;
use PierreMiniggio\GithubActionRunStarter\GithubActionRunStarterException;
use PierreMiniggio\GithubActionRunStarterAndArtifactDownloader\Service\ActionRunStarter;
use PierreMiniggio\GithubActionRunStarterAndArtifactDownloader\Service\RunCompletionResolver;

class GithubActionRunStarterAndArtifactDownloader
{
    use HasRunCreationCheckSettings;

    private RunCompletionResolver $runCompletionResolver;

    private GithubActionRunner $runner;

    public function __construct(
        GithubActionRunsLister $runLister,
        GithubActionRunCreator $runCreator,
        MostRecentRunFinder $mostRecentRunFinder,
        GithubActionRunDetailer $runDetailer,
        GithubActionRunArtifactsLister $artifactLister,
        GithubActionArtifactDownloader $artifactDownloader,
        GithubActionRunDeleter $runDeleter
    )
    {
        $this->runStarter = new ActionRunStarter($runLister, $runCreator, $mostRecentRunFinder);
        $this->runner = new GithubActionRunner($this->runStarter, $runDetailer);
        $this->runCompletionResolver = new RunCompletionResolver($artifactLister, $artifactDownloader, $runDeleter);
    }

    /**
     * @param array<string, mixed> $inputs
     * @param int $refreshTime in seconds
     *
     * @return string[] artifacts' file paths
     *
     * @throws GithubActionRunStarterAndArtifactDownloaderException
     */
    public function runActionAndGetArtifacts(
        string $token,
        string $owner,
        string $repo,
        string $workflowIdOrWorkflowFileName,
        int $refreshTime = 30,
        int $retries = 0,
        array $inputs = [],
        string $ref = 'main',
        bool $deleteAfterDownloading = false
    ): array
    {
        try {
            $currentRun = $this->runner->runToCompletion(
                $token,
                $owner,
                $repo,
                $workflowIdOrWorkflowFileName,
                $refreshTime,
                $retries,
                $inputs,
                $ref
            );
        } catch (GithubActionRunStarterException $e) {
            throw GithubActionRunStarterAndArtifactDownloaderException::makeFromSharedException($e);
        }

        return $this->runCompletionResolver->resolve($token, $owner, $repo, $currentRun, $deleteAfterDownloading);
    }
}
