<?php

use Splicewire\Beam\Calendars\Data\CompositionCalendarEventData;
use Splicewire\Beam\Calendars\Data\CompositionCellData;

it('owns the enriched calendar wire without replacing the stored calendar event', function () {
    expect(class_exists(CompositionCalendarEventData::class))->toBeTrue();
    $event = new CompositionCalendarEventData(
        cellId: null, channel: 'editorial', kind: 'composition-ref', anchor: '2026-12-02',
        compositionId: 'composition-1', seriesRef: 'series-1', recurrenceId: '2026-12-02',
        virtual: true, title: 'Weekly digest', status: 'upcoming',
    );

    expect($event->toArray())->toBe([
        'cellId' => null, 'channel' => 'editorial', 'kind' => 'composition-ref',
        'anchor' => '2026-12-02', 'compositionId' => 'composition-1', 'seriesRef' => 'series-1',
        'recurrenceId' => '2026-12-02', 'virtual' => true, 'title' => 'Weekly digest', 'status' => 'upcoming',
    ])->and(is_subclass_of(CompositionCalendarEventData::class, Splicewire\Beam\Calendars\Data\CalendarEventData::class))->toBeFalse();
});

it('owns the profile-blind cell wire and preserves enum status and recursive children', function () {
    expect(class_exists(CompositionCellData::class))->toBeTrue();
    $cell = CompositionCellData::from([
        'id' => 'cell-1', 'profile' => 'content', 'lane' => 'editorial', 'segment' => 2.5,
        'slots' => ['title' => 'Draft'], 'output' => ['text' => 'Rendered'],
        'status' => CompositionProjectionStatus::Approved, 'approvedAt' => '2026-12-02T12:00:00Z',
        'provenance' => ['source' => 'manual'], 'parentId' => null, 'order' => 3,
        'compositionId' => 'composition-1', 'createdAt' => null, 'updatedAt' => null,
        'children' => [['id' => 'child-1']],
    ]);

    expect($cell->toArray())->toBe([
        'id' => 'cell-1', 'profile' => 'content', 'lane' => 'editorial', 'segment' => 2.5,
        'slots' => ['title' => 'Draft'], 'output' => ['text' => 'Rendered'], 'status' => 'approved',
        'approvedAt' => '2026-12-02T12:00:00Z', 'provenance' => ['source' => 'manual'],
        'parentId' => null, 'order' => 3, 'compositionId' => 'composition-1',
        'createdAt' => null, 'updatedAt' => null,
        'children' => [(new CompositionCellData(id: 'child-1'))->toArray()],
    ]);
});

enum CompositionProjectionStatus: string
{
    case Approved = 'approved';
}
