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

/* @bundles/PageBundle/Form/Type/PointActionUrlHitType.php */
class __TwigTemplate_3efca44f078f2bfecffd35fdd7291806 extends Template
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

use Mautic\\CoreBundle\\Form\\DataTransformer\\SecondsConversionTransformer;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\IntegerType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormInterface;

/**
 * @extends AbstractType<array<mixed>>
 */
class PointActionUrlHitType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(\x27page_url\x27, TextType::class, [
            \x27label\x27      => \x27mautic.page.point.action.form.page.url\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27class\x27       => \x27form-control\x27,
                \x27tooltip\x27     => \x27mautic.page.point.action.form.page.url.descr\x27,
                \x27placeholder\x27 => \x27http://\x27,
            ],
        ]);

        \$builder->add(\x27page_hits\x27, IntegerType::class, [
            \x27label\x27      => \x27mautic.page.hits\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27required\x27   => false,
            \x27attr\x27       => [
                \x27class\x27   => \x27form-control\x27,
                \x27tooltip\x27 => \x27mautic.page.point.action.form.page.hits.descr\x27,
            ],
        ]);

        \$formModifier = function (FormInterface \$form, \$data) use (\$builder): void {
            \$unit = \$data[\x27accumulative_time_unit\x27] ?? \x27H\x27;
            \$form->add(\x27accumulative_time_unit\x27, HiddenType::class, [
                \x27data\x27 => \$unit,
            ]);

            \$secondsTransformer = new SecondsConversionTransformer(\$unit);
            \$form->add(
                \$builder->create(\x27accumulative_time\x27, TextType::class, [
                    \x27label\x27      => \x27mautic.page.point.action.form.accumulative.time\x27,
                    \x27required\x27   => false,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.page.point.action.form.accumulative.time.descr\x27,
                    ],
                    \x27auto_initialize\x27 => false,
                ])
                    ->addViewTransformer(\$secondsTransformer)
                    ->getForm()
            );

            \$unit               = \$data[\x27returns_within_unit\x27] ?? \x27H\x27;
            \$secondsTransformer = new SecondsConversionTransformer(\$unit);
            \$form->add(\x27returns_within_unit\x27, HiddenType::class, [
                \x27data\x27 => \$unit,
            ]);

            \$form->add(
                \$builder->create(\x27returns_within\x27, TextType::class, [
                    \x27label\x27      => \x27mautic.page.point.action.form.returns.within\x27,
                    \x27required\x27   => false,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.page.point.action.form.returns.within.descr\x27,
                        \x27onBlur\x27  => \x27Mautic.EnablesOption(this.id)\x27,
                    ],
                    \x27auto_initialize\x27 => false,
                ])
                    ->addViewTransformer(\$secondsTransformer)
                    ->getForm()
            );

            \$unit               = \$data[\x27returns_after_unit\x27] ?? \x27H\x27;
            \$secondsTransformer = new SecondsConversionTransformer(\$unit);
            \$form->add(\x27returns_after_unit\x27, HiddenType::class, [
                \x27data\x27 => \$unit,
            ]);
            \$form->add(
                \$builder->create(\x27returns_after\x27, TextType::class, [
                    \x27label\x27      => \x27mautic.page.point.action.form.returns.after\x27,
                    \x27required\x27   => false,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.page.point.action.form.returns.after.descr\x27,
                        \x27onBlur\x27  => \x27Mautic.EnablesOption(this.id)\x27,
                    ],
                    \x27auto_initialize\x27 => false,
                ])
                    ->addViewTransformer(\$secondsTransformer)
                    ->getForm()
            );
        };

        \$builder->addEventListener(FormEvents::PRE_SET_DATA,
            function (FormEvent \$event) use (\$formModifier): void {
                \$data = \$event->getData();
                \$formModifier(\$event->getForm(), \$data);
            }
        );

        \$builder->addEventListener(FormEvents::PRE_SUBMIT,
            function (FormEvent \$event) use (\$formModifier): void {
                \$data = \$event->getData();
                \$formModifier(\$event->getForm(), \$data);
            }
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27pointaction_urlhit\x27;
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
        return "@bundles/PageBundle/Form/Type/PointActionUrlHitType.php";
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
        return new Source("", "@bundles/PageBundle/Form/Type/PointActionUrlHitType.php", "/var/www/html/mautic/app/bundles/PageBundle/Form/Type/PointActionUrlHitType.php");
    }
}
