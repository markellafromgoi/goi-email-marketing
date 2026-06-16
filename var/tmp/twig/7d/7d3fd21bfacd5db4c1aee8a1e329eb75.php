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

/* @bundles/CampaignBundle/Form/Type/CampaignListType.php */
class __TwigTemplate_35372717520da1c8236c4e9449217ec8 extends Template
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

use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
class CampaignListType extends AbstractType
{
    /**
     * @var bool
     */
    private \$canViewOther = false;

    public function __construct(
        private CampaignModel \$model,
        protected TranslatorInterface \$translator,
        CorePermissions \$security,
    ) {
        \$this->canViewOther = \$security->isGranted(\x27campaign:campaigns:viewother\x27);
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27choices\x27      => function (Options \$options): array {
                    \$choices   = [];
                    \$campaigns = \$this->model->getRepository()->getPublishedCampaigns(null, null, true, \$this->canViewOther);
                    foreach (\$campaigns as \$campaign) {
                        \$choices[\$campaign[\x27name\x27]] = \$campaign[\x27id\x27];
                    }

                    // sort by language
                    ksort(\$choices);

                    if (\$options[\x27include_this\x27]) {
                        \$choices = [\$options[\x27this_translation\x27] => \x27this\x27] + \$choices;
                    }

                    return \$choices;
                },
                \x27placeholder\x27       => false,
                \x27expanded\x27          => false,
                \x27multiple\x27          => true,
                \x27required\x27          => false,
                \x27include_this\x27      => false,
                \x27this_translation\x27  => \x27mautic.campaign.form.thiscampaign\x27,
            ]
        );
    }

    public function getParent(): ?string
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
        return "@bundles/CampaignBundle/Form/Type/CampaignListType.php";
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
        return new Source("", "@bundles/CampaignBundle/Form/Type/CampaignListType.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Form/Type/CampaignListType.php");
    }
}
