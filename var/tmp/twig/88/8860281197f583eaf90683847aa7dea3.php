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

/* @bundles/ApiBundle/Security/Permissions/ApiPermissions.php */
class __TwigTemplate_9ef60f974c988a0a26702ac51f25673f extends Template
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

namespace Mautic\\ApiBundle\\Security\\Permissions;

use Mautic\\CoreBundle\\Security\\Permissions\\AbstractPermissions;
use Mautic\\UserBundle\\Form\\Type\\PermissionListType;
use Symfony\\Component\\Form\\FormBuilderInterface;

class ApiPermissions extends AbstractPermissions
{
    public function __construct(\$params)
    {
        parent::__construct(\$params);

        \$this->permissions = [
            \x27access\x27 => [
                \x27full\x27 => 1024,
            ],
        ];
        \$this->addStandardPermissions(\x27clients\x27, false);
    }

    public function getName(): string
    {
        return \x27api\x27;
    }

    public function buildForm(FormBuilderInterface &\$builder, array \$options, array \$data): void
    {
        \$builder->add(
            \x27api:access\x27,
            PermissionListType::class,
            [
                \x27choices\x27 => [
                    \x27mautic.api.permissions.granted\x27 => \x27full\x27,
                ],
                \x27label\x27             => \x27mautic.api.permissions.apiaccess\x27,
                \x27data\x27              => (!empty(\$data[\x27access\x27]) ? \$data[\x27access\x27] : []),
                \x27bundle\x27            => \x27api\x27,
                \x27level\x27             => \x27access\x27,
            ]
        );

        \$this->addStandardFormFields(\x27api\x27, \x27clients\x27, \$builder, \$data, false);
    }

    public function getValue(\$name, \$perm)
    {
        // ensure api is enabled system wide
        if (empty(\$this->params[\x27api_enabled\x27])) {
            return 0;
        }

        return parent::getValue(\$name, \$perm);
    }

    public function isEnabled(): bool
    {
        return !empty(\$this->params[\x27api_enabled\x27]);
    }

    protected function getSynonym(\$name, \$level)
    {
        if (\x27access\x27 == \$name && \x27granted\x27 == \$level) {
            return [\$name, \x27full\x27];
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
        return "@bundles/ApiBundle/Security/Permissions/ApiPermissions.php";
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
        return new Source("", "@bundles/ApiBundle/Security/Permissions/ApiPermissions.php", "/var/www/html/mautic/app/bundles/ApiBundle/Security/Permissions/ApiPermissions.php");
    }
}
