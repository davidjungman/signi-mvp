<?php declare(strict_types = 1);

namespace App\Contact\Domain\Transformer;

use App\Contact\Domain\Dto\ContactView\FeatureFlag as FeatureFlagDto;
use App\Contact\Domain\Dto\ContactView\Group;
use App\Contact\Domain\Dto\ContactView\ResponseDto;
use App\Contact\Domain\Dto\ContactView\WorkspaceCustomInputValueDto;
use App\Contact\Domain\Entity\Contact;
use App\Contact\Domain\Entity\ContactGroup;
use App\Contact\Domain\Enum\FeatureFlag as FeatureFlagEnum;
use App\Workspace\Domain\Entity\Workspace;
use App\Workspace\Domain\Entity\WorkspaceCustomInputValue;

class ContactTransformer
{
    /**
     * @param WorkspaceCustomInputValue[] $workspaceCustomInputValues
     */
    public function transform(Workspace $workspace, Contact $contact, array $workspaceCustomInputValues): ResponseDto
    {
        $featureFlags = $this->transformFeatureFlags($contact);

        $groups = [];
        foreach ($contact->getContactGroups() as $contactGroup) {
            $groups[] = $this->transformGroup($contactGroup);
        }

        $workspaceCustomInputValuesDto = [];
        foreach ($workspaceCustomInputValues as $workspaceCustomInput) {
            $workspaceCustomInputValuesDto[] = $this->transformWorkspaceCustomInputValue($contact, $workspaceCustomInput);
        }

        return new ResponseDto(
            contactId: $contact->getId(),
            workspaceId: $workspace->getId(),
            fullName: $contact->getFullName(),
            initials: $this->transformInitials($contact),
            workspaceCustomInputValues: $workspaceCustomInputValuesDto,
            featureFlags: [$featureFlags],
            groups: $groups,
            email: $contact->getEmail(),
            firstname: $contact->getFirstname(),
            validAuths: [],
            lastname: $contact->getLastname(),
            mobile: $contact->getMobile(),
            number: $workspace->getNumber(),
            organizationCity: $contact->getAddressCity(),
            organizationDic: $contact->getDic(),
            organizationIco: $contact->getIco(),
            organizationName: $workspace->getTitle(),
            organizationStreet: $contact->getAddressStreet(),
            organizationZip: $contact->getAddressZip(),
            organizationPosition: $contact->getPosition(),
            type: $workspace->getIdentityForm(),
            signatureFooter: $contact->getSignatureFooter(),
        );
    }

    protected function transformWorkspaceCustomInputValue(Contact $contact, WorkspaceCustomInputValue $workspaceCustomInputValue): WorkspaceCustomInputValueDto
    {
        return new WorkspaceCustomInputValueDto(
            id: $workspaceCustomInputValue->getId(),
            value: $workspaceCustomInputValue->getValue(),
            workspaceCustomInputId: $workspaceCustomInputValue->getWorkspaceCustomInput()?->getId(),
            workspaceCustomInputName: $workspaceCustomInputValue->getWorkspaceCustomInput()?->getName(),
            userId: $workspaceCustomInputValue->getUserId(),
            contactId: $contact->getId(),
        );
    }

    protected function transformGroup(ContactGroup $contactGroup): Group
    {
        return new Group(
            id: $contactGroup->getId(),
            name: $contactGroup->getName(),
        );
    }

    protected function transformInitials(Contact $contact): ?string
    {
        if ($contact->getFirstname() === null || $contact->getLastname() === null) {
            return null;
        }

        $firstnameInitial = substr($contact->getFirstname(), 0, 1);
        $lastnameInitial = substr($contact->getLastname(), 0, 1);

        return $firstnameInitial . $lastnameInitial;
    }

    protected function transformFeatureFlags(Contact $contact): FeatureFlagDto
    {
        return new FeatureFlagDto(
            isEditable: $contact->getFeatureFlags() === FeatureFlagEnum::IS_EDITABLE,
        );
    }
}
