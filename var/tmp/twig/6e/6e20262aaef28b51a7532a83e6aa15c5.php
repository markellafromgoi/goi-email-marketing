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

/* @bundles/IntegrationsBundle/README.md */
class __TwigTemplate_c88709199121ae0902c3d33f5568f803 extends Template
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
        yield "# Mautic Integrations

This bundle allows you to create integrations with CRM systems with support for 2-way sync between Mautic and the CRM.

### Sync command

`\$ bin/console mautic:integrations:sync Magento --first-time-sync --start-datetime=\"2019-09-12T12:00:00\"`

This is how you should use it when you configure an integration (Magento in this case) and run the sync for the first time. Specify also from what date it should look for the entities to sync. This way you can controll how big batch of records you will sync with one command. If you want to sync with multiple chunks by date ranges, `--end-datetime` option will be helpful too.

The sync command in basic use looks like this:

`\$ bin/console mautic:integrations:sync Magento`

It will sync all new records from and to Mautic for Magento. There is no need to specify the date range as Mautic is smart enough to read the start date from the records it has already synchronized. And the end date is \"now\".

`\$ bin/console mautic:integrations:sync Magento --disable-pull --mautic-object-id=contact:12 --mautic-object-id=contact:13`

There is also option to force sync of specific objects. With the `--disable-pull` flag the sync will skip the pull process. If some `--mautic-object-id` options are set it will not sync by a date range but rather only the IDs you will specify. `--disable-push` only disables the push. Pulling specific records by ID is not implemented yet.

The format of the `--mautic-object-id` values is `object type[colon]object ID`. Mautic can sync 2 object types: `contact` and `company`. The latter is not implemented yet.

The `--integration-object-id` uses the same format as `--mautic-object-id` but it\x27s up to each integration to support it.

Similarly, you can push specific Mautic contacts to the integration you are developing like the following example. It can be useful if you want to push as a campaign/form/point action.

```php
\$mauticObjectIds = new \\Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\ObjectIdsDAO();
\$mauticObjectIds->addObjectId(\x27contact\x27, \x2712\x27);
\$mauticObjectIds->addObjectId(\x27contact\x27, \x2713\x27);

\$inputOptions = new Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\InputOptionsDAO(
    [
        \x27integration\x27      => \x27Magento\x27,
        \x27disable-pull\x27     => true,
        \x27mautic-object-id\x27 => \$mauticObjectIds,
    ]
);

/** @var \\Mautic\\IntegrationsBundle\\Sync\\SyncService\\SyncServiceInterface \$syncService **/
\$syncService->processIntegrationSync(\$inputOptions);
```
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/IntegrationsBundle/README.md";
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
        return new Source("", "@bundles/IntegrationsBundle/README.md", "/var/www/html/mautic/app/bundles/IntegrationsBundle/README.md");
    }
}
