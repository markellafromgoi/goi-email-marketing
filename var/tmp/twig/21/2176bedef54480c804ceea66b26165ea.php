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

/* @bundles/EmailBundle/Form/Type/ScheduleSendType.php */
class __TwigTemplate_4c4879b3bed109f43fddded23f6a29bb extends Template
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

namespace Mautic\\EmailBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\EmailBundle\\Validator\\ScheduleDateRange;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\DateTimeType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<ScheduleSendType>
 */
final class ScheduleSendType extends AbstractType
{
    /**
     * {@inheritdoc}
     */
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27publishUp\x27,
            DateTimeType::class,
            [
                \x27widget\x27 => \x27single_text\x27,
                \x27label\x27  => \x27mautic.email.send.datetime.start\x27,
                \x27attr\x27   => [
                    \x27class\x27       => \x27form-control\x27,
                    \x27data-toggle\x27 => \x27datetime\x27,
                ],
                \x27format\x27      => \x27yyyy-MM-dd HH:mm\x27,
                \x27required\x27    => false,
                \x27html5\x27       => false,
                \x27constraints\x27 => new NotBlank(
                    [
                        \x27message\x27 => \x27mautic.core.value.required\x27,
                    ]
                ),
            ]
        );

        \$builder->add(
            \x27continueSending\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27    => \x27mautic.email.send.continue\x27,
                \x27required\x27 => false,
                \x27attr\x27     => [
                    \x27tooltip\x27 => \x27mautic.email.send.continue.tooltip\x27,
                ],
                \x27data\x27     => \$options[\x27data\x27][\x27continueSending\x27] ?? false,
            ]
        );

        \$builder->add(
            \x27publishDown\x27,
            DateTimeType::class,
            [
                \x27widget\x27 => \x27single_text\x27,
                \x27label\x27  => \x27mautic.email.send.datetime.end\x27,
                \x27attr\x27   => [
                    \x27class\x27            => \x27form-control\x27,
                    \x27data-toggle\x27      => \x27datetime\x27,
                    \x27data-show-on\x27     => \x27{\"schedule_send_continueSending_1\":\"checked\"}\x27,
                ],
                \x27format\x27      => \x27yyyy-MM-dd HH:mm\x27,
                \x27html5\x27       => false,
                \x27required\x27    => false,
            ]
        );

        if (empty(array_filter(\$options[\x27data\x27] ?? []))) {
            \$builder->add(
                \x27buttons\x27,
                FormButtonsType::class,
                [
                    \x27save_text\x27  => \x27mautic.email.send.schedule\x27,
                    \x27save_icon\x27  => null,
                    \x27apply_text\x27 => false,
                ]
            );
        } else {
            \$builder->add(
                \x27buttons\x27,
                FormButtonsType::class,
                [
                    \x27save_text\x27   => \x27mautic.email.send.schedule.update\x27,
                    \x27save_icon\x27   => null,
                    \x27save_class\x27  => \x27btn btn-primary\x27,
                    \x27apply_text\x27  => \x27mautic.email.send.schedule.cancel\x27,
                    \x27apply_icon\x27  => null,
                    \x27apply_class\x27 => \x27btn btn-secondary btn-cancel\x27,
                    \x27cancel_text\x27 => \x27mautic.core.close\x27,
                    \x27cancel_icon\x27 => null,
                ]
            );
        }

        \$builder->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent \$event): void {
            \$form = \$event->getForm();
            \$data = \$event->getData();

            // Reset publishDown date if continueSending is disabled
            // This ensures that when users disable \"continue sending\",
            // any previously set end date is cleared to avoid confusion
            if (isset(\$data[\x27continueSending\x27]) && !\$data[\x27continueSending\x27]) {
                \$data[\x27publishDown\x27] = null;
                \$event->setData(\$data);
            }
        });
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27constraints\x27 => [
                new ScheduleDateRange(),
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
        return "@bundles/EmailBundle/Form/Type/ScheduleSendType.php";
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
        return new Source("", "@bundles/EmailBundle/Form/Type/ScheduleSendType.php", "/var/www/html/mautic/app/bundles/EmailBundle/Form/Type/ScheduleSendType.php");
    }
}
