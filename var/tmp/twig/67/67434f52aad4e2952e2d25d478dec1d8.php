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

/* @bundles/CampaignBundle/Form/Type/CampaignEventAddRemoveLeadType.php */
class __TwigTemplate_df97daf2ddfe7cea6def03666cdf2d0f extends Template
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

namespace Mautic\\CampaignBundle\\Form\\Type;

use Mautic\\CampaignBundle\\Form\\Validator\\Constraints\\InfiniteLoop;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class CampaignEventAddRemoveLeadType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(\x27addTo\x27, CampaignListType::class, [
            \x27label\x27      => \x27mautic.campaign.form.addtocampaigns\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27 => \x27form-control\x27,
            ],
            \x27required\x27         => false,
            \x27include_this\x27     => \$options[\x27include_this\x27],
            \x27this_translation\x27 => \x27mautic.campaign.form.thiscampaign_restart\x27,
            \x27constraints\x27      => [new InfiniteLoop()],
        ]);

        \$builder->add(\x27removeFrom\x27, CampaignListType::class, [
            \x27label\x27      => \x27mautic.campaign.form.removefromcampaigns\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27 => \x27form-control\x27,
            ],
            \x27required\x27     => false,
            \x27include_this\x27 => \$options[\x27include_this\x27],
        ]);
    }

    public function getBlockPrefix(): string
    {
        return \x27campaignevent_addremovelead\x27;
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27include_this\x27 => false,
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
        return "@bundles/CampaignBundle/Form/Type/CampaignEventAddRemoveLeadType.php";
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
        return new Source("", "@bundles/CampaignBundle/Form/Type/CampaignEventAddRemoveLeadType.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Form/Type/CampaignEventAddRemoveLeadType.php");
    }
}
