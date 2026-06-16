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

/* @bundles/CoreBundle/Form/Type/DynamicContentFilterType.php */
class __TwigTemplate_a043a450cb404512226b36c12305d4ac extends Template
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

namespace Mautic\\CoreBundle\\Form\\Type;

use Mautic\\IntegrationsBundle\\Exception\\IntegrationNotFoundException;
use Mautic\\IntegrationsBundle\\Helper\\BuilderIntegrationsHelper;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class DynamicContentFilterType extends AbstractType
{
    public function __construct(
        private BuilderIntegrationsHelper \$builderIntegrationsHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$extraClasses = \x27\x27;

        try {
            \$mauticBuilder = \$this->builderIntegrationsHelper->getBuilder(\x27email\x27);
            \$mauticBuilder->getName();
        } catch (IntegrationNotFoundException) {
            // Assume legacy builder
            \$extraClasses = \x27 legacy-builder\x27;
        }

        \$builder->add(
            \x27tokenName\x27,
            TextType::class,
            [
                \x27label\x27 => \x27mautic.core.dynamicContent.token_name\x27,
                \x27attr\x27  => [
                    \x27class\x27 => \x27form-control dynamic-content-token-name\x27,
                ],
            ]
        );

        \$builder->add(
            \x27content\x27,
            TextareaType::class,
            [
                \x27label\x27 => \x27mautic.core.dynamicContent.default_content\x27,
                \x27attr\x27  => [
                    \x27class\x27 => \x27form-control editor editor-dynamic-content\x27.\$extraClasses,
                ],
            ]
        );

        \$builder->add(
            \$builder->create(
                \x27filters\x27,
                DynamicListType::class,
                [
                    \x27entry_type\x27     => DynamicContentFilterEntryType::class,
                    \x27entry_options\x27  => [
                        \x27label\x27 => false,
                        \x27attr\x27  => [
                            \x27class\x27 => \x27form-control\x27,
                        ],
                    ],
                    \x27option_required\x27 => false,
                    \x27allow_add\x27       => true,
                    \x27allow_delete\x27    => true,
                ]
            )
        );
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27label\x27          => false,
                \x27error_bubbling\x27 => false,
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
        return "@bundles/CoreBundle/Form/Type/DynamicContentFilterType.php";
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
        return new Source("", "@bundles/CoreBundle/Form/Type/DynamicContentFilterType.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/Type/DynamicContentFilterType.php");
    }
}
