<?php

namespace App\Console\Commands;

use App\Models\Sight;
use Illuminate\Console\Command;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate sitemap.xml with public sight URLs';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $path = public_path('sitemap.xml');
        $tempPath = $path.'.tmp';

        $handle = fopen($tempPath, 'w');
        if ($handle === false) {
            $this->error('Unable to write sitemap file: '.$tempPath);
            return self::FAILURE;
        }

        fwrite($handle, '<?xml version="1.0" encoding="UTF-8"?>'."\n");
        fwrite($handle, '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n");

        $count = 0;

        Sight::query()
            ->whereNotNull('moderator')
            ->orderBy('id')
            ->select('id')
            ->chunkById(1000, function ($sights) use ($handle, &$count) {
                foreach ($sights as $sight) {
                    $loc = htmlspecialchars(url('/sights/'.$sight->id), ENT_XML1 | ENT_QUOTES);
                    fwrite($handle, "  <url>\n    <loc>{$loc}</loc>\n  </url>\n");
                    $count++;
                }
            });

        fwrite($handle, '</urlset>'."\n");
        fclose($handle);

        if (!rename($tempPath, $path)) {
            @unlink($tempPath);
            $this->error('Unable to replace sitemap file: '.$path);
            return self::FAILURE;
        }

        $this->info("Sitemap generated with {$count} URLs: {$path}");

        return self::SUCCESS;
    }
}
