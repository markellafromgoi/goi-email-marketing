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

/* @bundles/CoreBundle/Helper/BuilderTokenHelper.php */
class __TwigTemplate_a071321cab3e638c870e0c170fc42898 extends Template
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

namespace Mautic\\CoreBundle\\Helper;

use Doctrine\\DBAL\\Connection;
use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;

class BuilderTokenHelper
{
    private bool \$isConfigured = false;

    protected \$permissionSet;

    protected \$modelName;

    protected \$viewPermissionBase;

    protected \$langVar;

    protected \$bundleName;

    /**
     * @param ModelFactory<object> \$modelFactory
     */
    public function __construct(
        private CorePermissions \$security,
        private ModelFactory \$modelFactory,
        private Connection \$connection,
        private UserHelper \$userHelper,
    ) {
    }

    /**
     * This method must be called before the BuilderTokenHelper can be used.
     */
    public function configure(
        string \$modelName,
        ?string \$viewPermissionBase = null,
        ?string \$bundleName = null,
        ?string \$langVar = null,
    ): void {
        \$this->modelName          = \$modelName;
        \$this->viewPermissionBase = (!empty(\$viewPermissionBase)) ? \$viewPermissionBase : \"\$modelName:{\$modelName}s\";
        \$this->bundleName         = (!empty(\$bundleName)) ? \$bundleName : \x27Mautic\x27.ucfirst(\$modelName).\x27Bundle\x27;
        \$this->langVar            = (!empty(\$langVar)) ? \$langVar : \$modelName;

        \$this->permissionSet = [
            \$this->viewPermissionBase.\x27:viewown\x27,
            \$this->viewPermissionBase.\x27:viewother\x27,
        ];

        \$this->isConfigured = true;
    }

    /**
     * @param string              \$tokenRegex  Token regex without wrapping regex escape characters.  Use (value) or (.*?) where the ID of the
     *                                         entity should go. i.e. {pagelink=(value)}
     * @param string              \$filter      String to filter results by
     * @param string              \$labelColumn The column that houses the label
     * @param string              \$valueColumn The column that houses the value
     * @param CompositeExpression \$expr        Use \$factory->getDatabase()->getExpressionBuilder()->andX()
     *
     * @return array|void
     *
     * @throws \\BadMethodCallException
     */
    public function getTokens(
        \$tokenRegex,
        \$filter = \x27\x27,
        \$labelColumn = \x27name\x27,
        \$valueColumn = \x27id\x27,
        ?CompositeExpression \$expr = null,
    ) {
        if (!\$this->isConfigured) {
            throw new \\BadMethodCallException(\x27You must call the \"\x27.static::class.\x27::configure()\" method first.\x27);
        }

        // set some permissions
        \$permissions = \$this->security->isGranted(
            \$this->permissionSet,
            \x27RETURN_ARRAY\x27
        );

        if (1 == count(array_unique(\$permissions)) && false == end(\$permissions)) {
            return;
        }

        \$repo   = \$this->modelFactory->getModel(\$this->modelName)->getRepository();
        \$prefix = \$repo->getTableAlias();
        if (!empty(\$prefix)) {
            \$prefix .= \x27.\x27;
        }

        \$exprBuilder = \$this->connection->createExpressionBuilder();

        if (isset(\$expr) && isset(\$permissions[\$this->viewPermissionBase.\x27:viewother\x27]) && !\$permissions[\$this->viewPermissionBase.\x27:viewother\x27]) {
            \$expr = \$expr->with(
                \$exprBuilder->eq(\$prefix.\x27created_by\x27, \$this->userHelper->getUser()->getId())
            );
        }

        if (!empty(\$filter)) {
            \$expr = \$expr->with(
                \$exprBuilder->like(\x27LOWER(\x27.\$labelColumn.\x27)\x27, \x27:label\x27)
            );

            \$parameters = [
                \x27label\x27 => strtolower(\$filter).\x27%\x27,
            ];
        } else {
            \$parameters = [];
        }

        \$items = \$repo->getSimpleList(\$expr, \$parameters, \$labelColumn, \$valueColumn);

        \$tokens = [];
        foreach (\$items as \$item) {
            \$token          = str_replace([\x27(value)\x27, \x27(.*?)\x27], \$item[\x27value\x27], \$tokenRegex);
            \$tokens[\$token] = \$item[\x27label\x27];
        }

        return \$tokens;
    }

    /**
     * Override default permission set of viewown and viewother.
     */
    public function setPermissionSet(array \$permissions): void
    {
        \$this->permissionSet = \$permissions;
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
        return "@bundles/CoreBundle/Helper/BuilderTokenHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/BuilderTokenHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/BuilderTokenHelper.php");
    }
}
