<?php

namespace App\Observers;

use App\Models\Project;
use Illuminate\Support\Facades\Storage;

class ProjectObserver
{
    private function extractImagePaths(?string $html)
    {
        if (! $html) return collect();

        preg_match_all('/<img[^>]+?src=["\']([^"\'>]+)["\']/i', $html, $matches);

        return collect($matches[1])
            ->filter(fn ($src) => str_contains($src, '/storage/'))
            ->map(fn ($src) => str_replace('/storage/', '', parse_url($src, PHP_URL_PATH)))
            ->filter(fn ($path) => Storage::disk('public')->exists($path));
    }

    public function saved(Project $project): void
    {
        if ($project->isDirty('images')) {
            $oldFiles = $project->getOriginal('images') ?? [];
            $newFiles = $project->images ?? [];
            $deletedFiles = array_diff($oldFiles, $newFiles);

            Storage::disk('public')->delete($deletedFiles);
        }

        if ($project->isDirty('details')) {
            $old = $this->extractImagePaths($project->getOriginal('details'));
            $new = $this->extractImagePaths($project->details);

            $removed = $old->diff($new);
            Storage::disk('public')->delete($removed->all());
        }
    }

    public function deleted(Project $project): void
    {
        Storage::disk('public')->delete($project->images ?? []);

        Storage::disk('public')->delete(
            $this->extractImagePaths($project->details)->all()
        );
    }
}
