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

/* @bundles/CoreBundle/Service/LocalFileAdapterService.php */
class __TwigTemplate_f2a141e1d3219a7ded813396522c6c01 extends Template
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

namespace Mautic\\CoreBundle\\Service;

use League\\Flysystem\\Config;
use League\\Flysystem\\Local\\LocalFilesystemAdapter;
use League\\Flysystem\\UnixVisibility\\PortableVisibilityConverter;
use League\\Flysystem\\Visibility;

class LocalFileAdapterService extends LocalFilesystemAdapter
{
    public function __construct(string \$root)
    {
        parent::__construct(
            \$root,
            PortableVisibilityConverter::fromArray(
                [
                    \x27file\x27 => [
                        \x27public\x27  => 0666,
                        \x27private\x27 => 0600,
                    ],
                    \x27dir\x27  => [
                        \x27public\x27  => 0777,
                        \x27private\x27 => 0700,
                    ],
                ],
                Visibility::PUBLIC
            ),
            LOCK_EX,
            self::DISALLOW_LINKS
        );
    }

    /**
     * Override to ensure correct directory permissions are applied.
     *
     * Flysystem\x27s LocalFilesystemAdapter::createDirectory() doesn\x27t call chmod() after
     * mkdir(), which means the directory gets created with permissions affected by umask.
     * We explicitly set visibility after creation to ensure correct permissions.
     *
     * @see https://github.com/thephpleague/flysystem/issues/1584#issuecomment-1527372297
     */
    public function createDirectory(string \$dirname, Config \$config): void
    {
        parent::createDirectory(\$dirname, \$config);

        // Explicitly set visibility to ensure correct permissions via chmod()
        \$visibility = \$config->get(Config::OPTION_VISIBILITY, \$config->get(Config::OPTION_DIRECTORY_VISIBILITY));
        if (null === \$visibility) {
            \$visibility = Visibility::PUBLIC;
        }

        \$this->setVisibility(\$dirname, \$visibility);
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
        return "@bundles/CoreBundle/Service/LocalFileAdapterService.php";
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
        return new Source("", "@bundles/CoreBundle/Service/LocalFileAdapterService.php", "/var/www/html/mautic/app/bundles/CoreBundle/Service/LocalFileAdapterService.php");
    }
}
