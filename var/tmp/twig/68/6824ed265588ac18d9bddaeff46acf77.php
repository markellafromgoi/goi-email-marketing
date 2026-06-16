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

/* @bundles/EmailBundle/EventListener/ChannelSubscriber.php */
class __TwigTemplate_2f5b60d53c3353660c7cdc1db3e41746 extends Template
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

namespace Mautic\\EmailBundle\\EventListener;

use Mautic\\ChannelBundle\\ChannelEvents;
use Mautic\\ChannelBundle\\Event\\ChannelEvent;
use Mautic\\ChannelBundle\\Model\\MessageModel;
use Mautic\\EmailBundle\\Form\\Type\\EmailListType;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\ReportBundle\\Model\\ReportModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

const CHANNEL_COLUMN_CATEGORY_ID     = \x27category_id\x27;
const CHANNEL_COLUMN_NAME            = \x27name\x27;
const CHANNEL_COLUMN_DESCRIPTION     = \x27description\x27;
const CHANNEL_COLUMN_DATE_ADDED      = \x27date_added\x27;
const CHANNEL_COLUMN_CREATED_BY      = \x27created_by\x27;
const CHANNEL_COLUMN_CREATED_BY_USER = \x27created_by_user\x27;

class ChannelSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            ChannelEvents::ADD_CHANNEL => [\x27onAddChannel\x27, 100],
        ];
    }

    public function onAddChannel(ChannelEvent \$event): void
    {
        \$event->addChannel(
            \x27email\x27,
            [
                MessageModel::CHANNEL_FEATURE => [
                    \x27campaignAction\x27             => \x27email.send\x27,
                    \x27campaignDecisionsSupported\x27 => [
                        \x27email.open\x27,
                        \x27page.pagehit\x27,
                        \x27asset.download\x27,
                        \x27form.submit\x27,
                    ],
                    \x27lookupFormType\x27 => EmailListType::class,
                ],
                LeadModel::CHANNEL_FEATURE   => [],
                ReportModel::CHANNEL_FEATURE => [
                    \x27table\x27 => \x27emails\x27,
                ],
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
        return "@bundles/EmailBundle/EventListener/ChannelSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/ChannelSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/ChannelSubscriber.php");
    }
}
