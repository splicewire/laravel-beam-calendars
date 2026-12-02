<?php

namespace Splicewire\Beam\Calendars\Data;

use Schemastud\DataSchemas\Attributes\Description;
use Schemastud\DataSchemas\Attributes\Example;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Lazy;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Splicewire\Beam\Calendars\Data\Casts\BackedEnumValueCast;
use Splicewire\Beam\Data\BeamData;

/**
 * The profile-blind grid-cell wire used by calendar cell forms. Slots and output
 * remain opaque payloads supplied by the host; no profile or engine is imported.
 */
#[TypeScript]
#[Description('A single grid cell of a composition: its profile-typed `slots` truth, render `output`, status, and nesting.')]
class CompositionCellData extends BeamData
{
    public function __construct(
        #[Example('9b1deb4d-3b7d-4bad-9bdd-2b0d7b3dcb6d')]
        public string $id,
        #[Example('content')]
        public ?string $profile = null,
        #[Example('content')]
        public ?string $lane = null,
        public ?float $segment = null,
        #[Description('The profile-typed payload — the cell truth. Validated on write against the profile schema.')]
        public ?array $slots = null,
        #[Description('The render projection of `slots` (the compartment invariant). Read-only.')]
        public ?array $output = null,
        #[Example('stale')]
        #[WithCast(BackedEnumValueCast::class)]
        public ?string $status = null,
        public ?string $approvedAt = null,
        public ?array $provenance = null,
        public ?string $parentId = null,
        public ?int $order = null,
        public ?string $compositionId = null,
        public ?string $createdAt = null,
        public ?string $updatedAt = null,
        /** @var CompositionCellData[] */
        public Lazy|array|null $children = null,
    ) {}
}
