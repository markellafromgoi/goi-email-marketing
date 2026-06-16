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

/* @bundles/NotificationBundle/Helper/NotificationHelper.php */
class __TwigTemplate_c2b42935f6644ceac16301c63830e5d5 extends Template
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

namespace Mautic\\NotificationBundle\\Helper;

use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Twig\\Helper\\AssetsHelper;
use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Symfony\\Bundle\\FrameworkBundle\\Routing\\Router;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;

class NotificationHelper
{
    public function __construct(
        protected EntityManager \$em,
        protected AssetsHelper \$assetsHelper,
        protected CoreParametersHelper \$coreParametersHelper,
        protected IntegrationHelper \$integrationHelper,
        protected Router \$router,
        protected RequestStack \$requestStack,
        private \\Mautic\\LeadBundle\\Model\\DoNotContact \$doNotContact,
    ) {
    }

    /**
     * @param string \$notification
     *
     * @return bool
     */
    public function unsubscribe(\$notification)
    {
        /** @var \\Mautic\\LeadBundle\\Entity\\LeadRepository \$repo */
        \$repo = \$this->em->getRepository(\\Mautic\\LeadBundle\\Entity\\Lead::class);

        \$lead = \$repo->getLeadByEmail(\$notification);

        return \$this->doNotContact->addDncForContact(\$lead->getId(), \x27notification\x27, DoNotContact::UNSUBSCRIBED);
    }

    public function getHeaderScript()
    {
        if (\$this->hasScript()) {
            return \x27MauticJS.insertScript(\\\x27https://cdn.onesignal.com/sdks/OneSignalSDK.js\\\x27);
                    var OneSignal = OneSignal || [];\x27;
        }
    }

    public function getScript()
    {
        if (\$this->hasScript()) {
            \$integration = \$this->integrationHelper->getIntegrationObject(\x27OneSignal\x27);

            if (!\$integration || false === \$integration->getIntegrationSettings()->getIsPublished()) {
                return;
            }

            \$settings        = \$integration->getIntegrationSettings();
            \$keys            = \$integration->getDecryptedApiKeys();
            \$supported       = \$settings->getSupportedFeatures();
            \$featureSettings = \$settings->getFeatureSettings();

            \$appId                      = \$keys[\x27app_id\x27];
            \$safariWebId                = \$keys[\x27safari_web_id\x27];
            \$welcomenotificationEnabled = in_array(\x27welcome_notification_enabled\x27, \$supported);
            \$notificationSubdomainName  = \$featureSettings[\x27subdomain_name\x27];
            \$leadAssociationUrl         = \$this->router->generate(
                \x27mautic_subscribe_notification\x27,
                [],
                UrlGeneratorInterface::ABSOLUTE_URL
            );

            \$welcomenotificationText = \x27\x27;

            if (!\$welcomenotificationEnabled) {
                \$welcomenotificationText = \x27welcomeNotification: { \"disable\": true },\x27;
            }

            \$server        = \$this->requestStack->getCurrentRequest()->server;
            \$https         = (\x27https\x27 == parse_url(\$server->get(\x27HTTP_REFERER\x27), PHP_URL_SCHEME)) ? true : false;
            \$subdomainName = \x27\x27;

            if (!\$https && \$notificationSubdomainName) {
                \$subdomainName = \x27subdomainName: \"\x27.\$notificationSubdomainName.\x27\",
                httpPermissionRequest: {
                    enable: true,
                    useCustomModal: true
                },\x27;
            }

            \$oneSignalInit = <<<JS
var scrpt = document.createElement(\x27link\x27);
scrpt.rel =\x27manifest\x27;
scrpt.href =\x27/manifest.json\x27;
var head = document.getElementsByTagName(\x27head\x27)[0];
head.appendChild(scrpt);

OneSignal.push([\"init\", {
    appId: \"{\$appId}\",
    safari_web_id: \"{\$safariWebId}\",
    autoRegister: true,
    {\$welcomenotificationText}
    {\$subdomainName}
    notifyButton: {
        enable: false // Set to false to hide
    }
}]);

var postUserIdToMautic = function(userId) {
    var data = [];
    data[\x27osid\x27] = userId;
    MauticJS.makeCORSRequest(\x27GET\x27, \x27{\$leadAssociationUrl}\x27, data);
};

OneSignal.push(function() {
    OneSignal.getUserId(function(userId) {
        if (! userId) {
            OneSignal.on(\x27subscriptionChange\x27, function(isSubscribed) {
                if (isSubscribed) {
                    OneSignal.getUserId(function(newUserId) {
                        postUserIdToMautic(newUserId);
                    });
                }
            });
        } else {
            postUserIdToMautic(userId);
        }
    });
    // Just to be sure we\x27ve grabbed the ID
    window.onbeforeunload = function() {
        OneSignal.getUserId(function(userId) {
            if (userId) {
                postUserIdToMautic(userId);
            }
        });
    };
});
JS;

            if (!\$https && \$notificationSubdomainName) {
                \$oneSignalInit .= <<<\x27JS\x27
OneSignal.push(function() {
    OneSignal.on(\x27notificationPermissionChange\x27, function(permissionChange) {
        if(currentPermission == \x27granted\x27){
        setTimeout(function(){
            OneSignal.registerForPushNotifications({httpPermissionRequest: true});
        }, 100);
        }
    });
});
JS;
            }

            return \$oneSignalInit;
        }
    }

    private function hasScript(): bool
    {
        \$landingPage = true;
        \$server      = \$this->requestStack->getCurrentRequest()->server;
        \$cookies     = \$this->requestStack->getCurrentRequest()->cookies;
        // already exist
        if (\$cookies->get(\x27mtc_osid\x27)) {
            return false;
        }

        if (!str_contains(\$server->get(\x27HTTP_REFERER\x27), \$this->coreParametersHelper->get(\x27site_url\x27))) {
            \$landingPage = false;
        }

        \$integration = \$this->integrationHelper->getIntegrationObject(\x27OneSignal\x27);

        if (!\$integration || false === \$integration->getIntegrationSettings()->getIsPublished()) {
            return false;
        }

        \$supportedFeatures = \$integration->getIntegrationSettings()->getSupportedFeatures();

        // disable on Landing pages
        if (true === \$landingPage && !in_array(\x27landing_page_enabled\x27, \$supportedFeatures)) {
            return false;
        }

        // disable on Landing pages
        if (false === \$landingPage && !in_array(\x27tracking_page_enabled\x27, \$supportedFeatures)) {
            return false;
        }

        return true;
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
        return "@bundles/NotificationBundle/Helper/NotificationHelper.php";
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
        return new Source("", "@bundles/NotificationBundle/Helper/NotificationHelper.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Helper/NotificationHelper.php");
    }
}
