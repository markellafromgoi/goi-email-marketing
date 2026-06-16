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

/* @bundles/PageBundle/Entity/PageDraft.php */
class __TwigTemplate_87d8048a00a4bcd309bd1f71f5ace540 extends Template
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

declare(strict_types=1);

namespace Mautic\\PageBundle\\Entity;

use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Events;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class PageDraft
{
    /**
     * @var string
     */
    public const TABLE_NAME = \x27pages_draft\x27;

    /**
     * @var string
     */
    public const REGEX_DECODE_AMPERSAND = \x27/((https?|ftps?):\\/\\/)([a-zA-Z0-9-\\.{}]*[a-zA-Z0-9=}]*)(\\??)([^\\s\\\"\\]]+)?/i\x27;

    private ?int \$id = null;

    public function __construct(
        private Page \$page,
        private ?string \$html = null,
        private ?string \$template = null,
        private bool \$publicPreview = true,
    ) {
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(PageDraftRepository::class)
            ->addLifecycleEvent(\x27cleanUrlsInContent\x27, Events::preUpdate)
            ->addLifecycleEvent(\x27cleanUrlsInContent\x27, Events::prePersist);

        \$builder->addId();
        \$builder->addNullableField(\x27html\x27, Types::TEXT);
        \$builder->addNullableField(\x27template\x27, Types::STRING);
        \$builder->createField(\x27publicPreview\x27, Types::BOOLEAN)
            ->columnName(\x27public_preview\x27)
            ->nullable(false)
            ->option(\x27default\x27, 1)
            ->build();

        \$builder->createOneToOne(\x27page\x27, Page::class)
            ->inversedBy(\x27draft\x27)
            ->addJoinColumn(\x27page_id\x27, \x27id\x27, false)
            ->build();
    }

    /**
     * Lifecycle callback to clean URLs in the content.
     */
    public function cleanUrlsInContent(): void
    {
        \$this->html = \$this->decodeAmpersands((string) \$this->html);
    }

    public function getId(): ?int
    {
        return \$this->id;
    }

    public function setId(?int \$id): void
    {
        \$this->id = \$id;
    }

    public function getPage(): Page
    {
        return \$this->page;
    }

    public function getHtml(): ?string
    {
        return \$this->html;
    }

    public function setPage(Page \$page): void
    {
        \$this->page = \$page;
    }

    public function setHtml(?string \$html): void
    {
        \$this->html = \$html;
    }

    public function getTemplate(): ?string
    {
        return \$this->template;
    }

    public function setTemplate(?string \$template): void
    {
        \$this->template = \$template;
    }

    public function isPublicPreview(): bool
    {
        return (bool) \$this->publicPreview;
    }

    public function setPublicPreview(bool \$publicPreview): void
    {
        \$this->publicPreview = \$publicPreview;
    }

    /**
     * Check all links in content and decode &amp;
     * This even works with double encoded ampersands.
     */
    private function decodeAmpersands(string \$content): string
    {
        if (!preg_match_all(self::REGEX_DECODE_AMPERSAND, \$content, \$matches)) {
            return \$content;
        }

        foreach (\$matches[0] as \$url) {
            \$newUrl = \$url;
            while (str_contains(\$newUrl, \x27&amp;\x27)) {
                \$newUrl = str_replace(\x27&amp;\x27, \x27&\x27, \$newUrl);
            }
            \$content = str_replace(\$url, \$newUrl, \$content);
        }

        return \$content;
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
        return "@bundles/PageBundle/Entity/PageDraft.php";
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
        return new Source("", "@bundles/PageBundle/Entity/PageDraft.php", "/var/www/html/mautic/app/bundles/PageBundle/Entity/PageDraft.php");
    }
}
