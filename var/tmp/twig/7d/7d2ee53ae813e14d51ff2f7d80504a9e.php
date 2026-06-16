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

/* @bundles/IntegrationsBundle/Sync/Notification/Helper/UserHelper.php */
class __TwigTemplate_c460cfc6c20e2b6182d786739fa258a3 extends Template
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

use Doctrine\\DBAL\\Connection;

class UserHelper
{
    public function __construct(
        private Connection \$connection,
    ) {
    }

    public function getAdminUsers(): array
    {
        \$qb      = \$this->connection->createQueryBuilder();
        \$results = \$qb->select(\x27u.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27)
            ->join(\x27u\x27, MAUTIC_TABLE_PREFIX.\x27roles\x27, \x27r\x27, \x27r.id = u.role_id\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->eq(\x27r.is_published\x27, 1),
                    \$qb->expr()->eq(\x27r.is_admin\x27, 1),
                    \$qb->expr()->eq(\x27u.is_published\x27, 1)
                )
            )
            ->executeQuery()
            ->fetchAllAssociative();

        \$admins = [];
        foreach (\$results as \$result) {
            \$admins[] = (int) \$result[\x27id\x27];
        }

        return \$admins;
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
        return "@bundles/IntegrationsBundle/Sync/Notification/Helper/UserHelper.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Sync/Notification/Helper/UserHelper.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Sync/Notification/Helper/UserHelper.php");
    }
}
