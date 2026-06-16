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

/* @bundles/PageBundle/Helper/PointActionHelper.php */
class __TwigTemplate_94c6a7b2c84a54992862432f34d3c2c7 extends Template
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

namespace Mautic\\PageBundle\\Helper;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\PageBundle\\Entity\\Hit;
use Mautic\\PageBundle\\Entity\\Page;

class PointActionHelper
{
    public function __construct(private EntityManagerInterface \$entityManager)
    {
    }

    public static function validatePageHit(\$eventDetails, \$action): bool
    {
        \$pageHit = \$eventDetails->getPage();

        if (\$pageHit instanceof Page) {
            [\$parent, \$children] = \$pageHit->getVariants();
            // use the parent (self or configured parent)
            \$pageHitId = \$parent->getId();
        } else {
            \$pageHitId = 0;
        }

        // If no pages are selected, the pages array does not exist
        if (isset(\$action[\x27properties\x27][\x27pages\x27])) {
            \$limitToPages = \$action[\x27properties\x27][\x27pages\x27];
        }

        if (!empty(\$limitToPages) && !in_array(\$pageHitId, \$limitToPages)) {
            // no points change
            return false;
        }

        return true;
    }

    public function validateUrlHit(\$eventDetails, \$action): bool
    {
        \$changePoints = [];
        \$url          = \$eventDetails->getUrl();
        \$limitToUrl   = html_entity_decode(trim(\$action[\x27properties\x27][\x27page_url\x27]));

        if (!\$limitToUrl || !fnmatch(\$limitToUrl, \$url)) {
            // no points change
            return false;
        }

        \$hitRepository = \$this->entityManager->getRepository(Hit::class);
        \$lead          = \$eventDetails->getLead();
        \$urlWithSqlWC  = str_replace(\x27*\x27, \x27%\x27, \$limitToUrl);

        if (isset(\$action[\x27properties\x27][\x27first_time\x27]) && true === \$action[\x27properties\x27][\x27first_time\x27]) {
            \$hitStats = \$hitRepository->getDwellTimesForUrl(\$urlWithSqlWC, [\x27leadId\x27 => \$lead->getId()]);
            if (isset(\$hitStats[\x27count\x27]) && \$hitStats[\x27count\x27]) {
                \$changePoints[\x27first_time\x27] = false;
            } else {
                \$changePoints[\x27first_time\x27] = true;
            }
        }
        \$now = new \\DateTime();

        if (\$action[\x27properties\x27][\x27returns_within\x27] || \$action[\x27properties\x27][\x27returns_after\x27]) {
            // get the latest hit only when it\x27s needed
            \$latestHit = \$hitRepository->getLatestHit([\x27leadId\x27 => \$lead->getId(), \x27urls\x27 => [\$urlWithSqlWC], \x27second_to_last\x27 => \$eventDetails->getId()]);
        } else {
            \$latestHit = null;
        }

        if (\$action[\x27properties\x27][\x27accumulative_time\x27]) {
            if (!isset(\$hitStats)) {
                \$hitStats = \$hitRepository->getDwellTimesForUrl(\$urlWithSqlWC, [\x27leadId\x27 => \$lead->getId()]);
            }

            if (isset(\$hitStats[\x27sum\x27])) {
                if (\$action[\x27properties\x27][\x27accumulative_time\x27] <= \$hitStats[\x27sum\x27]) {
                    \$changePoints[\x27accumulative_time\x27] = true;
                } else {
                    \$changePoints[\x27accumulative_time\x27] = false;
                }
            } else {
                \$changePoints[\x27accumulative_time\x27] = false;
            }
        }
        if (\$action[\x27properties\x27][\x27page_hits\x27]) {
            if (!isset(\$hitStats)) {
                \$hitStats = \$hitRepository->getDwellTimesForUrl(\$urlWithSqlWC, [\x27leadId\x27 => \$lead->getId()]);
            }
            if (isset(\$hitStats[\x27count\x27]) && \$hitStats[\x27count\x27] >= \$action[\x27properties\x27][\x27page_hits\x27]) {
                \$changePoints[\x27page_hits\x27] = true;
            } else {
                \$changePoints[\x27page_hits\x27] = false;
            }
        }
        if (\$action[\x27properties\x27][\x27returns_within\x27]) {
            \$changePoints[\x27returns_within\x27] = \$latestHit && \$now->getTimestamp() - \$latestHit->getTimestamp() <= \$action[\x27properties\x27][\x27returns_within\x27];
        }
        if (\$action[\x27properties\x27][\x27returns_after\x27]) {
            \$changePoints[\x27returns_after\x27] = \$latestHit && \$now->getTimestamp() - \$latestHit->getTimestamp() >= \$action[\x27properties\x27][\x27returns_after\x27];
        }

        // return true only if all configured options are true
        return !in_array(false, \$changePoints);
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
        return "@bundles/PageBundle/Helper/PointActionHelper.php";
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
        return new Source("", "@bundles/PageBundle/Helper/PointActionHelper.php", "/var/www/html/mautic/app/bundles/PageBundle/Helper/PointActionHelper.php");
    }
}
