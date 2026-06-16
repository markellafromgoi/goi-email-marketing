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

/* @bundles/CampaignBundle/Security/Permissions/CampaignPermissions.php */
class __TwigTemplate_707d5bf7c0277cfc2738709097cede89 extends Template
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

namespace Mautic\\CampaignBundle\\Security\\Permissions;

use Mautic\\CoreBundle\\Security\\Permissions\\AbstractPermissions;
use Symfony\\Component\\Form\\FormBuilderInterface;

class CampaignPermissions extends AbstractPermissions
{
    public function __construct(\$params)
    {
        parent::__construct(\$params);
        \$this->addExtendedPermissions(\x27campaigns\x27);
        \$this->addStandardPermissions([\x27categories\x27]);
        \$this->addStandardPermissions([\x27imports\x27]);
        \$this->addCustomPermission(\x27export\x27, [\x27enable\x27 => 1024]);
    }

    public function getName(): string
    {
        return \x27campaign\x27;
    }

    public function buildForm(FormBuilderInterface &\$builder, array \$options, array \$data): void
    {
        \$this->addStandardFormFields(\x27campaign\x27, \x27categories\x27, \$builder, \$data);
        \$this->addExtendedFormFields(\x27campaign\x27, \x27campaigns\x27, \$builder, \$data);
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
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CampaignBundle/Security/Permissions/CampaignPermissions.php";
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
        return new Source("", "@bundles/CampaignBundle/Security/Permissions/CampaignPermissions.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Security/Permissions/CampaignPermissions.php");
    }
}
