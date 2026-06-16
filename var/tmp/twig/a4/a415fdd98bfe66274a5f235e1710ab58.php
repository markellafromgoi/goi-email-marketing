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

/* @bundles/AssetBundle/DataFixtures/ORM/LoadAssetData.php */
class __TwigTemplate_8c8abb92f2515f263b3ae32715fb2709 extends Template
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

namespace Mautic\\AssetBundle\\DataFixtures\\ORM;

use Doctrine\\Common\\DataFixtures\\AbstractFixture;
use Doctrine\\Common\\DataFixtures\\OrderedFixtureInterface;
use Doctrine\\Persistence\\ObjectManager;
use Mautic\\AssetBundle\\Entity\\Asset;

class LoadAssetData extends AbstractFixture implements OrderedFixtureInterface
{
    public function load(ObjectManager \$manager): void
    {
        \$asset = new Asset();
        \$asset
            ->setTitle(\x27@TOCHANGE: Asset1 Title\x27)
            ->setAlias(\x27asset1\x27)
            ->setOriginalFileName(\x27@TOCHANGE: Asset1 Original File Name\x27)
            ->setPath(\x27fdb8e28357b02d12d068de3e5661832e21bc08ec.doc\x27)
            ->setDownloadCount(1)
            ->setUniqueDownloadCount(1)
            ->setRevision(1)
            ->setLanguage(\x27en\x27);

        \$manager->persist(\$asset);
        \$manager->flush();
    }

    public function getOrder(): int
    {
        return 10;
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
        return "@bundles/AssetBundle/DataFixtures/ORM/LoadAssetData.php";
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
        return new Source("", "@bundles/AssetBundle/DataFixtures/ORM/LoadAssetData.php", "/var/www/html/mautic/app/bundles/AssetBundle/DataFixtures/ORM/LoadAssetData.php");
    }
}
