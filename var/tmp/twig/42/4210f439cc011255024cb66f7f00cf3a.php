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

/* @bundles/LeadBundle/Form/Type/CampaignEventLeadDNCType.php */
class __TwigTemplate_af00a0800a1cd5aa09ea02c264d75de6 extends Template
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

namespace Mautic\\LeadBundle\\Form\\Type;

use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class CampaignEventLeadDNCType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27channels\x27,
            PreferenceChannelsType::class,
            [
                \x27label\x27       => \x27mautic.lead.contact.channels\x27,
                \x27multiple\x27    => true,
                \x27required\x27    => true,
                \x27constraints\x27 => [
                    new NotBlank(),
                ],
            ]
        );

        \$builder->add(
            \x27reason\x27,
            ChoiceType::class,
            [
                \x27choices\x27  => [
                    \x27mautic.lead.do.not.contact_bounced\x27      => DoNotContact::BOUNCED,
                    \x27mautic.lead.do.not.contact_unsubscribed\x27 => DoNotContact::UNSUBSCRIBED,
                    \x27mautic.lead.do.not.contact_manual\x27       => DoNotContact::MANUAL,
                ],
                \x27label\x27      => \x27mautic.lead.batch.dnc_reason\x27,
                \x27required\x27   => false,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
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
        return "@bundles/LeadBundle/Form/Type/CampaignEventLeadDNCType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/CampaignEventLeadDNCType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/CampaignEventLeadDNCType.php");
    }
}
