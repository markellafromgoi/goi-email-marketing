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

/* @bundles/PageBundle/Entity/Redirect.php */
class __TwigTemplate_c21f221ff78067c6d7f47f8efc966d3d extends Template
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

use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FormEntity;

class Redirect extends FormEntity
{
    /**
     * @var string
     */
    private \$id;

    /**
     * @var string
     */
    private \$redirectId;

    private \$url;

    /**
     * @var int
     */
    private \$hits = 0;

    /**
     * @var int
     */
    private \$uniqueHits = 0;

    /**
     * @var ArrayCollection<int, Trackable>
     */
    private \$trackables;

    public function __construct()
    {
        \$this->trackables = new ArrayCollection();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27page_redirects\x27)
            ->setCustomRepositoryClass(RedirectRepository::class);

        \$builder->addBigIntIdField();

        \$builder->createField(\x27redirectId\x27, \x27string\x27)
            ->columnName(\x27redirect_id\x27)
            ->length(25)
            ->build();

        \$builder->addField(\x27url\x27, \x27text\x27);

        \$builder->addField(\x27hits\x27, \x27integer\x27);

        \$builder->createField(\x27uniqueHits\x27, \x27integer\x27)
            ->columnName(\x27unique_hits\x27)
            ->build();

        \$builder->createOneToMany(\x27trackables\x27, \x27Trackable\x27)
            ->mappedBy(\x27redirect\x27)
            ->fetchExtraLazy()
            ->build();
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27redirect\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27redirectId\x27,
                    \x27url\x27,
                ]
            )
            ->addProperties(
                [
                    \x27hits\x27,
                    \x27uniqueHits\x27,
                ]
            )
            ->build();
    }

    public function getId(): int
    {
        return (int) \$this->id;
    }

    /**
     * @return string
     */
    public function getRedirectId()
    {
        return \$this->redirectId;
    }

    /**
     * @param string \$redirectId
     */
    public function setRedirectId(\$redirectId = null): void
    {
        if (null === \$redirectId) {
            \$redirectId = substr(hash(\x27sha1\x27, uniqid(mt_rand())), 0, 25);
        }
        \$this->redirectId = \$redirectId;
    }

    public function getUrl(): string
    {
        return trim(\$this->url);
    }

    /**
     * @param string \$url
     */
    public function setUrl(\$url): void
    {
        \$this->url = trim(\$url);
    }

    /**
     * Set hits.
     *
     * @param int \$hits
     */
    public function setHits(\$hits): Redirect
    {
        \$this->hits = \$hits;

        return \$this;
    }

    /**
     * Get hits.
     *
     * @return int
     */
    public function getHits()
    {
        return \$this->hits;
    }

    /**
     * Set uniqueHits.
     *
     * @param int \$uniqueHits
     */
    public function setUniqueHits(\$uniqueHits): Redirect
    {
        \$this->uniqueHits = \$uniqueHits;

        return \$this;
    }

    /**
     * Get uniqueHits.
     *
     * @return int
     */
    public function getUniqueHits()
    {
        return \$this->uniqueHits;
    }

    /**
     * @return ArrayCollection
     */
    public function getTrackableList()
    {
        return \$this->trackables;
    }

    /**
     * @param ArrayCollection \$trackables
     *
     * @return Redirect
     */
    public function setTrackables(\$trackables)
    {
        \$this->trackables = \$trackables;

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
        return "@bundles/PageBundle/Entity/Redirect.php";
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
        return new Source("", "@bundles/PageBundle/Entity/Redirect.php", "/var/www/html/mautic/app/bundles/PageBundle/Entity/Redirect.php");
    }
}
