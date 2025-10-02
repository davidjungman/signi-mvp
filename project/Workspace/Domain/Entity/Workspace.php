<?php declare(strict_types = 1);

namespace App\Workspace\Domain\Entity;

use App\Contact\Domain\Entity\Contact;
use App\Contact\Domain\Entity\ContactGroup;
use App\Shared\Domain\Entity\IEntity;
use App\Workspace\Domain\Enum\LegalType;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Entity;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Attribute\Groups;

#[Entity]
#[ORM\Table(name: 'workspace')]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false)]
class Workspace implements IEntity
{
    use SoftDeleteableEntity;
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: Types::INTEGER, options: ['unsigned' => true])]
    #[Groups(['contact:list'])]
    private int $id;

    #[ORM\Column(type: Types::INTEGER, nullable: true, options: ['unsigned' => true])]
    private ?int $organizationId = null;

    #[ORM\ManyToOne(targetEntity: self::class)]
    #[ORM\JoinColumn(name: 'parent_id', referencedColumnName: 'id')]
    private ?self $parent = null;

    #[ORM\Column(length: 10, enumType: LegalType::class)]
    private LegalType $identityForm;

    #[ORM\Column(type: Types::STRING, length: 20)]
    private string $title;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $number = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $logo = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $background = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $primaryColor = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $layerColor = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $textColor = null;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => 0])]
    private bool $brandingFeature = false;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => 0])]
    private bool $hideTerms = false;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => 0])]
    private bool $autoAddSign = false;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $autoSignPlace = null;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 1])]
    private int $emailNotification = 1;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $urlRedirect = null;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => 0])]
    private bool $uneditableHeader = false;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $googleDriveId = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $googleDrivePath = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $googleDriveApiKey = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $googleDriveClientId = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $email = null;

    /**
     * @var array<string, mixed>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $branding = null;

    /**
     * @var array<string, mixed>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $contractSettings = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $note = null;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => 0])]
    private bool $isDemo = false;

    /**
     * @var array<string, mixed>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $externalDrive = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $amlText = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $signFooterSetting = null;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => 0])]
    private bool $convertToPdfA = false;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => 1])]
    private bool $lockAfterSeal = true;

    #[ORM\Column(type: Types::INTEGER, options: ['unsigned' => true, 'default' => 0])]
    private int $featureFlagsDelete = 0;

    #[ORM\Column(type: Types::STRING, length: 2, options: ['default' => 'cs'])]
    private string $locale = 'cs';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $availableSignTypes = null;

    #[ORM\Column(type: Types::STRING, length: 10, nullable: true)]
    private ?string $defaultPhonePrefix = null;

    /**
     * @var array<string, mixed>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $login2faSettings = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $webhookSettings = null;

    #[ORM\Column(type: Types::INTEGER, options: ['unsigned' => true])]
    private int $accountId;

    /**
     * @var Collection<int, Contact>
     */
    #[ORM\OneToMany(targetEntity: Contact::class, mappedBy: 'workspace')]
    private Collection $contacts;

    /**
     * @var Collection<int, ContactGroup>
     */
    #[ORM\OneToMany(targetEntity: ContactGroup::class, mappedBy: 'workspace')]
    private Collection $contactGroups;

    /**
     * @var Collection<int, WorkspaceCustomInput>
     */
    #[ORM\OneToMany(targetEntity: WorkspaceCustomInput::class, mappedBy: 'workspace')]
    private Collection $workspaceCustomInputs;

    public function __construct(
        LegalType $identityForm,
        string $title,
        int $accountId,
    ) {
        $this->identityForm = $identityForm;
        $this->title = $title;
        $this->accountId = $accountId;
        $this->contacts = new ArrayCollection();
        $this->contactGroups = new ArrayCollection();
        $this->workspaceCustomInputs = new ArrayCollection();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getOrganizationId(): ?int
    {
        return $this->organizationId;
    }

    public function setOrganizationId(?int $organizationId): void
    {
        $this->organizationId = $organizationId;
    }

    public function getParent(): ?self
    {
        return $this->parent;
    }

    public function setParent(?self $parent): void
    {
        $this->parent = $parent;
    }

    public function getIdentityForm(): LegalType
    {
        return $this->identityForm;
    }

    public function setIdentityForm(LegalType $identityForm): void
    {
        $this->identityForm = $identityForm;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(?string $number): void
    {
        $this->number = $number;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function setLogo(?string $logo): void
    {
        $this->logo = $logo;
    }

    public function getBackground(): ?string
    {
        return $this->background;
    }

    public function setBackground(?string $background): void
    {
        $this->background = $background;
    }

    public function getPrimaryColor(): ?string
    {
        return $this->primaryColor;
    }

    public function setPrimaryColor(?string $primaryColor): void
    {
        $this->primaryColor = $primaryColor;
    }

    public function getLayerColor(): ?string
    {
        return $this->layerColor;
    }

    public function setLayerColor(?string $layerColor): void
    {
        $this->layerColor = $layerColor;
    }

    public function getTextColor(): ?string
    {
        return $this->textColor;
    }

    public function setTextColor(?string $textColor): void
    {
        $this->textColor = $textColor;
    }

    public function isBrandingFeature(): bool
    {
        return $this->brandingFeature;
    }

    public function setBrandingFeature(bool $brandingFeature): void
    {
        $this->brandingFeature = $brandingFeature;
    }

    public function isHideTerms(): bool
    {
        return $this->hideTerms;
    }

    public function setHideTerms(bool $hideTerms): void
    {
        $this->hideTerms = $hideTerms;
    }

    public function isAutoAddSign(): bool
    {
        return $this->autoAddSign;
    }

    public function setAutoAddSign(bool $autoAddSign): void
    {
        $this->autoAddSign = $autoAddSign;
    }

    public function getAutoSignPlace(): ?string
    {
        return $this->autoSignPlace;
    }

    public function setAutoSignPlace(?string $autoSignPlace): void
    {
        $this->autoSignPlace = $autoSignPlace;
    }

    public function getEmailNotification(): int
    {
        return $this->emailNotification;
    }

    public function setEmailNotification(int $emailNotification): void
    {
        $this->emailNotification = $emailNotification;
    }

    public function getUrlRedirect(): ?string
    {
        return $this->urlRedirect;
    }

    public function setUrlRedirect(?string $urlRedirect): void
    {
        $this->urlRedirect = $urlRedirect;
    }

    public function isUneditableHeader(): bool
    {
        return $this->uneditableHeader;
    }

    public function setUneditableHeader(bool $uneditableHeader): void
    {
        $this->uneditableHeader = $uneditableHeader;
    }

    public function getGoogleDriveId(): ?string
    {
        return $this->googleDriveId;
    }

    public function setGoogleDriveId(?string $googleDriveId): void
    {
        $this->googleDriveId = $googleDriveId;
    }

    public function getGoogleDrivePath(): ?string
    {
        return $this->googleDrivePath;
    }

    public function setGoogleDrivePath(?string $googleDrivePath): void
    {
        $this->googleDrivePath = $googleDrivePath;
    }

    public function getGoogleDriveApiKey(): ?string
    {
        return $this->googleDriveApiKey;
    }

    public function setGoogleDriveApiKey(?string $googleDriveApiKey): void
    {
        $this->googleDriveApiKey = $googleDriveApiKey;
    }

    public function getGoogleDriveClientId(): ?string
    {
        return $this->googleDriveClientId;
    }

    public function setGoogleDriveClientId(?string $googleDriveClientId): void
    {
        $this->googleDriveClientId = $googleDriveClientId;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getBranding(): ?array
    {
        return $this->branding;
    }

    /**
     * @param array<string, mixed>|null $branding
     */
    public function setBranding(?array $branding): void
    {
        $this->branding = $branding;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getContractSettings(): ?array
    {
        return $this->contractSettings;
    }

    /**
     * @param array<string, mixed>|null $contractSettings
     */
    public function setContractSettings(?array $contractSettings): void
    {
        $this->contractSettings = $contractSettings;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): void
    {
        $this->note = $note;
    }

    public function isDemo(): bool
    {
        return $this->isDemo;
    }

    public function setIsDemo(bool $isDemo): void
    {
        $this->isDemo = $isDemo;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getExternalDrive(): ?array
    {
        return $this->externalDrive;
    }

    /**
     * @param array<string, mixed>|null $externalDrive
     */
    public function setExternalDrive(?array $externalDrive): void
    {
        $this->externalDrive = $externalDrive;
    }

    public function getAmlText(): ?string
    {
        return $this->amlText;
    }

    public function setAmlText(?string $amlText): void
    {
        $this->amlText = $amlText;
    }

    public function getSignFooterSetting(): ?string
    {
        return $this->signFooterSetting;
    }

    public function setSignFooterSetting(?string $signFooterSetting): void
    {
        $this->signFooterSetting = $signFooterSetting;
    }

    public function isConvertToPdfA(): bool
    {
        return $this->convertToPdfA;
    }

    public function setConvertToPdfA(bool $convertToPdfA): void
    {
        $this->convertToPdfA = $convertToPdfA;
    }

    public function isLockAfterSeal(): bool
    {
        return $this->lockAfterSeal;
    }

    public function setLockAfterSeal(bool $lockAfterSeal): void
    {
        $this->lockAfterSeal = $lockAfterSeal;
    }

    public function getFeatureFlagsDelete(): int
    {
        return $this->featureFlagsDelete;
    }

    public function setFeatureFlagsDelete(int $featureFlagsDelete): void
    {
        $this->featureFlagsDelete = $featureFlagsDelete;
    }

    public function getLocale(): string
    {
        return $this->locale;
    }

    public function setLocale(string $locale): void
    {
        $this->locale = $locale;
    }

    public function getAvailableSignTypes(): ?string
    {
        return $this->availableSignTypes;
    }

    public function setAvailableSignTypes(?string $availableSignTypes): void
    {
        $this->availableSignTypes = $availableSignTypes;
    }

    public function getDefaultPhonePrefix(): ?string
    {
        return $this->defaultPhonePrefix;
    }

    public function setDefaultPhonePrefix(?string $defaultPhonePrefix): void
    {
        $this->defaultPhonePrefix = $defaultPhonePrefix;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getLogin2faSettings(): ?array
    {
        return $this->login2faSettings;
    }

    /**
     * @param array<string, mixed>|null $login2faSettings
     */
    public function setLogin2faSettings(?array $login2faSettings): void
    {
        $this->login2faSettings = $login2faSettings;
    }

    public function getWebhookSettings(): ?string
    {
        return $this->webhookSettings;
    }

    public function setWebhookSettings(?string $webhookSettings): void
    {
        $this->webhookSettings = $webhookSettings;
    }

    public function getAccountId(): int
    {
        return $this->accountId;
    }

    public function setAccountId(int $accountId): void
    {
        $this->accountId = $accountId;
    }

    /**
     * @return Collection<int, Contact>
     */
    public function getContacts(): Collection
    {
        return $this->contacts;
    }

    public function addContact(Contact $contact): void
    {
        if (! $this->contacts->contains($contact)) {
            $this->contacts->add($contact);
            $contact->setWorkspace($this);
        }
    }

    public function removeContact(Contact $contact): void
    {
        $this->contacts->removeElement($contact);
    }

    /**
     * @return Collection<int, ContactGroup>
     */
    public function getContactGroups(): Collection
    {
        return $this->contactGroups;
    }

    public function addContactGroup(ContactGroup $contactGroup): void
    {
        if (! $this->contactGroups->contains($contactGroup)) {
            $this->contactGroups->add($contactGroup);
            $contactGroup->setWorkspace($this);
        }
    }

    public function removeContactGroup(ContactGroup $contactGroup): void
    {
        $this->contactGroups->removeElement($contactGroup);
    }

    /**
     * @return Collection<int, WorkspaceCustomInput>
     */
    public function getWorkspaceCustomInputs(): Collection
    {
        return $this->workspaceCustomInputs;
    }

    public function addWorkspaceCustomInput(WorkspaceCustomInput $workspaceCustomInput): void
    {
        if (! $this->workspaceCustomInputs->contains($workspaceCustomInput)) {
            $this->workspaceCustomInputs->add($workspaceCustomInput);
            $workspaceCustomInput->setWorkspace($this);
        }
    }

    public function removeWorkspaceCustomInput(WorkspaceCustomInput $workspaceCustomInput): void
    {
        $this->workspaceCustomInputs->removeElement($workspaceCustomInput);
    }
}
