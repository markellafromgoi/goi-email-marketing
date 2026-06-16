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

/* @bundles/CoreBundle/Model/AbstractCommonModel.php */
class __TwigTemplate_811d204af37731c949b548eee927f1f1 extends Template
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

namespace Mautic\\CoreBundle\\Model;

use Doctrine\\ORM\\EntityManagerInterface;
use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Doctrine\\Paginator\\SimplePaginator;
use Mautic\\CoreBundle\\DTO\\GlobalSearchFilterDTO;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Exception\\InvalidDecodedStringException;
use Mautic\\CoreBundle\\Helper\\ClickthroughHelper;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Intl\\Locales;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;

/**
 * @template T of object
 */
abstract class AbstractCommonModel implements MauticModelInterface
{
    public function __construct(
        protected EntityManagerInterface \$em,
        protected CorePermissions \$security,
        protected EventDispatcherInterface \$dispatcher,
        protected UrlGeneratorInterface \$router,
        protected Translator \$translator,
        protected UserHelper \$userHelper,
        protected LoggerInterface \$logger,
        protected CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    /**
     * Retrieve the supported search commands for a repository.
     *
     * @return array
     */
    public function getSupportedSearchCommands()
    {
        return [];
    }

    /**
     * Retrieve the search command list for a repository.
     *
     * @return array
     */
    public function getCommandList()
    {
        \$repo = \$this->getRepository();

        return \$repo->getSearchCommands();
    }

    /**
     * Retrieve the repository for an entity.
     *
     * @return CommonRepository<T>
     */
    public function getRepository()
    {
        static \$commonRepo;

        if (null === \$commonRepo) {
            \$commonRepo = \$this->em->getRepository(FormEntity::class);
        }

        return \$commonRepo;
    }

    /**
     * Retrieve the permissions base.
     *
     * @return string
     */
    public function getPermissionBase()
    {
        return \x27\x27;
    }

    /**
     * Return a list of entities.
     *
     * @param array \$args [start, limit, filter, orderBy, orderByDir]
     *
     * @return object[]|array<int,mixed>|iterable<object>|\\Doctrine\\ORM\\Internal\\Hydration\\IterableResult<object>|Paginator<object>|SimplePaginator<mixed>
     */
    public function getEntities(array \$args = [])
    {
        // set the translator
        \$repo = \$this->getRepository();

        \$repo->setTranslator(\$this->translator);
        \$repo->setCurrentUser(\$this->userHelper->getUser());

        return \$repo->getEntities(\$args);
    }

    /**
     * Get a specific entity.
     *
     * @param string|int|mixed[]|null \$id
     */
    public function getEntity(\$id = null): ?object
    {
        if (null !== \$id) {
            \$repo = \$this->getRepository();
            if (method_exists(\$repo, \x27getEntity\x27)) {
                return \$repo->getEntity(\$id);
            }

            return \$repo->find((int) \$id);
        }

        return null;
    }

    /**
     * Encode an array to append to a URL.
     *
     * @return string
     */
    public function encodeArrayForUrl(\$array)
    {
        return ClickthroughHelper::encodeArrayForUrl((array) \$array);
    }

    /**
     * Decode a string appended to URL into an array.
     *
     * @param bool \$urlDecode
     *
     * @return mixed
     */
    public function decodeArrayFromUrl(\$string, \$urlDecode = true)
    {
        try {
            return ClickthroughHelper::decodeArrayFromUrl(\$string, \$urlDecode);
        } catch (InvalidDecodedStringException) {
            return [];
        }
    }

    /**
     * @param array \$routeParams
     * @param bool  \$absolute
     * @param array \$clickthrough
     *
     * @return string
     */
    public function buildUrl(\$route, \$routeParams = [], \$absolute = true, \$clickthrough = [])
    {
        \$referenceType = (\$absolute) ? UrlGeneratorInterface::ABSOLUTE_URL : UrlGeneratorInterface::ABSOLUTE_PATH;
        \$url           = \$this->router->generate(\$route, \$routeParams, \$referenceType);

        return \$url.((!empty(\$clickthrough)) ? \x27?ct=\x27.\$this->encodeArrayForUrl(\$clickthrough) : \x27\x27);
    }

    /**
     * Retrieve entity based on id/alias slugs.
     *
     * @param string \$slug
     *
     * @return object|bool
     */
    public function getEntityBySlugs(\$slug)
    {
        \$slugs    = explode(\x27/\x27, \$slug);
        \$idSlug   = \x27\x27;
        \$category = null;
        \$lang     = null;

        \$slugCount = count(\$slugs);
        \$locales   = Locales::getNames();

        switch (true) {
            case 3 === \$slugCount:
                [\$lang, \$category, \$idSlug] = \$slugs;

                break;

            case 2 === \$slugCount:
                [\$category, \$idSlug] = \$slugs;

                // Check if the first slug is actually a locale
                if (isset(\$locales[\$category])) {
                    \$lang     = \$category;
                    \$category = null;
                }

                break;

            case 1 === \$slugCount:
                \$idSlug = \$slugs[0];

                break;
        }

        // Check for uncategorized
        if (\$this->translator->trans(\x27mautic.core.url.uncategorized\x27) == \$category) {
            \$category = null;
        }

        if (\$lang && !isset(\$locales[\$lang])) {
            // Language doesn\x27t exist so return false

            return false;
        }

        \$entity = false;
        if (str_contains(\$idSlug, \x27:\x27)) {
            \$parts = explode(\x27:\x27, \$idSlug);
            if (2 == count(\$parts)) {
                \$entity = \$this->getEntity(\$parts[0]);
            }
        } else {
            \$entity = \$this->getRepository()->findOneBySlugs(\$idSlug, \$category, \$lang);
        }

        if (\$entity && \$lang) {
            // Set the slug used to fetch the entity
            \$entity->languageSlug = \$lang;
        }

        return \$entity;
    }

    /**
     * @param string      \$alias
     * @param string|null \$categoryAlias
     * @param string|null \$lang
     *
     * @return object|null
     */
    public function getEntityByAlias(\$alias, \$categoryAlias = null, \$lang = null)
    {
        return null;
    }

    /**
     * @phpstan-param class-string<T> \$class
     *
     * @return CommonRepository<T>
     */
    protected function getServiceRepository(string \$class)
    {
        return \$this->em->getRepository(\$class);
    }

    public function getEntitiesForGlobalSearch(GlobalSearchFilterDTO \$filterDTO): ?Paginator
    {
        \$filter = \$filterDTO->getFilters();

        if (!\$this->canViewOthersEntity()) {
            \$filter[\x27force\x27][] = [
                \x27column\x27 => \$this->getRepository()->getTableAlias().\x27.createdBy\x27,
                \x27expr\x27   => \x27eq\x27,
                \x27value\x27  => \$this->userHelper->getUser()->getId(),
            ];
        }

        return \$this->getRepository()->getEntitiesForGlobalSearch(\$filter);
    }

    public function canViewOwnEntity(): bool
    {
        if (\$this->security->isAdmin()) {
            return true;
        }

        \$isGranted      = false;
        \$permissionBase = \$this->getPermissionBase();
        if (\$this->security->checkPermissionExists(\"\$permissionBase:viewown\")) {
            \$isGranted = \$this->security->isGranted(\"\$permissionBase:viewown\");
        }

        return \$isGranted;
    }

    public function canViewOthersEntity(): bool
    {
        if (\$this->security->isAdmin()) {
            return true;
        }

        \$isGranted      = false;
        \$permissionBase = \$this->getPermissionBase();
        if (\$this->security->checkPermissionExists(\"\$permissionBase:viewother\")) {
            \$isGranted = \$this->security->isGranted([\"\$permissionBase:viewother\"]);
        }

        return \$isGranted;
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
        return "@bundles/CoreBundle/Model/AbstractCommonModel.php";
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
        return new Source("", "@bundles/CoreBundle/Model/AbstractCommonModel.php", "/var/www/html/mautic/app/bundles/CoreBundle/Model/AbstractCommonModel.php");
    }
}
