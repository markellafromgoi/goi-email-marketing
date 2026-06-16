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

/* @bundles/ProjectBundle/Form/Type/ProjectListEntityType.php */
class __TwigTemplate_9d2ff7c822c6d42079d8f48d5edf24c6 extends Template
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

namespace Mautic\\ProjectBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\EntityLookupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
final class ProjectListEntityType extends AbstractType
{
    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27required\x27            => false,
            \x27multiple\x27            => false,
            \x27ajax_lookup_action\x27  => fn (Options \$options): string => \x27project:getLookupChoiceList&\x27.http_build_query([
                \x27entityType\x27 => \$options[\x27entityType\x27],
                \x27projectId\x27  => \$options[\x27projectId\x27] ?? null,
            ]),
            \x27modal_route\x27                       => false,
            \x27modal_route_parameters\x27            => [],
            \x27model\x27                             => \x27project\x27,
            \x27model_lookup_method\x27               => \x27getLookupResults\x27,
            \x27lookup_arguments\x27                  => fn (Options \$options): array => [
                \x27type\x27    => \$options[\x27entityType\x27],
                \x27filter\x27  => \x27\$data\x27,
                \x27limit\x27   => 1000,
                \x27start\x27   => 0,
                \x27options\x27 => [
                    \x27entityType\x27 => \$options[\x27entityType\x27],
                    \x27projectId\x27  => \$options[\x27projectId\x27] ?? null,
                ],
            ],
            \x27entityType\x27          => \x27email\x27,
            \x27projectId\x27           => null,
            \x27label_parameters\x27    => [],
        ]);

        \$resolver->setRequired([\x27entityType\x27]);
        \$resolver->setAllowedTypes(\x27entityType\x27, \x27string\x27);
        \$resolver->setAllowedTypes(\x27projectId\x27, [\x27int\x27, \x27string\x27, \x27null\x27]);
    }

    public function getParent(): string
    {
        return EntityLookupType::class;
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
        return "@bundles/ProjectBundle/Form/Type/ProjectListEntityType.php";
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
        return new Source("", "@bundles/ProjectBundle/Form/Type/ProjectListEntityType.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Form/Type/ProjectListEntityType.php");
    }
}
