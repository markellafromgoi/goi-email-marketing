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

/* @bundles/PluginBundle/Form/Type/IntegrationConfigType.php */
class __TwigTemplate_e430481e972b6dc3117ae8b33e4a2436 extends Template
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

namespace Mautic\\PluginBundle\\Form\\Type;

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<array<mixed>|mixed>
 */
class IntegrationConfigType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        if (null != \$options[\x27integration\x27]) {
            \$options[\x27integration\x27]->appendToForm(\$builder, \$options[\x27data\x27], \x27integration\x27);
        }

        if (!empty(\$options[\x27campaigns\x27])) {
            \$builder->add(
                \x27campaigns\x27,
                ChoiceType::class,
                [
                    \x27choices\x27 => array_flip(\$options[\x27campaigns\x27]),
                    \x27attr\x27    => [
                        \x27class\x27 => \x27form-control\x27, \x27onchange\x27 => \x27Mautic.getIntegrationCampaignStatus(this);\x27, ],
                    \x27label\x27             => \x27mautic.plugin.integration.campaigns\x27,
                    \x27placeholder\x27       => \x27mautic.plugin.config.campaign.member.chooseone\x27,
                    \x27required\x27          => false,
                ]
            );
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired([\x27integration\x27]);
        \$resolver->setDefaults([
            \x27label\x27     => false,
            \x27campaigns\x27 => [],
        ]);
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
        return "@bundles/PluginBundle/Form/Type/IntegrationConfigType.php";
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
        return new Source("", "@bundles/PluginBundle/Form/Type/IntegrationConfigType.php", "/var/www/html/mautic/app/bundles/PluginBundle/Form/Type/IntegrationConfigType.php");
    }
}
