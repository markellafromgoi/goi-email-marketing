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

/* @bundles/CoreBundle/Model/FormModel.php */
class __TwigTemplate_524ef750136054b8e81787718ede2090 extends Template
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

use Doctrine\\ORM\\UnitOfWork;
use Mautic\\CoreBundle\\Entity\\SkipModifiedInterface;
use Mautic\\CoreBundle\\Event\\DependencyErrorEventInterface;
use Mautic\\CoreBundle\\Exception\\DeleteEntitiesDependencyException;
use Mautic\\CoreBundle\\Exception\\DeleteEntityDependencyException;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\UserBundle\\Entity\\User;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @template T of object
 *
 * @extends AbstractCommonModel<T>
 */
class FormModel extends AbstractCommonModel
{
    /**
     * Lock an entity to prevent multiple people from editing.
     *
     * @param object \$entity
     */
    public function lockEntity(\$entity): void
    {
        // lock the row if applicable
        if (method_exists(\$entity, \x27setCheckedOut\x27) && method_exists(\$entity, \x27getId\x27) && \$entity->getId()) {
            if (\$this->userHelper->getUser()->getId()) {
                \$entity->setCheckedOut(new \\DateTime());
                \$entity->setCheckedOutBy(\$this->userHelper->getUser());
                \$this->em->persist(\$entity);
                \$this->em->flush();
            }
        }
    }

    /**
     * Check to see if the entity is locked.
     *
     * @param object \$entity
     */
    public function isLocked(\$entity): bool
    {
        if (method_exists(\$entity, \x27getCheckedOut\x27)) {
            \$checkedOut = \$entity->getCheckedOut();
            if (!empty(\$checkedOut) && \$checkedOut instanceof \\DateTime) {
                \$checkedOutBy     = \$entity->getCheckedOutBy();
                \$maxLockTime      = \$this->coreParametersHelper->get(\x27max_entity_lock_time\x27, 0);
                \$lockValidityDate = false;

                if (0 != \$maxLockTime && is_numeric(\$maxLockTime)) {
                    \$lockValidityDate = clone \$checkedOut;
                    \$lockValidityDate->add(new \\DateInterval(\x27PT\x27.\$maxLockTime.\x27S\x27));
                }

                // is lock expired ?
                if (false !== \$lockValidityDate && (new \\DateTime()) > \$lockValidityDate) {
                    return false;
                }

                // is it checked out by the current user?
                if (!empty(\$checkedOutBy) && (\$checkedOutBy !== \$this->userHelper->getUser()->getId())) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Unlock an entity that prevents multiple people from editing.
     *
     * @param object \$entity
     * @param        \$extra  Can be used by model to determine what to unlock
     */
    public function unlockEntity(\$entity, \$extra = null): void
    {
        // unlock the row if applicable
        if (method_exists(\$entity, \x27setCheckedOut\x27) && method_exists(\$entity, \x27getId\x27) && \$entity->getId()) {
            // flush any potential changes
            \$this->em->refresh(\$entity);

            \$entity->setCheckedOut(null);
            \$entity->setCheckedOutBy(null);

            \$this->em->persist(\$entity);
            \$this->em->flush();
        }
    }

    /**
     * Create/edit entity.
     *
     * @param object \$entity
     * @param bool   \$unlock
     *
     * @phpstan-param T \$entity
     */
    public function saveEntity(\$entity, \$unlock = true): void
    {
        \$isNew = \$this->isNewEntity(\$entity);

        // set some defaults
        \$this->setTimestamps(\$entity, \$isNew, \$unlock);

        \$event = \$this->dispatchEvent(\x27pre_save\x27, \$entity, \$isNew);
        \$this->getRepository()->saveEntity(\$entity);
        \$this->dispatchEvent(\x27post_save\x27, \$entity, \$isNew, \$event);
    }

    /**
     * Create/edit entity then detach to preserve RAM.
     *
     * @param bool \$unlock
     */
    public function saveAndDetachEntity(\$entity, \$unlock = true): void
    {
        \$this->saveEntity(\$entity, \$unlock);

        \$this->em->detach(\$entity);
    }

    /**
     * Save an array of entities.
     *
     * @param iterable<T> \$entities
     * @param bool        \$unlock
     */
    public function saveEntities(\$entities, \$unlock = true): void
    {
        // iterate over the results so the events are dispatched on each delete
        \$batchSize             = 20;
        \$entitiesPreSaveParams = [];
        foreach (\$entities as &\$entity) {
            \$isNew = \$this->isNewEntity(\$entity);

            // set some defaults
            \$this->setTimestamps(\$entity, \$isNew, \$unlock);

            // Pre save single dispatcher
            \$preEvent                = \$this->dispatchEventFromBatch(\x27pre_save\x27, \$entity, \$isNew);
            \$entitiesPreSaveParams[] = [\x27entity\x27 => \$entity, \x27isNew\x27 => \$isNew, \x27event\x27 => \$preEvent];
        }

        // Pre save batch dispatcher
        \$preBatchEvent = \$this->dispatchBatchEvent(\x27pre_batch_save\x27, \$entitiesPreSaveParams);

        // Saving in batches
        \$loops = 0;
        foreach (\$entitiesPreSaveParams as \$entityPreSaveParams) {
            \$this->getRepository()->saveEntity(\$entityPreSaveParams[\x27entity\x27], false);
            if (0 === ++\$loops % \$batchSize) {
                \$this->em->flush();
            }
        }
        if (0 !== \$loops % \$batchSize) {
            \$this->em->flush();
        }

        // Dispatch after flush
        \$entitiesPostSaveParams = [];
        foreach (\$entitiesPreSaveParams as &\$entityParams) {
            // Post save single dispatcher after flush
            \$postEvent                = \$this->dispatchEventFromBatch(\x27post_save\x27, \$entityParams[\x27entity\x27], \$entityParams[\x27isNew\x27], \$entityParams[\x27event\x27]);
            \$entitiesPostSaveParams[] = [\x27entity\x27 => \$entityParams[\x27entity\x27], \x27isNew\x27 => \$entityParams[\x27isNew\x27], \x27event\x27 => \$postEvent];
        }

        // Post save batch dispatcher
        \$this->dispatchBatchEvent(\x27post_batch_save\x27, \$entitiesPostSaveParams, \$preBatchEvent);
    }

    /**
     * Determines if an entity is new or not.
     *
     * @param mixed \$entity
     *
     * @return bool
     */
    public function isNewEntity(\$entity)
    {
        if (method_exists(\$entity, \x27isNew\x27)) {
            return \$entity->isNew();
        }

        if (method_exists(\$entity, \x27getId\x27)) {
            return !\$entity->getId();
        }

        return UnitOfWork::STATE_NEW === \$this->em->getUnitOfWork()->getEntityState(\$entity);
    }

    /**
     * Toggles entity publish status.
     *
     * @param object \$entity
     *
     * @return bool Force browser refresh
     */
    public function togglePublishStatus(\$entity): bool
    {
        if (method_exists(\$entity, \x27setIsPublished\x27)) {
            \$status = \$entity->getPublishStatus();

            switch (\$status) {
                case \x27unpublished\x27:
                    \$entity->setIsPublished(true);
                    break;
                case \x27expired\x27:
                case \x27pending\x27:
                case \x27published\x27:
                    \$this->dispatchEvent(\x27pre_unpublish\x27, \$entity);
                    \$entity->setIsPublished(false);
                    break;
            }

            // set timestamp changes
            \$this->setTimestamps(\$entity, false, false);
        } elseif (method_exists(\$entity, \x27setIsEnabled\x27)) {
            \$entity->setIsEnabled(!\$entity->getIsEnabled());
        }

        // hit up event listeners
        \$event = \$this->dispatchEvent(\x27pre_save\x27, \$entity);
        \$this->getRepository()->saveEntity(\$entity);
        \$this->dispatchEvent(\x27post_save\x27, \$entity, false, \$event);

        return false;
    }

    /**
     * Set timestamps and user ids.
     *
     * @param object \$entity
     * @param bool   \$isNew
     * @param bool   \$unlock
     */
    public function setTimestamps(&\$entity, \$isNew, \$unlock = true): void
    {
        // unlock the row if applicable
        if (\$unlock && method_exists(\$entity, \x27setCheckedOut\x27)) {
            \$entity->setCheckedOut(null);
            \$entity->setCheckedOutBy(null);
        }

        if (\$isNew) {
            if (method_exists(\$entity, \x27setDateAdded\x27) && !\$entity->getDateAdded()) {
                \$entity->setDateAdded(new \\DateTime());
            }

            if ((\$user = \$this->userHelper->getUser()) instanceof User) {
                if (method_exists(\$entity, \x27setCreatedBy\x27) && !\$entity->getCreatedBy()) {
                    \$entity->setCreatedBy(\$user);
                } elseif (method_exists(\$entity, \x27setCreatedByUser\x27) && !\$entity->getCreatedByUser()) {
                    \$entity->setCreatedByUser(\$user->getName());
                }
            }

            \$this->setModifiedData(\$entity);

            return;
        }

        if (\$entity instanceof SkipModifiedInterface && \$entity->shouldSkipSettingModifiedProperties()) {
            return;
        }

        if (method_exists(\$entity, \x27getChanges\x27) ? !empty(\$entity->getChanges()) : true) {
            \$this->setModifiedData(\$entity);
        }
    }

    private function setModifiedData(object \$entity): void
    {
        if (method_exists(\$entity, \x27setDateModified\x27) && method_exists(\$entity, \x27getDateModified\x27) && !\$entity->getDateModified()) {
            \$entity->setDateModified(
                defined(\x27MAUTIC_DATE_MODIFIED_OVERRIDE\x27) ? \\DateTime::createFromFormat(\x27U\x27, MAUTIC_DATE_MODIFIED_OVERRIDE) : new \\DateTime()
            );
        }

        if ((\$user = \$this->userHelper->getUser()) instanceof User) {
            if (method_exists(\$entity, \x27setModifiedBy\x27)) {
                \$entity->setModifiedBy(\$user);
            } elseif (method_exists(\$entity, \x27setModifiedByUser\x27)) {
                \$entity->setModifiedByUser(\$user->getName());
            }
        }
    }

    /**
     * Delete an entity.
     *
     * @param object \$entity
     */
    public function deleteEntity(\$entity): void
    {
        // take note of ID before doctrine wipes it out
        \$id    = \$entity->getId();
        \$event = \$this->dispatchEvent(\x27pre_delete\x27, \$entity);

        if (\$event instanceof DependencyErrorEventInterface && \$event->getDependencyErrors()) {
            throw new DeleteEntityDependencyException(\$event->getDependencyErrors());
        }

        \$this->getRepository()->deleteEntity(\$entity);

        // set the id for use in events
        \$entity->deletedId = \$id;
        \$this->dispatchEvent(\x27post_delete\x27, \$entity, false, \$event);
    }

    /**
     * Delete an array of entities.
     *
     * @param mixed[] \$ids
     *
     * @return mixed[]
     */
    public function deleteEntities(\$ids): array
    {
        \$deleted        = [];
        \$unableToDelete = [];

        // iterate over the results so the events are dispatched on each delete
        \$batchSize = 20;
        foreach (\$ids as \$k => \$id) {
            \$entity        = \$this->getEntity(\$id);
            if (null !== \$entity) {
                \$event = \$this->dispatchEvent(\x27pre_delete\x27, \$entity);

                if (\$event instanceof DependencyErrorEventInterface && \$event->getDependencyErrors()) {
                    \$unableToDelete[\$id] = \$entity;
                    continue;
                }

                \$this->getRepository()->deleteEntity(\$entity, false);
                \$deleted[\$id] = \$entity;
                // set the id for use in events
                \$entity->deletedId = \$id;
                \$this->dispatchEvent(\x27post_delete\x27, \$entity, false, \$event);
            }
            if (0 === ((\$k + 1) % \$batchSize)) {
                \$this->em->flush();
            }
        }
        \$this->em->flush();

        if (\$unableToDelete) {
            throw new DeleteEntitiesDependencyException(\$deleted, \$unableToDelete);
        }

        // retrieving the entities while here so may as well return them so they can be used if needed
        return \$deleted;
    }

    /**
     * Creates the appropriate form per the model.
     *
     * @param object      \$entity
     * @param string|null \$action
     * @param array       \$options
     *
     * @return FormInterface<mixed>
     *
     * @throws NotFoundHttpException
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): FormInterface
    {
        throw new NotFoundHttpException(\x27Object does not support edits.\x27);
    }

    /**
     * Dispatches events for child classes.
     *
     * @param string \$action
     * @param object \$entity
     * @param bool   \$isNew
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        // ...

        return \$event;
    }

    /**
     * Dispatches events for child classes.
     */
    protected function dispatchEventFromBatch(string \$action, object &\$entity, bool \$isNew = false, ?Event \$event = null): ?Event
    {
        return \$this->dispatchEvent(\$action, \$entity, \$isNew, \$event);
    }

    /**
     * Dispatches batch events for child classes.
     *
     * @param mixed[] \$entitiesBatchParams
     */
    protected function dispatchBatchEvent(string \$action, array &\$entitiesBatchParams, ?Event \$event = null): ?Event
    {
        return \$event;
    }

    /**
     * Set default subject for user contact form.
     *
     * @param string \$subject
     * @param object \$entity
     */
    public function getUserContactSubject(\$subject, \$entity): string
    {
        \$msg = match (\$subject) {
            \x27locked\x27 => \x27mautic.user.user.contact.locked\x27,
            default  => \x27mautic.user.user.contact.regarding\x27,
        };

        \$nameGetter = \$this->getNameGetter();

        return \$this->translator->trans(\$msg, [
            \x27%entityName%\x27 => \$entity->\$nameGetter(),
            \x27%entityId%\x27   => \$entity->getId(),
        ]);
    }

    /**
     * Returns the function used to name the entity.
     */
    public function getNameGetter(): string
    {
        return \x27getName\x27;
    }

    /**
     * Cleans a string to be used as an alias. The returned string will be alphanumeric or underscore, less than 25 characters
     * and if it is a reserved SQL keyword, it will be prefixed with f_.
     *
     * @param string   \$prefix            Used when the alias is a reserved keyword by the database platform
     * @param int      \$maxLength         Maximum number of characters used; 0 to disable
     * @param string   \$spaceCharacter    Character to replace spaces with
     * @param string[] \$allowedCharacters Allowed characters in alias
     *
     * @throws \\Doctrine\\DBAL\\Exception
     */
    public function cleanAlias(
        string \$alias,
        string \$prefix = \x27\x27,
        int \$maxLength = 0,
        string \$spaceCharacter = \x27_\x27,
        array \$allowedCharacters = [],
    ): string {
        // Transliterate to latin characters
        \$alias = InputHelper::transliterate(trim(\$alias));

        // Some labels are quite long if a question so cut this short
        \$alias = strtolower(InputHelper::alphanum(\$alias, false, \$spaceCharacter, \$allowedCharacters));

        // Ensure we have something
        if (empty(\$alias)) {
            \$alias = substr(str_shuffle(\x27abcdefghijklmnopqrstuvwxyz\x27), 0, 5);
        }

        // Trim if applicable
        if (\$maxLength) {
            \$alias = substr(\$alias, 0, \$maxLength);
        }

        if (str_ends_with(\$alias, \x27_\x27)) {
            \$alias = substr(\$alias, 0, -1);
        }

        // Check that alias is SQL safe since it will be used for the column name
        \$databasePlatform = \$this->em->getConnection()->getDatabasePlatform();
        \$reservedWords    = \$databasePlatform->getReservedKeywordsList();

        if (\$reservedWords->isKeyword(\$alias) || is_numeric(\$alias)) {
            \$alias = \$prefix.\$alias;
        }

        return \$alias;
    }

    /**
     * Catch the exception in production and log the error.
     * Throw the exception in the dev mode only.
     */
    protected function flushAndCatch()
    {
        try {
            \$this->em->flush();
        } catch (\\Exception \$ex) {
            if (MAUTIC_ENV === \x27dev\x27) {
                throw \$ex;
            }

            \$this->logger->error(
                \$ex->getMessage(),
                [\x27exception\x27 => \$ex]
            );
        }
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
        return "@bundles/CoreBundle/Model/FormModel.php";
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
        return new Source("", "@bundles/CoreBundle/Model/FormModel.php", "/var/www/html/mautic/app/bundles/CoreBundle/Model/FormModel.php");
    }
}
