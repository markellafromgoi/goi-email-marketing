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

/* @bundles/FormBundle/Entity/Submission.php */
class __TwigTemplate_a7710dc78d9052e36fd47eed2fe7682c extends Template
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

namespace Mautic\\FormBundle\\Entity;

use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\IpAddress;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\PageBundle\\Entity\\Page;

class Submission
{
    public const TABLE_NAME = \x27form_submissions\x27;

    /**
     * @var string
     */
    private \$id;

    /**
     * @var Form
     **/
    private \$form;

    /**
     * @var IpAddress|null
     */
    private \$ipAddress;

    /**
     * @var Lead|null
     */
    private \$lead;

    /**
     * @var string|null
     */
    private \$trackingId;

    /**
     * @var \\DateTimeInterface
     */
    private \$dateSubmitted;

    /**
     * @var string
     */
    private \$referer;

    /**
     * @var Page|null
     */
    private \$page;

    /**
     * @var array
     */
    private \$results = [];

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(SubmissionRepository::class)
            ->addIndex([\x27tracking_id\x27], \x27form_submission_tracking_search\x27)
            ->addIndex([\x27date_submitted\x27], \x27form_date_submitted\x27);

        \$builder->addBigIntIdField();

        \$builder->createManyToOne(\x27form\x27, \x27Form\x27)
            ->inversedBy(\x27submissions\x27)
            ->addJoinColumn(\x27form_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->build();

        \$builder->addIpAddress(true);

        \$builder->addLead(true, \x27SET NULL\x27);

        \$builder->createField(\x27trackingId\x27, \x27string\x27)
            ->columnName(\x27tracking_id\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27dateSubmitted\x27, \x27datetime\x27)
            ->columnName(\x27date_submitted\x27)
            ->build();

        \$builder->addField(\x27referer\x27, \x27text\x27);

        \$builder->createManyToOne(\x27page\x27, Page::class)
            ->addJoinColumn(\x27page_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->fetchExtraLazy()
            ->build();
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27submission\x27)
            ->addProperties(
                [
                    \x27id\x27,
                    \x27ipAddress\x27,
                    \x27form\x27,
                    \x27lead\x27,
                    \x27trackingId\x27,
                    \x27dateSubmitted\x27,
                    \x27referer\x27,
                    \x27page\x27,
                    \x27results\x27,
                ]
            )
            ->setGroupPrefix(\x27submissionEvent\x27)
            ->addProperties(
                [
                    \x27id\x27,
                    \x27ipAddress\x27,
                    \x27form\x27,
                    \x27trackingId\x27,
                    \x27dateSubmitted\x27,
                    \x27referer\x27,
                    \x27page\x27,
                    \x27results\x27,
                ]
            )
            ->build();
    }

    /**
     * Get id.
     */
    public function getId(): int
    {
        return (int) \$this->id;
    }

    /**
     * Set dateSubmitted.
     *
     * @param \\DateTime \$dateSubmitted
     *
     * @return Submission
     */
    public function setDateSubmitted(\$dateSubmitted)
    {
        \$this->dateSubmitted = \$dateSubmitted;

        return \$this;
    }

    /**
     * Get dateSubmitted.
     *
     * @return \\DateTimeInterface
     */
    public function getDateSubmitted()
    {
        return \$this->dateSubmitted;
    }

    /**
     * Set referer.
     *
     * @param string \$referer
     *
     * @return Submission
     */
    public function setReferer(\$referer)
    {
        \$this->referer = \$referer;

        return \$this;
    }

    /**
     * Get referer.
     *
     * @return string
     */
    public function getReferer()
    {
        return \$this->referer;
    }

    /**
     * Set form.
     *
     * @return Submission
     */
    public function setForm(Form \$form)
    {
        \$this->form = \$form;

        return \$this;
    }

    /**
     * Get form.
     *
     * @return Form
     */
    public function getForm()
    {
        return \$this->form;
    }

    /**
     * Set ipAddress.
     *
     * @return Submission
     */
    public function setIpAddress(?IpAddress \$ipAddress = null)
    {
        \$this->ipAddress = \$ipAddress;

        return \$this;
    }

    /**
     * @return IpAddress
     */
    public function getIpAddress()
    {
        return \$this->ipAddress;
    }

    /**
     * Get results.
     *
     * @return array
     */
    public function getResults()
    {
        return \$this->results;
    }

    /**
     * Get results.
     *
     * @return Submission
     */
    public function setResults(\$results)
    {
        \$this->results = \$results;

        return \$this;
    }

    /**
     * Set page.
     *
     * @return Submission
     */
    public function setPage(?Page \$page = null)
    {
        \$this->page = \$page;

        return \$this;
    }

    /**
     * Get page.
     *
     * @return Page
     */
    public function getPage()
    {
        return \$this->page;
    }

    /**
     * @return Lead
     */
    public function getLead()
    {
        return \$this->lead;
    }

    /**
     * @return \$this
     */
    public function setLead(?Lead \$lead = null)
    {
        \$this->lead = \$lead;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getTrackingId()
    {
        return \$this->trackingId;
    }

    /**
     * @return \$this
     */
    public function setTrackingId(\$trackingId)
    {
        \$this->trackingId = \$trackingId;

        return \$this;
    }

    /**
     * This method is used by standard entity algorithms to check if the current
     * user has permission to view/edit/delete this item. Provide the form creator for it.
     *
     * @return mixed
     */
    public function getCreatedBy()
    {
        return \$this->getForm()->getCreatedBy();
    }

    /**
     * @param string \$alias
     *
     * @return Field|null
     */
    public function getFieldByAlias(\$alias)
    {
        foreach (\$this->getForm()->getFields() as \$field) {
            if (\$field->getAlias() === \$alias) {
                return \$field;
            }
        }

        return null;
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
        return "@bundles/FormBundle/Entity/Submission.php";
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
        return new Source("", "@bundles/FormBundle/Entity/Submission.php", "/var/www/html/mautic/app/bundles/FormBundle/Entity/Submission.php");
    }
}
