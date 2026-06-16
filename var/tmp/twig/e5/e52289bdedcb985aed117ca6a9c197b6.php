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

/* @bundles/EmailBundle/Entity/EmailDraft.php */
class __TwigTemplate_e39150aec547997af4d854b71bb74ab7 extends Template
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

namespace Mautic\\EmailBundle\\Entity;

use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Events;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class EmailDraft
{
    private int \$id;

    public function __construct(private Email \$email, private ?string \$html, private ?string \$template, private ?bool \$publicPreview = true)
    {
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27emails_draft\x27)
            ->setCustomRepositoryClass(EmailDraftRepository::class)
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

        \$builder->createOneToOne(\x27email\x27, Email::class)
            ->inversedBy(\x27draft\x27)
            ->addJoinColumn(\x27email_id\x27, \x27id\x27, false)
            ->build();
    }

    /**
     * Lifecycle callback to clean URLs in the content.
     */
    public function cleanUrlsInContent(): void
    {
        \$this->decodeAmpersands(\$this->html);
    }

    /**
     * Check all links in content and decode &amp;
     * This even works with double encoded ampersands.
     */
    private function decodeAmpersands(string &\$content): void
    {
        if (preg_match_all(\x27/((https?|ftps?):\\/\\/)([a-zA-Z0-9-\\.{}]*[a-zA-Z0-9=}]*)(\\??)([^\\s\\\"\\]]+)?/i\x27, \$content, \$matches)) {
            foreach (\$matches[0] as \$url) {
                \$newUrl = \$url;

                while (str_contains(\$newUrl, \x27&amp;\x27)) {
                    \$newUrl = str_replace(\x27&amp;\x27, \x27&\x27, \$newUrl);
                }

                \$content = str_replace(\$url, \$newUrl, \$content);
            }
        }
    }

    public function getId(): int
    {
        return \$this->id;
    }

    public function getEmail(): Email
    {
        return \$this->email;
    }

    public function getHtml(): string
    {
        return \$this->html;
    }

    public function setEmail(Email \$email): void
    {
        \$this->email = \$email;
    }

    public function setHtml(string \$html): void
    {
        \$this->html = \$html;
    }

    public function getTemplate(): string
    {
        return \$this->template;
    }

    public function setTemplate(string \$template): void
    {
        \$this->template = \$template;
    }

    public function isPublicPreview(): bool
    {
        return \$this->publicPreview;
    }

    public function getPublishStatus(): bool
    {
        return \$this->publicPreview;
    }

    public function setPublicPreview(bool \$publicPreview): void
    {
        \$this->publicPreview = \$publicPreview;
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
        return "@bundles/EmailBundle/Entity/EmailDraft.php";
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
        return new Source("", "@bundles/EmailBundle/Entity/EmailDraft.php", "/var/www/html/mautic/app/bundles/EmailBundle/Entity/EmailDraft.php");
    }
}
