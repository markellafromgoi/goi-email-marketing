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

/* @bundles/LeadBundle/Security/Permissions/LeadPermissions.php */
class __TwigTemplate_11ebd02b0f1ecc65fed8ee1c5a0a4a1d extends Template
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

namespace Mautic\\LeadBundle\\Security\\Permissions;

use Mautic\\CoreBundle\\Security\\Permissions\\AbstractPermissions;
use Mautic\\UserBundle\\Form\\Type\\PermissionListType;
use Symfony\\Component\\Form\\FormBuilderInterface;

class LeadPermissions extends AbstractPermissions
{
    public const LISTS_VIEW         = \x27lead:lists:view\x27;
    public const LISTS_VIEW_OWN     = \x27lead:lists:viewown\x27;
    public const LISTS_VIEW_OTHER   = \x27lead:lists:viewother\x27;
    public const LISTS_EDIT_OWN     = \x27lead:lists:editown\x27;
    public const LISTS_EDIT_OTHER   = \x27lead:lists:editother\x27;
    public const LISTS_CREATE       = \x27lead:lists:create\x27;
    public const LISTS_DELETE_OWN   = \x27lead:lists:deleteown\x27;
    public const LISTS_DELETE_OTHER = \x27lead:lists:deleteother\x27;
    public const LISTS_FULL         = \x27lead:lists:full\x27;

    public function __construct(\$params)
    {
        parent::__construct(\$params);

        \$this->permissions = [
            \x27fields\x27 => [
                \x27full\x27 => 1024,
                \x27view\x27 => 1,
            ],
        ];

        \$this->addExtendedPermissions(\x27leads\x27, false);
        \$this->addExtendedPermissions(\x27lists\x27);
        \$this->addStandardPermissions(\x27imports\x27);
        \$this->addCustomPermission(\x27export\x27, [\x27enable\x27 => 1024]);
    }

    public function getName(): string
    {
        return \x27lead\x27;
    }

    public function buildForm(FormBuilderInterface &\$builder, array \$options, array \$data): void
    {
        \$this->addExtendedFormFields(\$this->getName(), \x27leads\x27, \$builder, \$data, false);

        \$this->addExtendedFormFields(\x27lead\x27, \x27lists\x27, \$builder, \$data);

        \$builder->add(
            \x27lead:fields\x27,
            PermissionListType::class,
            [
                \x27choices\x27 => [
                    \x27mautic.core.permissions.manage\x27 => \x27full\x27,
                    \x27mautic.core.permissions.view\x27   => \x27view\x27,
                ],
                \x27label\x27             => \x27mautic.lead.permissions.fields\x27,
                \x27data\x27              => (!empty(\$data[\x27fields\x27]) ? \$data[\x27fields\x27] : []),
                \x27bundle\x27            => \x27lead\x27,
                \x27level\x27             => \x27fields\x27,
            ]
        );

        \$this->addCustomFormFields(
            \$this->getName(),
            \x27export\x27,
            \$builder,
            \x27mautic.core.permissions.export\x27,
            [\x27mautic.core.permissions.enable\x27 => \x27enable\x27],
            \$data
        );
        \$this->addStandardFormFields(\$this->getName(), \x27imports\x27, \$builder, \$data);
    }

    public function analyzePermissions(array &\$permissions, \$allPermissions, \$isSecondRound = false): bool
    {
        parent::analyzePermissions(\$permissions, \$allPermissions, \$isSecondRound);

        // make sure the user has access to own leads as well if they have access to lists, notes or fields
        \$viewPerms = [\x27viewown\x27, \x27viewother\x27, \x27full\x27];
        if (
            (!isset(\$permissions[\x27leads\x27]) || (array_intersect(\$viewPerms, \$permissions[\x27leads\x27]) == \$viewPerms))
            && (isset(\$permissions[\x27lists\x27]) || isset(\$permissions[\x27fields\x27]))
        ) {
            \$permissions[\x27leads\x27][] = \x27viewown\x27;
        }

        return false;
    }

    /**
     * @return array
     */
    protected function getSynonym(\$name, \$level)
    {
        if (\x27fields\x27 === \$name) {
            // set some synonyms
            switch (\$level) {
                case \x27publishown\x27:
                case \x27publishother\x27:
                    \$level = \x27full\x27;
                    break;
            }
        }

        return parent::getSynonym(\$name, \$level);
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
        return "@bundles/LeadBundle/Security/Permissions/LeadPermissions.php";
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
        return new Source("", "@bundles/LeadBundle/Security/Permissions/LeadPermissions.php", "/var/www/html/mautic/app/bundles/LeadBundle/Security/Permissions/LeadPermissions.php");
    }
}
