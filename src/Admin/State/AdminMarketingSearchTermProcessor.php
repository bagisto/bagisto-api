<?php

namespace Webkul\BagistoApi\Admin\State;

use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\GraphQl\Mutation;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\State\ProcessorInterface;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingSearchTermCreateInput;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingSearchTermRestDto;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingSearchTermUpdateInput;
use Webkul\BagistoApi\Admin\Helper\AdminAuthHelper;
use Webkul\BagistoApi\Admin\Models\AdminMarketingSearchTerm;
use Webkul\BagistoApi\Admin\Repositories\AdminResourceRepository;
use Webkul\BagistoApi\Exception\AuthenticationException;
use Webkul\BagistoApi\Exception\AuthorizationException;
use Webkul\BagistoApi\Exception\InvalidInputException;
use Webkul\BagistoApi\Exception\ResourceNotFoundException;
use Webkul\Marketing\Models\SearchTerm;
use Webkul\Marketing\Repositories\SearchTermRepository;

class AdminMarketingSearchTermProcessor implements ProcessorInterface
{
    /**
     * Create a new instance.
     */
    public function __construct(
        protected AdminMarketingSearchTermItemProvider $itemProvider,
        protected SearchTermRepository $searchTermRepository,
    ) {}

    /**
     * Process.
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        $admin = AdminAuthHelper::resolveAdmin();
        if (! $admin) {
            throw new AuthenticationException(__('bagistoapi::app.admin.profile.unauthenticated'));
        }

        $isGraphQL = $operation instanceof Mutation;

        if (
            $isGraphQL
            && $operation->getName() === 'delete'
            && $data instanceof AdminMarketingSearchTermUpdateInput
        ) {
            $this->assertPermission($admin, 'marketing.search_seo.search_terms.delete');
            $id = (int) basename((string) ($data->id ?? ($context['args']['input']['id'] ?? '')));

            return $this->handleDelete($id, true);
        }

        if (
            $data instanceof AdminMarketingSearchTermCreateInput
            || (
                $data instanceof AdminMarketingSearchTerm
                && $operation instanceof Post
            )
        ) {
            $this->assertPermission($admin, 'marketing.search_seo.search_terms.create');

            return $this->handleCreate($this->resolveCreatePayload($data, $context, $isGraphQL), $isGraphQL);
        }

        if (
            $data instanceof AdminMarketingSearchTermUpdateInput
            || (
                $data instanceof AdminMarketingSearchTerm
                && $operation instanceof Put
            )
        ) {
            $this->assertPermission($admin, 'marketing.search_seo.search_terms.edit');
            $id = (int) ($uriVariables['id'] ?? basename((string) ($data->id ?? ($context['args']['input']['id'] ?? ''))));
            $payload = $this->resolvePayload($data, $context, $isGraphQL);

            return $this->handleUpdate($id, $payload, $isGraphQL);
        }

        if ($operation instanceof Delete) {
            $this->assertPermission($admin, 'marketing.search_seo.search_terms.delete');
            $id = (int) ($uriVariables['id'] ?? 0);

            return $this->handleDelete($id);
        }

        return null;
    }

    /**
     * Handle create.
     */
    protected function handleCreate(array $payload, bool $isGraphQL = false): AdminMarketingSearchTerm|AdminMarketingSearchTermRestDto
    {
        $value = Validator::make($payload, [
            'term' => ['required'],
            'redirect_url' => ['nullable', 'url:http,https'],
            'channel_id' => ['required', 'exists:channels,id'],
            'locale' => ['required', 'exists:locales,code'],
        ]);

        if ($value->fails()) {
            throw new InvalidInputException($value->errors()->first(), 422);
        }

        $this->validateTerm($payload['term'], (int) $payload['channel_id'], $payload['locale']);

        Event::dispatch('marketing.search_seo.search_terms.create.before');

        $term = $this->saveTerm([
            'term' => $payload['term'],
            'redirect_url' => $payload['redirect_url'] ?? null,
            'channel_id' => $payload['channel_id'],
            'locale' => $payload['locale'],
        ]);

        Event::dispatch('marketing.search_seo.search_terms.create.after', $term);

        return $this->buildResult((int) $term->id, $isGraphQL);
    }

    /**
     * Resolve create payload.
     */
    protected function resolveCreatePayload(mixed $data, array $context, bool $isGraphQL): array
    {
        $payload = [];

        if ($data instanceof AdminMarketingSearchTermCreateInput) {
            if ($data->term !== null) {
                $payload['term'] = $data->term;
            }
            if ($data->redirect_url !== null) {
                $payload['redirect_url'] = $data->redirect_url;
            }
            if ($data->channel_id !== null) {
                $payload['channel_id'] = $data->channel_id;
            }
            if ($data->locale !== null) {
                $payload['locale'] = $data->locale;
            }
        }

        $source = $isGraphQL
            ? ($context['args']['input'] ?? $context['args'] ?? [])
            : request()->all();

        $map = [
            'term' => 'term',
            'redirect_url' => 'redirect_url',
            'redirectUrl' => 'redirect_url',
            'channel_id' => 'channel_id',
            'channelId' => 'channel_id',
            'locale' => 'locale',
        ];

        foreach ($map as $key => $target) {
            if (array_key_exists($key, $source)) {
                $payload[$target] = $source[$key];
            }
        }

        return $payload;
    }

    /**
     * Handle update.
     */
    protected function handleUpdate(int $id, array $payload, bool $isGraphQL = false): AdminMarketingSearchTerm|AdminMarketingSearchTermRestDto
    {
        $existing = $this->searchTermRepository->find($id);
        if (! $existing) {
            throw new ResourceNotFoundException(__('bagistoapi::app.admin.marketing.search-term.not-found'));
        }

        if (
            ! array_key_exists('term', $payload)
            || $payload['term'] === null
            || $payload['term'] === ''
        ) {
            throw new InvalidInputException(__('bagistoapi::app.admin.marketing.search-term.term-required'), 422);
        }

        if (
            ! empty($payload['redirect_url'])
            && ! filter_var($payload['redirect_url'], FILTER_VALIDATE_URL)
        ) {
            throw new InvalidInputException(__('bagistoapi::app.admin.marketing.search-term.redirect-url-invalid'), 422);
        }

        $this->validateTerm($payload['term'], $existing->channel_id, $existing->locale, $id);

        Event::dispatch('marketing.search_seo.search_terms.update.before', $id);

        $updateData = ['term' => $payload['term']];
        if (array_key_exists('redirect_url', $payload)) {
            $updateData['redirect_url'] = $payload['redirect_url'] ?: null;
        }
        $existing = $this->saveTerm($updateData, $existing);

        Event::dispatch('marketing.search_seo.search_terms.update.after', $existing);

        return $this->buildResult($id, $isGraphQL);
    }

    /**
     * Keep each term unique within its own channel and locale.
     */
    protected function validateTerm(mixed $term, ?int $channelId, ?string $locale, ?int $id = null): void
    {
        $unique = Rule::unique('search_terms', 'term')
            ->where('channel_id', $channelId)
            ->where('locale', $locale);

        if ($id !== null) {
            $unique->ignore($id);
        }

        $validator = Validator::make(['term' => $term], [
            'term' => ['bail', 'required', 'string', 'max:255', $unique],
        ]);

        if ($validator->fails()) {
            throw new InvalidInputException($validator->errors()->first(), 422);
        }
    }

    /**
     * Roll back a concurrent duplicate before translating the unique index violation.
     */
    protected function saveTerm(array $values, ?SearchTerm $existing = null): SearchTerm
    {
        try {
            return $this->searchTermRepository->getConnection()->transaction(fn () => $existing
                ? $this->searchTermRepository->update($values, $existing->id)
                : $this->searchTermRepository->create($values));
        } catch (UniqueConstraintViolationException $exception) {
            throw new InvalidInputException(__('validation.unique', ['attribute' => 'term']), 422, $exception);
        }
    }

    /**
     * Build result.
     */
    protected function buildResult(int $id, bool $isGraphQL): AdminMarketingSearchTerm|AdminMarketingSearchTermRestDto
    {
        if ($isGraphQL) {
            return app(AdminResourceRepository::class)->searchTerm($id);
        }

        return $this->itemProvider->buildRestDtoPublic($this->searchTermRepository->find($id));
    }

    /**
     * Handle delete.
     */
    protected function handleDelete(int $id, bool $asResource = false): array|AdminMarketingSearchTerm
    {
        $existing = $this->searchTermRepository->find($id);
        if (! $existing) {
            throw new ResourceNotFoundException(__('bagistoapi::app.admin.marketing.search-term.not-found'));
        }

        $snapshot = $asResource ? $this->buildResult($id, true) : null;

        Event::dispatch('marketing.search_seo.search_terms.delete.before', $id);
        $this->searchTermRepository->delete($id);
        Event::dispatch('marketing.search_seo.search_terms.delete.after', $id);

        return $snapshot ?? ['message' => __('bagistoapi::app.admin.marketing.search-term.deleted')];
    }

    /**
     * Resolve payload.
     */
    protected function resolvePayload(mixed $data, array $context, bool $isGraphQL): array
    {
        $payload = [];

        if ($data instanceof AdminMarketingSearchTermUpdateInput) {
            if ($data->term !== null) {
                $payload['term'] = $data->term;
            }
            if ($data->redirect_url !== null) {
                $payload['redirect_url'] = $data->redirect_url;
            }
        }

        if ($isGraphQL) {
            $args = $context['args']['input'] ?? $context['args'] ?? [];
            foreach ([
                'term' => 'term',
                'redirect_url' => 'redirect_url',
                'redirectUrl' => 'redirect_url',
            ] as $key => $target) {
                if (array_key_exists($key, $args)) {
                    $payload[$target] = $args[$key];
                }
            }

            return $payload;
        }

        $body = request()->all();
        foreach ([
            'term' => 'term',
            'redirect_url' => 'redirect_url',
            'redirectUrl' => 'redirect_url',
        ] as $key => $target) {
            if (array_key_exists($key, $body)) {
                $payload[$target] = $body[$key];
            }
        }

        return $payload;
    }

    /**
     * Assert permission.
     */
    protected function assertPermission(object $admin, string $permission): void
    {
        $role = $admin->role ?? null;
        if (! $role) {
            throw new AuthorizationException(__('bagistoapi::app.admin.marketing.search-term.no-permission'));
        }

        if (($role->permission_type ?? null) === 'all') {
            return;
        }

        $perms = $role->permissions ?? [];
        if (is_string($perms)) {
            $perms = array_map('trim', explode(',', $perms));
        }
        if (! is_array($perms)) {
            $perms = [];
        }

        if (
            ! in_array($permission, $perms, true)
            && ! in_array('*', $perms, true)
        ) {
            throw new AuthorizationException(__('bagistoapi::app.admin.marketing.search-term.no-permission'));
        }
    }
}
