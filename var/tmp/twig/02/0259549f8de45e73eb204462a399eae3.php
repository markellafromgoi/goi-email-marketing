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

/* @bundles/UserBundle/Entity/UserToken.php */
class __TwigTemplate_169f2c4116a5489d418aca0232c52f7a extends Template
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

namespace Mautic\\UserBundle\\Entity;

use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class UserToken
{
    /**
     * @var int
     */
    private \$id;

    /**
     * @var User
     */
    private \$user;

    /**
     * @var string
     */
    private \$authorizator;

    /**
     * @var string
     */
    private \$secret;

    /**
     * @var \\DateTimeInterface|null
     */
    private \$expiration;

    /**
     * @var bool
     */
    private \$oneTimeOnly = true;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27user_tokens\x27)
            ->setCustomRepositoryClass(UserTokenRepository::class);

        \$builder->addId();

        \$builder->createManyToOne(\x27user\x27, User::class)
            ->addJoinColumn(\x27user_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->build();

        \$builder->createField(\x27authorizator\x27, \x27string\x27)
            ->length(32)
            ->build();

        \$builder->createField(\x27secret\x27, \x27string\x27)
            ->length(120)
            ->unique()
            ->build();

        \$builder->createField(\x27expiration\x27, \x27datetime\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27oneTimeOnly\x27, \x27boolean\x27)
            ->columnName(\x27one_time_only\x27)
            ->build();
    }

    /**
     * @return User
     */
    public function getUser()
    {
        return \$this->user;
    }

    /**
     * @param User \$user
     *
     * @return UserToken
     */
    public function setUser(\$user)
    {
        \$this->user = \$user;

        return \$this;
    }

    /**
     * @return string
     */
    public function getAuthorizator()
    {
        return \$this->authorizator;
    }

    /**
     * @param string \$authorizator
     *
     * @return UserToken
     */
    public function setAuthorizator(\$authorizator)
    {
        \$this->authorizator = \$authorizator;

        return \$this;
    }

    /**
     * @return string
     */
    public function getSecret()
    {
        return \$this->secret;
    }

    /**
     * Use \\Mautic\\UserBundle\\Entity\\UserTokenRepositoryInterface::generateSecret to get valid secret.
     *
     * @param string \$secret
     *
     * @return UserToken
     */
    public function setSecret(\$secret)
    {
        \$this->secret = \$secret;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface|null
     */
    public function getExpiration()
    {
        return \$this->expiration;
    }

    /**
     * @param \\DateTime|null \$expiration
     *
     * @return UserToken
     */
    public function setExpiration(\$expiration = null)
    {
        \$this->expiration = \$expiration;

        return \$this;
    }

    /**
     * @return bool
     */
    public function isOneTimeOnly()
    {
        return \$this->oneTimeOnly;
    }

    /**
     * @param bool \$oneTimeOnly
     *
     * @return UserToken
     */
    public function setOneTimeOnly(\$oneTimeOnly = true)
    {
        \$this->oneTimeOnly = \$oneTimeOnly;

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
        return "@bundles/UserBundle/Entity/UserToken.php";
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
        return new Source("", "@bundles/UserBundle/Entity/UserToken.php", "/var/www/html/mautic/app/bundles/UserBundle/Entity/UserToken.php");
    }
}
