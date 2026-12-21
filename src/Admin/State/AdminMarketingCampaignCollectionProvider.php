<?php

namespace Webkul\BagistoApi\Admin\State;

use ApiPlatform\Laravel\Eloquent\Paginator;
use ApiPlatform\Metadata\Operation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Webkul\BagistoApi\Admin\Dto\AdminMarketingCampaignRestDto;
use Webkul\BagistoApi\Admin\Models\AdminMarketingCampaign;
use Webkul\BagistoApi\Admin\State\Concerns\AbstractAdminCollectionProvider;

class AdminMarketingCampaignCollectionProvider extends AbstractAdminCollectionProvider
{
    /**
     * The listing is graph ql.
     */
    protected bool $listingIsGraphQL = false;

    /**
     * Provide.
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): Paginator
    {
        $this->listingIsGraphQL = ! empty($context['graphql_operation_name']);

        return parent::provide($operation, $uriVariables, $context);
    }

    /**
     * Get sortable.
     */
    protected function getSortable(): array
    {
        return ['id', 'name'];
    }

    /**
     * Build query.
     */
    protected function buildQuery(array $args)
    {
        $columns = [
            'marketing_campaigns.id',
            'marketing_campaigns.name',
            'marketing_campaigns.subject',
            'marketing_campaigns.status',
            'marketing_campaigns.marketing_template_id',
            'marketing_campaigns.marketing_event_id',
            'marketing_campaigns.channel_id',
            'marketing_campaigns.customer_group_id',
            'marketing_campaigns.created_at',
            'marketing_campaigns.updated_at',
        ];

        foreach (['type', 'mail_to'] as $legacyColumn) {
            if (Schema::hasColumn('marketing_campaigns', $legacyColumn)) {
                $columns[] = 'marketing_campaigns.'.$legacyColumn;
            }
        }

        return DB::table('marketing_campaigns')->select($columns);
    }

    /**
     * Apply filters.
     */
    protected function applyFilters($query, array $args): void
    {
        if (! empty($args['name'])) {
            $query->where('marketing_campaigns.name', db_grammar()->caseInsensitiveLike(), '%'.$args['name'].'%');
        }

        if (
            isset($args['status'])
            && $args['status'] !== ''
        ) {
            $query->where('marketing_campaigns.status', (int) $args['status']);
        }

        foreach (['marketing_template_id', 'marketing_event_id', 'channel_id', 'customer_group_id'] as $column) {
            if (
                isset($args[$column])
                && $args[$column] !== ''
            ) {
                $query->where('marketing_campaigns.'.$column, (int) $args[$column]);
            }
        }
    }

    /**
     * Apply sort.
     */
    protected function applySort($query, array $args): void
    {
        [$column, $direction] = $this->resolveSort($args);

        $columnMap = [
            'id' => 'marketing_campaigns.id',
            'name' => 'marketing_campaigns.name',
        ];

        $query->orderBy($columnMap[$column] ?? 'marketing_campaigns.id', $direction);
    }

    /**
     * Map row.
     */
    protected function mapRow(object $row): object
    {
        if ($this->listingIsGraphQL) {
            return $this->mapRowToEloquent($row);
        }

        $dto = new AdminMarketingCampaignRestDto;
        $dto->id = (int) $row->id;
        $dto->name = $row->name;
        $dto->subject = $row->subject;
        $dto->status = $row->status !== null ? (int) $row->status : null;
        $dto->createdAt = $row->created_at ? Carbon::parse($row->created_at)->toIso8601String() : null;
        $dto->updatedAt = $row->updated_at ? Carbon::parse($row->updated_at)->toIso8601String() : null;

        return $dto;
    }

    /**
     * Map a GraphQL listing row to an AdminMarketingCampaign, leaving the four detail-only to-one objects
     * null; the foreign keys are not force-filled because the relations consume them.
     */
    protected function mapRowToEloquent(object $row): AdminMarketingCampaign
    {
        $model = (new AdminMarketingCampaign)->forceFill([
            'id' => (int) $row->id,
            'name' => $row->name,
            'subject' => $row->subject,
            'status' => $row->status,
            'type' => $row->type ?? null,
            'mail_to' => $row->mail_to ?? null,
            'created_at' => $row->created_at,
            'updated_at' => $row->updated_at,
        ]);

        $model->setRelation('channel', null);
        $model->setRelation('customer_group', null);
        $model->setRelation('marketing_template', null);

        return $model;
    }
}
