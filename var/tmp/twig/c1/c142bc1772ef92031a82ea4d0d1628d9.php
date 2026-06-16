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

/* @bundles/ProjectBundle/Security/Permissions/ProjectPermissions.php */
class __TwigTemplate_e0c544f6f6997a752d7616e0ede3a87b extends Template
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

namespace Mautic\\ProjectBundle\\Security\\Permissions;

use Mautic\\CoreBundle\\Security\\Permissions\\AbstractPermissions;
use Mautic\\UserBundle\\Form\\Type\\PermissionListType;
use Symfony\\Component\\Form\\FormBuilderInterface;

final class ProjectPermissions extends AbstractPermissions
{
    private const PERMISSION_BASE = \x27project:project\x27;
    public const CAN_VIEW         = self::PERMISSION_BASE.\x27:view\x27;
    public const CAN_EDIT         = self::PERMISSION_BASE.\x27:edit\x27;
    public const CAN_CREATE       = self::PERMISSION_BASE.\x27:create\x27;
    public const CAN_DELETE       = self::PERMISSION_BASE.\x27:delete\x27;
    public const CAN_ASSOCIATE    = self::PERMISSION_BASE.\x27:associate\x27;

    /**
     * @param mixed[] \$params
     */
    public function __construct(\$params)
    {
        parent::__construct(\$params);

        \$this->addStandardPermissions([\$this->getName()], false);

        // Add the associate permission directly to the permissions array
        \$this->permissions[\$this->getName()][\x27associate\x27] = 8;
    }

    public function getName(): string
    {
        return \x27project\x27;
    }

    /**
     * @param mixed[] \$options
     * @param mixed[] \$data
     */
    public function buildForm(FormBuilderInterface &\$builder, array \$options, array \$data): void
    {
        \$builder->add(
            self::PERMISSION_BASE,
            PermissionListType::class,
            [
                \x27choices\x27 => [
                    \x27mautic.core.permissions.view\x27      => \x27view\x27,
                    \x27mautic.core.permissions.associate\x27 => \x27associate\x27,
                    \x27mautic.core.permissions.edit\x27      => \x27edit\x27,
                    \x27mautic.core.permissions.create\x27    => \x27create\x27,
                    \x27mautic.core.permissions.delete\x27    => \x27delete\x27,
                    \x27mautic.core.permissions.full\x27      => \x27full\x27,
                ],
                \x27label\x27   => \x27mautic.project.permissions.project\x27,
                \x27bundle\x27  => \$this->getName(),
                \x27level\x27   => \$this->getName(),
                \x27data\x27    => (!empty(\$data[\$this->getName()]) ? \$data[\$this->getName()] : []),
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
        return "@bundles/ProjectBundle/Security/Permissions/ProjectPermissions.php";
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
        return new Source("", "@bundles/ProjectBundle/Security/Permissions/ProjectPermissions.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Security/Permissions/ProjectPermissions.php");
    }
}
