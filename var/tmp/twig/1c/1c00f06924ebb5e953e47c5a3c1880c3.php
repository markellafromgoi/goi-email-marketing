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

/* @bundles/CoreBundle/EventListener/CommonStatsSubscriber.php */
class __TwigTemplate_ee3fe6de2780654c8063cef9db7b34fa extends Template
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

namespace Mautic\\CoreBundle\\EventListener;

use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Event\\StatsEvent;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Security\\Core\\Exception\\AccessDeniedException;

abstract class CommonStatsSubscriber implements EventSubscriberInterface
{
    /**
     * @var mixed[]
     */
    protected \$repositories = [];

    /**
     * @var array<string, mixed>
     */
    protected array \$selects = [];

    /**
     * @var array
     */
    protected \$permissions = [];

    public function __construct(
        protected CorePermissions \$security,
        protected EntityManager \$entityManager,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::LIST_STATS => [\x27onStatsFetch\x27, 0],
        ];
    }

    public function onStatsFetch(StatsEvent \$event): void
    {
        /** @var CommonRepository<object> \$repository */
        foreach (\$this->repositories as \$repository) {
            \$table = \$repository->getTableName();

            if (!\$event->isLookingForTable(\$table, \$repository)) {
                continue;
            }

            \$permissions  = \$this->permissions[\$table] ?? [];
            \$allowedJoins = [];

            foreach (\$permissions as \$tableAlias => \$permBase) {
                // It\x27s an admin, don\x27t check any further
                if (\x27admin\x27 === \$permBase && \$this->security->isAdmin()) {
                    continue;
                }

                // This user can view everything from this entity, don\x27t check any furher
                if (\$this->security->checkPermissionExists(\$permBase.\x27:view\x27) && \$this->security->isGranted(\$permBase.\x27:view\x27)) {
                    continue;
                }

                // This user can view own entities, limit the search
                if (\$this->security->checkPermissionExists(\$permBase.\x27:viewother\x27) && \$this->security->isGranted(\$permBase.\x27:viewother\x27)
                ) {
                    \$userId = \$event->getUser()->getId();
                    \$where  = [
                        \x27internal\x27 => true,
                        \x27expr\x27     => \x27formula\x27,
                    ];

                    // In case the table alias is defined as an association such as stat.email
                    \$aliasParts = explode(\x27.\x27, \$tableAlias);
                    \$tableAlias = array_pop(\$aliasParts);

                    if (\x27lead:leads\x27 === \$permBase) {
                        // Acknowledge owner then created_by
                        \$where[\x27value\x27] = \"IF (\$tableAlias.owner_id IS NOT NULL, \$tableAlias.owner_id, \$tableAlias.created_by) = \$userId\";
                    } else {
                        \$where[\x27value\x27] = \"\$tableAlias.created_by = \$userId\";
                    }
                    \$event->addWhere(\$where);

                    \$allowedJoins[] = \$tableAlias;
                    continue;
                }

                throw new AccessDeniedException(sprintf(\x27You do not have the view permission to load data from the %s table\x27, \$tableAlias));
            }

            \$select = \$this->selects[\$table] ?? null;
            \$event->setSelect(\$select)->setRepository(\$repository, \$allowedJoins);
        }
    }

    /**
     * Restrict stats based on contact permissions.
     *
     * @return \$this
     */
    protected function addContactRestrictedRepositories(array \$repoNames)
    {
        return \$this->addRestrictedRepostories(\$repoNames, [\x27lead\x27 => \x27lead:leads\x27]);
    }

    protected function addRestrictedRepostories(array \$repoNames, array \$permissions)
    {
        foreach (\$repoNames as \$repoName) {
            \$repo                      = \$this->entityManager->getRepository(\$repoName);
            \$this->repositories[]      = \$repo;
            \$table                     = \$repo->getTableName();
            \$this->permissions[\$table] = \$permissions;
        }

        return \$this;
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
        return "@bundles/CoreBundle/EventListener/CommonStatsSubscriber.php";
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
        return new Source("", "@bundles/CoreBundle/EventListener/CommonStatsSubscriber.php", "/var/www/html/mautic/app/bundles/CoreBundle/EventListener/CommonStatsSubscriber.php");
    }
}
