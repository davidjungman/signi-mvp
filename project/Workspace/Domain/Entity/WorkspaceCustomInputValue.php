<?php declare(strict_types = 1);

namespace App\Workspace\Domain\Entity;

use App\Contact\Domain\Entity\Contact;
use App\Shared\Domain\Entity\IEntity;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Entity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[Entity]
#[ORM\Table(name: 'workspace_custom_input_value')]
class WorkspaceCustomInputValue implements IEntity
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: Types::INTEGER, options: ['unsigned' => true])]
    private int $id;

    #[ORM\ManyToOne(targetEntity: WorkspaceCustomInput::class)]
    #[ORM\JoinColumn(name: 'workspace_custom_inputs_id', referencedColumnName: 'id', onDelete: 'CASCADE', nullable: true)]
    private ?WorkspaceCustomInput $workspaceCustomInput = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true, options: ['unsigned' => true])]
    private ?int $userId = null;

    #[ORM\ManyToOne(targetEntity: Contact::class)]
    #[ORM\JoinColumn(name: 'contact_id', referencedColumnName: 'id', nullable: true)]
    private ?Contact $contact = null;

    #[ORM\Column(type: Types::TEXT)]
    private string $value;

    public function __construct(
        string $value,
    ) {
        $this->value = $value;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getWorkspaceCustomInput(): ?WorkspaceCustomInput
    {
        return $this->workspaceCustomInput;
    }

    public function setWorkspaceCustomInput(?WorkspaceCustomInput $workspaceCustomInput): void
    {
        $this->workspaceCustomInput = $workspaceCustomInput;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(?int $userId): void
    {
        $this->userId = $userId;
    }

    public function getContact(): ?Contact
    {
        return $this->contact;
    }

    public function setContact(?Contact $contact): void
    {
        $this->contact = $contact;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }
}
