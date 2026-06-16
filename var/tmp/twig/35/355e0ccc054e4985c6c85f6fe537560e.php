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

/* @bundles/IntegrationsBundle/Sync/Notification/Helper/UserNotificationBuilder.php */
class __TwigTemplate_95e68f638204d9f5f98c20468fad38b4 extends Template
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

namespace Mautic\\IntegrationsBundle\\Sync\\Notification\\Helper;

use Mautic\\IntegrationsBundle\\Sync\\Exception\\ObjectNotSupportedException;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class UserNotificationBuilder
{
    public function __construct(
        private UserHelper \$userHelper,
        private OwnerProvider \$ownerProvider,
        private RouteHelper \$routeHelper,
        private TranslatorInterface \$translator,
    ) {
    }

    /**
     * @return int[]
     *
     * @throws ObjectNotSupportedException
     */
    public function getUserIds(string \$mauticObject, int \$id): array
    {
        \$owners = \$this->ownerProvider->getOwnersForObjectIds(\$mauticObject, [\$id]);

        if (!empty(\$owners[0][\x27owner_id\x27])) {
            return [(int) \$owners[0][\x27owner_id\x27]];
        }

        return \$this->userHelper->getAdminUsers();
    }

    public function buildLink(string \$mauticObject, int \$id, string \$linkText): string
    {
        return \$this->routeHelper->getLink(\$mauticObject, \$id, \$linkText);
    }

    public function formatHeader(string \$integrationDisplayName, string \$objectDisplayName): string
    {
        return \$this->translator->trans(
            \x27mautic.integration.sync.user_notification.header\x27,
            [
                \x27%integration%\x27 => \$integrationDisplayName,
                \x27%object%\x27      => \$objectDisplayName,
            ]
        );
    }

    public function formatMessage(string \$message, string \$link): string
    {
        return \$this->translator->trans(
            \x27mautic.integration.sync.user_notification.sync_error\x27,
            [
                \x27%name%\x27    => \$link,
                \x27%message%\x27 => \$message,
            ]
        );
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
        return "@bundles/IntegrationsBundle/Sync/Notification/Helper/UserNotificationBuilder.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Sync/Notification/Helper/UserNotificationBuilder.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Sync/Notification/Helper/UserNotificationBuilder.php");
    }
}
