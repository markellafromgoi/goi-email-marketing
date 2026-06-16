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

/* @bundles/LeadBundle/Model/FieldModel.php */
class __TwigTemplate_c3e8972c5d236c0cb3b376ce5b466472 extends Template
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

namespace Mautic\\LeadBundle\\Model;

use Doctrine\\DBAL\\Exception\\DriverException;
use Doctrine\\DBAL\\Schema\\SchemaException;
use Doctrine\\ORM\\EntityManagerInterface;
use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Cache\\ResultCacheOptions;
use Mautic\\CoreBundle\\Doctrine\\Helper\\ColumnSchemaHelper;
use Mautic\\CoreBundle\\Event\\DependencyErrorEventInterface;
use Mautic\\CoreBundle\\Exception\\DeleteEntityDependencyException;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Entity\\LeadFieldRepository;
use Mautic\\LeadBundle\\Entity\\LeadRepository;
use Mautic\\LeadBundle\\Event\\LeadFieldEvent;
use Mautic\\LeadBundle\\Exception\\NoListenerException;
use Mautic\\LeadBundle\\Field\\CustomFieldColumn;
use Mautic\\LeadBundle\\Field\\Dispatcher\\FieldSaveDispatcher;
use Mautic\\LeadBundle\\Field\\Exception\\AbortColumnCreateException;
use Mautic\\LeadBundle\\Field\\Exception\\AbortColumnUpdateException;
use Mautic\\LeadBundle\\Field\\Exception\\CustomFieldLimitException;
use Mautic\\LeadBundle\\Field\\FieldList;
use Mautic\\LeadBundle\\Field\\LeadFieldDeleter;
use Mautic\\LeadBundle\\Field\\LeadFieldSaver;
use Mautic\\LeadBundle\\Form\\Type\\FieldType;
use Mautic\\LeadBundle\\Helper\\FormFieldHelper;
use Mautic\\LeadBundle\\LeadEvents;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends FormModel<LeadField>
 */
class FieldModel extends FormModel
{
    public static \$coreFields = [
        // Listed according to \$order for installation
        \x27title\x27 => [
            \x27type\x27       => \x27lookup\x27,
            \x27properties\x27 => [
                \x27list\x27 => [
                    \x27Mr\x27,
                    \x27Mrs\x27,
                    \x27Miss\x27,
                ],
            ],
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27firstname\x27 => [
            \x27fixed\x27    => true,
            \x27short\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27lastname\x27 => [
            \x27fixed\x27    => true,
            \x27short\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27company\x27 => [
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27position\x27 => [
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27email\x27 => [
            \x27type\x27     => \x27email\x27,
            \x27unique\x27   => true,
            \x27fixed\x27    => true,
            \x27short\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27mobile\x27 => [
            \x27type\x27     => \x27tel\x27,
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27phone\x27 => [
            \x27type\x27     => \x27tel\x27,
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27points\x27 => [
            \x27type\x27     => \x27number\x27,
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
            \x27default\x27  => 0,
        ],
        \x27fax\x27 => [
            \x27type\x27     => \x27tel\x27,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27address1\x27 => [
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27address2\x27 => [
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27city\x27 => [
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27state\x27 => [
            \x27type\x27     => \x27region\x27,
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27zipcode\x27 => [
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27country\x27 => [
            \x27type\x27     => \x27country\x27,
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27preferred_locale\x27 => [
            \x27type\x27     => \x27locale\x27,
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27timezone\x27 => [
            \x27type\x27     => \x27timezone\x27,
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27last_active\x27 => [
            \x27type\x27     => \x27datetime\x27,
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27attribution_date\x27 => [
            \x27type\x27     => \x27datetime\x27,
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27attribution\x27 => [
            \x27type\x27       => \x27number\x27,
            \x27properties\x27 => [\x27roundmode\x27 => 4, \x27scale\x27 => 2],
            \x27fixed\x27      => true,
            \x27listable\x27   => true,
            \x27object\x27     => \x27lead\x27,
        ],
        \x27website\x27 => [
            \x27type\x27     => \x27url\x27,
            \x27listable\x27 => true,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27facebook\x27 => [
            \x27listable\x27 => true,
            \x27group\x27    => \x27social\x27,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27foursquare\x27 => [
            \x27listable\x27 => true,
            \x27group\x27    => \x27social\x27,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27instagram\x27 => [
            \x27listable\x27 => true,
            \x27group\x27    => \x27social\x27,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27linkedin\x27 => [
            \x27listable\x27 => true,
            \x27group\x27    => \x27social\x27,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27skype\x27 => [
            \x27listable\x27 => true,
            \x27group\x27    => \x27social\x27,
            \x27object\x27   => \x27lead\x27,
        ],
        \x27twitter\x27 => [
            \x27listable\x27 => true,
            \x27group\x27    => \x27social\x27,
            \x27object\x27   => \x27lead\x27,
        ],
    ];

    public static \$coreCompanyFields = [
        // Listed according to \$order for installation
        \x27companyaddress1\x27 => [
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27company\x27,
        ],
        \x27companyaddress2\x27 => [
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27company\x27,
        ],
        \x27companyemail\x27 => [
            \x27type\x27     => \x27email\x27,
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27company\x27,
        ],
        \x27companyphone\x27 => [
            \x27type\x27     => \x27tel\x27,
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27company\x27,
        ],
        \x27companycity\x27 => [
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27company\x27,
        ],
        \x27companystate\x27 => [
            \x27type\x27     => \x27region\x27,
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27company\x27,
        ],
        \x27companyzipcode\x27 => [
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27company\x27,
        ],
        \x27companycountry\x27 => [
            \x27type\x27     => \x27country\x27,
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27company\x27,
        ],
        \x27companyname\x27 => [
            \x27fixed\x27    => true,
            \x27required\x27 => true,
            \x27listable\x27 => true,
            \x27unique\x27   => true,
            \x27object\x27   => \x27company\x27,
        ],
        \x27companywebsite\x27 => [
            \x27fixed\x27    => true,
            \x27type\x27     => \x27url\x27,
            \x27listable\x27 => true,
            \x27object\x27   => \x27company\x27,
        ],
        \x27companynumber_of_employees\x27 => [
            \x27type\x27       => \x27number\x27,
            \x27properties\x27 => [\x27roundmode\x27 => 4, \x27scale\x27 => 0],
            \x27group\x27      => \x27professional\x27,
            \x27listable\x27   => true,
            \x27object\x27     => \x27company\x27,
        ],
        \x27companyfax\x27 => [
            \x27type\x27     => \x27tel\x27,
            \x27listable\x27 => true,
            \x27group\x27    => \x27professional\x27,
            \x27object\x27   => \x27company\x27,
        ],
        \x27companyannual_revenue\x27 => [
            \x27type\x27       => \x27number\x27,
            \x27properties\x27 => [\x27roundmode\x27 => 4, \x27scale\x27 => 2],
            \x27listable\x27   => true,
            \x27group\x27      => \x27professional\x27,
            \x27object\x27     => \x27company\x27,
        ],
        \x27companyindustry\x27 => [
            \x27type\x27       => \x27select\x27,
            \x27group\x27      => \x27professional\x27,
            \x27properties\x27 => [
                \x27list\x27 => [
                    [
                        \x27label\x27 => \x27Aerospace & Defense\x27,
                        \x27value\x27 => \x27Aerospace & Defense\x27,
                    ],
                    [
                        \x27label\x27 => \x27Agriculture\x27,
                        \x27value\x27 => \x27Agriculture\x27,
                    ],
                    [
                        \x27label\x27 => \x27Apparel\x27,
                        \x27value\x27 => \x27Apparel\x27,
                    ],
                    [
                        \x27label\x27 => \x27Automotive & Assembly\x27,
                        \x27value\x27 => \x27Automotive & Assembly\x27,
                    ],
                    [
                        \x27label\x27 => \x27Banking\x27,
                        \x27value\x27 => \x27Banking\x27,
                    ],
                    [
                        \x27label\x27 => \x27Biotechnology\x27,
                        \x27value\x27 => \x27Biotechnology\x27,
                    ],
                    [
                        \x27label\x27 => \x27Chemicals\x27,
                        \x27value\x27 => \x27Chemicals\x27,
                    ],
                    [
                        \x27label\x27 => \x27Communications\x27,
                        \x27value\x27 => \x27Communications\x27,
                    ],
                    [
                        \x27label\x27 => \x27Construction\x27,
                        \x27value\x27 => \x27Construction\x27,
                    ],
                    [
                        \x27label\x27 => \x27Consumer Packaged Goods\x27,
                        \x27value\x27 => \x27Consumer Packaged Goods\x27,
                    ],
                    [
                        \x27label\x27 => \x27Education\x27,
                        \x27value\x27 => \x27Education\x27,
                    ],
                    [
                        \x27label\x27 => \x27Electronics\x27,
                        \x27value\x27 => \x27Electronics\x27,
                    ],
                    [
                        \x27label\x27 => \x27Energy\x27,
                        \x27value\x27 => \x27Energy\x27,
                    ],
                    [
                        \x27label\x27 => \x27Engineering\x27,
                        \x27value\x27 => \x27Engineering\x27,
                    ],
                    [
                        \x27label\x27 => \x27Entertainment\x27,
                        \x27value\x27 => \x27Entertainment\x27,
                    ],
                    [
                        \x27label\x27 => \x27Environmental\x27,
                        \x27value\x27 => \x27Environmental\x27,
                    ],
                    [
                        \x27label\x27 => \x27Finance\x27,
                        \x27value\x27 => \x27Finance\x27,
                    ],
                    [
                        \x27label\x27 => \x27Food & Beverage\x27,
                        \x27value\x27 => \x27Food & Beverage\x27,
                    ],
                    [
                        \x27label\x27 => \x27Government\x27,
                        \x27value\x27 => \x27Government\x27,
                    ],
                    [
                        \x27label\x27 => \x27Healthcare\x27,
                        \x27value\x27 => \x27Healthcare\x27,
                    ],
                    [
                        \x27label\x27 => \x27Hospitality\x27,
                        \x27value\x27 => \x27Hospitality\x27,
                    ],
                    [
                        \x27label\x27 => \x27Insurance\x27,
                        \x27value\x27 => \x27Insurance\x27,
                    ],
                    [
                        \x27label\x27 => \x27Machinery\x27,
                        \x27value\x27 => \x27Machinery\x27,
                    ],
                    [
                        \x27label\x27 => \x27Manufacturing\x27,
                        \x27value\x27 => \x27Manufacturing\x27,
                    ],
                    [
                        \x27label\x27 => \x27Media\x27,
                        \x27value\x27 => \x27Media\x27,
                    ],
                    [
                        \x27label\x27 => \x27Metals & Mining\x27,
                        \x27value\x27 => \x27Metals & Mining\x27,
                    ],
                    [
                        \x27label\x27 => \x27Not for Profit\x27,
                        \x27value\x27 => \x27Not for Profit\x27,
                    ],
                    [
                        \x27label\x27 => \x27Oil & Gas\x27,
                        \x27value\x27 => \x27Oil & Gas\x27,
                    ],
                    [
                        \x27label\x27 => \x27Packaging & Paper\x27,
                        \x27value\x27 => \x27Packaging & Paper\x27,
                    ],
                    [
                        \x27label\x27 => \x27Private Equity & Principal Investors\x27,
                        \x27value\x27 => \x27Private Equity & Principal Investors\x27,
                    ],
                    [
                        \x27label\x27 => \x27Recreation\x27,
                        \x27value\x27 => \x27Recreation\x27,
                    ],
                    [
                        \x27label\x27 => \x27Real Estate\x27,
                        \x27value\x27 => \x27Real Estate\x27,
                    ],
                    [
                        \x27label\x27 => \x27Retail\x27,
                        \x27value\x27 => \x27Retail\x27,
                    ],
                    [
                        \x27label\x27 => \x27Semiconductors\x27,
                        \x27value\x27 => \x27Semiconductors\x27,
                    ],
                    [
                        \x27label\x27 => \x27Shipping\x27,
                        \x27value\x27 => \x27Shipping\x27,
                    ],
                    [
                        \x27label\x27 => \x27Social Sector\x27,
                        \x27value\x27 => \x27Social Sector\x27,
                    ],
                    [
                        \x27label\x27 => \x27Technology\x27,
                        \x27value\x27 => \x27Technology\x27,
                    ],
                    [
                        \x27label\x27 => \x27Telecommunications\x27,
                        \x27value\x27 => \x27Telecommunications\x27,
                    ],
                    [
                        \x27label\x27 => \x27Transportation\x27,
                        \x27value\x27 => \x27Transportation\x27,
                    ],
                    [
                        \x27label\x27 => \x27Utilities\x27,
                        \x27value\x27 => \x27Utilities\x27,
                    ],
                    [
                        \x27label\x27 => \x27Other\x27,
                        \x27value\x27 => \x27Other\x27,
                    ],
                ],
            ],
            \x27fixed\x27    => true,
            \x27listable\x27 => true,
            \x27object\x27   => \x27company\x27,
        ],
        \x27companydescription\x27 => [
            \x27fixed\x27    => true,
            \x27group\x27    => \x27professional\x27,
            \x27listable\x27 => true,
            \x27object\x27   => \x27company\x27,
        ],
    ];

    public function __construct(
        private ColumnSchemaHelper \$columnSchemaHelper,
        private ListModel \$leadListModel,
        private CustomFieldColumn \$customFieldColumn,
        private FieldSaveDispatcher \$fieldSaveDispatcher,
        private LeadFieldRepository \$leadFieldRepository,
        private FieldList \$fieldList,
        private LeadFieldSaver \$leadFieldSaver,
        private LeadFieldDeleter \$leadFieldDeleter,
        EntityManagerInterface \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    public function getRepository(): LeadFieldRepository
    {
        return \$this->leadFieldRepository;
    }

    public function getPermissionBase(): string
    {
        return \x27lead:fields\x27;
    }

    /**
     * Get a specific entity or generate a new one if id is empty.
     */
    public function getEntity(\$id = null): ?LeadField
    {
        if (null === \$id) {
            return new LeadField();
        }

        return parent::getEntity(\$id);
    }

    /**
     * @return array
     */
    public function getLeadFields()
    {
        return \$this->getEntities([
            \x27filter\x27 => [
                \x27force\x27 => [
                    [
                        \x27column\x27 => \x27f.object\x27,
                        \x27expr\x27   => \x27like\x27,
                        \x27value\x27  => \x27lead\x27,
                    ],
                ],
            ],
        ]);
    }

    /**
     * @return LeadField[]
     */
    public function getLeadFieldCustomFields(): array
    {
        \$forceFilter = [
            [
                \x27column\x27 => \$this->getRepository()->getTableAlias().\x27.object\x27,
                \x27expr\x27   => \x27like\x27,
                \x27value\x27  => \x27lead\x27,
            ],
            [
                \x27column\x27 => \$this->getRepository()->getTableAlias().\x27.dateAdded\x27,
                \x27expr\x27   => \x27isNotNull\x27,
            ],
        ];

        return \$this->getEntities([
            \x27filter\x27 => [
                \x27force\x27 => \$forceFilter,
            ],
            \x27ignore_paginator\x27 => true,
        ]);
    }

    /**
     * @return mixed[]
     */
    public function getLeadFieldCustomFieldSchemaDetails(): array
    {
        \$fields  = \$this->getLeadFieldCustomFields();
        \$columns = \$this->columnSchemaHelper->setName(\x27leads\x27)->getColumns();

        \$schemaDetails = [];
        foreach (\$fields as \$value) {
            if (!empty(\$columns[\$value->getAlias()])) {
                \$schemaDetails[\$value->getAlias()] = \$columns[\$value->getAlias()];
            }
        }

        return \$schemaDetails;
    }

    /**
     * @return array
     */
    public function getCompanyFields()
    {
        return \$this->getEntities([
            \x27filter\x27 => [
                \x27force\x27 => [
                    [
                        \x27column\x27 => \x27f.object\x27,
                        \x27expr\x27   => \x27like\x27,
                        \x27value\x27  => \x27company\x27,
                    ],
                ],
            ],
        ]);
    }

    /**
     * @param LeadField \$entity
     * @param bool      \$unlock
     *
     * @throws AbortColumnCreateException
     * @throws AbortColumnUpdateException
     * @throws \\Doctrine\\DBAL\\Exception
     * @throws DriverException
     * @throws SchemaException
     * @throws \\Mautic\\CoreBundle\\Exception\\SchemaException
     */
    public function saveEntity(\$entity, \$unlock = true): void
    {
        if (!\$entity instanceof LeadField) {
            throw new MethodNotAllowedHttpException([\x27LeadEntity\x27]);
        }

        \$this->setTimestamps(\$entity, \$entity->isNew(), \$unlock);

        if (\x27time\x27 === \$entity->getType()) {
            // time does not work well with list filters
            \$entity->setIsListable(false);
        }

        if (\$entity->isNew()) {
            try {
                \$this->customFieldColumn->createLeadColumn(\$entity);
            } catch (CustomFieldLimitException \$e) {
                // Convert to original Exception not to cause BC
                throw new \\Doctrine\\DBAL\\Exception(\$this->translator->trans(\$e->getMessage()));
            }
        } else {
            \$this->leadFieldSaver->saveLeadFieldEntity(\$entity, false);
            \$this->customFieldColumn->updateLeadColumn(\$entity);
        }

        // Update order of the other fields.
        \$this->reorderFieldsByEntity(\$entity);
    }

    /**
     * Build schema for each entity.
     *
     * @param array \$entities
     * @param bool  \$unlock
     *
     * @throws AbortColumnCreateException
     * @throws \\Doctrine\\DBAL\\Exception
     * @throws DriverException
     * @throws SchemaException
     * @throws \\Mautic\\CoreBundle\\Exception\\SchemaException
     */
    public function saveEntities(\$entities, \$unlock = true): void
    {
        foreach (\$entities as \$entity) {
            \$this->saveEntity(\$entity, \$unlock);
        }
    }

    /**
     * @param LeadField \$entity
     *
     * @throws AbortColumnUpdateException
     * @throws \\Doctrine\\DBAL\\Exception
     * @throws DriverException
     * @throws SchemaException
     * @throws DeleteEntityDependencyException
     */
    public function deleteEntity(\$entity): void
    {
        if (!\$entity instanceof LeadField) {
            throw new MethodNotAllowedHttpException([\x27LeadEntity\x27]);
        }

        \$event = \$this->dispatchEvent(\x27pre_delete\x27, \$entity);

        if (\$event instanceof DependencyErrorEventInterface && \$event->getDependencyErrors()) {
            throw new DeleteEntityDependencyException(\$event->getDependencyErrors());
        }

        \$this->customFieldColumn->deleteLeadColumn(\$entity);
        \$this->leadFieldDeleter->deleteLeadFieldEntity(\$entity);
    }

    /**
     * Delete an array of entities.
     *
     * @param mixed[] \$ids
     *
     * @return mixed[]
     *
     * @throws \\Mautic\\CoreBundle\\Exception\\SchemaException
     */
    public function deleteEntities(\$ids): array
    {
        \$entities = parent::deleteEntities(\$ids);

        /** @var LeadField \$entity */
        foreach (\$entities as \$entity) {
            \$this->customFieldColumn->deleteLeadColumn(\$entity);
        }

        return \$entities;
    }

    /**
     * Is field used in segment filter?
     */
    public function isUsedField(LeadField \$field): bool
    {
        return \$this->leadListModel->isFieldUsed(\$field);
    }

    /**
     * Returns list of all segments that use \$field.
     *
     * @return Paginator
     */
    public function getFieldSegments(LeadField \$field)
    {
        return \$this->leadListModel->getFieldSegments(\$field);
    }

    /**
     * Filter used field ids.
     */
    public function filterUsedFieldIds(array \$ids): array
    {
        return array_filter(\$ids, fn (\$id): bool => false === \$this->isUsedField(\$this->getEntity(\$id)));
    }

    /**
     * Reorder fields based on passed entity position.
     */
    public function reorderFieldsByEntity(\$entity): void
    {
        if (!\$entity instanceof LeadField) {
            throw new MethodNotAllowedHttpException([\x27LeadEntity\x27]);
        }

        \$fields = \$this->getRepository()->findBy([], [\x27order\x27 => \x27ASC\x27]);
        \$count  = 1;
        \$order  = \$entity->getOrder();
        \$id     = \$entity->getId();
        \$hit    = false;
        foreach (\$fields as \$field) {
            if (\$id !== \$field->getId()) {
                if (\$order === \$field->getOrder()) {
                    if (\$hit) {
                        \$field->setOrder(\$count - 1);
                    } else {
                        \$field->setOrder(\$count + 1);
                    }
                } else {
                    \$field->setOrder(\$count);
                }
                \$this->em->persist(\$field);
            } else {
                \$hit = true;
            }
            ++\$count;
        }
        \$this->em->flush();
    }

    /**
     * Reorders fields by a list of field ids.
     *
     * @param int \$start Number to start the order by (used for paginated reordering)
     */
    public function reorderFieldsByList(array \$list, \$start = 1): void
    {
        \$fields = \$this->getRepository()->findBy([], [\x27order\x27 => \x27ASC\x27]);
        foreach (\$fields as \$field) {
            if (in_array(\$field->getId(), \$list)) {
                \$order = ((int) array_search(\$field->getId(), \$list) + \$start);
                \$field->setOrder(\$order);
                \$this->em->persist(\$field);
            }
        }
        \$this->em->flush();
    }

    /**
     * Get list of custom field values for autopopulate fields.
     *
     * @param string \$type
     * @param string \$filter
     * @param int    \$limit
     *
     * @return array
     */
    public function getLookupResults(\$type, \$filter = \x27\x27, \$limit = 10)
    {
        /** @var LeadRepository \$contactRepository */
        \$contactRepository = \$this->em->getRepository(Lead::class);

        return \$contactRepository->getValueList(\$type, \$filter, \$limit);
    }

    /**
     * @param array \$options
     *
     * @throws MethodNotAllowedHttpException
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): FormInterface
    {
        if (!\$entity instanceof LeadField) {
            throw new MethodNotAllowedHttpException([\x27LeadField\x27]);
        }

        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(FieldType::class, \$entity, \$options);
    }

    /**
     * @return string|true
     */
    public function setFieldProperties(LeadField \$entity, array \$properties)
    {
        if (!empty(\$properties) && is_array(\$properties)) {
            \$properties = InputHelper::clean(\$properties);
        } else {
            \$properties = [];
        }

        // validate properties
        \$type   = \$entity->getType();

        // Trim select field option values BEFORE validation + save
        if ((\x27select\x27 === \$type || \x27multiselect\x27 === \$type)
            && isset(\$properties[\x27list\x27]) && is_array(\$properties[\x27list\x27])
        ) {
            foreach (\$properties[\x27list\x27] as &\$item) {
                if (isset(\$item[\x27label\x27])) {
                    \$item[\x27label\x27] = trim(\$item[\x27label\x27]);
                }
                if (isset(\$item[\x27value\x27])) {
                    \$item[\x27value\x27] = trim(\$item[\x27value\x27]);
                }
            }
        }

        \$result = FormFieldHelper::validateProperties(\$type, \$properties);
        if (\$result[0]) {
            \$entity->setProperties(\$properties);

            return true;
        }

        return \$result[1];
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        switch (\$action) {
            case \x27pre_save\x27:
                \$action = LeadEvents::FIELD_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$action = LeadEvents::FIELD_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$action = LeadEvents::FIELD_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$action = LeadEvents::FIELD_POST_DELETE;
                break;
        }

        if (!\$entity instanceof LeadField) {
            throw new MethodNotAllowedHttpException([\x27LeadField\x27]);
        }

        if (null !== \$event && !\$event instanceof LeadFieldEvent) {
            throw new \\RuntimeException(\x27Event should be LeadFieldEvent|null.\x27);
        }

        try {
            return \$this->fieldSaveDispatcher->dispatchEvent(\$action, \$entity, \$isNew, \$event);
        } catch (NoListenerException) {
            return \$event;
        }
    }

    /**
     * @deprecated Use FieldList::getFieldList method instead
     *
     * @param bool|true \$byGroup
     * @param bool|true \$alphabetical
     * @param array     \$filters
     *
     * @return mixed[]
     */
    public function getFieldList(\$byGroup = true, \$alphabetical = true, \$filters = [\x27isPublished\x27 => true, \x27object\x27 => \x27lead\x27]): array
    {
        return \$this->fieldList->getFieldList(\$byGroup, \$alphabetical, \$filters);
    }

    /**
     * @param string \$object
     *
     * @return array
     */
    public function getPublishedFieldArrays(\$object = \x27lead\x27)
    {
        return \$this->getEntities(
            [
                \x27filter\x27 => [
                    \x27force\x27 => [
                        [
                            \x27column\x27 => \x27f.isPublished\x27,
                            \x27expr\x27   => \x27eq\x27,
                            \x27value\x27  => true,
                        ],
                        [
                            \x27column\x27 => \x27f.object\x27,
                            \x27expr\x27   => \x27eq\x27,
                            \x27value\x27  => \$object,
                        ],
                    ],
                ],
                \x27hydration_mode\x27 => \x27HYDRATE_ARRAY\x27,
                \x27result_cache\x27   => new ResultCacheOptions(LeadField::CACHE_NAMESPACE),
            ]
        );
    }

    /**
     * @param string \$object
     */
    public function getFieldListWithProperties(\$object = \x27lead\x27): array
    {
        return \$this->getFieldsProperties([\x27object\x27 => \$object]);
    }

    /**
     * @param mixed[] \$filters
     *
     * @return mixed[]
     */
    public function getFieldsProperties(array \$filters = []): array
    {
        \$forceFilters = [];

        foreach (\$filters as \$col => \$val) {
            \$forceFilters[] = [
                \x27column\x27 => \"f.{\$col}\",
                \x27expr\x27   => is_array(\$val) ? \x27in\x27 : \x27eq\x27,
                \x27value\x27  => \$val,
            ];
        }

        \$contactFields = \$this->getEntities(
            [
                \x27filter\x27 => [
                    \x27force\x27 => \$forceFilters,
                ],
                \x27ignore_paginator\x27 => true,
                \x27hydration_mode\x27   => \x27hydrate_array\x27,
            ]
        );

        \$fields = [];
        foreach (\$contactFields as \$contactField) {
            \$fields[\$contactField[\x27alias\x27]] = [
                \x27label\x27        => \$contactField[\x27label\x27],
                \x27alias\x27        => \$contactField[\x27alias\x27],
                \x27type\x27         => \$contactField[\x27type\x27],
                \x27group\x27        => \$contactField[\x27group\x27],
                \x27object\x27       => \$contactField[\x27object\x27],
                \x27group_label\x27  => \$this->translator->trans(\x27mautic.lead.field.group.\x27.\$contactField[\x27group\x27]),
                \x27defaultValue\x27 => \$contactField[\x27defaultValue\x27],
                \x27properties\x27   => \$contactField[\x27properties\x27],
                \x27isPublished\x27  => \$contactField[\x27isPublished\x27],
            ];
        }

        return \$fields;
    }

    /**
     * Get the fields for a specific group.
     *
     * @param array \$filters
     */
    public function getGroupFields(\$group, \$filters = [\x27isPublished\x27 => true]): array
    {
        \$forceFilters = [
            [
                \x27column\x27 => \x27f.group\x27,
                \x27expr\x27   => \x27eq\x27,
                \x27value\x27  => \$group,
            ],
        ];
        foreach (\$filters as \$col => \$val) {
            \$forceFilters[] = [
                \x27column\x27 => \"f.{\$col}\",
                \x27expr\x27   => \x27eq\x27,
                \x27value\x27  => \$val,
            ];
        }
        // Get a list of custom form fields
        \$fields = \$this->getEntities([
            \x27filter\x27 => [
                \x27force\x27 => \$forceFilters,
            ],
            \x27orderBy\x27    => \x27f.order\x27,
            \x27orderByDir\x27 => \x27asc\x27,
        ]);

        \$leadFields = [];

        foreach (\$fields as \$f) {
            \$leadFields[\$f->getAlias()] = \$f->getLabel();
        }

        return \$leadFields;
    }

    public function getEntityByAlias(\$alias, \$categoryAlias = null, \$lang = null)
    {
        return \$this->getRepository()->findOneByAlias(\$alias);
    }

    /**
     * Get the owner and stage fields.
     *
     * @return array<string, mixed>
     */
    public function getSpecialLeadFields(): array
    {
        return [
            \x27ownerbyemail\x27 => [
                \x27label\x27        => \$this->translator->trans(\x27mautic.lead.field.ownerbyemail\x27),
                \x27alias\x27        => \x27ownerbyemail\x27,
                \x27type\x27         => \x27email\x27,
                \x27group\x27        => \x27core\x27,
                \x27group_label\x27  => \$this->translator->trans(\x27mautic.lead.field.group.core\x27),
                \x27defaultValue\x27 => null,
                \x27properties\x27   => [],
                \x27isPublished\x27  => true,
            ],
            \x27ownerbyid\x27 => [
                \x27label\x27        => \$this->translator->trans(\x27mautic.lead.field.ownerbyid\x27),
                \x27alias\x27        => \x27ownerbyid\x27,
                \x27type\x27         => \x27text\x27,
                \x27group\x27        => \x27core\x27,
                \x27group_label\x27  => \$this->translator->trans(\x27mautic.lead.field.group.core\x27),
                \x27defaultValue\x27 => null,
                \x27properties\x27   => [],
                \x27isPublished\x27  => true,
            ],
            \x27stagebyname\x27 => [
                \x27label\x27        => \$this->translator->trans(\x27mautic.lead.field.stagebyname\x27),
                \x27alias\x27        => \x27stagebyname\x27,
                \x27type\x27         => \x27text\x27,
                \x27group\x27        => \x27core\x27,
                \x27group_label\x27  => \$this->translator->trans(\x27mautic.lead.field.group.core\x27),
                \x27defaultValue\x27 => null,
                \x27properties\x27   => [],
                \x27isPublished\x27  => true,
            ],
        ];
    }

    public function generateUniqueFieldAlias(string \$alias): string
    {
        \$originalAlias = \$alias;
        \$i             = 1;

        while (\$this->getRepository()->findOneByAlias(\$alias)) {
            \$alias = \$originalAlias.\x27_\x27.\$i;
            ++\$i;
        }

        return \$alias;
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
        return "@bundles/LeadBundle/Model/FieldModel.php";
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
        return new Source("", "@bundles/LeadBundle/Model/FieldModel.php", "/var/www/html/mautic/app/bundles/LeadBundle/Model/FieldModel.php");
    }
}
