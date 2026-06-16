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

/* @bundles/CampaignBundle/Twig/Extension/CampaignEventIconExtension.php */
class __TwigTemplate_15c16f0c4149e56b287c6a35f4cf2a75 extends Template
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

namespace Mautic\\CampaignBundle\\Twig\\Extension;

use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFunction;

final class CampaignEventIconExtension extends AbstractExtension
{
    /**
     * @see Twig_Extension::getFunctions()
     */
    public function getFunctions(): array
    {
        return [
            new TwigFunction(\x27getCampaignEventIcon\x27, [\$this, \x27getCampaignEventIcon\x27]),
        ];
    }

    public function getCampaignEventIcon(string \$eventType): string
    {
        return match (\$eventType) {
            \x27lead.scorecontactscompanies\x27, \x27lead.addtocompany\x27 => \x27ri-add-fill\x27,
            \x27lead.changepoints\x27, \x27campaign.addremovelead\x27, \x27stage.change\x27, \x27lead.changelist\x27, \x27lead.changetags\x27, \x27lead.updatelead\x27, \x27lead.updatecompany\x27, \x27lead.changeowner\x27 => \x27ri-edit-fill\x27,
            \x27lead.deletecontact\x27   => \x27ri-delete-bin-fill\x27,
            \x27lead.adddnc\x27          => \x27ri-prohibited-fill\x27,
            \x27lead.removednc\x27       => \x27ri-close-fill\x27,
            \x27campaign.sendwebhook\x27 => \x27ri-webhook-fill\x27,
            \x27email.send\x27, \x27email.send.to.user\x27 => \x27ri-mail-send-fill\x27,
            \x27message.send\x27   => \x27ri-send-plane-fill\x27,
            \x27email.open\x27     => \x27ri-mail-open-fill\x27,
            \x27email.click\x27    => \x27ri-cursor-fill\x27,
            \x27email.reply\x27    => \x27ri-mail-unread-fill\x27,
            \x27page.devicehit\x27 => \x27ri-device-fill\x27,
            \x27asset.download\x27 => \x27ri-file-download-fill\x27,
            \x27dwc.decision\x27   => \x27ri-download-cloud-2-fill\x27,
            \x27form.submit\x27    => \x27ri-survey-fill\x27,
            \x27page.pagehit\x27, \x27lead.pageHit\x27 => \x27ri-pages-fill\x27,
            \x27lead.device\x27             => \x27ri-device-fill\x27,
            \x27lead.field_value\x27        => \x27ri-input-field\x27,
            \x27lead.owner\x27              => \x27ri-user-2-fill\x27,
            \x27lead.points\x27             => \x27ri-focus-2-fill\x27,
            \x27lead.segments\x27           => \x27ri-pie-chart-fill\x27,
            \x27lead.stages\x27             => \x27ri-filter-fill\x27,
            \x27lead.tags\x27               => \x27ri-hashtag\x27,
            \x27notification.has.active\x27 => \x27ri-notification-badge-fill\x27,
            \x27email.validate.address\x27  => \x27ri-mail-check-fill\x27,
            \x27lead.dnc\x27                => \x27ri-prohibited-fill\x27,
            \x27sms.reply\x27               => \x27ri-message-3-fill\x27,
            \x27campaign.jump_to_event\x27  => \x27ri-skip-forward-fill\x27,
            \x27form.field_value\x27        => \x27ri-input-field\x27,
            \x27focus.show\x27              => \x27ri-slideshow-4-fill\x27,
            default                   => \x27ri-shapes-fill\x27,
        };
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
        return "@bundles/CampaignBundle/Twig/Extension/CampaignEventIconExtension.php";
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
        return new Source("", "@bundles/CampaignBundle/Twig/Extension/CampaignEventIconExtension.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Twig/Extension/CampaignEventIconExtension.php");
    }
}
