<?php declare(strict_types = 1);

namespace App\Contact\Domain\Dto\ContactView;

use App\Workspace\Domain\Enum\LegalType;
use Symfony\Component\Serializer\Attribute\SerializedName;

readonly class ResponseDto
{
    /**
     * @param WorkspaceCustomInputValueDto[] $workspaceCustomInputValues
     * @param FeatureFlag[] $featureFlags
     * @param Group[] $groups
     * @param string[] $validAuths
     */
    public function __construct(
        #[SerializedName('contact_id')]
        public int $contactId,
        #[SerializedName('id')]
        public int $workspaceId,
        #[SerializedName('fullname')]
        public ?string $fullName,
        public ?string $initials,
        public array $workspaceCustomInputValues,
        #[SerializedName('feature_flags')]
        public array $featureFlags,
        public array $groups,
        public ?string $email,
        public ?string $firstname,
        #[SerializedName('valid_auths')]
        public array $validAuths,
        public ?string $lastname,
        public ?string $mobile,
        public ?string $number,
        #[SerializedName('organization_city')]
        public ?string $organizationCity,
        #[SerializedName('organization_dic')]
        public ?string $organizationDic,
        #[SerializedName('organization_ico')]
        public ?string $organizationIco,
        #[SerializedName('organization_name')]
        public ?string $organizationName,
        #[SerializedName('organization_street')]
        public ?string $organizationStreet,
        #[SerializedName('organization_zip')]
        public ?string $organizationZip,
        #[SerializedName('organization_position')]
        public ?string $organizationPosition,
        public LegalType $type,
        public ?string $signatureFooter,
    ) {
    }
}
