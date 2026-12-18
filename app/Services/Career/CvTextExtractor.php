<?php

namespace App\Services\Career;

use App\Models\User;
use PhpOffice\PhpWord\IOFactory;
use Smalot\PdfParser\Parser;

class CvTextExtractor
{
    public function extractFromFile(string $absolutePath, string $extension): string
    {
        if (!is_file($absolutePath)) {
            return '';
        }

        $ext = strtolower($extension);

        if ($ext === 'pdf') {
            try {
                $parser = new Parser();
                $pdf = $parser->parseFile($absolutePath);
                return trim($pdf->getText());
            } catch (\Throwable $e) {
                return '';
            }
        }

        if ($ext === 'docx') {
            try {
                $phpWord = IOFactory::load($absolutePath);
                $lines = [];
                foreach ($phpWord->getSections() as $section) {
                    foreach ($section->getElements() as $element) {
                        $lines[] = $this->readWordElement($element);
                    }
                }
                return trim(implode("\n", array_filter($lines)));
            } catch (\Throwable $e) {
                return '';
            }
        }

        return '';
    }

    public function buildFromUserProfile(User $user): string
    {
        $user->loadMissing(['portfolio', 'skills', 'experiences', 'educations', 'projects', 'certifications', 'awards']);
        $p = $user->portfolio;
        $parts = [];

        if ($p) {
            $parts[] = $p->full_name;
            $parts[] = $p->headline;
            $parts[] = implode(' | ', array_filter([$p->email, $p->phone, $p->city, $p->website]));
            if ($p->resume_summary || $p->short_bio) {
                $parts[] = 'Summary: ' . ($p->resume_summary ?: $p->short_bio);
            }
            if ($p->about_description) {
                $parts[] = $p->about_description;
            }
        }

        if ($user->skills->isNotEmpty()) {
            $parts[] = 'Skills: ' . $user->skills->pluck('name')->implode(', ');
        }

        if ($user->experiences->isNotEmpty()) {
            $parts[] = 'Experience:';
            foreach ($user->experiences as $exp) {
                $parts[] = "{$exp->role} at {$exp->company} ({$exp->start_date} - " . ($exp->is_current ? 'Present' : $exp->end_date) . ')';
                if ($exp->description) {
                    $parts[] = $exp->description;
                }
                if ($exp->skills_used) {
                    $parts[] = 'Technologies: ' . $exp->skills_used;
                }
            }
        }

        if ($user->educations->isNotEmpty()) {
            $parts[] = 'Education:';
            foreach ($user->educations as $edu) {
                $parts[] = "{$edu->degree}, {$edu->institution} ({$edu->start_year}-{$edu->end_year})";
            }
        }

        if ($user->projects->isNotEmpty()) {
            $parts[] = 'Projects:';
            foreach ($user->projects as $proj) {
                $parts[] = "{$proj->title}: {$proj->short_description} [{$proj->technologies}]";
            }
        }

        if ($user->certifications->isNotEmpty()) {
            $parts[] = 'Certifications: ' . $user->certifications->map(fn ($c) => "{$c->title} ({$c->issuer})")->implode(', ');
        }

        if ($user->awards->isNotEmpty()) {
            $parts[] = 'Awards: ' . $user->awards->map(fn ($a) => "{$a->title} ({$a->issuer})")->implode(', ');
        }

        return trim(implode("\n", array_filter($parts)));
    }

    private function readWordElement(object $element): string
    {
        if (method_exists($element, 'getText')) {
            $text = $element->getText();
            return is_string($text) ? $text : '';
        }

        if (method_exists($element, 'getElements')) {
            $buf = [];
            foreach ($element->getElements() as $child) {
                $buf[] = $this->readWordElement($child);
            }
            return implode(' ', array_filter($buf));
        }

        return '';
    }
}
