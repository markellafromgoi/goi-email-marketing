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

/* @bundles/LeadBundle/Form/Type/ModifyLeadTagsType.php */
class __TwigTemplate_835c26a5c94eb871d658fd8beb52bb4b extends Template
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
class ModifyLeadTagsType extends AbstractType
{
    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27add_tags\x27,
            TagType::class,
            [
                \x27label\x27 => \x27mautic.lead.tags.add\x27,
                \x27attr\x27  => [
                    \x27data-placeholder\x27     => \$this->translator->trans(\x27mautic.lead.tags.select_or_create\x27),
                    \x27data-no-results-text\x27 => \$this->translator->trans(\x27mautic.lead.tags.enter_to_create\x27),
                    \x27data-allow-add\x27       => \x27true\x27,
                    \x27onchange\x27             => \x27Mautic.createLeadTag(this)\x27,
                ],
                \x27data\x27            => \$options[\x27data\x27][\x27add_tags\x27] ?? null,
                \x27add_transformer\x27 => true,
            ]
        );

        \$builder->add(
            \x27remove_tags\x27,
            TagType::class,
            [
                \x27label\x27 => \x27mautic.lead.tags.remove\x27,
                \x27attr\x27  => [
                    \x27data-placeholder\x27     => \$this->translator->trans(\x27mautic.lead.tags.select_or_create\x27),
                    \x27data-no-results-text\x27 => \$this->translator->trans(\x27mautic.lead.tags.enter_to_create\x27),
                    \x27data-allow-add\x27       => \x27true\x27,
                    \x27onchange\x27             => \x27Mautic.createLeadTag(this)\x27,
                ],
                \x27data\x27            => \$options[\x27data\x27][\x27remove_tags\x27] ?? null,
                \x27add_transformer\x27 => true,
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
        return "@bundles/LeadBundle/Form/Type/ModifyLeadTagsType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/ModifyLeadTagsType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/ModifyLeadTagsType.php");
    }
}
