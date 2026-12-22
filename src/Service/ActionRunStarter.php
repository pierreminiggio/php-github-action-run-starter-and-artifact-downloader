<?php

namespace PierreMiniggio\GithubActionRunStarterAndArtifactDownloader\Service;

use PierreMiniggio\GithubActionRun\GithubActionRun;
use PierreMiniggio\GithubActionRunStarter\GithubActionRunStarter;
use PierreMiniggio\GithubActionRunStarter\GithubActionRunStarterException;
use PierreMiniggio\GithubActionRunStarterAndArtifactDownloader\GithubActionRunStarterAndArtifactDownloaderException;

/**
 * Dispatches a workflow run and locates it on Github. The logic lives in pierreminiggio/github-action-run-starter
 * (shared with other packages); this class only keeps this package's own exception type.
 */
class ActionRunStarter extends GithubActionRunStarter
{

    /**
     * @param array<string, mixed> $inputs
     *
     * @throws GithubActionRunStarterAndArtifactDownloaderException
     */
    public function startAndLocateRun(
        string $token,
        string $owner,
        string $repo,
        string $workflowIdOrWorkflowFileName,
        array $inputs = [],
        string $ref = 'main'
    ): GithubActionRun
    {
        try {
            return parent::startAndLocateRun($token, $owner, $repo, $workflowIdOrWorkflowFileName, $inputs, $ref);
        } catch (GithubActionRunStarterException $e) {
            throw GithubActionRunStarterAndArtifactDownloaderException::makeFromSharedException($e);
        }
    }
}
