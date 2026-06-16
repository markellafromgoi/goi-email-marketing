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

/* @bundles/CampaignBundle/DataFixtures/ORM/CampaignData.php */
class __TwigTemplate_462e5825db34bfc9da18969f78b2d4c6 extends Template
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

namespace Mautic\\CampaignBundle\\DataFixtures\\ORM;

use Doctrine\\Common\\DataFixtures\\AbstractFixture;
use Doctrine\\Common\\DataFixtures\\OrderedFixtureInterface;
use Doctrine\\Persistence\\ObjectManager;
use Mautic\\CampaignBundle\\Entity\\Campaign;

class CampaignData extends AbstractFixture implements OrderedFixtureInterface
{
    public function load(ObjectManager \$manager): void
    {
        \$campaign = new Campaign();

        \$campaign->setName(\x27Campaign A\x27);
        \$campaign->setCanvasSettings([
            \x27nodes\x27 => [
                0 => [
                    \x27id\x27        => \x27148\x27,
                    \x27positionX\x27 => \x27760\x27,
                    \x27positionY\x27 => \x27155\x27,
                ],
                1 => [
                    \x27id\x27        => \x27lists\x27,
                    \x27positionX\x27 => \x27860\x27,
                    \x27positionY\x27 => \x2750\x27,
                ],
            ],
            \x27connections\x27 => [
                0 => [
                    \x27sourceId\x27 => \x27lists\x27,
                    \x27targetId\x27 => \x27148\x27,
                    \x27anchors\x27  => [
                        \x27source\x27 => \x27leadsource\x27,
                        \x27target\x27 => \x27top\x27,
                    ],
                ],
            ],
        ]
        );

        \$manager->persist(\$campaign);
        \$manager->flush();
    }

    /**
     * @return int
     */
    public function getOrder()
    {
        return 0;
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
        return "@bundles/CampaignBundle/DataFixtures/ORM/CampaignData.php";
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
        return new Source("", "@bundles/CampaignBundle/DataFixtures/ORM/CampaignData.php", "/var/www/html/mautic/app/bundles/CampaignBundle/DataFixtures/ORM/CampaignData.php");
    }
}
