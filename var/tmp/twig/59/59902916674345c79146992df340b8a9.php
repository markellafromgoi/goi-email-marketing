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

/* @bundles/ApiBundle/Entity/oAuth2/AccessToken.php */
class __TwigTemplate_17589634a0bbded4dacb2b6bd944cdf4 extends Template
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

namespace Mautic\\ApiBundle\\Entity\\oAuth2;

use Doctrine\\ORM\\Mapping as ORM;
use FOS\\OAuthServerBundle\\Model\\AccessToken as BaseAccessToken;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class AccessToken extends BaseAccessToken
{
    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27oauth2_accesstokens\x27)
            ->addIndex([\x27token\x27], \x27oauth2_access_token_search\x27);

        \$builder->createField(\x27id\x27, \x27integer\x27)
            ->makePrimaryKey()
            ->generatedValue()
            ->build();

        \$builder->createManyToOne(\x27client\x27, \x27Client\x27)
            ->addJoinColumn(\x27client_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->build();

        \$builder->createManyToOne(\x27user\x27, \\Mautic\\UserBundle\\Entity\\User::class)
            ->addJoinColumn(\x27user_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->build();

        \$builder->createField(\x27token\x27, \x27string\x27)
            ->unique()
            ->build();

        \$builder->createField(\x27expiresAt\x27, \x27bigint\x27)
            ->columnName(\x27expires_at\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27scope\x27, \x27string\x27)
            ->nullable()
            ->build();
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
        return "@bundles/ApiBundle/Entity/oAuth2/AccessToken.php";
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
        return new Source("", "@bundles/ApiBundle/Entity/oAuth2/AccessToken.php", "/var/www/html/mautic/app/bundles/ApiBundle/Entity/oAuth2/AccessToken.php");
    }
}
