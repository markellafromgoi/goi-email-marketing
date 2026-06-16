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

/* @bundles/PageBundle/Entity/Trackable.php */
class __TwigTemplate_dea15bc4062d98a22ef8b0163b796bf2 extends Template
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

namespace Mautic\\PageBundle\\Entity;

use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class Trackable
{
    /**
     * @var Redirect
     */
    private \$redirect;

    /**
     * @var string
     */
    private \$channel;

    /**
     * @var int
     */
    private \$channelId;

    /**
     * @var int
     */
    private \$hits = 0;

    /**
     * @var int
     */
    private \$uniqueHits = 0;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27channel_url_trackables\x27)
            ->setCustomRepositoryClass(TrackableRepository::class)
            ->addIndex([\x27channel\x27, \x27channel_id\x27], \x27channel_url_trackable_search\x27);

        \$builder->createManyToOne(\x27redirect\x27, Redirect::class)
            ->addJoinColumn(\x27redirect_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->cascadePersist()
            ->inversedBy(\x27trackables\x27)
            ->isPrimaryKey()
            ->build();

        \$builder->createField(\x27channelId\x27, \x27integer\x27)
            ->columnName(\x27channel_id\x27)
            ->makePrimaryKey()
            ->build();

        \$builder->addField(\x27channel\x27, \x27string\x27);

        \$builder->addField(\x27hits\x27, \x27integer\x27);

        \$builder->addNamedField(\x27uniqueHits\x27, \x27integer\x27, \x27unique_hits\x27);
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27trackable\x27)
            ->addListProperties(
                [
                    \x27redirect\x27,
                    \x27channelId\x27,
                    \x27channel\x27,
                    \x27hits\x27,
                    \x27uniqueHits\x27,
                ]
            )
            ->build();
    }

    /**
     * @return Redirect
     */
    public function getRedirect()
    {
        return \$this->redirect;
    }

    /**
     * @return Trackable
     */
    public function setRedirect(Redirect \$redirect)
    {
        \$this->redirect = \$redirect;

        return \$this;
    }

    /**
     * @return string
     */
    public function getChannel()
    {
        return \$this->channel;
    }

    /**
     * @param string \$channel
     *
     * @return Trackable
     */
    public function setChannel(\$channel)
    {
        \$this->channel = \$channel;

        return \$this;
    }

    /**
     * @return int
     */
    public function getChannelId()
    {
        return \$this->channelId;
    }

    /**
     * @param int \$channelId
     *
     * @return Trackable
     */
    public function setChannelId(\$channelId)
    {
        \$this->channelId = \$channelId;

        return \$this;
    }

    /**
     * @return int
     */
    public function getHits()
    {
        return \$this->hits;
    }

    /**
     * @param int \$hits
     *
     * @return Trackable
     */
    public function setHits(\$hits)
    {
        \$this->hits = \$hits;

        return \$this;
    }

    /**
     * @return int
     */
    public function getUniqueHits()
    {
        return \$this->uniqueHits;
    }

    /**
     * @param int \$uniqueHits
     *
     * @return Trackable
     */
    public function setUniqueHits(\$uniqueHits)
    {
        \$this->uniqueHits = \$uniqueHits;

        return \$this;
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
        return "@bundles/PageBundle/Entity/Trackable.php";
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
        return new Source("", "@bundles/PageBundle/Entity/Trackable.php", "/var/www/html/mautic/app/bundles/PageBundle/Entity/Trackable.php");
    }
}
