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

/* @bundles/CoreBundle/Helper/Dsn/Dsn.php */
class __TwigTemplate_e9c23a8815101866bda39549a01f374e extends Template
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

namespace Mautic\\CoreBundle\\Helper\\Dsn;

final class Dsn implements \\Stringable
{
    private const ALLOWED_DSN_ARRAY = [
        \x27sync://\x27 => [\x27sync\x27, \x27\x27],
    ];

    /**
     * Create a new DSN.
     *
     * @param string                \$scheme   The DSN scheme (e.g. sync://)
     * @param string                \$host     The DSN host (e.g. localhost)
     * @param string|null           \$user     The DSN user (e.g. root)
     * @param string|null           \$password The DSN password (e.g. root)
     * @param int|null              \$port     The DSN port (e.g. 3306)
     * @param string|null           \$path     The DSN path (e.g. bucket/name/two)
     * @param array<string, string> \$options  The DSN options (e.g. [\x27charset\x27 => \x27utf8\x27])
     */
    public function __construct(
        private string \$scheme,
        private string \$host,
        private ?string \$user = null,
        private ?string \$password = null,
        private ?int \$port = null,
        private ?string \$path = null,
        private array \$options = [],
    ) {
    }

    /**
     * Convert from a DSN string to a DSN object.
     *
     * @param string \$dsn The DSN string
     *
     * @return self The DSN object
     */
    public static function fromString(string \$dsn): self
    {
        if (array_key_exists(\$dsn, self::ALLOWED_DSN_ARRAY)) {
            return new self(...self::ALLOWED_DSN_ARRAY[\$dsn]);
        }

        if (false === \$parsedDsn = parse_url(\$dsn)) {
            throw new \\InvalidArgumentException(sprintf(\x27The \"%s\" DSN is invalid.\x27, \$dsn));
        }

        if (!isset(\$parsedDsn[\x27scheme\x27])) {
            throw new \\InvalidArgumentException(sprintf(\x27The \"%s\" DSN must contain a scheme.\x27, \$dsn));
        }

        if (!isset(\$parsedDsn[\x27host\x27])) {
            throw new \\InvalidArgumentException(sprintf(\x27The \"%s\" DSN must contain a host (use \"default\" by default).\x27, \$dsn));
        }

        \$host     = urldecode(\$parsedDsn[\x27host\x27]);
        \$user     = \x27\x27 !== (\$parsedDsn[\x27user\x27] ?? \x27\x27) ? urldecode(\$parsedDsn[\x27user\x27]) : null;
        \$password = \x27\x27 !== (\$parsedDsn[\x27pass\x27] ?? \x27\x27) ? urldecode(\$parsedDsn[\x27pass\x27]) : null;
        \$port     = isset(\$parsedDsn[\x27port\x27]) ? (int) \$parsedDsn[\x27port\x27] : null;
        \$path     = isset(\$parsedDsn[\x27path\x27]) ? ltrim(urldecode(\$parsedDsn[\x27path\x27]), \x27/\x27) : null;
        parse_str(\$parsedDsn[\x27query\x27] ?? \x27\x27, \$query);

        return new self(\$parsedDsn[\x27scheme\x27], \$host, \$user, \$password, \$port, \$path, \$query);
    }

    public function __toString(): string
    {
        \$dsn = \$this->scheme.\x27://\x27;

        if (\$this->user) {
            \$dsn .= urlencode(\$this->user);
        }

        if (\$this->password) {
            \$dsn .= \x27:\x27.urlencode(\$this->password);
        }

        if (\$this->user || \$this->password) {
            \$dsn .= \x27@\x27;
        }

        \$dsn .= urlencode(\$this->host);

        if (\$this->port) {
            \$dsn .= \x27:\x27.\$this->port;
        }

        if (\$this->path) {
            \$dsn .= \x27/\x27.urlencode(\$this->path);
        }

        \$query = http_build_query(\$this->options);

        if (\$query) {
            \$dsn .= \x27?\x27.\$query;
        }

        return \$dsn;
    }

    public function getScheme(): string
    {
        return \$this->scheme;
    }

    public function setScheme(string \$scheme): Dsn
    {
        \$dsn         = clone \$this;
        \$dsn->scheme = \$scheme;

        return \$dsn;
    }

    public function getHost(): string
    {
        return \$this->host;
    }

    public function setHost(string \$host): Dsn
    {
        \$dsn       = clone \$this;
        \$dsn->host = \$host;

        return \$dsn;
    }

    public function getUser(): ?string
    {
        return \$this->user;
    }

    public function setUser(?string \$user): Dsn
    {
        \$dsn       = clone \$this;
        \$dsn->user = \$user;

        return \$dsn;
    }

    public function getPassword(): ?string
    {
        return \$this->password;
    }

    public function setPassword(?string \$password): self
    {
        \$dsn           = clone \$this;
        \$dsn->password = \$password;

        return \$dsn;
    }

    public function getPort(): ?int
    {
        return \$this->port;
    }

    public function setPort(?int \$port): Dsn
    {
        \$dsn       = clone \$this;
        \$dsn->port = \$port;

        return \$dsn;
    }

    public function getOption(string \$key): ?string
    {
        return \$this->options[\$key] ?? null;
    }

    /**
     * @return array<string, string>
     */
    public function getOptions(): array
    {
        return \$this->options;
    }

    /**
     * @param array<string, string> \$options
     */
    public function setOptions(array \$options): Dsn
    {
        \$dsn          = clone \$this;
        \$dsn->options = \$options;

        return \$dsn;
    }

    public function getPath(): ?string
    {
        return \$this->path;
    }

    public function setPath(?string \$path): Dsn
    {
        \$dsn       = clone \$this;
        \$dsn->path = \$path;

        return \$dsn;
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
        return "@bundles/CoreBundle/Helper/Dsn/Dsn.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/Dsn/Dsn.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/Dsn/Dsn.php");
    }
}
