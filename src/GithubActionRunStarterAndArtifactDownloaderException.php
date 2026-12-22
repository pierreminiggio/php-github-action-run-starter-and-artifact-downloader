<?php

namespace PierreMiniggio\GithubActionRunStarterAndArtifactDownloader;

use Exception;
use PierreMiniggio\GithubActionRunStarter\GithubActionRunStarterException;

class GithubActionRunStarterAndArtifactDownloaderException extends Exception
{
    /**
     * Same message as the shared package's exception, this package's exception type.
     */
    public static function makeFromSharedException(GithubActionRunStarterException $e): self
    {
        return new self($e->getMessage(), 0, $e->getPrevious() ?? $e);
    }

    public static function makeFromException(Exception $e): self
    {
        return new self(get_class($e) . ' : ' . $e->getMessage(), 0, $e);
    }
}
