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

/* @bundles/CampaignBundle/Form/Type/RepublishBehaviorType.php */
class __TwigTemplate_04cf98206a754c4dc00097a1220ab4d9 extends Template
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

namespace Mautic\\CampaignBundle\\Form\\Type;

use Mautic\\CampaignBundle\\Enum\\RepublishBehavior;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

final class RepublishBehaviorType extends AbstractType
{
    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27label\x27                 => \x27mautic.campaignconfig.campaign_republish_behavior\x27,
            \x27label_attr\x27            => [\x27class\x27 => \x27control-label\x27],
            \x27required\x27              => false,
            \x27include_global_option\x27 => false,
            \x27attr\x27                  => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.campaignconfig.campaign_republish_behavior_tooltip\x27,
            ],
        ]);

        \$resolver->setNormalizer(\x27choices\x27, fn (\$options) => \$options[\x27include_global_option\x27]
                ? [\x27mautic.campaignconfig.campaign_republish_behavior.use_global\x27 => null] + RepublishBehavior::getChoices()
                : RepublishBehavior::getChoices()
        );

        \$resolver->setAllowedTypes(\x27include_global_option\x27, \x27bool\x27);
    }

    public function getParent(): string
    {
        return ChoiceType::class;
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
        return "@bundles/CampaignBundle/Form/Type/RepublishBehaviorType.php";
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
        return new Source("", "@bundles/CampaignBundle/Form/Type/RepublishBehaviorType.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Form/Type/RepublishBehaviorType.php");
    }
}
