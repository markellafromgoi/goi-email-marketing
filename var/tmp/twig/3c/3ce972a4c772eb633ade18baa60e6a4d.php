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

/* @bundles/LeadBundle/Segment/SegmentFilterIconTrait.php */
class __TwigTemplate_5a1173440dd423323fd587915fe68d9f extends Template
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

namespace Mautic\\LeadBundle\\Segment;

trait SegmentFilterIconTrait
{
    public function getSegmentFilterIcon(string \$filterType): string
    {
        return match (\$filterType) {
            // lead
            \x27address1\x27               => \x27ri-home-2-line\x27,
            \x27address2\x27               => \x27ri-home-3-line\x27,
            \x27attribution\x27            => \x27ri-cash-line\x27,
            \x27attribution_date\x27       => \x27ri-calendar-event-line\x27,
            \x27dnc_bounced\x27            => \x27ri-mail-close-line\x27,
            \x27dnc_bounced_sms\x27        => \x27ri-chat-delete-line\x27,
            \x27campaign\x27               => \x27ri-megaphone-line\x27,
            \x27city\x27                   => \x27ri-building-2-line\x27,
            \x27country\x27                => \x27ri-earth-line\x27,
            \x27date_added\x27             => \x27ri-calendar-check-line\x27,
            \x27date_identified\x27        => \x27ri-calendar-todo-line\x27,
            \x27last_active\x27            => \x27ri-time-line\x27,
            \x27device_brand\x27           => \x27ri-smartphone-line\x27,
            \x27device_model\x27           => \x27ri-device-line\x27,
            \x27device_os\x27              => \x27ri-window-2-line\x27,
            \x27device_type\x27            => \x27ri-computer-line\x27,
            \x27email\x27                  => \x27ri-mail-line\x27,
            \x27generated_email_domain\x27 => \x27ri-at-line\x27,
            \x27facebook\x27               => \x27ri-facebook-box-line\x27,
            \x27fax\x27                    => \x27ri-printer-line\x27,
            \x27firstname\x27              => \x27ri-user-line\x27,
            \x27foursquare\x27             => \x27ri-map-pin-user-line\x27,
            \x27instagram\x27              => \x27ri-instagram-line\x27,
            \x27lastname\x27               => \x27ri-user-2-line\x27,
            \x27mobile\x27                 => \x27ri-smartphone-line\x27,
            \x27date_modified\x27          => \x27ri-calendar-event-line\x27,
            \x27owner_id\x27               => \x27ri-user-star-line\x27,
            \x27phone\x27                  => \x27ri-phone-line\x27,
            \x27points\x27                 => \x27ri-coins-line\x27,
            \x27position\x27               => \x27ri-briefcase-4-line\x27,
            \x27preferred_locale\x27       => \x27ri-translate-2\x27,
            \x27timezone\x27               => \x27ri-time-zone-line\x27,
            \x27company\x27                => \x27ri-building-4-line\x27,
            \x27leadlist\x27               => \x27ri-list-check-2\x27,
            \x27skype\x27                  => \x27ri-skype-line\x27,
            \x27stage\x27                  => \x27ri-barricade-line\x27,
            \x27state\x27                  => \x27ri-map-pin-2-line\x27,
            \x27globalcategory\x27         => \x27ri-folder-2-line\x27,
            \x27tags\x27                   => \x27ri-hashtag\x27,
            \x27title\x27                  => \x27ri-user-star-line\x27,
            \x27twitter\x27                => \x27ri-twitter-x-line\x27,
            \x27utm_campaign\x27           => \x27ri-bookmark-2-line\x27,
            \x27utm_content\x27            => \x27ri-file-text-line\x27,
            \x27utm_medium\x27             => \x27ri-share-line\x27,
            \x27utm_source\x27             => \x27ri-link\x27,
            \x27utm_term\x27               => \x27ri-hashtag\x27,
            \x27dnc_unsubscribed\x27       => \x27ri-forbid-2-line\x27,
            \x27dnc_unsubscribed_sms\x27   => \x27ri-forbid-2-line\x27,
            \x27dnc_manual_email\x27       => \x27ri-mail-forbid-line\x27,
            \x27dnc_manual_sms\x27         => \x27ri-chat-off-line\x27,
            \x27website\x27                => \x27ri-global-line\x27,
            \x27zipcode\x27                => \x27ri-mail-send-line\x27,
            \x27linkedin\x27               => \x27ri-linkedin-box-line\x27,

            // company
            \x27companyaddress1\x27            => \x27ri-building-line\x27,
            \x27companyaddress2\x27            => \x27ri-building-2-line\x27,
            \x27companyannual_revenue\x27      => \x27ri-money-dollar-circle-line\x27,
            \x27companycity\x27                => \x27ri-building-4-line\x27,
            \x27companyemail\x27               => \x27ri-mail-line\x27,
            \x27companyname\x27                => \x27ri-building-3-line\x27,
            \x27companycountry\x27             => \x27ri-global-line\x27,
            \x27companydescription\x27         => \x27ri-file-text-line\x27,
            \x27companyfax\x27                 => \x27ri-printer-line\x27,
            \x27companyindustry\x27            => \x27ri-briefcase-4-line\x27,
            \x27companynumber_of_employees\x27 => \x27ri-team-line\x27,
            \x27companyphone\x27               => \x27ri-phone-line\x27,
            \x27companystate\x27               => \x27ri-map-pin-2-line\x27,
            \x27companywebsite\x27             => \x27ri-global-line\x27,
            \x27companyzipcode\x27             => \x27ri-mail-send-line\x27,

            // behaviors
            \x27redirect_id\x27             => \x27ri-cursor-line\x27,
            \x27email_id\x27                => \x27ri-cursor-line\x27,
            \x27email_clicked_link_date\x27 => \x27ri-cursor-line\x27,
            \x27sms_clicked_link\x27        => \x27ri-cursor-line\x27,
            \x27sms_clicked_link_date\x27   => \x27ri-cursor-line\x27,
            \x27lead_asset_download\x27     => \x27ri-download-2-line\x27,
            \x27sessions\x27                => \x27ri-timer-line\x27,
            \x27notification\x27            => \x27ri-notification-3-line\x27,
            \x27lead_email_received\x27     => \x27ri-mail-open-line\x27,
            \x27lead_email_read_date\x27    => \x27ri-mail-open-line\x27,
            \x27lead_email_read_count\x27   => \x27ri-mail-open-line\x27,
            \x27lead_email_sent_date\x27    => \x27ri-send-plane-2-line\x27,
            \x27hit_url\x27                 => \x27ri-external-link-line\x27,
            \x27page_id\x27                 => \x27ri-external-link-line\x27,
            \x27hit_url_date\x27            => \x27ri-external-link-line\x27,
            \x27hit_url_count\x27           => \x27ri-external-link-line\x27,
            \x27referer\x27                 => \x27ri-external-link-line\x27,
            \x27source\x27                  => \x27ri-external-link-line\x27,
            \x27source_id\x27               => \x27ri-external-link-line\x27,
            \x27url_title\x27               => \x27ri-external-link-line\x27,
            \x27lead_email_sent\x27         => \x27ri-mail-send-line\x27,
            default                   => \x27ri-shapes-line\x27,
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
        return "@bundles/LeadBundle/Segment/SegmentFilterIconTrait.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/SegmentFilterIconTrait.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/SegmentFilterIconTrait.php");
    }
}
