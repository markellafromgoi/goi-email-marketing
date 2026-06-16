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

/* @bundles/ChannelBundle/Config/config.php */
class __TwigTemplate_dea9c82f14b1fee4249a0a557053b150 extends Template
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

return [
    \x27routes\x27 => [
        \x27main\x27 => [
            \x27mautic_message_index\x27 => [
                \x27path\x27       => \x27/messages/{page}\x27,
                \x27controller\x27 => \x27Mautic\\ChannelBundle\\Controller\\MessageController::indexAction\x27,
            ],
            \x27mautic_message_contacts\x27 => [
                \x27path\x27       => \x27/messages/contacts/{objectId}/{channel}/{page}\x27,
                \x27controller\x27 => \x27Mautic\\ChannelBundle\\Controller\\MessageController::contactsAction\x27,
            ],
            \x27mautic_message_action\x27 => [
                \x27path\x27       => \x27/messages/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\ChannelBundle\\Controller\\MessageController::executeAction\x27,
            ],
            \x27mautic_channel_batch_contact_set\x27 => [
                \x27path\x27       => \x27/channels/batch/contact/set\x27,
                \x27controller\x27 => \x27Mautic\\ChannelBundle\\Controller\\BatchContactController::setAction\x27,
            ],
            \x27mautic_channel_batch_contact_view\x27 => [
                \x27path\x27       => \x27/channels/batch/contact/view\x27,
                \x27controller\x27 => \x27Mautic\\ChannelBundle\\Controller\\BatchContactController::indexAction\x27,
            ],
        ],
        \x27api\x27 => [
            \x27mautic_api_messagetandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27messages\x27,
                \x27path\x27            => \x27/messages\x27,
                \x27controller\x27      => Mautic\\ChannelBundle\\Controller\\Api\\MessageApiController::class,
            ],
        ],
        \x27public\x27 => [
        ],
    ],

    \x27menu\x27 => [
        \x27main\x27 => [
            \x27mautic.channel.messages\x27 => [
                \x27route\x27    => \x27mautic_message_index\x27,
                \x27access\x27   => [\x27channel:messages:viewown\x27, \x27channel:messages:viewother\x27],
                \x27parent\x27   => \x27mautic.core.channels\x27,
                \x27priority\x27 => 110,
            ],
        ],
        \x27admin\x27 => [
        ],
        \x27profile\x27 => [
        ],
        \x27extra\x27 => [
        ],
    ],

    \x27categories\x27 => [
        \x27messages\x27 => [
            \x27class\x27 => Mautic\\ChannelBundle\\Entity\\Message::class,
        ],
    ],

    \x27services\x27 => [
        \x27helpers\x27 => [
            \x27mautic.channel.helper.channel_list\x27 => [
                \x27class\x27     => Mautic\\ChannelBundle\\Helper\\ChannelListHelper::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                    \x27translator\x27,
                ],
                \x27alias\x27 => \x27channel\x27,
            ],
        ],
    ],

    \x27parameters\x27 => [
    ],
];
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ChannelBundle/Config/config.php";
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
        return new Source("", "@bundles/ChannelBundle/Config/config.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Config/config.php");
    }
}
