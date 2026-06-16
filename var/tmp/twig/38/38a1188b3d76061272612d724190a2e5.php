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

/* @bundles/ReportBundle/Helper/ReportHelper.php */
class __TwigTemplate_d24a81c700a33185906bb00c9ab6eed7 extends Template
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

namespace Mautic\\ReportBundle\\Helper;

use Mautic\\ReportBundle\\Event\\ColumnCollectEvent;
use Mautic\\ReportBundle\\ReportEvents;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

final class ReportHelper
{
    public function __construct(
        private EventDispatcherInterface \$dispatcher,
    ) {
    }

    public function getName(): string
    {
        return \x27report\x27;
    }

    /**
     * @return string
     */
    public function getReportBuilderFieldType(\$type)
    {
        return match (\$type) {
            \x27number\x27 => \x27int\x27,
            \x27lookup\x27, \x27text\x27, \x27url\x27, \x27email\x27, \x27tel\x27, \x27region\x27, \x27country\x27, \x27locale\x27 => \x27string\x27,
            default => \$type,
        };
    }

    /**
     * Returns standard form fields such as id, name, publish_up, etc.
     *
     * @param string[] \$removeColumns
     *
     * @return array<string,array<string,string>>
     */
    public function getStandardColumns(string \$prefix, array \$removeColumns = [], string \$idLink = \x27\x27): array
    {
        \$aliasPrefix = str_replace(\x27.\x27, \x27_\x27, \$prefix);
        \$columns     = [
            \$prefix.\x27id\x27 => [
                \x27label\x27 => \x27mautic.core.id\x27,
                \x27type\x27  => \x27int\x27,
                \x27link\x27  => \$idLink,
                \x27alias\x27 => \"{\$aliasPrefix}id\",
            ],
            \$prefix.\x27name\x27 => [
                \x27label\x27 => \x27mautic.core.name\x27,
                \x27type\x27  => \x27string\x27,
                \x27alias\x27 => \"{\$aliasPrefix}name\",
            ],
            \$prefix.\x27created_by_user\x27 => [
                \x27label\x27 => \x27mautic.core.createdby\x27,
                \x27type\x27  => \x27string\x27,
                \x27alias\x27 => \"{\$aliasPrefix}created_by_user\",
            ],
            \$prefix.\x27date_added\x27 => [
                \x27label\x27 => \x27mautic.report.field.date_added\x27,
                \x27type\x27  => \x27datetime\x27,
                \x27alias\x27 => \"{\$aliasPrefix}date_added\",
            ],
            \$prefix.\x27modified_by_user\x27 => [
                \x27label\x27 => \x27mautic.report.field.modified_by_user\x27,
                \x27type\x27  => \x27string\x27,
                \x27alias\x27 => \"{\$aliasPrefix}modified_by_user\",
            ],
            \$prefix.\x27date_modified\x27 => [
                \x27label\x27 => \x27mautic.report.field.date_modified\x27,
                \x27type\x27  => \x27datetime\x27,
                \x27alias\x27 => \"{\$aliasPrefix}date_modified\",
            ],
            \$prefix.\x27description\x27 => [
                \x27label\x27 => \x27mautic.core.description\x27,
                \x27type\x27  => \x27string\x27,
                \x27alias\x27 => \"{\$aliasPrefix}description\",
            ],
            \$prefix.\x27publish_up\x27 => [
                \x27label\x27 => \x27mautic.report.field.publish_up\x27,
                \x27type\x27  => \x27datetime\x27,
                \x27alias\x27 => \"{\$aliasPrefix}publish_up\",
            ],
            \$prefix.\x27publish_down\x27 => [
                \x27label\x27 => \x27mautic.report.field.publish_down\x27,
                \x27type\x27  => \x27datetime\x27,
                \x27alias\x27 => \"{\$aliasPrefix}publish_down\",
            ],
            \$prefix.\x27is_published\x27 => [
                \x27label\x27 => \x27mautic.report.field.is_published\x27,
                \x27type\x27  => \x27bool\x27,
                \x27alias\x27 => \"{\$aliasPrefix}is_published\",
            ],
        ];

        if (empty(\$idLink)) {
            unset(\$columns[\$prefix.\x27id\x27][\x27link\x27]);
        }

        foreach (\$removeColumns as \$c) {
            if (isset(\$columns[\$prefix.\$c])) {
                unset(\$columns[\$prefix.\$c]);
            }
        }

        return \$columns;
    }

    /**
     * @param array<string, mixed> \$properties
     *
     * @return array<string, array<string, mixed>>
     */
    public function getMappedObjectColumns(string \$object, array \$properties = []): array
    {
        \$event = new ColumnCollectEvent(\$object, \$properties);
        \$this->dispatcher->dispatch(\$event, ReportEvents::REPORT_ON_COLUMN_COLLECT);

        return array_map(
            function (\$item) {
                if (isset(\$item[\x27type\x27])) {
                    \$item[\x27type\x27] =  \$this->getReportBuilderFieldType(\$item[\x27type\x27]);
                }

                return \$item;
            },
            \$event->getColumns()
        );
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
        return "@bundles/ReportBundle/Helper/ReportHelper.php";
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
        return new Source("", "@bundles/ReportBundle/Helper/ReportHelper.php", "/var/www/html/mautic/app/bundles/ReportBundle/Helper/ReportHelper.php");
    }
}
