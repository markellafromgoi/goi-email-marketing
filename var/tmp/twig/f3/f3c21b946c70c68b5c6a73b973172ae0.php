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

/* @bundles/FormBundle/Form/Type/FormFieldSliderType.php */
class __TwigTemplate_1c97713fbe87e90a500217913ecd1332 extends Template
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

namespace Mautic\\FormBundle\\Form\\Type;

use Mautic\\FormBundle\\Validator\\Constraint\\SliderMaxGreaterThanMin;
use Mautic\\FormBundle\\Validator\\Constraint\\SliderStepLessThanMax;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\Range;

/**
 * @extends AbstractType<mixed>
 */
final class FormFieldSliderType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(\x27min\x27, ConstrainedIntegerType::class, [
            \x27label\x27      => \x27mautic.form.field.form.slider_min\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27required\x27   => false,
            \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
            \x27data\x27       => \$options[\x27data\x27][\x27min\x27] ?? 0,
        ]);

        \$builder->add(\x27max\x27, ConstrainedIntegerType::class, [
            \x27label\x27       => \x27mautic.form.field.form.slider_max\x27,
            \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
            \x27required\x27    => false,
            \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
            \x27data\x27        => \$options[\x27data\x27][\x27max\x27] ?? 100,
            \x27constraints\x27 => [
                new SliderMaxGreaterThanMin([
                    \x27message\x27 => \x27mautic.form.field.form.slider_max_gt_min_error\x27,
                ]),
            ],
        ]);

        \$builder->add(\x27step\x27, ConstrainedIntegerType::class, [
            \x27label\x27       => \x27mautic.form.field.form.slider_step\x27,
            \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
            \x27required\x27    => false,
            \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
            \x27data\x27        => \$options[\x27data\x27][\x27step\x27] ?? 1,
            \x27constraints\x27 => [
                new Range([
                    \x27min\x27        => 1,
                    \x27minMessage\x27 => \x27mautic.form.field.form.slider_step_min_error\x27,
                ]),
                new SliderStepLessThanMax([
                    \x27message\x27 => \x27mautic.form.field.form.slider_step_lt_max_error\x27,
                ]),
            ],
        ]);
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
        return "@bundles/FormBundle/Form/Type/FormFieldSliderType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/FormFieldSliderType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/FormFieldSliderType.php");
    }
}
