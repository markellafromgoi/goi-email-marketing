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

/* @bundles/LeadBundle/Form/Type/CampaignEventLeadTagsType.php */
class __TwigTemplate_296a58ca82c7bbcd36d83666ddc5c0da extends Template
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

namespace Mautic\\LeadBundle\\Form\\Type;

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
class CampaignEventLeadTagsType extends AbstractType
{
    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27tags\x27,
            TagType::class,
            [
                \x27add_transformer\x27 => true,
                \x27by_reference\x27    => false,
                \x27attr\x27            => [
                    \x27data-placeholder\x27     => \$this->translator->trans(\x27mautic.lead.tags.select_or_create\x27),
                    \x27data-no-results-text\x27 => \$this->translator->trans(\x27mautic.lead.tags.enter_to_create\x27),
                    \x27data-allow-add\x27       => \x27true\x27,
                    \x27onchange\x27             => \x27Mautic.createLeadTag(this)\x27,
                ],
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27campaignevent_lead_tags\x27;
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
        return "@bundles/LeadBundle/Form/Type/CampaignEventLeadTagsType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/CampaignEventLeadTagsType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/CampaignEventLeadTagsType.php");
    }
}
