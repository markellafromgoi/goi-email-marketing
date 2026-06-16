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

/* @bundles/UserBundle/Security/Permissions/UserPermissions.php */
class __TwigTemplate_86d1a3fa0c5d7175c5406ed70de637b0 extends Template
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

namespace Mautic\\UserBundle\\Security\\Permissions;

use Mautic\\CoreBundle\\Security\\Permissions\\AbstractPermissions;
use Mautic\\UserBundle\\Form\\Type\\PermissionListType;
use Symfony\\Component\\Form\\FormBuilderInterface;

class UserPermissions extends AbstractPermissions
{
    public function __construct(\$params)
    {
        parent::__construct(\$params);
        \$this->permissions = [
            \x27profile\x27 => [
                \x27editusername\x27 => 1,
                \x27editemail\x27    => 2,
                \x27editposition\x27 => 4,
                \x27editname\x27     => 8,
                \x27full\x27         => 1024,
            ],
        ];
        \$this->addStandardPermissions(\x27users\x27, false);
        \$this->addStandardPermissions(\x27roles\x27, false);
    }

    public function getName(): string
    {
        return \x27user\x27;
    }

    public function buildForm(FormBuilderInterface &\$builder, array \$options, array \$data): void
    {
        \$this->addStandardFormFields(\x27user\x27, \x27users\x27, \$builder, \$data, false);
        \$this->addStandardFormFields(\x27user\x27, \x27roles\x27, \$builder, \$data, false);

        \$builder->add(
            \x27user:profile\x27,
            PermissionListType::class,
            [
                \x27choices\x27           => [
                    \x27mautic.user.account.permissions.editname\x27     => \x27editname\x27,
                    \x27mautic.user.account.permissions.editusername\x27 => \x27editusername\x27,
                    \x27mautic.user.account.permissions.editemail\x27    => \x27editemail\x27,
                    \x27mautic.user.account.permissions.editposition\x27 => \x27editposition\x27,
                    \x27mautic.user.account.permissions.editall\x27      => \x27full\x27,
                ],
                \x27label\x27  => \x27mautic.user.permissions.profile\x27,
                \x27data\x27   => (!empty(\$data[\x27profile\x27]) ? \$data[\x27profile\x27] : []),
                \x27bundle\x27 => \x27user\x27,
                \x27level\x27  => \x27profile\x27,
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
        return "@bundles/UserBundle/Security/Permissions/UserPermissions.php";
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
        return new Source("", "@bundles/UserBundle/Security/Permissions/UserPermissions.php", "/var/www/html/mautic/app/bundles/UserBundle/Security/Permissions/UserPermissions.php");
    }
}
