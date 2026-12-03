<?php

namespace App\Http\Controllers\Admin\DirectionSections;

use App\Models\Direction;

class TrainingController extends NoticeController
{
    protected string $section = 'trainings';

    protected string $label = 'Formations et stages';

    protected function fields(Direction $direction): array
    {
        $fields = $this->noticeFields(...['title', 'description', 'location', 'starts_on', 'ends_on', 'deadline', 'outcome', 'file', 'title_ar', 'description_ar', 'location_ar']);

        return $fields;
    }
}
