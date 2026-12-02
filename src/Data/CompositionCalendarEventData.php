<?php

namespace Splicewire\Beam\Calendars\Data;

use Schemastud\DataSchemas\Attributes\Description;
use Schemastud\DataSchemas\Attributes\Example;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Splicewire\Beam\Data\BeamData;

/**
 * The enriched composition-calendar wire projection. This is a transport shape,
 * not the stored calendar-events resource or a dependency on a composition engine.
 * A higher-tier provider supplies stored and virtual occurrences on this contract.
 */
#[TypeScript]
#[Description('One dated calendar event: a stored Release or a series cell\'s virtual Occurrence, with its server-computed title + status.')]
class CompositionCalendarEventData extends BeamData
{
    public function __construct(
        #[Description('The stored cell id, or null for a virtual (computed, read-only) Occurrence — no write target until materialized.')]
        public ?string $cellId,
        #[Example('default')]
        #[Description('The tenant Channel id this event sits on — its lane axis. `default` for a single-channel calendar.')]
        public string $channel,
        #[Example('composition-ref')]
        public ?string $kind,
        #[Example('2026-07-15')]
        #[Description('ISO date; editorial events are all-day, day-granular.')]
        public ?string $anchor,
        #[Description('The referenced published Composition id (a Release), or null.')]
        public ?string $compositionId,
        #[Description('Back-pointer to the source series cell (ADR-0070); null for a non-series event.')]
        public ?string $seriesRef,
        #[Description('The RFC-5545 RECURRENCE-ID date-coordinate of a series Occurrence; null for a non-series event.')]
        public ?string $recurrenceId,
        #[Description('True for a computed, read-only virtual Occurrence; false for a stored cell.')]
        public bool $virtual,
        #[Example('Weekly Digest #24')]
        #[Description('NEW (slice 05): the referenced content\'s human title — per-Kind from the cell payload; virtuals templated from the Series.')]
        public string $title,
        #[Example('approved')]
        #[Description('NEW (slice 05): the editorial cell status relocated server-side (stale|generated|needs_review|approved); a virtual Occurrence is always `upcoming`.')]
        public string $status,
    ) {}
}
