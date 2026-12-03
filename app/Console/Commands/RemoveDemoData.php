<?php

namespace App\Console\Commands;

use App\Models\Announcement;
use App\Models\Article;
use App\Models\ChangeRequest;
use App\Models\ContactMessage;
use App\Models\DirectionMember;
use App\Models\Document;
use App\Models\Notice;
use App\Models\PatientGuide;
use App\Models\Photo;
use App\Models\Practitioner;
use App\Models\Publication;
use App\Models\Service;
use App\Models\User;
use App\Models\Work;
use Database\Seeders\DemoSeeder;
use Database\Seeders\DemoServiceSeeder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('app:remove-demo')]
#[Description('Efface les données fictives marquées « [Exemple] »')]
class RemoveDemoData extends Command
{
    public function handle(): int
    {
        $marked = DemoSeeder::MARKER.'%';

        // Fiche par fiche : les modèles effacent aussi leurs fichiers et détachent les responsables.
        $records = [
            ChangeRequest::where('subject', 'like', $marked),
            Practitioner::where('first_name', 'like', $marked),
            DirectionMember::where('first_name', 'like', $marked),
            Work::where('title', 'like', $marked),
            Publication::where('title', 'like', $marked),
            Article::where('title', 'like', $marked),
            Document::where('title', 'like', $marked),
            Photo::where('caption', 'like', $marked),
            Notice::where('title', 'like', $marked),
            PatientGuide::where('title', 'like', $marked),
            Announcement::where('message', 'like', $marked),
            User::where('email', 'like', '%'.DemoSeeder::EMAIL_SUFFIX),
        ];

        // D’abord les démonstrations complètes des services, qui remettent aussi les fiches modifiées.
        $count = DemoServiceSeeder::removeAll();

        foreach ($records as $query) {
            $found = $query->get();
            $found->each->delete();
            $count += $found->count();
        }

        $messages = ContactMessage::all()->filter(fn (ContactMessage $message): bool => Str::startsWith($message->name, DemoSeeder::MARKER));
        $messages->each->delete();
        $count += $messages->count();

        foreach (['location' => DemoSeeder::MARKER, 'location_ar' => DemoSeeder::MARKER_AR, 'consultation_hours' => DemoSeeder::MARKER, 'consultation_hours_ar' => DemoSeeder::MARKER_AR] as $field => $marker) {
            Service::where($field, 'like', $marker.'%')->update([$field => null]);
        }

        $this->info("Données d’exemple effacées : {$count} fiches.");

        return self::SUCCESS;
    }
}
