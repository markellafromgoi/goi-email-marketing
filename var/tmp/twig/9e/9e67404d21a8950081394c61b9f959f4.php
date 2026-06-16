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

/* @bundles/MarketplaceBundle/Controller/AjaxController.php */
class __TwigTemplate_4f18d48c9886bfb5cd2d28ff72377cf2 extends Template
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

declare(strict_types=1);

namespace Mautic\\MarketplaceBundle\\Controller;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\CacheHelper;
use Mautic\\CoreBundle\\Helper\\ComposerHelper;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\MarketplaceBundle\\Security\\Permissions\\MarketplacePermissions;
use Mautic\\MarketplaceBundle\\Service\\Config;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;

class AjaxController extends CommonAjaxController
{
    public function __construct(
        private ComposerHelper \$composer,
        private CacheHelper \$cacheHelper,
        private LoggerInterface \$logger,
        private Config \$config,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        UserHelper \$userHelper,
        CoreParametersHelper \$coreParametersHelper,
        EventDispatcherInterface \$dispatcher,
        Translator \$translator,
        FlashBag \$flashBag,
        RequestStack \$requestStack,
        CorePermissions \$security,
    ) {
        parent::__construct(\$doctrine, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    public function installPackageAction(Request \$request): JsonResponse
    {
        if (!\$this->config->marketplaceIsEnabled()) {
            return \$this->sendJsonResponse([
                \x27error\x27 => \$this->translator->trans(\x27marketplace.package.request.marketplace_disabled\x27),
            ], Response::HTTP_BAD_REQUEST);
        }

        if (!\$this->security->isGranted(MarketplacePermissions::CAN_INSTALL_PACKAGES)
            || !\$this->config->isComposerEnabled()) {
            return \$this->sendJsonResponse([
                \x27error\x27 => \$this->translator->trans(\x27marketplace.package.request.no_permissions\x27),
            ], Response::HTTP_FORBIDDEN);
        }

        \$data   = json_decode(\$request->getContent(), true);

        if (empty(\$data[\x27vendor\x27]) || empty(\$data[\x27package\x27])) {
            return \$this->sendJsonResponse([
                \x27error\x27 => \$this->translator->trans(\x27marketplace.package.request.details.missing\x27),
            ], 400);
        }

        \$packageName = \$data[\x27vendor\x27].\x27/\x27.\$data[\x27package\x27];

        if (\$this->composer->isInstalled(\$packageName)) {
            return \$this->sendJsonResponse([
                \x27error\x27 => \$this->translator->trans(\x27marketplace.package.install.already.installed\x27),
            ], 400);
        }

        try {
            \$installResult = \$this->composer->install(\$packageName);

            if (Command::SUCCESS !== \$installResult->exitCode) {
                return \$this->installError(new \\Exception(\$installResult->output));
            }
        } catch (\\Exception \$e) {
            return \$this->installError(\$e);
        }

        // Note: do not do anything except returning a response after clearing the cache to prevent errors
        \$clearCacheResult = \$this->clearCacheOrReturnError();

        if (null !== \$clearCacheResult) {
            return \$clearCacheResult;
        }

        return new JsonResponse([\x27success\x27 => true]);
    }

    public function removePackageAction(Request \$request): JsonResponse
    {
        if (!\$this->config->marketplaceIsEnabled()) {
            return \$this->sendJsonResponse([
                \x27error\x27 => \$this->translator->trans(\x27marketplace.package.request.marketplace_disabled\x27),
            ], Response::HTTP_BAD_REQUEST);
        }

        if (!\$this->security->isGranted(MarketplacePermissions::CAN_REMOVE_PACKAGES)
            || !\$this->config->isComposerEnabled()) {
            return \$this->sendJsonResponse([
                \x27error\x27 => \$this->translator->trans(\x27marketplace.package.request.no_permissions\x27),
            ], Response::HTTP_FORBIDDEN);
        }

        \$data   = json_decode(\$request->getContent(), true);

        if (empty(\$data[\x27vendor\x27]) || empty(\$data[\x27package\x27])) {
            return \$this->sendJsonResponse([
                \x27error\x27 => \$this->translator->trans(\x27marketplace.package.request.details.missing\x27),
            ], 400);
        }

        \$packageName = \$data[\x27vendor\x27].\x27/\x27.\$data[\x27package\x27];

        if (!\$this->composer->isInstalled(\$packageName)) {
            return \$this->sendJsonResponse([
                \x27error\x27 => \$this->translator->trans(\x27marketplace.package.remove.not.installed\x27),
            ], 400);
        }

        try {
            \$removeResult = \$this->composer->remove(\$packageName);

            if (0 !== \$removeResult->exitCode) {
                return \$this->removeError(new \\Exception(\$removeResult->output));
            }
        } catch (\\Exception \$e) {
            return \$this->removeError(\$e);
        }

        // Note: do not do anything except returning a response after clearing the cache to prevent errors
        \$clearCacheResult = \$this->clearCacheOrReturnError();

        if (null !== \$clearCacheResult) {
            return \$clearCacheResult;
        }

        return new JsonResponse([\x27success\x27 => true]);
    }

    private function clearCacheOrReturnError(): ?JsonResponse
    {
        try {
            \$exitCode = \$this->cacheHelper->clearSymfonyCache();

            if (0 !== \$exitCode) {
                \$this->logger->error(\x27Could not clear Mautic\\\x27s cache. Please try again.\x27);

                return \$this->sendJsonResponse([
                    \x27error\x27 => \$this->translator->trans(\x27marketplace.package.cache.clear.failed\x27),
                ], 500);
            }
        } catch (\\Exception \$e) {
            \$this->logger->error(\x27Could not clear Mautic\\\x27s cache. Details: \x27.\$e->getMessage());

            return \$this->sendJsonResponse([
                \x27error\x27 => \$this->translator->trans(\x27marketplace.package.cache.clear.failed\x27),
            ], 500);
        }

        return null;
    }

    private function installError(\\Exception \$e): JsonResponse
    {
        \$this->logger->error(\x27Installation of plugin through Composer has failed: \x27.\$e->getMessage());

        return \$this->sendJsonResponse([
            \x27error\x27 => \$this->translator->trans(\x27marketplace.package.install.failed\x27),
        ], 500);
    }

    private function removeError(\\Exception \$e): JsonResponse
    {
        \$this->logger->error(\x27Error while removing package through Composer: \x27.\$e->getMessage());

        return \$this->sendJsonResponse([
            \x27error\x27 => \$this->translator->trans(\x27marketplace.package.remove.failed\x27),
        ], 500);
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
        return "@bundles/MarketplaceBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/MarketplaceBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/MarketplaceBundle/Controller/AjaxController.php");
    }
}
