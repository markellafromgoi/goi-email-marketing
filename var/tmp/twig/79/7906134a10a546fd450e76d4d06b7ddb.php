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

/* @bundles/EmailBundle/Form/Type/VariantType.php */
class __TwigTemplate_e321b3bbd0e8a72b918b2b0ebebeefe7 extends Template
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

use Mautic\\EmailBundle\\Model\\EmailModel;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\IntegerType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class VariantType extends AbstractType
{
    public function __construct(
        private EmailModel \$emailModel,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(\x27weight\x27,
            IntegerType::class,
            [
                \x27label\x27      => \x27mautic.core.ab_test.form.traffic_weight\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.ab_test.form.traffic_weight.help\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank(
                        [\x27message\x27 => \x27mautic.email.variant.weight.notblank\x27]
                    ),
                ],
            ]
        );

        \$abTestWinnerCriteria = \$this->emailModel->getBuilderComponents(null, \x27abTestWinnerCriteria\x27);

        if (!empty(\$abTestWinnerCriteria)) {
            \$criteria = \$abTestWinnerCriteria[\x27criteria\x27];
            \$choices  = \$abTestWinnerCriteria[\x27choices\x27];

            \$builder->add(
                \x27winnerCriteria\x27,
                ChoiceType::class, [
                    \x27label\x27             => \x27mautic.core.ab_test.form.winner\x27,
                    \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27              => [
                        \x27class\x27    => \x27form-control\x27,
                        \x27onchange\x27 => \x27Mautic.getAbTestWinnerForm(\\\x27email\\\x27, \\\x27emailform\\\x27, this);\x27,
                    ],
                    \x27expanded\x27    => false,
                    \x27multiple\x27    => false,
                    \x27choices\x27     => \$choices,
                    \x27placeholder\x27 => \x27mautic.core.form.chooseone\x27,
                    \x27constraints\x27 => [
                        new NotBlank(
                            [\x27message\x27 => \x27mautic.core.ab_test.winner_criteria.not_blank\x27]
                        ),
                    ],
                ]
            );

            \$builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent \$event) use (\$criteria): void {
                \$form = \$event->getForm();
                \$data = \$event->getData();

                if (isset(\$data[\x27winnerCriteria\x27])) {
                    if (!empty(\$criteria[\$data[\x27winnerCriteria\x27]][\x27formType\x27])) {
                        \$formTypeOptions = [
                            \x27required\x27 => false,
                            \x27label\x27    => false,
                        ];
                        if (!empty(\$criteria[\$data][\x27formTypeOptions\x27])) {
                            \$formTypeOptions = array_merge(\$formTypeOptions, \$criteria[\$data][\x27formTypeOptions\x27]);
                        }
                        \$form->add(\x27properties\x27, \$criteria[\$data][\x27formType\x27], \$formTypeOptions);
                    }
                }
            });
        }
    }

    public function getBlockPrefix(): string
    {
        return \x27emailvariant\x27;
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
        return "@bundles/EmailBundle/Form/Type/VariantType.php";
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
        return new Source("", "@bundles/EmailBundle/Form/Type/VariantType.php", "/var/www/html/mautic/app/bundles/EmailBundle/Form/Type/VariantType.php");
    }
}
