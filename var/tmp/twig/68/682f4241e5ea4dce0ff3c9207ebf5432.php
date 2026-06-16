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

/* @bundles/ChannelBundle/Form/Type/ChannelType.php */
class __TwigTemplate_7e8f0276adb503632e052e719e976296 extends Template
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

namespace Mautic\\ChannelBundle\\Form\\Type;

use Mautic\\ChannelBundle\\Entity\\Channel;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<Channel>
 */
class ChannelType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$formModifier = function (FormEvent \$event) use (\$options): void {
            \$form = \$event->getForm();

            \$data = \$event->getData();
            if (is_array(\$data)) {
                \$channelName = \$data[\x27channel\x27];
                \$enabled     = \$data[\x27isEnabled\x27];
            } elseif (\$data instanceof Channel) {
                \$channelName = \$data->getChannel();
                \$enabled     = \$data->isEnabled();
            } else {
                \$channelName = \$data;
                \$enabled     = false;
            }

            if (!\$data || !\$channelName || !isset(\$options[\x27channels\x27][\$channelName])) {
                return;
            }

            \$channelConfig = \$options[\x27channels\x27][\$channelName];
            \$form->add(
                \x27channel\x27,
                HiddenType::class
            );

            \$form->add(
                \x27isEnabled\x27,
                YesNoButtonGroupType::class,
                [
                    \x27label\x27 => \x27mautic.channel.message.form.enabled\x27,
                    \x27attr\x27  => [
                        \x27onchange\x27 => \x27Mautic.toggleChannelFormDisplay(this, \\\x27\x27.\$channelName.\x27\\\x27)\x27,
                    ],
                ]
            );

            if (isset(\$channelConfig[\x27lookupFormType\x27])) {
                \$form->add(
                    \x27channelId\x27,
                    \$channelConfig[\x27lookupFormType\x27],
                    [
                        \x27multiple\x27    => false,
                        \x27label\x27       => \x27mautic.channel.message.form.message\x27,
                        \x27constraints\x27 => (\$enabled) ? [
                            new NotBlank(
                                [
                                    \x27message\x27 => \x27mautic.core.value.required\x27,
                                ]
                            ),
                        ] : [],
                    ]
                );
            }

            if (isset(\$channelConfig[\x27propertiesFormType\x27])) {
                \$propertiesOptions = [
                    \x27label\x27 => false,
                ];
                if (!\$enabled) {
                    // Disable validation
                    \$propertiesOptions[\x27validation_groups\x27] = false;
                }

                \$form->add(
                    \x27properties\x27,
                    \$channelConfig[\x27propertiesFormType\x27],
                    \$propertiesOptions
                );
            }
        };

        \$builder->addEventListener(FormEvents::PRE_SET_DATA, \$formModifier);
        \$builder->addEventListener(FormEvents::PRE_SUBMIT, \$formModifier);
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$view->vars[\x27channels\x27] = \$options[\x27channels\x27];
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired([\x27channels\x27]);
        \$resolver->setDefaults(
            [
                \x27data_class\x27 => Channel::class,
                \x27label\x27      => false,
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
        return "@bundles/ChannelBundle/Form/Type/ChannelType.php";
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
        return new Source("", "@bundles/ChannelBundle/Form/Type/ChannelType.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Form/Type/ChannelType.php");
    }
}
