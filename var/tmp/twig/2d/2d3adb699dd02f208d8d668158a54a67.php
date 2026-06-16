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

/* @bundles/PageBundle/Model/VideoModel.php */
class __TwigTemplate_1547bbf57c6642b75a52d6063c8f5b4f extends Template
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

namespace Mautic\\PageBundle\\Model;

use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Mautic\\PageBundle\\Entity\\VideoHit;
use Mautic\\PageBundle\\Entity\\VideoHitRepository;
use Mautic\\PageBundle\\Event\\VideoHitEvent;
use Mautic\\PageBundle\\PageEvents;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;

/**
 * @extends FormModel<VideoHit>
 */
class VideoModel extends FormModel
{
    public function __construct(
        protected IpLookupHelper \$ipLookupHelper,
        protected ContactTracker \$contactTracker,
        EntityManager \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    public function getHitRepository(): VideoHitRepository
    {
        return \$this->em->getRepository(VideoHit::class);
    }

    public function getPermissionBase(): string
    {
        return \x27page:pages\x27;
    }

    public function getNameGetter(): string
    {
        return \x27getTitle\x27;
    }

    /**
     * @param string \$guid
     *
     * @return VideoHit
     */
    public function getHitForLeadByGuid(Lead \$lead, \$guid)
    {
        return \$this->getHitRepository()->getHitForLeadByGuid(\$lead, \$guid);
    }

    /**
     * @param Request \$request
     * @param string  \$code
     *
     * @throws \\Doctrine\\ORM\\ORMException
     * @throws \\Exception
     */
    public function hitVideo(\$request, \$code = \x27200\x27): void
    {
        // don\x27t skew results with in-house hits
        if (!\$this->security->isAnonymous()) {
            // return;
        }

        \$lead = \$this->contactTracker->getContact();
        \$guid = \$request->get(\x27guid\x27);

        \$hit = (\$lead) ? \$this->getHitForLeadByGuid(\$lead, \$guid) : new VideoHit();

        \$hit->setGuid(\$guid);
        \$hit->setDateHit(new \\DateTime());

        \$hit->setDuration(\$request->get(\x27duration\x27));
        \$hit->setUrl(\$request->get(\x27url\x27));
        \$hit->setTimeWatched(\$request->get(\x27total_watched\x27));

        // check for existing IP
        \$ipAddress = \$this->ipLookupHelper->getIpAddress();
        \$hit->setIpAddress(\$ipAddress);

        // Store query array
        \$query = \$request->query->all();
        unset(\$query[\x27d\x27]);
        \$hit->setQuery(\$query);

        if (\$lead) {
            \$hit->setLead(\$lead);
        }

        // glean info from the IP address
        if (\$details = \$ipAddress->getIpDetails()) {
            \$hit->setCountry(\$details[\x27country\x27]);
            \$hit->setRegion(\$details[\x27region\x27]);
            \$hit->setCity(\$details[\x27city\x27]);
            \$hit->setIsp(\$details[\x27isp\x27]);
            \$hit->setOrganization(\$details[\x27organization\x27]);
        }

        \$hit->setCode(\$code);
        if (!\$hit->getReferer()) {
            \$hit->setReferer(\$request->server->get(\x27HTTP_REFERER\x27));
        }

        \$hit->setUserAgent(\$request->server->get(\x27HTTP_USER_AGENT\x27));
        \$hit->setRemoteHost(\$request->server->get(\x27REMOTE_HOST\x27));

        // get a list of the languages the user prefers
        \$browserLanguages = \$request->server->get(\x27HTTP_ACCEPT_LANGUAGE\x27);
        if (!empty(\$browserLanguages)) {
            \$languages = explode(\x27,\x27, \$browserLanguages);
            foreach (\$languages as \$k => \$l) {
                if ((\$pos = strpos(\x27;q=\x27, \$l)) !== false) {
                    // remove weights
                    \$languages[\$k] = substr(\$l, 0, \$pos);
                }
            }
            \$hit->setBrowserLanguages(\$languages);
        }

        // Wrap in a try/catch to prevent deadlock errors on busy servers
        try {
            \$this->em->persist(\$hit);
            \$this->em->flush();
        } catch (\\Exception \$exception) {
            if (MAUTIC_ENV === \x27dev\x27) {
                throw \$exception;
            }
            \$this->logger->error(
                \$exception->getMessage(),
                [\x27exception\x27 => \$exception]
            );
        }

        if (\$this->dispatcher->hasListeners(PageEvents::VIDEO_ON_HIT)) {
            \$event = new VideoHitEvent(\$hit, \$request, \$code);
            \$this->dispatcher->dispatch(\$event, PageEvents::VIDEO_ON_HIT);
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
        return "@bundles/PageBundle/Model/VideoModel.php";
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
        return new Source("", "@bundles/PageBundle/Model/VideoModel.php", "/var/www/html/mautic/app/bundles/PageBundle/Model/VideoModel.php");
    }
}
