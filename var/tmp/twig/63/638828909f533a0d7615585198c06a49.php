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

/* @bundles/CoreBundle/Helper/MaxMindDoNotSellDownloadHelper.php */
class __TwigTemplate_de5dae39efc8ee072c27e4c7ad03340c extends Template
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

use Psr\\Log\\LoggerInterface;
use Symfony\\Contracts\\HttpClient\\Exception\\TransportExceptionInterface;
use Symfony\\Contracts\\HttpClient\\HttpClientInterface;

class MaxMindDoNotSellDownloadHelper
{
    /**
     * @var string
     */
    public const REMOTE_DATA = \x27https://api.maxmind.com/privacy/exclusions\x27;

    /**
     * @var array<string>
     */
    private array \$auth;

    /**
     * @var string
     */
    private \$listPath;

    public function __construct(
        \$auth,
        private LoggerInterface \$logger,
        private HttpClientInterface \$httpClient,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        \$this->auth       = explode(\x27:\x27, (string) \$auth, 2);
        \$this->listPath   = \$coreParametersHelper->get(\x27maxmind_do_not_sell_list_path\x27) ?? \x27\x27;
    }

    public function downloadRemoteDataStore(): bool
    {
        if (empty(\$this->getUser()) || empty(\$this->getPassword())) {
            \$this->logger->error(\x27Missing user ID or license key for MaxMind\x27);

            return false;
        }

        if (empty(\$this->listPath)) {
            \$this->logger->error(\x27Missing file path\x27);

            return false;
        }

        \$httpClientOptions = [
            \x27auth_basic\x27 => [\$this->getUser(), \$this->getPassword()],
        ];

        try {
            \$response = \$this->httpClient->request(\x27GET\x27,
                \$this->getRemoteDataStoreDownloadUrl(),
                \$httpClientOptions);
        } catch (TransportExceptionInterface \$e) {
            \$this->logger->error(\x27Failed to fetch remote Do Not Sell data: \x27.\$e->getMessage());

            return false;
        }

        try {
            if (\$response->getStatusCode() < 200 || \$response->getStatusCode() >= 300) {
                \$this->logger->error(\x27Wrong status code for Do Not Sell data: \x27.\$response->getStatusCode());

                return false;
            }
            \$responseContent = \$response->getContent();
        } catch (\\Throwable \$e) {
            \$this->logger->error(\x27Failed to get content from remote Do Not Sell data: \x27.\$e->getMessage());

            return false;
        }

        return (bool) file_put_contents(\$this->getLocalDataStoreFilepath(), \$responseContent);
    }

    /**
     * Service URL.
     */
    public function getRemoteDataStoreDownloadUrl(): string
    {
        return self::REMOTE_DATA;
    }

    /**
     * Filepath to the local file.
     *
     * @return string
     */
    public function getLocalDataStoreFilepath()
    {
        return \$this->listPath;
    }

    private function getUser(): string
    {
        return \$this->getAuthPart(0);
    }

    protected function getPassword(): string
    {
        return \$this->getAuthPart(1);
    }

    /**
     * @param int \$position
     */
    private function getAuthPart(\$position): string
    {
        if (array_key_exists(\$position, \$this->auth)) {
            return \$this->auth[\$position];
        }

        return \x27\x27;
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
        return "@bundles/CoreBundle/Helper/MaxMindDoNotSellDownloadHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/MaxMindDoNotSellDownloadHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/MaxMindDoNotSellDownloadHelper.php");
    }
}
