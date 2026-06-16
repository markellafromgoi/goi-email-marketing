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

/* @bundles/FormBundle/Form/Type/FormFieldCheckboxGroupType.php */
class __TwigTemplate_118225b3e990eede36f93a05f95b3d5c extends Template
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

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\IntegerType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
final class FormFieldCheckboxGroupType extends AbstractType
{
    public function __construct(private TranslatorInterface \$translator)
    {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27minimum\x27,
            IntegerType::class,
            [
                \x27label\x27      => \x27mautic.form.field.checkboxgrp.minimum\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                    \x27min\x27   => 0,
                ],
                \x27required\x27    => false,
                \x27constraints\x27 => [
                    new Assert\\PositiveOrZero(),
                ],
            ]
        );

        \$builder->add(
            \x27min_message\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.form.field.checkboxgrp.min_message\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27         => \x27form-control\x27,
                    \x27placeholder\x27   => \$this->translator->trans(\x27mautic.form.field.checkboxgrp.min_message.placeholder\x27),
                    \x27tooltip\x27       => \x27mautic.form.field.checkboxgrp.min_message.tooltip\x27,
                ],
                \x27required\x27   => false,
                \x27data\x27       => \$options[\x27data\x27][\x27min_message\x27] ?? null,
            ]
        );

        \$builder->add(
            \x27maximum\x27,
            IntegerType::class,
            [
                \x27label\x27      => \x27mautic.form.field.checkboxgrp.maximum\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                    \x27min\x27   => 0,
                ],
                \x27required\x27    => false,
                \x27constraints\x27 => [
                    new Assert\\PositiveOrZero(),
                ],
            ]
        );

        \$builder->add(
            \x27max_message\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.form.field.checkboxgrp.max_message\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27         => \x27form-control\x27,
                    \x27placeholder\x27   => \$this->translator->trans(\x27mautic.form.field.checkboxgrp.max_message.placeholder\x27),
                    \x27tooltip\x27       => \x27mautic.form.field.checkboxgrp.max_message.tooltip\x27,
                ],
                \x27required\x27   => false,
                \x27data\x27       => \$options[\x27data\x27][\x27max_message\x27] ?? null,
            ]
        );

        \$builder->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent \$event): void {
            \$data = \$event->getData();
            \$form = \$event->getForm();

            if (isset(\$data[\x27minimum\x27], \$data[\x27maximum\x27]) && \x27\x27 !== \$data[\x27minimum\x27] && \x27\x27 !== \$data[\x27maximum\x27]) {
                if ((int) \$data[\x27maximum\x27] < (int) \$data[\x27minimum\x27]) {
                    \$form->get(\x27maximum\x27)->addError(new FormError(
                        \$this->translator->trans(\x27mautic.form.field.checkboxgrp.range.invalid\x27, [], \x27validators\x27)
                    ));
                }
            }
        });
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
        return "@bundles/FormBundle/Form/Type/FormFieldCheckboxGroupType.php";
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
        return new Source("", "@bundles/FormBundle/Form/Type/FormFieldCheckboxGroupType.php", "/var/www/html/mautic/app/bundles/FormBundle/Form/Type/FormFieldCheckboxGroupType.php");
    }
}
