<?php declare(strict_types = 1);

namespace App\Contact\Domain\Entity;

use App\Shared\Domain\Entity\IEntity;
use App\Workspace\Domain\Entity\Workspace;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Entity;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[Entity]
#[ORM\Table(name: 'contact_group')]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false)]
class ContactGroup implements IEntity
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

    #[ORM\Column(type: Types::STRING, length: 255)]
    private string $name;

    /**
     * @var Collection<int, Contact>
     */
    #[ORM\ManyToMany(targetEntity: Contact::class, mappedBy: 'contactGroups')]
    private Collection $contacts;

    public function __construct(
        Workspace $workspace,
        string $name,
    ) {
        $this->workspace = $workspace;
        $this->name = $name;
        $this->contacts = new ArrayCollection();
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

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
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
            $contact->addContactGroup($this);
        }
    }

    public function removeContact(Contact $contact): void
    {
        if ($this->contacts->removeElement($contact)) {
            $contact->removeContactGroup($this);
        }
    }
}
