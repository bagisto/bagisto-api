<?php

namespace Webkul\BagistoApi\Models;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Link;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\Response;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Webkul\BagistoApi\Service\BookingStartingPriceCalculator;
use Webkul\BookingProduct\Models\BookingProduct as BaseBookingProduct;

#[ApiResource(
    routePrefix: '/api/shop',
    uriTemplate: '/booking-products/{id}',
    normalizationContext: ['skip_null_values' => false],
    operations: [
        new Get(
            openapi: new Operation(
                tags: ['Product Types'],
                summary: 'Get Booking-Type Product Configuration',
                description: 'Returns the booking-specific configuration with the type-specific slot data (`slots`) embedded inline — no dangling IRIs. The shape of `slots` varies by `type`: appointment / default / rental / table return a single config block; event returns `tickets[]`. To compute availability for a specific date use `/api/shop/booking-slots?id={booking_product_id}&date=YYYY-MM-DD`.',
                responses: [
                    '200' => new Response(
                        description: 'Booking product configuration.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    'id' => 1,
                                    'type' => 'default',
                                    'qty' => 150,
                                    'location' => 'Noida, Uttar Pradesh',
                                    'showLocation' => 0,
                                    'availableEveryWeek' => null,
                                    'availableFrom' => '2026-04-06T12:00:00+05:30',
                                    'availableTo' => '2026-12-31T12:00:00+05:30',
                                    'createdAt' => '2026-04-03T00:24:30+05:30',
                                    'updatedAt' => '2026-04-06T21:09:47+05:30',

                                    'slots' => [
                                        'bookingType' => 'one',
                                        'sameSlotAllDays' => null,

                                        'slots' => [
                                            [
                                                'id' => '1',
                                                'to' => '18:00',
                                                'from' => '12:00',
                                                'to_day' => '1',
                                                'from_day' => '1',
                                            ], [
                                                'id' => '2',
                                                'to' => '18:00',
                                                'from' => '12:00',
                                                'to_day' => '2',
                                                'from_day' => '2',
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ]),
                    ),
                    '404' => new Response(
                        description: 'Booking product not found.',
                    ),
                ],
            ),
        ),
    ],
    graphQlOperations: []
)]
#[ApiResource(
    routePrefix: '/api/shop',
    shortName: 'BookingProduct',
    uriTemplate: '/products/{product_id}/booking-products',
    uriVariables: [
        'product_id' => new Link(
            fromClass: Product::class,
            fromProperty: 'booking_products',
            identifiers: ['id']
        ),
    ],
    operations: [
        new GetCollection(
            openapi: new Operation(
                tags: ['Product Types'],
                summary: 'List Booking-Product Configurations for a Product',
                description: 'Booking-type only. Returns the booking-specific configuration row(s) for the given product. The `type` field on each row (default/appointment/rental/event/table) indicates which slot helper governs availability — use `/api/shop/booking-slots?id={id}&date=YYYY-MM-DD` to fetch slots.',
                responses: [
                    '200' => new Response(
                        description: 'Booking product configurations for the product.',
                        content: new \ArrayObject([
                            'application/json' => [
                                'example' => [
                                    [
                                        'id' => 1,
                                        'type' => 'default',
                                        'qty' => 150,
                                        'location' => 'Noida, Uttar Pradesh',
                                        'showLocation' => 0,
                                        'availableEveryWeek' => null,
                                        'availableFrom' => '2026-04-06T12:00:00+05:30',
                                        'availableTo' => '2026-12-31T12:00:00+05:30',
                                        'createdAt' => '2026-04-03T00:24:30+05:30',
                                        'updatedAt' => '2026-04-06T21:09:47+05:30',

                                        'slots' => [
                                            'bookingType' => 'one',
                                            'sameSlotAllDays' => null,

                                            'slots' => [
                                                [
                                                    'id' => '1',
                                                    'to' => '18:00',
                                                    'from' => '12:00',
                                                    'to_day' => '1',
                                                    'from_day' => '1',
                                                ], [
                                                    'id' => '2',
                                                    'to' => '18:00',
                                                    'from' => '12:00',
                                                    'to_day' => '2',
                                                    'from_day' => '2',
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ]),
                    ),
                ],
            ),
        ),
    ],
    graphQlOperations: []
)]
class BookingProduct extends BaseBookingProduct
{
    /**
     * Core 2.5.0 added boolean and integer casts here. The API contract keeps the plain
     * database values (0/1) that Bagisto 2.4 returned, so the subclass does not inherit them.
     */
    protected $casts = [
        'available_from' => 'datetime',
        'available_to' => 'datetime',
    ];

    /**
     * The appends.
     */
    protected $appends = [
        'slots',
        'starting_price',
        'formatted_starting_price',
        'starting_regular_price',
        'formatted_starting_regular_price',
    ];

    /**
     * The starting resolved.
     */
    private bool $startingResolved = false;

    /**
     * The starting data.
     */
    private ?array $startingData = null;

    /**
     * Eloquent accessor — surfaced via $appends so API Platform sees `slots`
     * as a regular model attribute. Returns the type-specific slot config.
     */
    public function getSlotsAttribute(): array
    {
        $decode = function ($value) {
            if (is_string($value)) {
                $decoded = json_decode($value, true);

                return is_array($decoded) ? $decoded : [];
            }

            return is_array($value) ? $value : [];
        };

        $slots = [];

        switch ($this->type) {
            case 'appointment':
                if ($as = $this->appointment_slot) {
                    $slots = [
                        'duration' => $as->duration,
                        'breakTime' => $as->break_time,
                        'sameSlotAllDays' => (bool) $as->same_slot_all_days,
                        'slots' => $decode($as->slots ?? null),
                    ];
                }
                break;
            case 'default':
                if ($downloadableSample = $this->default_slot) {
                    $slots = [
                        'bookingType' => $downloadableSample->booking_type ?? null,
                        'sameSlotAllDays' => isset($downloadableSample->same_slot_all_days) ? (bool) $downloadableSample->same_slot_all_days : null,
                        'slots' => $decode($downloadableSample->slots ?? null),
                    ];
                }
                break;
            case 'rental':
                if ($rows = $this->rental_slot) {
                    $slots = [
                        'rentingType' => $rows->renting_type ?? null,
                        'dailyPrice' => isset($rows->daily_price) ? (float) $rows->daily_price : null,
                        'hourlyPrice' => isset($rows->hourly_price) ? (float) $rows->hourly_price : null,
                        'sameSlotAllDays' => isset($rows->same_slot_all_days) ? (bool) $rows->same_slot_all_days : null,
                        'slots' => $decode($rows->slots ?? null),
                    ];
                }
                break;
            case 'table':
                if ($tableSlot = $this->table_slot) {
                    $slots = [
                        'guestCapacity' => $tableSlot->guest_capacity ?? null,
                        'prepTime' => $tableSlot->prep_time ?? null,
                        'allowGuestsOverbooking' => isset($tableSlot->allow_guests_overbooking) ? (bool) $tableSlot->allow_guests_overbooking : null,
                        'sameSlotAllDays' => isset($tableSlot->same_slot_all_days) ? (bool) $tableSlot->same_slot_all_days : null,
                        'slots' => $decode($tableSlot->slots ?? null),
                    ];
                }
                break;
            case 'event':
                $slots = [
                    'tickets' => $this->event_tickets
                        ? $this->event_tickets->map(fn ($eventTicket) => [
                            'id' => (int) $eventTicket->id,
                            'price' => $eventTicket->price !== null ? (float) $eventTicket->price : null,
                            'qty' => $eventTicket->qty ?? null,
                            'specialPrice' => $eventTicket->special_price !== null ? (float) $eventTicket->special_price : null,
                            'name' => $eventTicket->name ?? null,
                            'description' => $eventTicket->description ?? null,
                        ])->values()->all()
                        : [],
                ];
                break;
        }

        return $slots;
    }

    /**
     * Get starting price attribute.
     */
    public function getStartingPriceAttribute(): ?float
    {
        return $this->startingData()['final'] ?? null;
    }

    /**
     * Get formatted starting price attribute.
     */
    public function getFormattedStartingPriceAttribute(): ?string
    {
        return $this->startingData()['formattedFinal'] ?? null;
    }

    /**
     * Get starting regular price attribute.
     */
    public function getStartingRegularPriceAttribute(): ?float
    {
        return $this->startingData()['regular'] ?? null;
    }

    /**
     * Get formatted starting regular price attribute.
     */
    public function getFormattedStartingRegularPriceAttribute(): ?string
    {
        return $this->startingData()['formattedRegular'] ?? null;
    }

    /**
     * Backing slot relations. Kept readable so the GraphQL schema continues
     * to expose `defaultSlot` / `appointmentSlot` / `eventTickets` /.
     */
    #[ApiProperty(writable: false, readable: true, required: false)]
    public function default_slot(): HasOne
    {
        return $this->hasOne(BookingProductDefaultSlot::class, 'booking_product_id');
    }

    /**
     * Appointment slot.
     */
    #[ApiProperty(writable: false, readable: true, required: false)]
    public function appointment_slot(): HasOne
    {
        return $this->hasOne(BookingProductAppointmentSlot::class, 'booking_product_id');
    }

    /**
     * Event tickets.
     */
    #[ApiProperty(writable: false, readable: true, required: false)]
    public function event_tickets(): HasMany
    {
        return $this->hasMany(BookingProductEventTicket::class, 'booking_product_id')
            ->with(['translation', 'translations']);
    }

    /**
     * Rental slot.
     */
    #[ApiProperty(writable: false, readable: true, required: false)]
    public function rental_slot(): HasOne
    {
        return $this->hasOne(BookingProductRentalSlot::class, 'booking_product_id');
    }

    /**
     * Table slot.
     */
    #[ApiProperty(writable: false, readable: true, required: false)]
    public function table_slot(): HasOne
    {
        return $this->hasOne(BookingProductTableSlot::class, 'booking_product_id');
    }

    /**
     * Starting data.
     */
    private function startingData(): ?array
    {
        if (! $this->startingResolved) {
            $this->startingData = BookingStartingPriceCalculator::compute($this);
            $this->startingResolved = true;
        }

        return $this->startingData;
    }
}
