<?php

namespace App\Http\Controllers\Admin\DirectionSections;

use App\Models\Direction;

class CompetitionController extends NoticeController
{
    protected string $section = 'competitions';

    protected string $label = 'Concours et recrutement';

    protected function fields(Direction $direction): array
    {
        $fields = $this->noticeFields(...['reference', 'title', 'description', 'positions', 'location', 'published_on', 'deadline', 'deadline_time', 'outcome', 'file', 'result_file', 'title_ar', 'description_ar', 'location_ar']);
        $fields['deadline']['rules'] = ['required', 'date'];

        return $fields;
    }
}
