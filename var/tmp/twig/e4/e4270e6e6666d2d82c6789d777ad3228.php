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

/* @bundles/NotificationBundle/Api/OneSignalApi.php */
class __TwigTemplate_b1d26e0b1d224e608d4f1be44deee684 extends Template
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

namespace Mautic\\NotificationBundle\\Api;

use Mautic\\NotificationBundle\\Entity\\Notification;
use Mautic\\NotificationBundle\\Exception\\MissingApiKeyException;
use Mautic\\NotificationBundle\\Exception\\MissingAppIDException;
use Psr\\Http\\Message\\ResponseInterface;

class OneSignalApi extends AbstractNotificationApi
{
    /**
     * @var string
     */
    protected \$apiUrlBase = \x27https://onesignal.com/api/v1\x27;

    /**
     * @throws MissingAppIDException
     * @throws MissingApiKeyException
     */
    public function send(string \$endpoint, array \$data): ResponseInterface
    {
        \$apiKeys    = \$this->integrationHelper->getIntegrationObject(\x27OneSignal\x27)->getKeys();
        \$appId      = \$apiKeys[\x27app_id\x27];
        \$restApiKey = \$apiKeys[\x27rest_api_key\x27];

        if (!\$restApiKey) {
            throw new MissingApiKeyException();
        }

        if (!array_key_exists(\x27app_id\x27, \$data)) {
            if (!\$appId) {
                throw new MissingAppIDException();
            }

            \$data[\x27app_id\x27] = \$appId;
        }

        return \$this->http->post(
            \$this->apiUrlBase.\$endpoint,
            [
                \\GuzzleHttp\\RequestOptions::HEADERS => [
                    \x27Authorization\x27 => \x27Basic \x27.\$restApiKey,
                    \x27Content-Type\x27  => \x27application/json\x27,
                ],
                \\GuzzleHttp\\RequestOptions::JSON        => \$data,
                \\GuzzleHttp\\RequestOptions::HTTP_ERRORS => false,
            ]
        );
    }

    /**
     * @param string|array \$playerId Player ID as string, or an array of player ID\x27s
     *
     * @throws \\Exception
     */
    public function sendNotification(\$playerId, Notification \$notification): ResponseInterface
    {
        \$data = [];

        \$buttonId = \$notification->getHeading();
        \$title    = \$notification->getHeading();
        \$url      = \$notification->getUrl();
        \$button   = \$notification->getButton();
        \$message  = \$notification->getMessage();

        if (!is_array(\$playerId)) {
            \$playerId = [\$playerId];
        }

        \$data[\x27include_player_ids\x27] = \$playerId;

        if (!is_array(\$message)) {
            \$message = [\x27en\x27 => \$message];
        }

        \$data[\x27contents\x27] = \$message;

        if (!empty(\$title)) {
            if (!is_array(\$title)) {
                \$title = [\x27en\x27 => \$title];
            }
        }

        \$data[\x27headings\x27] = \$title;

        if (\$url) {
            \$data[\x27url\x27] = \$url;
        }

        if (\$notification->isMobile()) {
            \$this->addMobileData(\$data, \$notification->getMobileSettings());

            if (\$button) {
                \$data[\x27buttons\x27][] = [\x27id\x27 => \$buttonId, \x27text\x27 => \$button];
            }
        } else {
            if (\$button && \$url) {
                \$data[\x27web_buttons\x27][] = [\x27id\x27 => \$buttonId, \x27text\x27 => \$button, \x27url\x27 => \$url];
            }
        }

        return \$this->send(\x27/notifications\x27, \$data);
    }

    protected function addMobileData(array &\$data, array \$mobileConfig)
    {
        foreach (\$mobileConfig as \$key => \$value) {
            switch (\$key) {
                case \x27ios_subtitle\x27:
                    \$data[\x27subtitle\x27] = [\x27en\x27 => \$value];
                    break;
                case \x27ios_sound\x27:
                    \$data[\x27ios_sound\x27] = \$value ?: \x27default\x27;
                    break;
                case \x27ios_badges\x27:
                    \$data[\x27ios_badgeType\x27] = \$value;
                    break;
                case \x27ios_badgeCount\x27:
                    \$data[\x27ios_badgeCount\x27] = (int) \$value;
                    break;
                case \x27ios_contentAvailable\x27:
                    \$data[\x27content_available\x27] = (bool) \$value;
                    break;
                case \x27ios_media\x27:
                    \$data[\x27ios_attachments\x27] = [uniqid(\x27id_\x27) => \$value];
                    break;
                case \x27ios_mutableContent\x27:
                    \$data[\x27mutable_content\x27] = (bool) \$value;
                    break;
                case \x27android_sound\x27:
                    \$data[\x27android_sound\x27] = \$value;
                    break;
                case \x27android_small_icon\x27:
                    \$data[\x27small_icon\x27] = \$value;
                    break;
                case \x27android_large_icon\x27:
                    \$data[\x27large_icon\x27] = \$value;
                    break;
                case \x27android_big_picture\x27:
                    \$data[\x27big_picture\x27] = \$value;
                    break;
                case \x27android_led_color\x27:
                    \$data[\x27android_led_color\x27] = \x27FF\x27.strtoupper(\$value);
                    break;
                case \x27android_accent_color\x27:
                    \$data[\x27android_accent_color\x27] = \x27FF\x27.strtoupper(\$value);
                    break;
                case \x27android_group_key\x27:
                    \$data[\x27android_group\x27] = \$value;
                    break;
                case \x27android_lockscreen_visibility\x27:
                    \$data[\x27android_visibility\x27] = (int) \$value;
                    break;
                case \x27additional_data\x27:
                    // Transforms values received from SortableListType into values acceptable by OneSignal.
                    if (count(\$value[\x27list\x27]) > 0) {
                        \$result = [];
                        foreach (\$value[\x27list\x27] as \$item) {
                            \$result[\$item[\x27label\x27]] = \$item[\x27value\x27];
                        }
                        \$data[\x27data\x27] = \$result;
                    }
                    break;
            }
        }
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
        return "@bundles/NotificationBundle/Api/OneSignalApi.php";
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
        return new Source("", "@bundles/NotificationBundle/Api/OneSignalApi.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Api/OneSignalApi.php");
    }
}
