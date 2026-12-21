<?php

namespace Webkul\BagistoApi\Admin\Dto;

use ApiPlatform\Metadata\ApiProperty;
use Symfony\Component\Serializer\Annotation\Groups;

class AdminAppearanceThemeActivateInput
{
    /**
     * The code.
     */
    #[ApiProperty(description: 'Theme code to activate.')]
    #[Groups(['mutation'])]
    public ?string $code = null;

    /**
     * The ids of the channels the theme is applied to.
     *
     * @var array<int, int>|null
     */
    #[ApiProperty(description: 'Channels the theme is applied to.')]
    #[Groups(['mutation'])]
    public ?array $channel_ids = null;
}
