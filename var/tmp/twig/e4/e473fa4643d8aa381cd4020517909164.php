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

/* @bundles/LeadBundle/Form/Type/NullableYesNoButtonGroupType.php */
class __TwigTemplate_fb8e7cbeee59db3c16ace5315572d1ff extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\ButtonGroupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

final class NullableYesNoButtonGroupType extends AbstractType
{
    public function getParent(): string
    {
        return ButtonGroupType::class;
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
                \x27attr\x27              => [
                    \x27class\x27           => \x27form-control\x27,
                ],
                \x27label\x27             => \x27mautic.core.form.active\x27,
                \x27placeholder\x27       => true,
                \x27required\x27          => false,
                \x27no_label\x27          => \x27mautic.core.form.no\x27,
                \x27no_value\x27          => 0,
                \x27yes_label\x27         => \x27mautic.core.form.yes\x27,
                \x27yes_value\x27         => 1,
                \x27empty_data\x27        => null,
                \x27data\x27              => null,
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
        return "@bundles/LeadBundle/Form/Type/NullableYesNoButtonGroupType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/NullableYesNoButtonGroupType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/NullableYesNoButtonGroupType.php");
    }
}
