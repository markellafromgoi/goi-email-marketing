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

/* @bundles/EmailBundle/Form/Type/EmailListType.php */
class __TwigTemplate_6afca2d87a7e985959d6bd8606a0279b extends Template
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

namespace Mautic\\EmailBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\EntityLookupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class EmailListType extends AbstractType
{
    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27required\x27    => false,
                \x27modal_route\x27 => \x27mautic_email_action\x27,
                // Email form UI too complicated for a modal so force a popup
                \x27force_popup\x27        => true,
                \x27model\x27              => \x27email\x27,
                \x27multiple\x27           => true,
                \x27ajax_lookup_action\x27 => function (Options \$options): string {
                    \$query = [
                        \x27email_type\x27     => \$options[\x27email_type\x27],
                        \x27top_level\x27      => \$options[\x27top_level\x27],
                        \x27variant_parent\x27 => \$options[\x27variant_parent\x27],
                        \x27ignore_ids\x27     => \$options[\x27ignore_ids\x27],
                    ];

                    return \x27email:getLookupChoiceList&\x27.http_build_query(\$query);
                },
                \x27model_lookup_method\x27 => \x27getLookupResultsWithIdName\x27,
                \x27lookup_arguments\x27    => fn (Options \$options): array => [
                    \x27type\x27    => \x27email\x27,
                    \x27filter\x27  => \x27\$data\x27,
                    \x27limit\x27   => 0,
                    \x27start\x27   => 0,
                    \x27options\x27 => [
                        \x27email_type\x27     => \$options[\x27email_type\x27],
                        \x27top_level\x27      => \$options[\x27top_level\x27],
                        \x27variant_parent\x27 => \$options[\x27variant_parent\x27],
                        \x27ignore_ids\x27     => \$options[\x27ignore_ids\x27],
                    ],
                ],
                // \x27modal_route_parameters\x27 => \x27template\x27
                \x27email_type\x27     => \x27template\x27,
                \x27top_level\x27      => [\x27variant\x27, \x27translation\x27],
                \x27variant_parent\x27 => null,
                \x27ignore_ids\x27     => [],

                \x27email\x27 => null,
            ]
        );
    }

    public function getParent(): ?string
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
        return "@bundles/EmailBundle/Form/Type/EmailListType.php";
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
        return new Source("", "@bundles/EmailBundle/Form/Type/EmailListType.php", "/var/www/html/mautic/app/bundles/EmailBundle/Form/Type/EmailListType.php");
    }
}
