<?php

namespace Webkul\BagistoApi\Admin\Resolver;

use ApiPlatform\GraphQl\Resolver\QueryItemResolverInterface;
use Webkul\BagistoApi\Admin\Helper\AdminAuthHelper;
use Webkul\BagistoApi\Admin\Models\AdminProfile;
use Webkul\BagistoApi\Admin\State\AdminProfileProvider;
use Webkul\BagistoApi\Exception\AuthenticationException;

class AdminProfileQueryResolver implements QueryItemResolverInterface
{
    /**
     * Resolve the signed-in admin's profile for the GraphQL query.
     */
    public function __invoke(?object $item, array $context): AdminProfile
    {
        $admin = AdminAuthHelper::resolveAdmin();

        if (! $admin) {
            throw new AuthenticationException(__('bagistoapi::app.admin.profile.unauthenticated'));
        }

        $data = AdminProfileProvider::toArray($admin, AdminAuthHelper::credential());

        $profile = new AdminProfile;
        $profile->id = $data['id'];
        $profile->name = $data['name'];
        $profile->email = $data['email'];
        $profile->image = $data['image'];
        $profile->status = $data['status'];
        $profile->roleId = $data['roleId'];
        $profile->roleName = $data['roleName'];
        $profile->tokenKind = $data['tokenKind'];
        $profile->tokenId = $data['tokenId'];
        $profile->tokenExpiresAt = $data['tokenExpiresAt'];
        $profile->success = true;
        $profile->message = null;

        return $profile;
    }
}
