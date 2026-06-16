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

/* @bundles/LeadBundle/Model/ContactExportSchedulerModel.php */
class __TwigTemplate_e99c531a55bc0a1e0fc4dd71ebbb0740 extends Template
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

namespace Mautic\\LeadBundle\\Model;

use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\ExportHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\AbstractCommonModel;
use Mautic\\CoreBundle\\Model\\IteratorExportDataModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\EmailBundle\\Helper\\MailHelper;
use Mautic\\LeadBundle\\Entity\\ContactExportScheduler;
use Mautic\\LeadBundle\\Entity\\ContactExportSchedulerRepository;
use Mautic\\UserBundle\\Entity\\User;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\BinaryFileResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpKernel\\Exception\\BadRequestHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;

/**
 * @extends AbstractCommonModel<ContactExportScheduler>
 */
class ContactExportSchedulerModel extends AbstractCommonModel
{
    private const EXPORT_FILE_NAME_DATE_FORMAT = \x27Y_m_d_H_i_s\x27;

    public function __construct(
        private RequestStack \$requestStack,
        private LeadModel \$leadModel,
        private ExportHelper \$exportHelper,
        private MailHelper \$mailHelper,
        EntityManager \$em,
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

    public function getRepository(): ContactExportSchedulerRepository
    {
        /** @var ContactExportSchedulerRepository \$repo */
        \$repo = \$this->em->getRepository(ContactExportScheduler::class);

        return \$repo;
    }

    /**
     * @param array<mixed> \$permissions
     *
     * @return array<string, mixed>
     */
    public function prepareData(array \$permissions): array
    {
        \$search     = \$this->requestStack->getSession()->get(\x27mautic.lead.filter\x27, \x27\x27);
        \$orderBy    = \$this->requestStack->getSession()->get(\x27mautic.lead.orderby\x27, \x27l.last_active\x27);
        \$orderByDir = \$this->requestStack->getSession()->get(\x27mautic.lead.orderbydir\x27, \x27DESC\x27);
        \$indexMode  = \$this->requestStack->getSession()->get(\x27mautic.lead.indexmode\x27, \x27list\x27);

        \$anonymous = \$this->translator->trans(\x27mautic.lead.lead.searchcommand.isanonymous\x27);

        /** @var Request \$request */
        \$request = \$this->getRequest();

        \$ids      = \$request->get(\x27ids\x27);
        \$fileType = \$request->get(\x27filetype\x27, \x27csv\x27);

        \$filter = [\x27string\x27 => \$search, \x27force\x27 => []];

        if (!empty(\$ids)) {
            \$filter[\x27force\x27] = [
                [
                    \x27column\x27 => \x27l.id\x27,
                    \x27expr\x27   => \x27in\x27,
                    \x27value\x27  => json_decode(\$ids, true, 512, JSON_THROW_ON_ERROR),
                ],
            ];
        } else {
            if (\x27list\x27 !== \$indexMode || (!str_contains(\$search, \$anonymous))) {
                // Remove anonymous leads unless requested to prevent clutter.
                \$filter[\x27force\x27] = [
                    [
                        \x27column\x27 => \x27l.dateIdentified\x27,
                        \x27expr\x27   => \x27isNotNull\x27,
                    ],
                ];
            }

            if (!\$permissions[\x27lead:leads:viewother\x27]) {
                // Show only owner\x27s contacts.
                \$filter[\x27force\x27] = [
                    [
                        \x27column\x27 => \x27l.owner\x27,
                        \x27expr\x27   => \x27eq\x27,
                    ],
                ];
            }
        }

        return [
            \x27start\x27          => 0,
            \x27limit\x27          => \$this->coreParametersHelper->get(\x27contact_export_batch_size\x27, 1000),
            \x27filter\x27         => \$filter,
            \x27orderBy\x27        => \$orderBy,
            \x27orderByDir\x27     => \$orderByDir,
            \x27withTotalCount\x27 => true,
            \x27fileType\x27       => \$fileType,
        ];
    }

    /**
     * @param array<mixed> \$data
     */
    public function saveEntity(array \$data): ContactExportScheduler
    {
        \$contactExportScheduler = new ContactExportScheduler();
        \$contactExportScheduler
            ->setUser(\$this->userHelper->getUser())
            ->setScheduledDateTime(new \\DateTimeImmutable())
            ->setData(\$data);

        \$this->em->persist(\$contactExportScheduler);
        \$this->em->flush();

        return \$contactExportScheduler;
    }

    public function processAndGetExportFilePath(ContactExportScheduler \$contactExportScheduler): string
    {
        \$data            = \$contactExportScheduler->getData();
        \$fileType        = \$data[\x27fileType\x27];
        \$resultsCallback = fn (\$contact) => \$contact->getProfileFields();
        \$iterator        = new IteratorExportDataModel(
            \$this->leadModel,
            \$contactExportScheduler->getData(),
            \$resultsCallback,
            true
        );
        /** @var \\DateTimeImmutable \$scheduledDateTime */
        \$scheduledDateTime = \$contactExportScheduler->getScheduledDateTime();
        \$fileName          = \x27contacts_export_\x27.\$scheduledDateTime->format(self::EXPORT_FILE_NAME_DATE_FORMAT);

        return \$this->exportResultsAs(\$iterator, \$fileType, \$fileName);
    }

    public function getEmailMessageWithLink(string \$filePath): string
    {
        \$link = \$this->router->generate(
            \x27mautic_contact_export_download\x27,
            [\x27fileName\x27 => basename(\$filePath)],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        return \$this->translator->trans(
            \x27mautic.lead.export.email\x27,
            [\x27%link%\x27 => \$link, \x27%label%\x27 => basename(\$filePath)]
        );
    }

    public function sendEmail(ContactExportScheduler \$contactExportScheduler, string \$filePath): void
    {
        /** @var User \$user */
        \$user    = \$contactExportScheduler->getUser();
        \$message = \$this->getEmailMessageWithLink(\$filePath);

        \$this->mailHelper->setTo([\$user->getEmail() => \$user->getName()]);
        \$this->mailHelper->setSubject(
            \$this->translator->trans(\x27mautic.lead.export.email_subject\x27, [\x27%file_name%\x27 => basename(\$filePath)])
        );
        \$this->mailHelper->setBody(\$message);
        \$this->mailHelper->parsePlainText(\$message);
        \$this->mailHelper->send(true);
    }

    public function deleteEntity(ContactExportScheduler \$contactExportScheduler): void
    {
        \$this->em->remove(\$contactExportScheduler);
        \$this->em->flush();
    }

    public function getExportFileToDownload(string \$fileName): BinaryFileResponse
    {
        \$filePath    = \$this->coreParametersHelper->get(\x27contact_export_dir\x27).\x27/\x27.\$fileName;
        \$contentType = \$this->getContactExportFileContentType(\$fileName);

        return new BinaryFileResponse(
            \$filePath,
            Response::HTTP_OK,
            [
                \x27Content-Type\x27        => \$contentType,
                \x27Content-Disposition\x27 => \x27attachment; filename=\"\x27.\$fileName.\x27\"\x27,
                \x27Expires\x27             => 0,
                \x27Cache-Control\x27       => \x27must-revalidate\x27,
                \x27Pragma\x27              => \x27public\x27,
            ]
        );
    }

    private function getRequest(): ?Request
    {
        return \$this->requestStack->getCurrentRequest();
    }

    private function exportResultsAs(IteratorExportDataModel \$iterator, string \$fileType, string \$fileName): string
    {
        if (!in_array(\$fileType, \$this->exportHelper->getSupportedExportTypes(), true)) {
            throw new BadRequestHttpException(\$this->translator->trans(\x27mautic.error.invalid.export.type\x27, [\x27%type%\x27 => \$fileType]));
        }

        \$csvFilePath = \$this->exportHelper
            ->exportDataIntoFile(\$iterator, \$fileType, strtolower(\$fileName.\x27.\x27.\$fileType));

        return \$this->exportHelper->zipFile(\$csvFilePath, \x27contacts_export.csv\x27);
    }

    private function getContactExportFileContentType(string \$fileName): string
    {
        \$ext = pathinfo(\$fileName, PATHINFO_EXTENSION);

        if (\x27zip\x27 === \$ext) {
            return \x27application/zip\x27;
        }

        throw new BadRequestHttpException(\$this->translator->trans(\x27mautic.error.invalid.specific.export.type\x27, [\x27%type%\x27 => \$ext, \x27%expected_type%\x27 => \x27zip\x27]));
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
        return "@bundles/LeadBundle/Model/ContactExportSchedulerModel.php";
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
        return new Source("", "@bundles/LeadBundle/Model/ContactExportSchedulerModel.php", "/var/www/html/mautic/app/bundles/LeadBundle/Model/ContactExportSchedulerModel.php");
    }
}
