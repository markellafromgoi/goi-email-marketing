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

/* @bundles/PageBundle/Form/Type/TrackingPixelSendType.php */
class __TwigTemplate_14fc561ef8f5d3be364a46e7584c4482 extends Template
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

namespace Mautic\\PageBundle\\Form\\Type;

use Mautic\\PageBundle\\Helper\\TrackingHelper;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<array<mixed>>
 */
class TrackingPixelSendType extends AbstractType
{
    public function __construct(
        protected TrackingHelper \$trackingHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$trackingServices = \$this->trackingHelper->getEnabledServices();

        \$builder->add(\x27services\x27, ChoiceType::class, [
            \x27label\x27      => \x27mautic.page.tracking.form.services\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27 => \x27form-control\x27,
            ],
            \x27expanded\x27    => false,
            \x27multiple\x27    => true,
            \x27choices\x27     => array_flip(\$trackingServices),
            \x27placeholder\x27 => \x27mautic.core.form.chooseone\x27,
            \x27constraints\x27 => [
                new NotBlank(
                    [\x27message\x27 => \x27mautic.core.ab_test.winner_criteria.not_blank\x27]
                ),
            ],
        ]);

        \$builder->add(
            \x27category\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.page.tracking.form.category\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.page.tracking.form.category.tooltip\x27,
                ],
                \x27required\x27    => true,
                \x27constraints\x27 => [
                    new NotBlank(),
                ],
            ]
        );

        \$builder->add(
            \x27action\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.page.tracking.form.action\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27    => true,
                \x27constraints\x27 => [
                    new NotBlank(),
                ],
            ]
        );

        \$builder->add(
            \x27label\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.page.tracking.form.label\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27    => true,
                \x27constraints\x27 => [
                    new NotBlank(),
                ],
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27tracking_pixel_send_action\x27;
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
        return "@bundles/PageBundle/Form/Type/TrackingPixelSendType.php";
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
        return new Source("", "@bundles/PageBundle/Form/Type/TrackingPixelSendType.php", "/var/www/html/mautic/app/bundles/PageBundle/Form/Type/TrackingPixelSendType.php");
    }
}
