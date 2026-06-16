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

/* @bundles/PageBundle/EventListener/BuildJsSubscriber.php */
class __TwigTemplate_faf7244d33182a8d2df74745d3ca17de extends Template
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

namespace Mautic\\PageBundle\\EventListener;

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\BuildJsEvent;
use Mautic\\PageBundle\\Helper\\TrackingHelper;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Component\\Routing\\RouterInterface;

class BuildJsSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private TrackingHelper \$trackingHelper,
        private RouterInterface \$router,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::BUILD_MAUTIC_JS => [
                // onBuildJs must always needs to be last to ensure setup before delivering the event
                [\x27onBuildJs\x27, -255],
                [\x27onBuildJsForTrackingEvent\x27, 256],
            ],
        ];
    }

    public function onBuildJs(BuildJsEvent \$event): void
    {
        \$pageTrackingUrl = \$this->router->generate(\x27mautic_page_tracker\x27, [], UrlGeneratorInterface::ABSOLUTE_URL);
        // Determine if this is https
        \$parts           = parse_url(\$pageTrackingUrl);
        \$scheme          = \$parts[\x27scheme\x27];
        \$pageTrackingUrl = str_replace([\x27http://\x27, \x27https://\x27], \x27\x27, \$pageTrackingUrl);

        \$pageTrackingCORSUrl = str_replace(
            [\x27http://\x27, \x27https://\x27],
            \x27\x27,
            \$this->router->generate(\x27mautic_page_tracker_cors\x27, [], UrlGeneratorInterface::ABSOLUTE_URL)
        );
        \$contactIdUrl = str_replace(
            [\x27http://\x27, \x27https://\x27],
            \x27\x27,
            \$this->router->generate(\x27mautic_page_tracker_getcontact\x27, [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        \$js = <<<JS
(function(m, l, n, d) {
    m.pageTrackingUrl = (l.protocol == \x27https:\x27 ? \x27https:\x27 : \x27{\$scheme}:\x27) + \x27//{\$pageTrackingUrl}\x27;
    m.pageTrackingCORSUrl = (l.protocol == \x27https:\x27 ? \x27https:\x27 : \x27{\$scheme}:\x27) + \x27//{\$pageTrackingCORSUrl}\x27;
    m.contactIdUrl = (l.protocol == \x27https:\x27 ? \x27https:\x27 : \x27{\$scheme}:\x27) + \x27//{\$contactIdUrl}\x27;

    m.getOs = function() {
        var OSName=\"Unknown OS\";

        if (navigator.appVersion.indexOf(\"Win\")!=-1) OSName=\"Windows\";
        if (navigator.appVersion.indexOf(\"Mac\")!=-1) OSName=\"MacOS\";
        if (navigator.appVersion.indexOf(\"X11\")!=-1) OSName=\"UNIX\";
        if (navigator.appVersion.indexOf(\"Linux\")!=-1) OSName=\"Linux\";

        return OSName;
    }

    m.deliverPageEvent = function(event, params) {
        if (!m.firstDeliveryMade && params[\x27counter\x27] > 0) {
            // Wait for the first delivery to complete so that the tracking information is set
            setTimeout(function () {
                m.deliverPageEvent(event, params);
            }, 5);
            
            return;
        }

        // Pre delivery events always take all known params and should use them in the request
        if (m.preEventDeliveryQueue.length && m.beforeFirstDeliveryMade === false) {
            for(var i = 0; i < m.preEventDeliveryQueue.length; i++) {
                m.preEventDeliveryQueue[i](params);
            }

            // In case the first delivery set sid, append it
            params = m.appendTrackedContact(params);

            m.beforeFirstDeliveryMade = true;
        }

        MauticJS.makeCORSRequest(\x27POST\x27, m.pageTrackingCORSUrl, params, 
        function(response) {
            MauticJS.dispatchEvent(\x27mauticPageEventDelivered\x27, {\x27event\x27: event, \x27params\x27: params, \x27response\x27: response});
        },
        function() {
            // CORS failed so load an image
            m.buildTrackingImage(event, params);
            m.firstDeliveryMade = true;
        });
    }
    
    m.buildTrackingImage = function(pageview, params) {
        delete m.trackingPixel;
        m.trackingPixel = new Image();

        if (typeof pageview[3] === \x27object\x27) {
            var events = [\x27onabort\x27, \x27onerror\x27, \x27onload\x27];
            for (var i = 0; i < events.length; i++) {
                var e = events[i];
                if (typeof pageview[3][e] === \x27function\x27) {
                    m.trackingPixel[e] = pageview[3][e];
                }
            }
        }
        
        m.trackingPixel.onload = function(e) {
            MauticJS.dispatchEvent(\x27mauticPageEventDelivered\x27, {\x27event\x27: pageview, \x27params\x27: params, \x27image\x27: true});
        };

        m.trackingPixel.src = m.pageTrackingUrl + \x27?\x27 + m.serialize(params);
    }

    m.pageViewCounter = 0;
    m.sendPageview = function(pageview) {
        var queue = [];

        if (!pageview) {
            if (typeof m.getInput === \x27function\x27) {
                queue = m.getInput(\x27send\x27, \x27pageview\x27);
            } else {
                return false;
            }
        } else {
            queue.push(pageview);
        }

        if (queue) {
            for (var i=0; i<queue.length; i++) {
                var event = queue[i];

                var params = {
                    page_title: d.title,
                    page_language: n.language,
                    preferred_locale: (n.language).replace(\x27-\x27, \x27_\x27),
                    page_referrer: (d.referrer) ? d.referrer.split(\x27/\x27)[2] : \x27\x27,
                    page_url: l.href,
                    counter: m.pageViewCounter,
                    timezone_offset: new Date().getTimezoneOffset(),
                    resolution: window.screen.width + \x27x\x27 + window.screen.height,
                    platform: m.getOs(),
                    do_not_track: navigator.doNotTrack == 1
                };
                
                if (window.Intl && window.Intl.DateTimeFormat) {
                    params.timezone =  new window.Intl.DateTimeFormat().resolvedOptions().timeZone;
                }
                
                params = MauticJS.appendTrackedContact(params);
                
                // Merge user defined tracking pixel parameters.
                if (typeof event[2] === \x27object\x27) {
                    for (var attr in event[2]) {
                        params[attr] = event[2][attr];
                    }
                }

                m.deliverPageEvent(event, params);
                
                m.pageViewCounter++;
            }
        }
    }

    // Process pageviews after mtc.js loaded
    m.sendPageview();

    // Process pageviews after new are added
    document.addEventListener(\x27eventAddedToMauticQueue\x27, function(e) {
      if (MauticJS.ensureEventContext(e, \x27send\x27, \x27pageview\x27)) {
          m.sendPageview(e.detail);
      }
    });
})(MauticJS, location, navigator, document);
JS;

        \$event->appendJs(\$js, \x27Mautic Tracking Pixel\x27);
    }

    public function onBuildJsForTrackingEvent(BuildJsEvent \$event): void
    {
        \$js = \x27\x27;

        \$lead   = \$this->trackingHelper->getLead();

        if (\$id = \$this->trackingHelper->displayInitCode(\x27google_analytics\x27)) {
            \$gtagSettings = [];

            if (\$this->trackingHelper->getAnonymizeIp()) {
                \$gtagSettings[\x27anonymize_ip\x27] = true;
            }

            if (\$lead && \$lead->getId()) {
                \$gtagSettings[\x27user_id\x27] = \$lead->getId();
            }

            if (count(\$gtagSettings) > 0) {
                \$gtagSettings = \x27, \x27.json_encode(\$gtagSettings);
            } else {
                \$gtagSettings = \x27\x27;
            }

            \$js .= <<<JS
a = document.createElement(\x27script\x27);
a.async = 1;
a.src = \x27https://www.googletagmanager.com/gtag/js?id={\$id}\x27;
document.getElementsByTagName(\x27head\x27)[0].appendChild(a);

window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag(\x27js\x27, new Date());
gtag(\x27config\x27, \x27{\$id}\x27{\$gtagSettings});
JS;
        }

        if (\$id = \$this->trackingHelper->displayInitCode(\x27facebook_pixel\x27)) {
            \$customMatch = [];
            if (\$lead && \$lead->getId()) {
                \$fieldsToMatch = [
                    \x27fn\x27 => \x27firstname\x27,
                    \x27ln\x27 => \x27lastname\x27,
                    \x27em\x27 => \x27email\x27,
                    \x27ph\x27 => \x27phone\x27,
                    \x27ct\x27 => \x27city\x27,
                    \x27st\x27 => \x27state\x27,
                    \x27zp\x27 => \x27zipcode\x27,
                ];
                foreach (\$fieldsToMatch as \$key => \$fieldToMatch) {
                    \$par = \x27get\x27.ucfirst(\$fieldToMatch);
                    if (\$value = \$lead->{\$par}()) {
                        \$customMatch[\$key] = \$value;
                    }
                }
            }
            \$customMatch = json_encode(\$customMatch);

            \$js .= <<<JS
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
n.push=n;n.loaded=!0;n.version=\x272.0\x27;n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
document,\x27script\x27,\x27https://connect.facebook.net/en_US/fbevents.js\x27);
fbq(\x27init\x27, \x27{\$id}\x27); // Insert your pixel ID here.
fbq(\x27track\x27, \x27PageView\x27, {\$customMatch});
JS;
        }
        \$js .= <<<\x27JS_WRAP\x27
        MauticJS.mtcEventSet=false;
        document.addEventListener(\x27mauticPageEventDelivered\x27, function(e) {
            var detail   = e.detail;
            if (!MauticJS.mtcEventSet && detail.response && detail.response.events) {
                MauticJS.setTrackedEvents(detail.response.events);
            }
      });
      
      
MauticJS.setTrackedEvents = function(events) {
        MauticJS.mtcEventSet=true;
       if (typeof fbq  !== \x27undefined\x27 && typeof events.facebook_pixel !== \x27undefined\x27) {
                 var e = events.facebook_pixel; 
                     for(var i = 0; i < e.length; i++) {
                         if(typeof e[i][\x27action\x27]  !== \x27undefined\x27 && typeof e[i][\x27label\x27]  !== \x27undefined\x27 )
                            fbq(\x27trackCustom\x27, e[i][\x27action\x27], {
                                eventLabel: e[i][\x27label\x27]
                            });
                     }
                }
                
                if (typeof ga  !== \x27undefined\x27 && typeof events.google_analytics !== \x27undefined\x27) {
                    var e = events.google_analytics; 
                    for(var i = 0; i < e.length; i++) {
                         if(typeof e[i][\x27action\x27]  !== \x27undefined\x27 && typeof e[i][\x27label\x27]  !== \x27undefined\x27 ) {
                            ga(\x27send\x27, {
                                hitType: \x27event\x27,
                                eventCategory: e[i][\x27category\x27],
                                eventAction: e[i][\x27action\x27],
                                eventLabel: e[i][\x27label\x27],
                            });
                        }
                    }
                }        
                
                if (typeof events.focus_item !== \x27undefined\x27) {
                 var e = events.focus_item; 
                    for(var i = 0; i < e.length; i++) {
                         if(typeof e[i][\x27id\x27]  !== \x27undefined\x27 && typeof e[i][\x27js\x27]  !== \x27undefined\x27 ){
                             MauticJS.insertScript(e[i][\x27js\x27]);
                     }
                   }
                }
};

   
JS_WRAP;
        \$event->appendJs(\$js, \x27Mautic 3rd party tracking pixels\x27);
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
        return "@bundles/PageBundle/EventListener/BuildJsSubscriber.php";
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
        return new Source("", "@bundles/PageBundle/EventListener/BuildJsSubscriber.php", "/var/www/html/mautic/app/bundles/PageBundle/EventListener/BuildJsSubscriber.php");
    }
}
