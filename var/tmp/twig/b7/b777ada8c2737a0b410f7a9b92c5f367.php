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

/* @bundles/ChannelBundle/Form/Type/MessageSendType.php */
class __TwigTemplate_d6bc437851e6eb35097acefcc4a302d9 extends Template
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

use Mautic\\ChannelBundle\\Model\\MessageModel;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ButtonType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class MessageSendType extends AbstractType
{
    public function __construct(
        protected RouterInterface \$router,
        protected MessageModel \$messageModel,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27marketingMessage\x27,
            MessageListType::class,
            [
                \x27label\x27       => \x27mautic.channel.send.selectmessages\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27multiple\x27    => false,
                \x27required\x27    => true,
                \x27constraints\x27 => [
                    new NotBlank(
                        [\x27message\x27 => \x27mautic.channel.choosemessage.notblank\x27]
                    ),
                ],
            ]
        );

        if (!empty(\$options[\x27update_select\x27])) {
            \$windowUrl = \$this->router->generate(
                \x27mautic_message_action\x27,
                [
                    \x27objectAction\x27 => \x27new\x27,
                    \x27contentOnly\x27  => 1,
                    \x27updateSelect\x27 => \$options[\x27update_select\x27],
                ]
            );

            \$builder->add(
                \x27newMarketingMessageButton\x27,
                ButtonType::class,
                [
                    \x27attr\x27 => [
                        \x27class\x27   => \x27btn btn-primary btn-nospin\x27,
                        \x27onclick\x27 => \x27Mautic.loadNewWindow({windowUrl: \\\x27\x27.\$windowUrl.\x27\\\x27})\x27,
                        \x27icon\x27    => \x27ri-add-line\x27,
                    ],
                    \x27label\x27 => \x27mautic.channel.create.new.message\x27,
                ]
            );

            // create button edit email
            \$windowUrlEdit = \$this->router->generate(
                \x27mautic_message_action\x27,
                [
                    \x27objectAction\x27 => \x27edit\x27,
                    \x27objectId\x27     => \x27messageId\x27,
                    \x27contentOnly\x27  => 1,
                    \x27updateSelect\x27 => \$options[\x27update_select\x27],
                ]
            );

            \$builder->add(
                \x27editMessageButton\x27,
                ButtonType::class,
                [
                    \x27attr\x27 => [
                        \x27class\x27    => \x27btn btn-primary btn-nospin\x27,
                        \x27onclick\x27  => \x27Mautic.loadNewWindow({windowUrl: \\\x27\x27.\$windowUrlEdit.\x27\\\x27})\x27,
                        \x27disabled\x27 => !isset(\$options[\x27data\x27][\x27message\x27]),
                        \x27icon\x27     => \x27ri-edit-line\x27,
                    ],
                    \x27label\x27 => \x27mautic.channel.send.edit.message\x27,
                ]
            );
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefined([\x27update_select\x27]);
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
        return "@bundles/ChannelBundle/Form/Type/MessageSendType.php";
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
        return new Source("", "@bundles/ChannelBundle/Form/Type/MessageSendType.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Form/Type/MessageSendType.php");
    }
}
