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

/* @bundles/LeadBundle/Tests/DataFixtures/ORM/LoadPageHitData.php */
class __TwigTemplate_7e7747774db4f0edeee22bcc146a0352 extends Template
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

namespace Mautic\\LeadBundle\\Tests\\DataFixtures\\ORM;

use Doctrine\\Common\\DataFixtures\\AbstractFixture;
use Doctrine\\Common\\DataFixtures\\OrderedFixtureInterface;
use Doctrine\\Persistence\\ObjectManager;
use Mautic\\PageBundle\\Entity\\Hit;

class LoadPageHitData extends AbstractFixture implements OrderedFixtureInterface
{
    public function load(ObjectManager \$manager): void
    {
        \$hits = [
            [
                \x27ipAddress\x27  => \$this->getReference(\x27ipAddress-1\x27),
                \x27url\x27        => \x27http://test.com\x27,
                \x27urlTitle\x27   => \x27Test Title\x27,
                \x27referer\x27    => \x27http://mautic.com\x27,
                \x27alias\x27      => \x27hit-1\x27,
                \x27contact\x27    => \$this->getReference(\x27lead-1\x27),
                \x27dateHit\x27    => new \\DateTime(\x27-1 day\x27),
                \x27code\x27       => 200,
                \x27trackingId\x27 => \x27asdf\x27,
            ],
            [
                \x27ipAddress\x27  => \$this->getReference(\x27ipAddress-2\x27),
                \x27url\x27        => \x27https://test/regex-segment-3.com\x27,
                \x27urlTitle\x27   => \x27Test Regex Url\x27,
                \x27referer\x27    => \x27https://test.com\x27,
                \x27alias\x27      => \x27hit-2\x27,
                \x27contact\x27    => \$this->getReference(\x27lead-2\x27),
                \x27dateHit\x27    => new \\DateTime(\x27-2 day\x27),
                \x27code\x27       => 200,
                \x27trackingId\x27 => \x27abcdr\x27,
            ],
            [
                \x27ipAddress\x27  => \$this->getReference(\x27ipAddress-3\x27),
                \x27url\x27        => \x27https://test/regex-segment-2.com\x27,
                \x27urlTitle\x27   => \x27Test Regex Url\x27,
                \x27referer\x27    => \x27https://test.com\x27,
                \x27alias\x27      => \x27hit-3\x27,
                \x27contact\x27    => \$this->getReference(\x27lead-3\x27),
                \x27dateHit\x27    => new \\DateTime(\x27-3 day\x27),
                \x27code\x27       => 200,
                \x27trackingId\x27 => \x27abcdr\x27,
            ],
            [
                \x27ipAddress\x27  => \$this->getReference(\x27ipAddress-4\x27),
                \x27url\x27        => \x27https://test/regex-segment-85.com\x27,
                \x27urlTitle\x27   => \x27Test Regex Url\x27,
                \x27referer\x27    => \x27https://test.com\x27,
                \x27alias\x27      => \x27hit-4\x27,
                \x27contact\x27    => \$this->getReference(\x27lead-4\x27),
                \x27dateHit\x27    => new \\DateTime(\x27-5 day\x27),
                \x27code\x27       => 200,
                \x27trackingId\x27 => \x27abcdr\x27,
            ],
            [
                \x27ipAddress\x27  => \$this->getReference(\x27ipAddress-5\x27),
                \x27url\x27        => \x27https://test/regex-segment-0.com\x27,
                \x27urlTitle\x27   => \x27Test Regex Url\x27,
                \x27referer\x27    => \x27https://test.com\x27,
                \x27alias\x27      => \x27hit-5\x27,
                \x27contact\x27    => \$this->getReference(\x27lead-5\x27),
                \x27dateHit\x27    => new \\DateTime(\x27-3 day\x27),
                \x27code\x27       => 200,
                \x27trackingId\x27 => \x27abcdr\x27,
            ],
            [
                \x27ipAddress\x27  => \$this->getReference(\x27ipAddress-5\x27),
                \x27url\x27        => \x27https://test/regex-segment-other.com\x27,
                \x27urlTitle\x27   => \x27Test Title\x27,
                \x27referer\x27    => \x27https://test.com\x27,
                \x27alias\x27      => \x27hit-6\x27,
                \x27contact\x27    => \$this->getReference(\x27lead-5\x27),
                \x27dateHit\x27    => new \\DateTime(\x27-3 day\x27),
                \x27code\x27       => 200,
                \x27trackingId\x27 => \x27iomio\x27,
            ],
        ];

        foreach (\$hits as \$hitConfig) {
            \$this->createHit(\$hitConfig, \$manager);
        }
    }

    protected function createHit(\$hitConfig, ObjectManager \$manager)
    {
        \$hit = new Hit();

        \$hit->setIpAddress(\$hitConfig[\x27ipAddress\x27]);
        \$hit->setUrl(\$hitConfig[\x27url\x27]);
        \$hit->setReferer(\$hitConfig[\x27referer\x27]);
        \$hit->setUrlTitle(\$hitConfig[\x27urlTitle\x27]);
        \$hit->setLead(\$hitConfig[\x27contact\x27]);
        \$hit->setDateHit(\$hitConfig[\x27dateHit\x27]);
        \$hit->setCode(\$hitConfig[\x27code\x27]);
        \$hit->setTrackingId(\$hitConfig[\x27trackingId\x27]);

        \$this->setReference(\$hitConfig[\x27alias\x27], \$hit);

        \$manager->persist(\$hit);
        \$manager->flush();
    }

    /**
     * @return int
     */
    public function getOrder()
    {
        return 6;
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
        return "@bundles/LeadBundle/Tests/DataFixtures/ORM/LoadPageHitData.php";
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
        return new Source("", "@bundles/LeadBundle/Tests/DataFixtures/ORM/LoadPageHitData.php", "/var/www/html/mautic/app/bundles/LeadBundle/Tests/DataFixtures/ORM/LoadPageHitData.php");
    }
}
