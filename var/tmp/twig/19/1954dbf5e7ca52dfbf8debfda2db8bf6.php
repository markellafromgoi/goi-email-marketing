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

/* @bundles/CoreBundle/Form/Type/YesNoButtonGroupType.php */
class __TwigTemplate_8a8f1b1825203abdda1d4db993c9938f extends Template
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

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class YesNoButtonGroupType extends AbstractType
{
    public function getParent(): ?string
    {
        return ButtonGroupType::class;
    }

    public function getBlockPrefix(): string
    {
        return \x27yesno_button_group\x27;
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27choices\x27           => fn (Options \$options): array => [
                    \$options[\x27no_label\x27]  => \$options[\x27no_value\x27],
                    \$options[\x27yes_label\x27] => \$options[\x27yes_value\x27],
                ],
                \x27choice_value\x27      => function (\$choiceKey) {
                    if (null === \$choiceKey || \x27\x27 === \$choiceKey) {
                        return null;
                    }

                    return (is_string(\$choiceKey) && !is_numeric(\$choiceKey)) ? \$choiceKey : (int) \$choiceKey;
                },
                \x27expanded\x27          => true,
                \x27multiple\x27          => false,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27label\x27             => \x27mautic.core.form.active\x27,
                \x27placeholder\x27       => false,
                \x27required\x27          => false,
                \x27no_label\x27          => \x27mautic.core.form.no\x27,
                \x27no_value\x27          => 0,
                \x27yes_label\x27         => \x27mautic.core.form.yes\x27,
                \x27yes_value\x27         => 1,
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
        return "@bundles/CoreBundle/Form/Type/YesNoButtonGroupType.php";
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
        return new Source("", "@bundles/CoreBundle/Form/Type/YesNoButtonGroupType.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/Type/YesNoButtonGroupType.php");
    }
}
