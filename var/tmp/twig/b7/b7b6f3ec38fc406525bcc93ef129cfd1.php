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

/* @bundles/PageBundle/Config/config.php */
class __TwigTemplate_0eb5a751f2097d87c8dcd1e63bc6e1df extends Template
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
            \x27mautic_page_index\x27 => [
                \x27path\x27       => \x27/pages/{page}\x27,
                \x27controller\x27 => \x27Mautic\\PageBundle\\Controller\\PageController::indexAction\x27,
            ],
            \x27mautic_page_action\x27 => [
                \x27path\x27       => \x27/pages/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\PageBundle\\Controller\\PageController::executeAction\x27,
            ],
            \x27mautic_page_results\x27 => [
                \x27path\x27       => \x27/pages/results/{objectId}/{page}\x27,
                \x27controller\x27 => \x27Mautic\\PageBundle\\Controller\\PageController::resultsAction\x27,
            ],
            \x27mautic_page_export\x27 => [
                \x27path\x27       => \x27/pages/results/{objectId}/export/{format}\x27,
                \x27controller\x27 => \x27Mautic\\PageBundle\\Controller\\PageController::exportAction\x27,
                \x27defaults\x27   => [
                    \x27format\x27 => \x27csv\x27,
                ],
            ],
        ],
        \x27public\x27 => [
            \x27mautic_page_tracker\x27 => [
                \x27path\x27       => \x27/mtracking.gif\x27,
                \x27controller\x27 => \x27Mautic\\PageBundle\\Controller\\PublicController::trackingImageAction\x27,
            ],
            \x27mautic_page_tracker_cors\x27 => [
                \x27path\x27       => \x27/mtc/event\x27,
                \x27controller\x27 => \x27Mautic\\PageBundle\\Controller\\PublicController::trackingAction\x27,
            ],
            \x27mautic_page_tracker_getcontact\x27 => [
                \x27path\x27       => \x27/mtc\x27,
                \x27controller\x27 => \x27Mautic\\PageBundle\\Controller\\PublicController::getContactIdAction\x27,
            ],
            \x27mautic_url_redirect\x27 => [
                \x27path\x27       => \x27/r/{redirectId}\x27,
                \x27controller\x27 => \x27Mautic\\PageBundle\\Controller\\PublicController::redirectAction\x27,
            ],
            \x27mautic_page_redirect\x27 => [
                \x27path\x27       => \x27/redirect/{redirectId}\x27,
                \x27controller\x27 => \x27Mautic\\PageBundle\\Controller\\PublicController::redirectAction\x27,
            ],
            \x27mautic_page_preview\x27 => [
                \x27path\x27       => \x27/page/preview/{id}/{objectType}\x27,
                \x27controller\x27 => \x27Mautic\\PageBundle\\Controller\\PublicController::previewAction\x27,
                \x27defaults\x27   => [\x27objectType\x27 => null],
            ],
        ],
        \x27api\x27 => [
            \x27mautic_api_pagesstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27pages\x27,
                \x27path\x27            => \x27/pages\x27,
                \x27controller\x27      => Mautic\\PageBundle\\Controller\\Api\\PageApiController::class,
            ],
        ],
        \x27catchall\x27 => [
            \x27mautic_page_public\x27 => [
                \x27path\x27         => \x27/{slug}\x27,
                \x27controller\x27   => \x27Mautic\\PageBundle\\Controller\\PublicController::indexAction\x27,
                \x27requirements\x27 => [
                    \x27slug\x27 => \x27^(?!(_(profiler|wdt)|css|images|js|favicon.ico|apps/bundles/|plugins/)).+\x27,
                ],
            ],
        ],
    ],

    \x27menu\x27 => [
        \x27main\x27 => [
            \x27items\x27 => [
                \x27mautic.page.pages\x27 => [
                    \x27route\x27    => \x27mautic_page_index\x27,
                    \x27access\x27   => [\x27page:pages:viewown\x27, \x27page:pages:viewother\x27],
                    \x27parent\x27   => \x27mautic.core.components\x27,
                    \x27priority\x27 => 100,
                ],
            ],
        ],
    ],

    \x27categories\x27 => [
        \x27page\x27 => [
            \x27class\x27 => Mautic\\PageBundle\\Entity\\Page::class,
        ],
    ],

    \x27services\x27 => [
        \x27events\x27 => [
            \x27mautic.page.segment_tracking_subscriber\x27 => [
                \x27class\x27     => Mautic\\PageBundle\\EventListener\\SegmentTrackingSubscriber::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                    \x27mautic.lead.repository.lead_list\x27,
                ],
            ],
        ],
        \x27fixtures\x27 => [
            \x27mautic.page.fixture.page_category\x27 => [
                \x27class\x27     => Mautic\\PageBundle\\DataFixtures\\ORM\\LoadPageCategoryData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27mautic.category.model.category\x27],
            ],
            \x27mautic.page.fixture.page\x27 => [
                \x27class\x27     => Mautic\\PageBundle\\DataFixtures\\ORM\\LoadPageData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27mautic.page.model.page\x27],
            ],
            \x27mautic.page.fixture.page_hit\x27 => [
                \x27class\x27     => Mautic\\PageBundle\\DataFixtures\\ORM\\LoadPageHitData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27mautic.page.model.page\x27],
            ],
        ],
        \x27other\x27 => [
            \x27mautic.page.helper.token\x27 => [
                \x27class\x27     => Mautic\\PageBundle\\Helper\\TokenHelper::class,
                \x27arguments\x27 => \x27mautic.page.model.page\x27,
            ],
            \x27mautic.page.helper.tracking\x27 => [
                \x27class\x27     => Mautic\\PageBundle\\Helper\\TrackingHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.tracker.contact\x27,
                    \x27mautic.cache.provider\x27,
                    \x27mautic.helper.core_parameters\x27,
                    \x27request_stack\x27,
                ],
            ],
        ],
    ],

    \x27parameters\x27 => [
        \x27cat_in_page_url\x27                       => false,
        \x27google_analytics\x27                      => null,
        \x27track_contact_by_ip\x27                   => false,
        \x27track_by_fingerprint\x27                  => false,
        \x27google_analytics_id\x27                   => null,
        \x27google_analytics_trackingpage_enabled\x27 => false,
        \x27google_analytics_landingpage_enabled\x27  => false,
        \x27google_analytics_anonymize_ip\x27         => false,
        \x27facebook_pixel_id\x27                     => null,
        \x27facebook_pixel_trackingpage_enabled\x27   => false,
        \x27facebook_pixel_landingpage_enabled\x27    => false,
        \x27do_not_track_404_anonymous\x27            => false,
        \x27append_segment_id_tracking_url\x27        => false,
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
        return "@bundles/PageBundle/Config/config.php";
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
        return new Source("", "@bundles/PageBundle/Config/config.php", "/var/www/html/mautic/app/bundles/PageBundle/Config/config.php");
    }
}
