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

/* @bundles/FormBundle/Security/Permissions/FormPermissions.php */
class __TwigTemplate_0e11ecfb89c3f2c1914b857ccb2adc17 extends Template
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

namespace Mautic\\FormBundle\\Security\\Permissions;

use Mautic\\CoreBundle\\Security\\Permissions\\AbstractPermissions;
use Symfony\\Component\\Form\\FormBuilderInterface;

class FormPermissions extends AbstractPermissions
{
    /**
     * @param array \$params
     */
    public function __construct(\$params)
    {
        parent::__construct(\$params);
        \$this->addCustomPermission(\x27export\x27, [\x27enable\x27 => 1024]);
        \$this->addExtendedPermissions(\x27forms\x27);
        \$this->addStandardPermissions(\x27categories\x27);
    }

    public function getName(): string
    {
        return \x27form\x27;
    }

    public function buildForm(FormBuilderInterface &\$builder, array \$options, array \$data): void
    {
        \$this->addStandardFormFields(\$this->getName(), \x27categories\x27, \$builder, \$data);
        \$this->addExtendedFormFields(\$this->getName(), \x27forms\x27, \$builder, \$data);
        \$this->addCustomFormFields(
            \$this->getName(),
            \x27export\x27,
            \$builder,
            \x27mautic.core.permissions.export\x27,
            [\x27mautic.core.permissions.enable\x27 => \x27enable\x27],
            \$data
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
        return "@bundles/FormBundle/Security/Permissions/FormPermissions.php";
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
        return new Source("", "@bundles/FormBundle/Security/Permissions/FormPermissions.php", "/var/www/html/mautic/app/bundles/FormBundle/Security/Permissions/FormPermissions.php");
    }
}
