<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @bundles/CoreBundle/Helper/UpdateHelper.php */
class __TwigTemplate_e7010d915af1a99e586f4caada0b3581 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<?php

namespace Mautic\\CoreBundle\\Helper;

use GuzzleHttp\\Client;
use GuzzleHttp\\Exception\\RequestException;
use Mautic\\CoreBundle\\Helper\\Update\\Exception\\CouldNotFetchLatestVersionException;
use Mautic\\CoreBundle\\Helper\\Update\\Exception\\LatestVersionSupportedException;
use Mautic\\CoreBundle\\Helper\\Update\\Exception\\UpdateCacheDataNeedsToBeRefreshedException;
use Mautic\\CoreBundle\\Helper\\Update\\Github\\Release;
use Mautic\\CoreBundle\\Helper\\Update\\Github\\ReleaseParser;
use Mautic\\CoreBundle\\Helper\\Update\\PreUpdateChecks\\PreUpdateCheckError;
use Mautic\\CoreBundle\\Helper\\Update\\PreUpdateChecks\\PreUpdateCheckResult;
use Mautic\\CoreBundle\\Release\\Metadata;
use Monolog\\Logger;

/**
 * Helper class for fetching update data.
 */
class UpdateHelper
{
    private string \$phpVersion;

    /**
     * @var string
     */
    private \$mauticVersion;

    public function __construct(
        private PathsHelper \$pathsHelper,
        private Logger \$logger,
        private CoreParametersHelper \$coreParametersHelper,
        private Client \$client,
        private ReleaseParser \$releaseParser,
        private PreUpdateCheckHelper \$preUpdateCheckHelper,
    ) {
        \$this->mauticVersion = defined(\x27MAUTIC_VERSION\x27) ? MAUTIC_VERSION : \x27unknown\x27;
        \$this->phpVersion    = defined(\x27PHP_VERSION\x27) ? PHP_VERSION : \x27unknown\x27;
    }

    /**
     * Fetches a download package from the remote server.
     *
     * @param string \$package
     */
    public function fetchPackage(\$package): array
    {
        // GET the update data
        try {
            \$response = \$this->client->request(\x27GET\x27, \$package);
            if (200 !== \$response->getStatusCode()) {
                throw new \\Exception(\x27error code \x27.\$response->getStatusCode());
            }

            \$data = \$response->getBody()->getContents();
        } catch (\\Exception \$exception) {
            \$this->logger->error(\x27An error occurred while attempting to fetch the package: \x27.\$exception->getMessage());

            return [
                \x27error\x27   => true,
                \x27message\x27 => \x27mautic.core.updater.error.fetching.package\x27,
            ];
        }

        // Set the filesystem target
        \$target = \$this->pathsHelper->getSystemPath(\x27cache\x27).\x27/\x27.basename(\$package);

        // Write the response to the filesystem
        file_put_contents(\$target, \$data);

        // Return an array for the sake of consistency
        return [
            \x27error\x27 => false,
        ];
    }

    /**
     * Retrieves the update data from our home server.
     *
     * @param bool \$overrideCache
     */
    public function fetchData(\$overrideCache = false): array
    {
        \$cacheFile       = \$this->pathsHelper->getSystemPath(\x27cache\x27).\x27/lastUpdateCheck.txt\x27;
        \$updateStability = \$this->coreParametersHelper->get(\x27update_stability\x27);

        try {
            if (!\$overrideCache && is_readable(\$cacheFile)) {
                return \$this->checkCachedUpdateData(\$cacheFile, \$updateStability);
            }
        } catch (UpdateCacheDataNeedsToBeRefreshedException \$exception) {
            // Fetch a fresh list
        }

        // Send statistics if enabled
        \$this->sendStats();

        // Fetch the latest version
        try {
            \$release = \$this->fetchLatestCompatibleVersion(\$updateStability);
        } catch (LatestVersionSupportedException) {
            return [
                \x27error\x27   => false,
                \x27message\x27 => \x27mautic.core.updater.running.latest.version\x27,
            ];
        } catch (CouldNotFetchLatestVersionException) {
            return [
                \x27error\x27   => true,
                \x27message\x27 => \x27mautic.core.updater.error.fetching.updates\x27,
            ];
        } catch (RequestException \$exception) {
            if (!empty(\$exception->getResponse())) {
                \$this->logger->error(
                    sprintf(
                        \x27UPDATE CHECK: Could not fetch a release list: %s (%s)\x27,
                        \$exception->getResponse()->getStatusCode(),
                        \$exception->getResponse()->getReasonPhrase()
                    )
                );
            } else {
                \$this->logger->error(
                    sprintf(
                        \x27UPDATE CHECK: Could not fetch a release list: %s\x27,
                        \$exception->getMessage()
                    )
                );
            }

            return [
                \x27error\x27   => true,
                \x27message\x27 => \x27mautic.core.updater.error.fetching.updates\x27,
            ];
        } catch (\\Exception \$exception) {
            \$this->logger->error(sprintf(\x27UPDATE CHECK: %s\x27, \$exception->getMessage()));

            return [
                \x27error\x27   => true,
                \x27message\x27 => \x27mautic.core.updater.error.fetching.updates\x27,
            ];
        }

        // The user is able to update to the latest version, cache the data first
        \$data = [
            \x27error\x27        => false,
            \x27message\x27      => \x27mautic.core.updater.update.available\x27,
            \x27version\x27      => \$release->getVersion(),
            \x27announcement\x27 => \$release->getAnnouncementUrl(),
            \x27package\x27      => \$release->getDownloadUrl(),
            \x27stability\x27    => \$release->getStability(),
            \x27checkedTime\x27  => time(),
            \x27metadata\x27     => \$release->getMetadata(),
        ];

        file_put_contents(\$cacheFile, json_encode(\$data));

        return \$data;
    }

    /**
     * Runs all pre-update checks. This returns an array of PreUpdateCheckResult objects,
     * which you can loop through to see if all checks passed.
     *
     * @return PreUpdateCheckResult[]
     */
    public function runPreUpdateChecks(): array
    {
        \$checkResults = [];
        \$checks       = \$this->preUpdateCheckHelper->getChecks();
        \$updateData   = \$this->fetchData();

        if (true === \$updateData[\x27error\x27]) {
            \$checkResults[] = new PreUpdateCheckResult(false, null, [new PreUpdateCheckError(\$updateData[\x27message\x27])]);
        } elseif (false === \$updateData[\x27error\x27] && \x27mautic.core.updater.running.latest.version\x27 === \$updateData[\x27message\x27]) {
            // If we\x27re already running the latest version, let\x27s consider that an error so that the updater doesn\x27t accidentally continue.
            \$checkResults[] = new PreUpdateCheckResult(false, null, [new PreUpdateCheckError(\x27mautic.core.updater.running.latest.version\x27)]);
        } elseif (empty(\$updateData[\x27metadata\x27])) {
            \$checkResults[] = new PreUpdateCheckResult(false, null, [new PreUpdateCheckError(\x27mautic.core.update.check.error.release_data\x27)]);
        }

        if (!empty(\$checkResults)) {
            return \$checkResults;
        }

        foreach (\$checks as \$check) {
            \$check->setUpdateCandidateMetadata(\$updateData[\x27metadata\x27]);

            try {
                \$checkResults[] = \$check->runCheck();
            } catch (\\Exception \$e) {
                // Checks are supposed to catch errors themselves and return them in their PreUpdateCheckResult, but we catch here just in case.
                \$checkResults[] = new PreUpdateCheckResult(false, \$check, [new PreUpdateCheckError(\x27Unknown error while running \x27.\$check::class.\x27: \x27.\$e->getMessage())]);
            }
        }

        return \$checkResults;
    }

    private function sendStats(): void
    {
        if (!\$statUrl = \$this->coreParametersHelper->get(\x27stats_update_url\x27)) {
            // Stat collection disabled
            return;
        }

        // Before processing the update data, send up our metrics
        try {
            \$key           = \$this->coreParametersHelper->get(\x27secret_key\x27);
            \$dbDriver      = \$this->coreParametersHelper->get(\x27db_driver\x27);
            \$installSource = \$this->coreParametersHelper->get(\x27install_source\x27, \x27Mautic\x27);

            // Generate a unique instance ID for the site
            \$instanceId = hash(\x27sha1\x27, \$key.\$installSource.\$dbDriver);

            \$data = array_map(
                \x27trim\x27,
                [
                    \x27application\x27   => \x27Mautic\x27,
                    \x27version\x27       => \$this->mauticVersion,
                    \x27phpVersion\x27    => \$this->phpVersion,
                    \x27dbDriver\x27      => \$dbDriver,
                    \x27serverOs\x27      => \$this->getServerOs(),
                    \x27instanceId\x27    => \$instanceId,
                    \x27installSource\x27 => \$installSource,
                ]
            );

            \$options = [
                \\GuzzleHttp\\RequestOptions::FORM_PARAMS     => \$data,
                \\GuzzleHttp\\RequestOptions::CONNECT_TIMEOUT => 10,
                \\GuzzleHttp\\RequestOptions::HEADERS         => [
                    \x27Accept\x27 => \x27*/*\x27,
                ],
            ];

            \$this->client->request(\x27POST\x27, \$statUrl, \$options);
        } catch (RequestException \$exception) {
            if (!empty(\$exception->getResponse())) {
                \$this->logger->error(
                    sprintf(
                        \x27STAT UPDATE: Error communicating with the stat server: %s (%s)\x27,
                        \$exception->getResponse()->getStatusCode(),
                        \$exception->getResponse()->getReasonPhrase()
                    )
                );
            } else {
                \$this->logger->error(
                    sprintf(
                        \x27STAT UPDATE: Error communicating with the stat server: %s\x27,
                        \$exception->getMessage()
                    )
                );
            }
        } catch (\\Exception \$exception) {
            // Not so concerned about failures here, move along
            \$this->logger->error(sprintf(\x27STAT UPDATE: %s\x27, \$exception->getMessage()));
        }
    }

    /**
     * @throws UpdateCacheDataNeedsToBeRefreshedException
     */
    private function checkCachedUpdateData(string \$cacheFile, string \$updateStability): array
    {
        // Check if we have a cache file and try to return cached data if so
        \$update = json_decode(file_get_contents(\$cacheFile), true);

        if (!empty(\$update[\x27metadata\x27])) {
            \$update[\x27metadata\x27] = new Metadata(\$update[\x27metadata\x27]);
        }

        // Check if the user has changed the update channel, if so the cache is invalidated
        \$expiredAt = strtotime(\x27-3 hours\x27);
        if (\$update[\x27stability\x27] !== \$updateStability || \$update[\x27checkedTime\x27] <= \$expiredAt) {
            throw new UpdateCacheDataNeedsToBeRefreshedException();
        }

        return \$update;
    }

    /**
     * @throws CouldNotFetchLatestVersionException
     * @throws LatestVersionSupportedException
     */
    private function fetchLatestCompatibleVersion(string \$updateStability): Release
    {
        // Check if the in-app updater is enabled
        if (!\$updateUrl = \$this->coreParametersHelper->get(\x27system_update_url\x27)) {
            // In app updating is disabled
            throw new LatestVersionSupportedException();
        }

        // Fetch a new list of data
        \$response = \$this->client->request(\x27GET\x27, \$updateUrl);
        if (200 !== \$response->getStatusCode()) {
            // Log the error
            \$this->logger->error(
                sprintf(
                    \x27UPDATE CHECK: Failed fetching releases: %s (%s)\x27,
                    \$response->getStatusCode(),
                    \$response->getReasonPhrase()
                )
            );

            throw new CouldNotFetchLatestVersionException();
        }

        \$releases = json_decode(\$response->getBody()->getContents(), true);
        if (empty(\$releases)) {
            \$this->logger->error(sprintf(\x27UPDATE CHECK FAILED: response body for %s is not json\x27, \$updateUrl));

            throw new CouldNotFetchLatestVersionException();
        }

        return \$this->releaseParser->getLatestSupportedRelease(\$releases, \$this->mauticVersion, \$updateStability);
    }

    /**
     * Tries to get server OS.
     *
     * @return string
     */
    private function getServerOs()
    {
        if (function_exists(\x27php_uname\x27)) {
            return php_uname(\x27s\x27).\x27 \x27.php_uname(\x27r\x27);
        } elseif (defined(\x27PHP_OS\x27)) {
            return PHP_OS;
        }

        return \x27unknown\x27;
    }
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Helper/UpdateHelper.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/CoreBundle/Helper/UpdateHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/UpdateHelper.php");
    }
}
