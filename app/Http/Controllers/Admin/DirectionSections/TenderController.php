<?php

namespace App\Http\Controllers\Admin\DirectionSections;

use App\Models\Direction;

class TenderController extends NoticeController
{
    protected string $section = 'tenders';

    protected string $label = 'Appels d’offres';

    protected function fields(Direction $direction): array
    {
        $fields = $this->noticeFields(...['reference', 'title', 'description', 'location', 'published_on', 'deadline', 'deadline_time', 'outcome', 'file', 'result_file', 'title_ar', 'description_ar', 'location_ar']);
        $fields['deadline']['rules'] = ['required', 'date'];

        return $fields;
    }
}
