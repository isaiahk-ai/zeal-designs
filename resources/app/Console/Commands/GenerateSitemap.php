<?php

namespace App\Console\Commands;

use App\Models\Project;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate sitemap.xml';

    public function handle(): int
    {
        $sitemap = Sitemap::create()
            ->add(Url::create(route('home'))->setPriority(1.0))
            ->add(Url::create(route('furniture.index'))->setPriority(0.9))
            ->add(Url::create(route('interior'))->setPriority(0.8))
            ->add(Url::create(route('repairs'))->setPriority(0.8))
            ->add(Url::create(route('work'))->setPriority(0.8))
            ->add(Url::create(route('about'))->setPriority(0.6))
            ->add(Url::create(route('contact'))->setPriority(0.9))
            ->add(Url::create(route('privacy'))->setPriority(0.3));

        Project::all()->each(function (Project $project) use ($sitemap) {
            $sitemap->add(
                Url::create(route('work.show', $project))
                    ->setLastModificationDate($project->updated_at)
                    ->setPriority(0.7)
            );
        });

        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap generated.');

        return self::SUCCESS;
    }
}