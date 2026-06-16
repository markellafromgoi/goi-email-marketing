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

/* @bundles/AssetBundle/Entity/Asset.php */
class __TwigTemplate_a206912de65a67af3957029dac9c32c5 extends Template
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

namespace Mautic\\AssetBundle\\Entity;

use ApiPlatform\\Metadata\\ApiResource;
use ApiPlatform\\Metadata\\Delete;
use ApiPlatform\\Metadata\\Get;
use ApiPlatform\\Metadata\\GetCollection;
use ApiPlatform\\Metadata\\Patch;
use ApiPlatform\\Metadata\\Post;
use ApiPlatform\\Metadata\\Put;
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\CoreBundle\\Helper\\FileHelper;
use Mautic\\CoreBundle\\Loader\\ParameterLoader;
use Mautic\\CoreBundle\\Validator\\SafeRemoteUrl;
use Mautic\\ProjectBundle\\Entity\\ProjectTrait;
use Symfony\\Component\\Filesystem\\Filesystem;
use Symfony\\Component\\HttpFoundation\\File\\Exception\\FileNotFoundException;
use Symfony\\Component\\HttpFoundation\\File\\File;
use Symfony\\Component\\HttpFoundation\\File\\UploadedFile;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Constraints\\Sequentially;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27asset:assets:viewown\x27)\"),
        new Post(security: \"is_granted(\x27asset:assets:create\x27)\"),
        new Get(security: \"is_granted(\x27asset:assets:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27asset:assets:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27asset:assets:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27asset:assets:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27asset:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27asset:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Asset extends FormEntity implements UuidInterface
{
    use UuidTrait;

    use ProjectTrait;

    public const ENTITY_NAME = \x27asset\x27;

    /**
     * @var int|null
     */
    #[Groups([\x27asset:read\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$id;

    /**
     * @var string|null
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$title;

    /**
     * @var string|null
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$description;

    /**
     * @var string|null
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$storageLocation = \x27local\x27;

    /**
     * @var string|null
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$path;

    /**
     * @var string|null
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$remotePath;

    /**
     * @var string|null
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$originalFileName;

    /**
     * @var File
     */
    private \$file;

    /**
     * Holds upload directory.
     */
    private \$uploadDir;

    /**
     * Holds max size of uploaded file.
     */
    private \$maxSize;

    /**
     * Temporary location when asset file is beeing updated.
     * We need to keep the old file till we are sure the new
     * one is stored correctly.
     */
    private \$temp;

    /**
     * Temporary ID used for file upload and validations
     * before the actual ID is known.
     */
    private \$tempId;

    /**
     * Temporary file name used for file upload and validations
     * before the actual ID is known.
     */
    private \$tempName;

    /**
     * @var string|null
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$alias;

    /**
     * @var string
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$language = \x27en\x27;

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$publishUp;

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$publishDown;

    /**
     * @var int
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$downloadCount = 0;

    /**
     * @var int
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$uniqueDownloadCount = 0;

    /**
     * @var int
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$revision = 1;

    /**
     * @var \\Mautic\\CategoryBundle\\Entity\\Category|null
     **/
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$category;

    /**
     * @var string|null
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$extension;

    /**
     * @var string|null
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$mime;

    /**
     * @var int|null
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$size;

    /**
     * @var string|null
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$downloadUrl;

    /**
     * @var bool|null
     */
    #[Groups([\x27asset:read\x27, \x27asset:write\x27, \x27download:read\x27, \x27email:read\x27])]
    private \$disallow = true;

    public function __construct()
    {
        \$this->initializeProjects();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27assets\x27)
            ->setCustomRepositoryClass(AssetRepository::class)
            ->addIndex([\x27alias\x27], \x27asset_alias_search\x27);

        \$builder->addIdColumns(\x27title\x27);

        \$builder->createField(\x27alias\x27, \x27string\x27)
            ->columnName(\x27alias\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27storageLocation\x27, \x27string\x27)
            ->columnName(\x27storage_location\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27path\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27remotePath\x27, Types::TEXT)
            ->columnName(\x27remote_path\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27originalFileName\x27, Types::TEXT)
            ->columnName(\x27original_file_name\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27language\x27, \x27string\x27)
            ->columnName(\x27lang\x27)
            ->build();

        \$builder->addPublishDates();

        \$builder->createField(\x27downloadCount\x27, \x27integer\x27)
            ->columnName(\x27download_count\x27)
            ->build();

        \$builder->createField(\x27uniqueDownloadCount\x27, \x27integer\x27)
            ->columnName(\x27unique_download_count\x27)
            ->build();

        \$builder->addField(\x27revision\x27, \x27integer\x27);

        \$builder->addCategory();

        \$builder->createField(\x27extension\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27mime\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27size\x27, \x27integer\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27disallow\x27, \x27boolean\x27)
            ->nullable()
            ->build();

        static::addUuidField(\$builder);
        self::addProjectsField(\$builder, \x27asset_projects_xref\x27, \x27asset_id\x27);
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27asset\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27title\x27,
                    \x27alias\x27,
                    \x27category\x27,
                    \x27description\x27,
                ]
            )
            ->addProperties(
                [
                    \x27language\x27,
                    \x27publishUp\x27,
                    \x27publishDown\x27,
                    \x27downloadCount\x27,
                    \x27uniqueDownloadCount\x27,
                    \x27revision\x27,
                    \x27extension\x27,
                    \x27mime\x27,
                    \x27size\x27,
                    \x27downloadUrl\x27,
                    \x27storageLocation\x27,
                    \x27disallow\x27,
                ]
            )
            ->build();

        self::addProjectsInLoadApiMetadata(\$metadata, \x27asset\x27);
    }

    /**
     * Clone magic function.
     */
    public function __clone()
    {
        \$this->id = null;

        parent::__clone();
    }

    /**
     * Get id.
     *
     * @return int|null
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * Sets file.
     */
    public function setFile(?File \$file = null): void
    {
        \$this->file = \$file;

        // check if we have an old asset path
        if (isset(\$this->path)) {
            // store the old name to delete after the update
            \$this->temp = \$this->path;
            \$this->path = null;
        }
    }

    /**
     * Get file.
     *
     * @return UploadedFile
     */
    public function getFile()
    {
        // if file is not set, try to find it at temp folder
        if (\$this->isLocal() && empty(\$this->file)) {
            \$tempFile = \$this->loadFile(true);

            if (\$tempFile) {
                \$this->setFile(\$tempFile);
            }
        }

        return \$this->file;
    }

    /**
     * Set title.
     *
     * @param string \$title
     *
     * @return Asset
     */
    public function setTitle(\$title)
    {
        \$this->isChanged(\x27title\x27, \$title);
        \$this->title = \$title;

        return \$this;
    }

    /**
     * Get title.
     *
     * @return string
     */
    public function getTitle()
    {
        return \$this->title;
    }

    /**
     * @return mixed
     */
    public function getExtension()
    {
        return \$this->extension;
    }

    /**
     * @param mixed \$extension
     */
    public function setExtension(\$extension): void
    {
        \$this->extension = \$extension;
    }

    /**
     * @return mixed
     */
    public function getMime()
    {
        return \$this->mime;
    }

    /**
     * @param mixed \$mime
     */
    public function setMime(\$mime): void
    {
        \$this->mime = \$mime;
    }

    /**
     * Set originalFileName.
     *
     * @param string \$originalFileName
     *
     * @return Asset
     */
    public function setOriginalFileName(\$originalFileName)
    {
        \$this->isChanged(\x27originalFileName\x27, \$originalFileName);
        \$this->originalFileName = \$originalFileName;

        return \$this;
    }

    /**
     * Get originalFileName.
     *
     * @return string
     */
    public function getOriginalFileName()
    {
        return \$this->originalFileName;
    }

    /**
     * Set storage location.
     *
     * @param string \$storageLocation
     *
     * @return Asset
     */
    public function setStorageLocation(\$storageLocation)
    {
        \$this->isChanged(\x27storageLocation\x27, \$storageLocation);
        \$this->storageLocation = \$storageLocation;

        return \$this;
    }

    /**
     * Get storage location.
     *
     * @return string
     */
    public function getStorageLocation()
    {
        if (null === \$this->storageLocation) {
            \$this->storageLocation = \x27local\x27;
        }

        return \$this->storageLocation;
    }

    /**
     * Set path.
     *
     * @param string \$path
     *
     * @return Asset
     */
    public function setPath(\$path)
    {
        \$this->isChanged(\x27path\x27, \$path);
        \$this->path = \$path;

        return \$this;
    }

    /**
     * Get path.
     *
     * @return string
     */
    public function getPath()
    {
        return \$this->path;
    }

    /**
     * Set remote path.
     *
     * @param string \$remotePath
     *
     * @return Asset
     */
    public function setRemotePath(\$remotePath)
    {
        \$this->isChanged(\x27remotePath\x27, \$remotePath);
        \$this->remotePath = \$remotePath;

        return \$this;
    }

    /**
     * Get remote path.
     *
     * @return string
     */
    public function getRemotePath()
    {
        return \$this->remotePath;
    }

    /**
     * Set alias.
     */
    public function setAlias(?string \$alias): self
    {
        \$this->isChanged(\x27alias\x27, \$alias);
        \$this->alias = \$alias;

        return \$this;
    }

    /**
     * Get alias.
     */
    public function getAlias(): ?string
    {
        return \$this->alias;
    }

    /**
     * Set publishUp.
     *
     * @param \\DateTime \$publishUp
     *
     * @return Asset
     */
    public function setPublishUp(\$publishUp)
    {
        \$this->isChanged(\x27publishUp\x27, \$publishUp);
        \$this->publishUp = \$publishUp;

        return \$this;
    }

    /**
     * Get publishUp.
     *
     * @return \\DateTimeInterface
     */
    public function getPublishUp()
    {
        return \$this->publishUp;
    }

    /**
     * Set publishDown.
     *
     * @param \\DateTimeInterface \$publishDown
     *
     * @return Asset
     */
    public function setPublishDown(\$publishDown)
    {
        \$this->isChanged(\x27publishDown\x27, \$publishDown);
        \$this->publishDown = \$publishDown;

        return \$this;
    }

    /**
     * Get publishDown.
     *
     * @return \\DateTimeInterface
     */
    public function getPublishDown()
    {
        return \$this->publishDown;
    }

    /**
     * Set downloadCount.
     *
     * @param int \$downloadCount
     *
     * @return Asset
     */
    public function setDownloadCount(\$downloadCount)
    {
        \$this->downloadCount = \$downloadCount;

        return \$this;
    }

    /**
     * Get downloadCount.
     *
     * @return int
     */
    public function getDownloadCount()
    {
        return \$this->downloadCount;
    }

    /**
     * Set revision.
     *
     * @param int \$revision
     *
     * @return Asset
     */
    public function setRevision(\$revision)
    {
        \$this->revision = \$revision;

        return \$this;
    }

    /**
     * Get revision.
     *
     * @return int
     */
    public function getRevision()
    {
        return \$this->revision;
    }

    /**
     * Set language.
     *
     * @param string \$language
     *
     * @return Asset
     */
    public function setLanguage(\$language)
    {
        \$this->isChanged(\x27language\x27, \$language);
        \$this->language = \$language;

        return \$this;
    }

    /**
     * Get language.
     *
     * @return string
     */
    public function getLanguage()
    {
        return \$this->language;
    }

    /**
     * Set category.
     *
     * @return Asset
     */
    public function setCategory(?\\Mautic\\CategoryBundle\\Entity\\Category \$category = null)
    {
        \$this->isChanged(\x27category\x27, \$category);
        \$this->category = \$category;

        return \$this;
    }

    /**
     * Get category.
     *
     * @return \\Mautic\\CategoryBundle\\Entity\\Category
     */
    public function getCategory()
    {
        return \$this->category;
    }

    /**
     * Set uniqueDownloadCount.
     *
     * @param int \$uniqueDownloadCount
     *
     * @return Asset
     */
    public function setUniqueDownloadCount(\$uniqueDownloadCount)
    {
        \$this->uniqueDownloadCount = \$uniqueDownloadCount;

        return \$this;
    }

    /**
     * Get uniqueDownloadCount.
     *
     * @return int
     */
    public function getUniqueDownloadCount()
    {
        return \$this->uniqueDownloadCount;
    }

    public function setFileNameFromRemote(): void
    {
        \$fileName = basename(\$this->getRemotePath());

        \$this->setOriginalFileName(\$fileName);

        // set the asset title as original file name if title is missing
        if (null === \$this->getTitle()) {
            \$this->setTitle(\$fileName);
        }
    }

    public function preUpload(): void
    {
        if (null !== \$this->getFile()) {
            // set the asset title as original file name if title is missing
            if (null === \$this->getTitle()) {
                \$this->setTitle(\$this->file->getClientOriginalName());
            }

            \$filename  = sha1(uniqid(mt_rand(), true));
            \$extension = \$this->getFile()->guessExtension();

            if (empty(\$extension)) {
                // get it from the original name
                \$extension = pathinfo(\$this->originalFileName, PATHINFO_EXTENSION);
            }
            \$this->path = \$filename.\x27.\x27.\$extension;
        } elseif (\$this->isRemote() && null !== \$this->getRemotePath()) {
            \$this->setFileNameFromRemote();
        }
    }

    public function upload(): void
    {
        // the file property can be empty if the field is not required
        if (null === \$this->getFile()) {
            // check for the remote and set type data
            if (\$this->isRemote()) {
                \$this->setFileInfoFromFile();
            }

            return;
        }

        // move takes the target directory and then the
        // target filename to move to
        \$this->getFile()->move(\$this->getUploadDir(), \$this->path);
        \$filePath = \$this->getUploadDir().\x27/\x27.\$this->temp;

        \$this->setFileInfoFromFile();

        // check if we have an old asset
        if (isset(\$this->temp) && file_exists(\$filePath)) {
            // delete the old asset
            unlink(\$filePath);
            // clear the temp asset path
            \$this->temp = null;
        }

        // Remove temporary folder and files
        \$fs = new Filesystem();
        \$fs->remove(\$this->getAbsoluteTempDir());

        // clean up the file property as you won\x27t need it anymore
        \$this->file = null;
    }

    /**
     * Remove a file.
     */
    public function setFileInfoFromFile(): void
    {
        // get some basic information about the file type
        \$fileInfo = \$this->getFileInfo();

        if (!is_array(\$fileInfo)) {
            return;
        }

        // set the mime and extension column values
        \$this->setExtension(\$fileInfo[\x27extension\x27]);
        \$this->setMime(\$fileInfo[\x27mime\x27]);
        \$this->setSize(\$fileInfo[\x27size\x27]);
    }

    /**
     * Remove a file.
     *
     * @param bool \$temp >> regular uploaded file or temporary
     */
    public function removeUpload(\$temp = false): void
    {
        if (\$temp) {
            \$file = \$this->getAbsoluteTempPath();
        } else {
            \$file = \$this->getAbsolutePath();
        }

        if (\$file && file_exists(\$file)) {
            unlink(\$file);
        }
    }

    /**
     * Returns absolute path to the file.
     *
     * @return string
     */
    public function getAbsolutePath()
    {
        return null === \$this->path
            ? null
            : \$this->getUploadDir().\x27/\x27.\$this->path;
    }

    /**
     * Returns absolute path to temporary file.
     *
     * @return string
     */
    public function getAbsoluteTempPath()
    {
        return null === \$this->tempId || null === \$this->tempName
            ? null
            : \$this->getAbsoluteTempDir().\x27/\x27.\$this->tempName;
    }

    /**
     * Returns absolute path to temporary file.
     *
     * @return string
     */
    public function getAbsoluteTempDir()
    {
        return null === \$this->tempId
            ? null
            : \$this->getUploadDir().\x27/tmp/\x27.\$this->tempId;
    }

    /**
     * Returns absolute path to upload dir.
     *
     * @return string
     */
    protected function getUploadDir()
    {
        if (\$this->uploadDir) {
            return \$this->uploadDir;
        }

        return \x27media/files\x27;
    }

    /**
     * Set uploadDir.
     *
     * @param string \$uploadDir
     *
     * @return Asset
     */
    public function setUploadDir(\$uploadDir)
    {
        \$this->uploadDir = \$uploadDir;

        return \$this;
    }

    /**
     * Returns maximal uploadable size in bytes.
     * If not set, 6000000 is default.
     *
     * @return string
     */
    protected function getMaxSize()
    {
        if (\$this->maxSize) {
            return \$this->maxSize;
        }

        return 6_000_000;
    }

    /**
     * Set max size.
     *
     * @param string \$maxSize
     *
     * @return Asset
     */
    public function setMaxSize(\$maxSize)
    {
        \$this->maxSize = \$maxSize;

        return \$this;
    }

    /**
     * Returns file extension.
     *
     * @return string
     */
    public function getFileType()
    {
        if (!empty(\$this->extension) && empty(\$this->changes[\x27originalFileName\x27])) {
            return \$this->extension;
        }

        if (\$this->isRemote()) {
            return pathinfo(parse_url(\$this->getRemotePath(), PHP_URL_PATH), PATHINFO_EXTENSION);
        }

        if (null === \$this->loadFile()) {
            return \x27\x27;
        }

        return \$this->loadFile()->guessExtension();
    }

    /**
     * Returns some file info.
     *
     * @return array<string, float|string|false|null>|string
     */
    public function getFileInfo()
    {
        \$fileInfo = [];

        if (\$this->isRemote()) {
            \$ch = curl_init(\$this->getRemotePath());
            curl_setopt(\$ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(\$ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt(\$ch, CURLOPT_HEADER, true);
            curl_setopt(\$ch, CURLOPT_NOBODY, true);
            curl_setopt(\$ch, CURLOPT_CONNECTTIMEOUT, 5);
            curl_exec(\$ch);

            // build an array of handy info
            \$fileInfo[\x27mime\x27]      = curl_getinfo(\$ch, CURLINFO_CONTENT_TYPE);
            \$fileInfo[\x27extension\x27] = \$this->getFileType();
            \$fileInfo[\x27size\x27]      = curl_getinfo(\$ch, CURLINFO_CONTENT_LENGTH_DOWNLOAD);

            return \$fileInfo;
        }

        if (null === \$this->loadFile()) {
            return \x27\x27;
        }

        // return an array of file type info
        \$fileInfo[\x27mime\x27]      = \$this->loadFile()->getMimeType();
        \$fileInfo[\x27extension\x27] = \$this->getFileType();
        \$fileInfo[\x27size\x27]      = \$this->getSize(false, true);

        return \$fileInfo;
    }

    /**
     * Returns file mime type.
     *
     * @return string
     */
    public function getFileMimeType()
    {
        if (\$this->isRemote()) {
            \$ch = curl_init(\$this->getRemotePath());
            curl_setopt(\$ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(\$ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt(\$ch, CURLOPT_HEADER, true);
            curl_setopt(\$ch, CURLOPT_NOBODY, true);
            curl_exec(\$ch);

            return curl_getinfo(\$ch, CURLINFO_CONTENT_TYPE);
        }

        if (null === \$this->loadFile()) {
            return \x27\x27;
        }

        return \$this->loadFile()->getMimeType();
    }

    /**
     * Returns icon class based on file type.
     */
    public function getIconClass(): string
    {
        \$fileType = \$this->getFileType();

        // return missing file icon if file type is empty
        if (!\$fileType) {
            return \x27ri-prohibited-line\x27;
        }

        \$fileTypes = \$this->getFileExtensions();

        // Search for icon name by file extension.
        foreach (\$fileTypes as \$icon => \$extensions) {
            if (in_array(\$fileType, \$extensions)) {
                return \x27ri-file-\x27.\$icon.\x27-line\x27;
            }
        }

        // File extension is unknown, display general file icon.
        return \x27ri-file-line\x27;
    }

    /**
     * Decides if an asset is image displayable by browser.
     */
    public function isImage(): bool
    {
        \$fileType = strtolower(\$this->getFileType());

        if (!\$fileType) {
            return false;
        }

        \$imageTypes = [\x27jpg\x27, \x27jpeg\x27, \x27png\x27, \x27gif\x27];

        if (in_array(\$fileType, \$imageTypes)) {
            return true;
        }

        return false;
    }

    /**
     * Returns array of common extensions.
     *
     * @return array<string, string[]>
     */
    public function getFileExtensions(): array
    {
        return [
            \x27excel\x27 => [
                \x27xlsx\x27,
                \x27xlsm\x27,
                \x27xlsb\x27,
                \x27xltx\x27,
                \x27xltm\x27,
                \x27xls\x27,
                \x27xlt\x27,
            ],
            \x27word\x27 => [
                \x27doc\x27,
                \x27docx\x27,
                \x27docm\x27,
                \x27dotx\x27,
            ],
            \x27pdf\x27 => [
                \x27pdf\x27,
            ],
            \x27audio\x27 => [
                \x27mp3\x27,
            ],
            \x27zip\x27 => [
                \x27zip\x27,
                \x27rar\x27,
                \x27iso\x27,
                \x27tar\x27,
                \x27gz\x27,
                \x277z\x27,
            ],
            \x27image\x27 => [
                \x27jpg\x27,
                \x27jpeg\x27,
                \x27png\x27,
                \x27gif\x27,
                \x27ico\x27,
                \x27bmp\x27,
                \x27psd\x27,
            ],
            \x27text\x27 => [
                \x27txt\x27,
                \x27pub\x27,
            ],
            \x27code\x27 => [
                \x27php\x27,
                \x27js\x27,
                \x27json\x27,
                \x27yaml\x27,
                \x27xml\x27,
                \x27html\x27,
                \x27htm\x27,
                \x27sql\x27,
            ],
            \x27ppt\x27 => [
                \x27ppt\x27,
                \x27pptx\x27,
                \x27pptm\x27,
                \x27xps\x27,
                \x27potm\x27,
                \x27potx\x27,
                \x27pot\x27,
                \x27pps\x27,
                \x27odp\x27,
            ],
            \x27video\x27 => [
                \x27wmv\x27,
                \x27avi\x27,
                \x27mp4\x27,
                \x27mkv\x27,
                \x27mpeg\x27,
            ],
        ];
    }

    /**
     * Load the file object from it\x27s path.
     *
     * @return File|null
     */
    public function loadFile(\$temp = false)
    {
        if (\$temp) {
            \$path = \$this->getAbsoluteTempPath();
        } else {
            \$path = \$this->getAbsolutePath();
        }

        if (!\$path || !file_exists(\$path)) {
            return null;
        }

        try {
            \$file = new File(\$path);
        } catch (FileNotFoundException) {
            \$file = null;
        }

        return \$file;
    }

    /**
     * Load the content of the file from its path.
     */
    public function getFileContents(): string|bool
    {
        \$path = \$this->getFilePath();
        if (!file_exists(\$path)) {
            throw new FileNotFoundException(sprintf(\x27Asset file not found at path: \"%s\"\x27, \$path));
        }

        return file_get_contents(\$path);
    }

    /**
     * Get the path to the file; a URL if remote or full file path if local.
     *
     * @return string
     */
    public function getFilePath()
    {
        return \$this->isRemote() ? \$this->getRemotePath() : \$this->getAbsolutePath();
    }

    /**
     * @return mixed
     */
    public function getDescription()
    {
        return \$this->description;
    }

    /**
     * @param mixed \$description
     */
    public function setDescription(\$description): void
    {
        \$this->description = \$description;
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        // Add a constraint to manage the file upload data
        \$metadata->addConstraint(new Assert\\Callback([self::class, \x27validateFile\x27]));
        \$metadata->addPropertyConstraint(\x27remotePath\x27, new Sequentially([
            new Assert\\Url(message: \x27mautic.asset.validation.error.url\x27),
            new SafeRemoteUrl(),
        ]));
    }

    /**
     * Validator to ensure proper data for the file fields.
     *
     * @param Asset                     \$object  Entity object to validate
     * @param ExecutionContextInterface \$context Context object
     */
    public static function validateFile(\$object, ExecutionContextInterface \$context): void
    {
        if (\$object->isLocal()) {
            \$tempName = \$object->getTempName();
            \$path     = \$object->getPath();

            // If the object is stored locally, we should have file data
            if (\$object->isNew() && null === \$tempName && null === \$path) {
                \$context->buildViolation(\x27mautic.asset.asset.error.missing.file\x27)
                    ->atPath(\x27tempName\x27)
                    ->setTranslationDomain(\x27validators\x27)
                    ->addViolation();
            }

            if (null === \$object->getTitle()) {
                \$context->buildViolation(\x27mautic.asset.asset.error.missing.title\x27)
                    ->atPath(\x27title\x27)
                    ->setTranslationDomain(\x27validators\x27)
                    ->addViolation();
            }
            \$parameters        = (new ParameterLoader())->getParameterBag();
            \$extensionsAllowed = \$parameters->get(\x27allowed_extensions\x27);
            \$mimeTypesMap      = \$parameters->get(\x27allowed_mimetypes\x27);
            \$mimeTypesAllowed  = array_intersect_key(\$mimeTypesMap, array_flip(\$extensionsAllowed));

            \$fileMimeType        = \$object->getFileMimeType();
            \$fileExtension       = strtolower(\$object->getExtension() ?? \x27\x27);
            \$lowercaseMimeTypes  = array_change_key_case(\$mimeTypesAllowed, CASE_LOWER);
            \$lowercaseMimeValues = array_map(\x27strtolower\x27, \$mimeTypesAllowed);

            if (!empty(\$fileMimeType) && array_key_exists(\$fileExtension, \$lowercaseMimeTypes) && !in_array(strtolower(\$fileMimeType), \$lowercaseMimeValues, true)) {
                \$context->buildViolation(\x27mautic.asset.asset.error.invalid.mimetype\x27, [
                    \x27%fileMimetype%\x27=> \$object->getFileMimeType(),
                    \x27%mimetypes%\x27   => implode(\x27, \x27, \$mimeTypesAllowed),
                ])->atPath(\x27file\x27)
                    ->setTranslationDomain(\x27validators\x27)
                    ->addViolation();
            }

            \$fileType = \$object->getExtension();
            if (null !== \$fileType && !in_array(strtolower(\$fileType), array_map(\x27strtolower\x27, \$extensionsAllowed), true)) {
                \$context->buildViolation(\x27mautic.asset.asset.error.file.extension\x27, [
                    \x27%fileExtension%\x27=> \$object->getExtension(),
                    \x27%extensions%\x27   => implode(\x27, \x27, \$extensionsAllowed),
                ])->atPath(\x27file\x27)
                    ->setTranslationDomain(\x27validators\x27)
                    ->addViolation();
            }

            // Unset any remote file data
            \$object->setRemotePath(null);
        } elseif (\$object->isRemote()) {
            // If the object is stored remotely, we should have a remote path
            if (null === \$object->getRemotePath()) {
                \$context->buildViolation(\x27mautic.asset.asset.error.missing.remote.path\x27)
                    ->atPath(\x27remotePath\x27)
                    ->setTranslationDomain(\x27validators\x27)
                    ->addViolation();
            }

            // Unset any local file data
            \$object->setPath(null);
        }
    }

    /**
     * Set temporary ID.
     *
     * @param string \$tempId
     *
     * @return Asset
     */
    public function setTempId(\$tempId)
    {
        \$this->tempId = \$tempId;

        return \$this;
    }

    /**
     * Get temporary ID.
     *
     * @return string
     */
    public function getTempId()
    {
        return \$this->tempId;
    }

    /**
     * Set temporary file name.
     *
     * @param string \$tempName
     *
     * @return Asset
     */
    public function setTempName(\$tempName)
    {
        \$this->tempName = \$tempName;

        return \$this;
    }

    /**
     * Get temporary file name.
     *
     * @return string
     */
    public function getTempName()
    {
        return \$this->tempName;
    }

    /**
     * @param bool   \$humanReadable
     * @param bool   \$forceUpdate
     * @param string \$inUnit
     *
     * @return float|string
     */
    public function getSize(\$humanReadable = true, \$forceUpdate = false, \$inUnit = \x27\x27)
    {
        if (empty(\$this->size) || \$forceUpdate) {
            // Try to fetch it
            if (\$this->isRemote()) {
                \$ch = curl_init(\$this->getRemotePath());
                curl_setopt(\$ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt(\$ch, CURLOPT_FOLLOWLOCATION, true);
                curl_setopt(\$ch, CURLOPT_HEADER, true);
                curl_setopt(\$ch, CURLOPT_NOBODY, true);
                curl_setopt(\$ch, CURLOPT_CONNECTTIMEOUT, 5);

                curl_exec(\$ch);

                \$this->setSize(round(curl_getinfo(\$ch, CURLINFO_CONTENT_LENGTH_DOWNLOAD)));
            }

            if (null === \$this->loadFile()) {
                return 0;
            }

            \$this->setSize(round(\$this->loadFile()->getSize()));
        }

        return (\$humanReadable) ? static::convertBytesToHumanReadable(\$this->size, \$inUnit) : \$this->size;
    }

    /**
     * @param mixed \$size
     *
     * @return Asset
     */
    public function setSize(\$size)
    {
        \$this->size = \$size;

        return \$this;
    }

    /**
     * Get value from PHP configuration with special handling of -1.
     *
     * @param string    \$setting
     * @param bool|true \$convertToBytes
     */
    public static function getIniValue(\$setting, \$convertToBytes = true): int
    {
        \$value = ini_get(\$setting);

        if (-1 == \$value || 0 === \$value) {
            return PHP_INT_MAX;
        }

        if (\$convertToBytes) {
            \$value = FileHelper::convertPHPSizeToBytes(\$value);
        }

        return (int) \$value;
    }

    /**
     * @param string \$unit
     */
    public static function convertBytesToHumanReadable(\$size, \$unit = \x27\x27): string
    {
        [\$number, \$unit] = self::convertBytesToUnit(\$size, \$unit);

        // Format number
        \$number = number_format(\$number, 2);

        // Remove trailing .00
        \$number = str_contains(\$number, \x27.\x27) ? rtrim(rtrim(\$number, \x270\x27), \x27.\x27) : \$number;

        return \$number.\x27 \x27.\$unit;
    }

    /**
     * @param string \$unit
     */
    public static function convertBytesToUnit(\$size, \$unit = \x27\x27): array
    {
        \$unit = strtoupper(\$unit);

        if ((!\$unit && \$size >= 1 << 30) || \x27GB\x27 == \$unit || \x27G\x27 == \$unit) {
            return [\$size / (1 << 30), \x27GB\x27];
        }
        if ((!\$unit && \$size >= 1 << 20) || \x27MB\x27 == \$unit || \x27M\x27 == \$unit) {
            return [\$size / (1 << 20), \x27MB\x27];
        }
        if ((!\$unit && \$size >= 1 << 10) || \x27KB\x27 == \$unit || \x27K\x27 == \$unit) {
            return [\$size / (1 << 10), \x27KB\x27];
        }

        // Add zero to remove useless .00
        return [\$size, \x27bytes\x27];
    }

    /**
     * @return string|null
     */
    public function getDownloadUrl()
    {
        return \$this->downloadUrl;
    }

    /**
     * @param string|null \$downloadUrl
     *
     * @return Asset
     */
    public function setDownloadUrl(\$downloadUrl)
    {
        \$this->downloadUrl = \$downloadUrl;

        return \$this;
    }

    public function isLocal(): bool
    {
        return \x27local\x27 === \$this->storageLocation;
    }

    public function isRemote(): bool
    {
        return \x27remote\x27 === \$this->storageLocation;
    }

    /**
     * @return bool
     */
    public function getDisallow()
    {
        return \$this->disallow;
    }

    /**
     * @param mixed \$disallow
     */
    public function setDisallow(\$disallow): void
    {
        \$this->disallow = \$disallow;
    }

    /**
     * Returns the public slug for this asset.
     *
     * Uses `{uuid}` as the canonical slug.
     * Falls back to `{id}:{alias}` for backward compatibility.
     *
     * @throws \\LogicException if the asset has not been saved yet and has no ID
     */
    public function getSlug(): string
    {
        if (null === \$this->id) {
            throw new \\LogicException(\x27This asset must be saved before it can be used in a URL.\x27);
        }

        return \$this->uuid ?: \$this->id.\x27:\x27.\$this->alias;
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
        return "@bundles/AssetBundle/Entity/Asset.php";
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
        return new Source("", "@bundles/AssetBundle/Entity/Asset.php", "/var/www/html/mautic/app/bundles/AssetBundle/Entity/Asset.php");
    }
}
