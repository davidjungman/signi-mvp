<?php declare(strict_types = 1);

namespace App\Contact\Domain\Entity;

use App\Contact\Domain\Enum\FeatureFlag;
use App\Shared\Domain\Entity\IEntity;
use App\Workspace\Domain\Entity\Workspace;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Entity;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[Entity]
#[ORM\Table(name: 'contact')]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false)]
#[ORM\UniqueConstraint(
    name: 'unique_contact_idx',
    columns: ['workspace_id', 'email'],
)]
class Contact implements IEntity
{
    use SoftDeleteableEntity;
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: Types::INTEGER, options: ['unsigned' => true])]
    private int $id;

    #[ORM\ManyToOne(targetEntity: Workspace::class)]
    #[ORM\JoinColumn(name: 'workspace_id', referencedColumnName: 'id', nullable: false)]
    private Workspace $workspace;

    #[ORM\Column(type: Types::INTEGER, nullable: true, options: ['unsigned' => true])]
    private ?int $creatorId;

    #[ORM\ManyToOne(targetEntity: self::class)]
    #[ORM\JoinColumn(name: 'parent_id', referencedColumnName: 'id', onDelete: 'SET NULL')]
    private ?self $parent = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $firstname = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $lastname = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $mobile = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?DateTimeInterface $birthDate = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $addressCity = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $addressStreet = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $addressZip = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $company = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $ico = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $dic = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $position = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $signatureFooter = null;

    /**
     * @var array<string, mixed>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $customData = null;

    #[ORM\Column(enumType: FeatureFlag::class)]
    private FeatureFlag $featureFlags = FeatureFlag::IS_EDITABLE;

    /**
     * @var Collection<int, ContactGroup>
     */
    #[ORM\ManyToMany(targetEntity: ContactGroup::class, inversedBy: 'contacts')]
    #[ORM\JoinTable(name: 'contacts_groups')]
    #[ORM\JoinColumn(name: 'contact_id', referencedColumnName: 'id')]
    #[ORM\InverseJoinColumn(name: 'group_id', referencedColumnName: 'id')]
    private Collection $contactGroups;

    public function __construct(
        Workspace $workspace,
        ?int $creatorId = null,
        ?string $email = null,
        ?string $firstname = null,
        ?string $lastname = null,
        ?string $mobile = null,
    ) {
        $this->workspace = $workspace;
        $this->creatorId = $creatorId;
        $this->email = $email;
        $this->firstname = $firstname;
        $this->lastname = $lastname;
        $this->mobile = $mobile;
        $this->contactGroups = new ArrayCollection();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getWorkspace(): Workspace
    {
        return $this->workspace;
    }

    public function setWorkspace(Workspace $workspace): void
    {
        $this->workspace = $workspace;
    }

    public function getCreatorId(): ?int
    {
        return $this->creatorId;
    }

    public function setCreatorId(?int $creatorId): void
    {
        $this->creatorId = $creatorId;
    }

    public function getParent(): ?self
    {
        return $this->parent;
    }

    public function setParent(?self $parent): void
    {
        $this->parent = $parent;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(?string $firstname): void
    {
        $this->firstname = $firstname;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(?string $lastname): void
    {
        $this->lastname = $lastname;
    }

    public function getMobile(): ?string
    {
        return $this->mobile;
    }

    public function setMobile(?string $mobile): void
    {
        $this->mobile = $mobile;
    }

    public function getBirthDate(): ?DateTimeInterface
    {
        return $this->birthDate;
    }

    public function setBirthDate(?DateTimeInterface $birthDate): void
    {
        $this->birthDate = $birthDate;
    }

    public function getAddressCity(): ?string
    {
        return $this->addressCity;
    }

    public function setAddressCity(?string $addressCity): void
    {
        $this->addressCity = $addressCity;
    }

    public function getAddressStreet(): ?string
    {
        return $this->addressStreet;
    }

    public function setAddressStreet(?string $addressStreet): void
    {
        $this->addressStreet = $addressStreet;
    }

    public function getAddressZip(): ?string
    {
        return $this->addressZip;
    }

    public function setAddressZip(?string $addressZip): void
    {
        $this->addressZip = $addressZip;
    }

    public function getCompany(): ?string
    {
        return $this->company;
    }

    public function setCompany(?string $company): void
    {
        $this->company = $company;
    }

    public function getIco(): ?string
    {
        return $this->ico;
    }

    public function setIco(?string $ico): void
    {
        $this->ico = $ico;
    }

    public function getDic(): ?string
    {
        return $this->dic;
    }

    public function setDic(?string $dic): void
    {
        $this->dic = $dic;
    }

    public function getPosition(): ?string
    {
        return $this->position;
    }

    public function setPosition(?string $position): void
    {
        $this->position = $position;
    }

    public function getSignatureFooter(): ?string
    {
        return $this->signatureFooter;
    }

    public function setSignatureFooter(?string $signatureFooter): void
    {
        $this->signatureFooter = $signatureFooter;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getCustomData(): ?array
    {
        return $this->customData;
    }

    /**
     * @param array<string, mixed>|null $customData
     */
    public function setCustomData(?array $customData): void
    {
        $this->customData = $customData;
    }

    public function getFullName(): ?string
    {
        return $this->getFirstname() . ' ' . $this->getLastname();
    }

    public function getFeatureFlags(): FeatureFlag
    {
        return $this->featureFlags;
    }

    public function setFeatureFlags(FeatureFlag $featureFlags): void
    {
        $this->featureFlags = $featureFlags;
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
        }
    }

    public function removeContactGroup(ContactGroup $contactGroup): void
    {
        $this->contactGroups->removeElement($contactGroup);
    }
}
