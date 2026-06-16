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

/* @bundles/LeadBundle/Form/Type/GlobalCategoryType.php */
class __TwigTemplate_bc33275bd2ba2b3a86fd005af25845b9 extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\EntityLookupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

final class GlobalCategoryType extends AbstractType
{
    /**
     * {@inheritdoc}
     */
    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27required\x27           => false,
                \x27model\x27              => \x27category.category\x27,
                \x27multiple\x27           => true,
                \x27ajax_lookup_action\x27 => function (Options \$options) {
                    \$query = [
                        \x27for_lookup\x27 => 1,
                    ];

                    return \x27lead:getLookupChoiceList&\x27.http_build_query(\$query);
                },
                \x27model_lookup_method\x27 => \x27getLookupResults\x27,
                \x27lookup_arguments\x27    => fn (Options \$options) => [
                    \x27type\x27    => \x27global\x27,
                    \x27filter\x27  => \x27\$data\x27,
                    \x27limit\x27   => 10,
                    \x27start\x27   => 0,
                    \x27options\x27 => [
                        \x27is_published\x27 => \$options[\x27is_published\x27],
                        \x27for_lookup\x27   => 1,
                    ],
                ],
                \x27is_published\x27 => true,
            ]
        );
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
        return "@bundles/LeadBundle/Form/Type/GlobalCategoryType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/GlobalCategoryType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/GlobalCategoryType.php");
    }
}
