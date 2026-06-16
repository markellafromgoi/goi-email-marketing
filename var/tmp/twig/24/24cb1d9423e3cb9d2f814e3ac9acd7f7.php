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

/* @bundles/ConfigBundle/Form/Type/DsnType.php */
class __TwigTemplate_b3ef4fa9cb6e9b375811b63a0e2d8234 extends Template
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

namespace Mautic\\ConfigBundle\\Form\\Type;

use Mautic\\ConfigBundle\\Form\\DataTransformer\\DsnTransformerFactory;
use Mautic\\CoreBundle\\Form\\Type\\SortableListType;
use Mautic\\CoreBundle\\Form\\Type\\StandAloneButtonType;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\Dsn\\Dsn;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<array>
 */
class DsnType extends AbstractType
{
    public function __construct(
        private DsnTransformerFactory \$dsnTransformerFactory,
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    /**
     * @param FormBuilderInterface<array<mixed>|null> \$builder
     * @param array<string, mixed>                    \$options
     */
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$name     = \$builder->getName();
        \$onChange = \x27Mautic.configDsnTestDisable(this)\x27;
        \$attr     = [
            \x27class\x27    => \x27form-control\x27,
            \x27onchange\x27 => \$onChange,
        ];

        \$builder->add(
            \x27scheme\x27,
            TextType::class,
            [
                \x27label\x27    => \x27mautic.config.dsn.scheme\x27,
                \x27required\x27 => \$options[\x27required\x27],
                \x27attr\x27     => \$attr,
            ]
        );

        \$builder->add(
            \x27host\x27,
            TextType::class,
            [
                \x27label\x27    => \x27mautic.config.dsn.host\x27,
                \x27required\x27 => false,
                \x27attr\x27     => \$attr,
            ]
        );

        \$builder->add(
            \x27port\x27,
            NumberType::class,
            [
                \x27label\x27    => \x27mautic.config.dsn.port\x27,
                \x27required\x27 => false,
                \x27html5\x27    => true,
                \x27attr\x27     => \$attr,
            ]
        );

        \$builder->add(
            \x27user\x27,
            TextType::class,
            [
                \x27label\x27    => \x27mautic.config.dsn.user\x27,
                \x27required\x27 => false,
                \x27attr\x27     => \$attr,
            ]
        );

        \$builder->add(
            \x27password\x27,
            TextType::class,
            [
                \x27label\x27    => \x27mautic.config.dsn.password\x27,
                \x27required\x27 => false,
                \x27attr\x27     => \$attr,
            ]
        );

        \$builder->add(
            \x27path\x27,
            TextType::class,
            [
                \x27label\x27    => \x27mautic.config.dsn.path\x27,
                \x27required\x27 => false,
                \x27attr\x27     => \$attr,
            ]
        );

        \$builder->add(
            \x27options\x27,
            SortableListType::class,
            [
                \x27required\x27        => false,
                \x27label\x27           => \x27mautic.config.dsn.options\x27,
                \x27attr\x27            => [
                    \x27onchange\x27 => \$onChange,
                ],
                \x27option_required\x27 => false,
                \x27with_labels\x27     => true,
                \x27key_value_pairs\x27 => true,
            ]
        );

        if (\$options[\x27test_button\x27][\x27action\x27] && \$this->getCurrentDsn(\$name)) {
            \$builder->add(
                \x27test_button\x27,
                StandAloneButtonType::class,
                [
                    \x27label\x27    => \$options[\x27test_button\x27][\x27label\x27],
                    \x27required\x27 => false,
                    \x27attr\x27     => [
                        \x27class\x27   => \x27btn btn-tertiary btn-sm config-dsn-test-button\x27,
                        \x27onclick\x27 => sprintf(\x27Mautic.configDsnTestExecute(this, \"%s\", \"%s\")\x27, \$options[\x27test_button\x27][\x27action\x27], \$name),
                    ],
                ]
            );
        }

        \$builder->addModelTransformer(\$this->dsnTransformerFactory->create(\$name, !\$options[\x27required\x27]));
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27label\x27         => false,
            \x27error_mapping\x27 => [
                \x27.\x27 => \x27scheme\x27,
            ],
            \x27test_button\x27  => [
                \x27action\x27   => null,
                \x27label\x27    => null,
            ],
        ]);
    }

    /**
     * @phpstan-ignore-next-line
     */
    public function finishView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$view->vars[\x27currentDsn\x27] = \$this->getCurrentDsn(\$form->getName());
    }

    private function getCurrentDsn(string \$name): ?Dsn
    {
        \$dsn = (string) \$this->coreParametersHelper->get(\$name);

        try {
            \$dsn = Dsn::fromString(\$dsn);
        } catch (\\InvalidArgumentException) {
            return null;
        }

        if (\$dsn->getPassword()) {
            \$dsn = \$dsn->setPassword(\x27SECRET\x27);
        }

        return \$dsn;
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
        return "@bundles/ConfigBundle/Form/Type/DsnType.php";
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
        return new Source("", "@bundles/ConfigBundle/Form/Type/DsnType.php", "/var/www/html/mautic/app/bundles/ConfigBundle/Form/Type/DsnType.php");
    }
}
