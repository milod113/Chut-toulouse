<?php

namespace App\Http\Controllers\Admin\DirectionSections;

use App\Models\Direction;

class EventController extends NoticeController
{
    protected string $section = 'events';

    protected string $label = 'Agenda';

    protected function fields(Direction $direction): array
    {
        $fields = $this->noticeFields(...['title', 'description', 'location', 'starts_on', 'ends_on', 'outcome', 'file', 'title_ar', 'description_ar', 'location_ar']);

        return $fields;
    }
}
