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

/* @bundles/CoreBundle/Security/Permissions/AbstractPermissions.php */
class __TwigTemplate_356b96b557a9da5fbe17c5e721ee447b extends Template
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

namespace Mautic\\CoreBundle\\Security\\Permissions;

use Mautic\\UserBundle\\Form\\Type\\PermissionListType;
use Symfony\\Component\\Form\\FormBuilderInterface;

abstract class AbstractPermissions
{
    /**
     * @var array
     */
    protected \$permissions = [];

    public function __construct(
        protected array \$params,
    ) {
    }

    /**
     * This method is called before the permissions object is used.
     * Define permissions with `addExtendedPermissions` here instead of constructor.
     */
    public function definePermissions(): void
    {
        // Override this method in the final class
    }

    /**
     * Returns bundle\x27s permissions array.
     *
     * @return array
     */
    public function getPermissions()
    {
        return \$this->permissions;
    }

    /**
     * Checks to see if the requested permission is supported by the bundle.
     *
     * @param string \$name
     * @param string \$level
     *
     * @return bool
     */
    public function isSupported(\$name, \$level = \x27\x27)
    {
        [\$name, \$level] = \$this->getSynonym(\$name, \$level);

        if (empty(\$level)) {
            // verify permission name only
            return isset(\$this->permissions[\$name]);
        }

        // verify permission name and level as well
        return isset(\$this->permissions[\$name][\$level]);
    }

    /**
     * Allows permission classes to be disabled if criteria is not met (such as bundle is disabled).
     */
    public function isEnabled(): bool
    {
        return true;
    }

    /**
     * Returns the value assigned to a specific permission.
     *
     * @param string \$name
     * @param string \$perm
     *
     * @return int
     */
    public function getValue(\$name, \$perm)
    {
        return (\$this->isSupported(\$name, \$perm)) ? \$this->permissions[\$name][\$perm] : 0;
    }

    /**
     * Builds the bundle\x27s specific form elements for its permissions.
     */
    public function buildForm(FormBuilderInterface &\$builder, array \$options, array \$data): void
    {
    }

    /**
     * Returns the name of the permission set (should be the bundle identifier).
     *
     * @return string|void
     */
    abstract public function getName();

    /**
     * Takes an array from PermissionRepository::getPermissionsByRole() and converts the bitwise integers to an array
     * of permission names that can be used in forms, for example.
     *
     * @return mixed
     */
    public function convertBitsToPermissionNames(array \$permissions)
    {
        static \$permissionLevels = [];
        \$bundle                  = \$this->getName();

        if (!in_array(\$bundle, \$permissionLevels)) {
            \$permissionLevels[\$bundle] = [];
            if (isset(\$permissions[\$bundle])) {
                if (\$this->isEnabled()) {
                    foreach (\$permissions[\$bundle] as \$details) {
                        \$permName    = \$details[\x27name\x27];
                        \$permBitwise = \$details[\x27bitwise\x27];
                        // ensure the permission still exists
                        if (\$this->isSupported(\$permName)) {
                            \$levels = \$this->permissions[\$permName];
                            // ensure that at least keys exist
                            \$permissionLevels[\$bundle][\$permName] = [];
                            // \$permissionLevels[\$bundle][\$permName][\"\$bundle:\$permName\"] = \$permId;
                            foreach (\$levels as \$levelName => \$levelBit) {
                                // compare bit against levels to see if it is a match
                                if (\$levelBit & \$permBitwise) {
                                    // bitwise compares so add the level
                                    \$permissionLevels[\$bundle][\$permName][] = \$levelName;
                                    continue;
                                }
                            }
                        }
                    }
                }
            }
        }

        return \$permissionLevels[\$bundle];
    }

    /**
     * Allows the bundle permission class to utilize synonyms for permissions.
     *
     * @param string \$name
     * @param string \$level
     *
     * @return array
     */
    protected function getSynonym(\$name, \$level)
    {
        if (in_array(\$level, [\x27viewown\x27, \x27viewother\x27])) {
            if (isset(\$this->permissions[\$name][\x27view\x27])) {
                \$level = \x27view\x27;
            }
        } elseif (\x27view\x27 == \$level) {
            if (isset(\$this->permissions[\$name][\x27viewown\x27])) {
                \$level = \x27viewown\x27;
            }
        } elseif (in_array(\$level, [\x27editown\x27, \x27editother\x27])) {
            if (isset(\$this->permissions[\$name][\x27edit\x27])) {
                \$level = \x27edit\x27;
            }
        } elseif (\x27edit\x27 == \$level) {
            if (isset(\$this->permissions[\$name][\x27editown\x27])) {
                \$level = \x27editown\x27;
            }
        } elseif (in_array(\$level, [\x27deleteown\x27, \x27deleteother\x27])) {
            if (isset(\$this->permissions[\$name][\x27delete\x27])) {
                \$level = \x27delete\x27;
            }
        } elseif (\x27delete\x27 == \$level) {
            if (isset(\$this->permissions[\$name][\x27deleteown\x27])) {
                \$level = \x27deleteown\x27;
            }
        } elseif (in_array(\$level, [\x27publishown\x27, \x27publishother\x27])) {
            if (isset(\$this->permissions[\$name][\x27publish\x27])) {
                \$level = \x27publish\x27;
            }
        } elseif (\x27publish\x27 == \$level) {
            if (isset(\$this->permissions[\$name][\x27publishown\x27])) {
                \$level = \x27publishown\x27;
            }
        }

        return [\$name, \$level];
    }

    /**
     * Determines if the user has access to the specified permission.
     *
     * @param array  \$userPermissions
     * @param string \$name
     * @param string \$level
     */
    public function isGranted(\$userPermissions, \$name, \$level): bool
    {
        [\$name, \$level] = \$this->getSynonym(\$name, \$level);

        if (!isset(\$userPermissions[\$name])) {
            // the user doesn\x27t have implicit access
            return false;
        }

        if (isset(\$this->permissions[\$name][\x27full\x27]) && (\$this->permissions[\$name][\x27full\x27] & \$userPermissions[\$name])) {
            return true;
        }

        // otherwise test for specific level
        \$result = (\$this->permissions[\$name][\$level] & \$userPermissions[\$name]);

        return (bool) \$result;
    }

    /**
     * @param bool \$isSecondRound
     *
     * @return bool Return true if a second round is required after all other bundles have analyzed it\x27s permissions
     */
    public function analyzePermissions(array &\$permissions, \$allPermissions, \$isSecondRound = false): bool
    {
        \$hasViewAccess = false;
        foreach (\$permissions as \$level => &\$perms) {
            foreach (\$perms as \$perm) {
                \$required = [];
                switch (\$perm) {
                    case \x27editother\x27:
                    case \x27edit\x27:
                    case \x27publishother\x27:
                    case \x27publish\x27:
                        \$required = [\x27viewother\x27, \x27viewown\x27];
                        break;
                    case \x27deleteother\x27:
                    case \x27delete\x27:
                        \$required = [\x27editother\x27, \x27viewother\x27, \x27viewown\x27];
                        break;
                    case \x27viewother\x27:
                    case \x27editown\x27:
                    case \x27deleteown\x27:
                    case \x27publishown\x27:
                    case \x27create\x27:
                        \$required = [\x27viewown\x27];
                        break;
                }
                foreach (\$required as \$r) {
                    [\$ignore, \$r] = \$this->getSynonym(\$level, \$r);
                    if (\$this->isSupported(\$level, \$r) && !in_array(\$r, \$perms)) {
                        \$perms[] = \$r;
                    }
                }
            }
            \$hasViewAccess = (!\$hasViewAccess && (in_array(\x27view\x27, \$perms) || in_array(\x27viewown\x27, \$perms)));
        }

        // check categories for view permissions and add it if the user has view access to the other permissions
        if (isset(\$this->permissions[\x27categories\x27]) && \$hasViewAccess && (!isset(\$permissions[\x27categories\x27]) || !in_array(\x27view\x27, \$permissions[\x27categories\x27]))) {
            \$permissions[\x27categories\x27][] = \x27view\x27;
        }

        return false;
    }

    /**
     * Generates an array of granted and total permissions.
     *
     * @return array
     */
    public function getPermissionRatio(array \$data)
    {
        \$totalAvailable = \$totalGranted = 0;

        foreach (\$this->permissions as \$level => \$perms) {
            \$perms = array_keys(\$perms);
            \$totalAvailable += count(\$perms);

            if (in_array(\x27full\x27, \$perms)) {
                if (1 === count(\$perms)) {
                    // full is the only permission so count as 1
                    if (!empty(\$data[\$level]) && !in_array(\x27full\x27, \$data[\$level])) {
                        ++\$totalGranted;
                    }
                } else {
                    // remove full from total count
                    --\$totalAvailable;
                    if (!empty(\$data[\$level]) && in_array(\x27full\x27, \$data[\$level])) {
                        // user has full access so sum perms minus full
                        \$totalGranted += count(\$perms) - 1;
                        // move on to the next level
                        continue;
                    }
                }
            }

            if (isset(\$data[\$level])) {
                \$totalGranted += count(\$data[\$level]);
            }
        }

        return [\$totalGranted, \$totalAvailable];
    }

    /**
     * Gives the bundle an opportunity to change how JavaScript calculates permissions granted.
     */
    public function parseForJavascript(array &\$perms): void
    {
    }

    /**
     * @param array<int|string> \$permissions
     */
    protected function addCustomPermission(string \$level, array \$permissions): void
    {
        \$this->permissions[\$level] = \$permissions;
    }

    /**
     * Adds a custom permission to the form builder, i.e. config only bundles.
     *
     * @param array<string> \$choices
     * @param array<string> \$data
     */
    protected function addCustomFormFields(string \$bundle, string \$level, FormBuilderInterface &\$builder, string \$label, array \$choices, array \$data): void
    {
        \$builder->add(\"\$bundle:\$level\", PermissionListType::class, [
            \x27choices\x27 => \$choices,
            \x27label\x27   => \$label,
            \x27data\x27    => (!empty(\$data[\$level]) ? \$data[\$level] : []),
            \x27bundle\x27  => \$bundle,
            \x27level\x27   => \$level,
        ]);
    }

    /**
     * Adds the standard permission set of view, edit, create, delete, publish and full.
     *
     * @param array \$permissionNames
     * @param bool  \$includePublish
     */
    protected function addStandardPermissions(\$permissionNames, \$includePublish = true)
    {
        if (!is_array(\$permissionNames)) {
            \$permissionNames = [\$permissionNames];
        }

        foreach (\$permissionNames as \$p) {
            \$this->permissions[\$p] = [
                \x27view\x27   => 4,
                \x27edit\x27   => 16,
                \x27create\x27 => 32,
                \x27delete\x27 => 128,
                \x27full\x27   => 1024,
            ];
            if (\$includePublish) {
                \$this->permissions[\$p][\x27publish\x27] = 512;
            }
        }
    }

    /**
     * Adds the standard permission set of view, edit, create, delete, publish and full to the form builder.
     *
     * @param string               \$bundle
     * @param string               \$level
     * @param FormBuilderInterface \$builder
     * @param array                \$data
     * @param bool                 \$includePublish
     */
    protected function addStandardFormFields(\$bundle, \$level, &\$builder, \$data, \$includePublish = true)
    {
        \$choices = [
            \x27mautic.core.permissions.view\x27   => \x27view\x27,
            \x27mautic.core.permissions.edit\x27   => \x27edit\x27,
            \x27mautic.core.permissions.create\x27 => \x27create\x27,
            \x27mautic.core.permissions.delete\x27 => \x27delete\x27,
        ];

        if (\$includePublish) {
            \$choices[\x27mautic.core.permissions.publish\x27] = \x27publish\x27;
        }

        \$choices[\x27mautic.core.permissions.full\x27] = \x27full\x27;

        \$label = (\x27categories\x27 == \$level) ? \x27mautic.category.permissions.categories\x27 : \"mautic.\$bundle.permissions.\$level\";
        \$builder->add(
            \"\$bundle:\$level\",
            PermissionListType::class,
            [
                \x27choices\x27           => \$choices,
                \x27label\x27             => \$label,
                \x27bundle\x27            => \$bundle,
                \x27level\x27             => \$level,
                \x27data\x27              => (!empty(\$data[\$level]) ? \$data[\$level] : []),
            ]
        );
    }

    /**
     * @param string \$bundle
     * @param string \$level
     *
     * @return string
     */
    protected function getLabel(\$bundle, \$level)
    {
        return (\x27categories\x27 === \$level) ? \x27mautic.category.permissions.categories\x27 : \"mautic.{\$bundle}.permissions.{\$level}\";
    }

    /**
     * Add a single full permission.
     *
     * @param array \$permissionNames
     */
    protected function addManagePermission(\$permissionNames)
    {
        if (!is_array(\$permissionNames)) {
            \$permissionNames = [\$permissionNames];
        }

        foreach (\$permissionNames as \$p) {
            \$this->permissions[\$p] = [
                \x27manage\x27 => 1024,
            ];
        }
    }

    /**
     * Adds a single full permission to the form builder, i.e. config only bundles.
     *
     * @param string               \$bundle
     * @param string               \$level
     * @param FormBuilderInterface \$builder
     * @param array                \$data
     */
    protected function addManageFormFields(\$bundle, \$level, &\$builder, \$data)
    {
        \$choices = [
            \x27mautic.core.permissions.manage\x27 => \x27manage\x27,
        ];

        \$builder->add(
            \"\$bundle:\$level\",
            PermissionListType::class,
            [
                \x27choices\x27           => \$choices,
                \x27label\x27             => \"mautic.\$bundle.permissions.\$level\",
                \x27data\x27              => (!empty(\$data[\$level]) ? \$data[\$level] : []),
                \x27bundle\x27            => \$bundle,
                \x27level\x27             => \$level,
            ]
        );
    }

    /**
     * Adds the standard permission set of viewown, viewother, editown, editother, create, deleteown, deleteother,
     * publishown, publishother and full.
     *
     * @param array|string \$permissionNames
     * @param bool         \$includePublish
     */
    protected function addExtendedPermissions(\$permissionNames, \$includePublish = true)
    {
        if (!is_array(\$permissionNames)) {
            \$permissionNames = [\$permissionNames];
        }

        foreach (\$permissionNames as \$p) {
            \$this->permissions[\$p] = [
                \x27viewown\x27     => 2,
                \x27viewother\x27   => 4,
                \x27editown\x27     => 8,
                \x27editother\x27   => 16,
                \x27create\x27      => 32,
                \x27deleteown\x27   => 64,
                \x27deleteother\x27 => 128,
                \x27full\x27        => 1024,
            ];
            if (\$includePublish) {
                \$this->permissions[\$p][\x27publishown\x27]   = 256;
                \$this->permissions[\$p][\x27publishother\x27] = 512;
            }
        }
    }

    /**
     * Adds the standard permission set of viewown, viewother, editown, editother, create, deleteown, deleteother,
     * publishown, publishother and full to the form builder.
     *
     * @param string               \$bundle
     * @param string               \$level
     * @param FormBuilderInterface \$builder
     * @param array                \$data
     * @param bool                 \$includePublish
     */
    protected function addExtendedFormFields(\$bundle, \$level, &\$builder, \$data, \$includePublish = true)
    {
        \$choices = [
            \x27mautic.core.permissions.viewown\x27     => \x27viewown\x27,
            \x27mautic.core.permissions.viewother\x27   => \x27viewother\x27,
            \x27mautic.core.permissions.editown\x27     => \x27editown\x27,
            \x27mautic.core.permissions.editother\x27   => \x27editother\x27,
            \x27mautic.core.permissions.create\x27      => \x27create\x27,
            \x27mautic.core.permissions.deleteown\x27   => \x27deleteown\x27,
            \x27mautic.core.permissions.deleteother\x27 => \x27deleteother\x27,
            \x27mautic.core.permissions.full\x27        => \x27full\x27,
        ];

        if (\$includePublish) {
            \$choices[\x27mautic.core.permissions.publishown\x27]   = \x27publishown\x27;
            \$choices[\x27mautic.core.permissions.publishother\x27] = \x27publishother\x27;
        }

        \$builder->add(
            \"\$bundle:\$level\",
            PermissionListType::class,
            [
                \x27choices\x27           => \$choices,
                \x27choices_as_values\x27 => true,
                \x27label\x27             => \$this->getLabel(\$bundle, \$level),
                \x27data\x27              => (!empty(\$data[\$level]) ? \$data[\$level] : []),
                \x27bundle\x27            => \$bundle,
                \x27level\x27             => \$level,
            ]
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
        return "@bundles/CoreBundle/Security/Permissions/AbstractPermissions.php";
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
        return new Source("", "@bundles/CoreBundle/Security/Permissions/AbstractPermissions.php", "/var/www/html/mautic/app/bundles/CoreBundle/Security/Permissions/AbstractPermissions.php");
    }
}
